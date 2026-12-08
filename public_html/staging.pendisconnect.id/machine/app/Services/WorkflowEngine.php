<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use RuntimeException;

class WorkflowEngine
{
    protected AssignmentService $assignmentService;
    protected AssignmentAuthorizationService $assignmentAuthorization;
    protected WorkflowNotificationService $workflowNotificationService;

    public function __construct(
        AssignmentService $assignmentService,
        AssignmentAuthorizationService $assignmentAuthorization,
        WorkflowNotificationService $workflowNotificationService
    ) {
        $this->assignmentService = $assignmentService;
        $this->assignmentAuthorization = $assignmentAuthorization;
        $this->workflowNotificationService = $workflowNotificationService;
    }

    /**
     * ============================================================
     * COMPLETE ASSIGNMENT
     * ============================================================
     *
     * Untuk:
     * - NORMAL
     * - FINAL_SAH
     * - SELESAI
     */
    public function completeAssignment(
        int $assignmentId,
        int $userId,
        ?string $catatan = null
    ) {
        return DB::transaction(function () use (
            $assignmentId,
            $userId,
            $catatan
        ) {

            /*
             * ======================================================
             * 1. LOAD ASSIGNMENT SECARA TERKUNCI
             * ======================================================
             *
             * Belum melakukan authorization.
             * Tujuannya agar submission dapat direconcile
             * terlebih dahulu sesuai aturan Sub-Fase 2.5.
             */
            $assignment = $this->getAssignment(
                $assignmentId
            );

            /*
             * ======================================================
             * 2. LOAD + RECONCILE WORKFLOW CONTEXT
             * ======================================================
             */
            $context = $this->getWorkflowContext(
                $assignment->submission_step_id
            );

            $submission = $context['submission'];
            $submissionStep = $context['submission_step'];
            $masterStep = $context['master_step'];

            /*
             * ======================================================
             * 3. AUTHORIZATION
             * ======================================================
             *
             * Dilakukan SETELAH reconciliation.
             */
            $authorizedAssignment =
                $this->assignmentAuthorization
                    ->authorizeComplete(
                        $assignmentId,
                        $userId
                    );

            if (!$authorizedAssignment) {
                throw new RuntimeException(
                    'Assignment tidak dapat diselesaikan.'
                );
            }

            /*
             * ======================================================
             * 4. VALIDASI CURRENT STEP
             * ======================================================
             */
            if (
                (int) $submission->current_step !==
                (int) $submissionStep->master_sop_step_id
            ) {
                throw new RuntimeException(
                    'Assignment bukan berada pada current workflow step.'
                );
            }

            /*
             * ======================================================
             * 5. GATE TIDAK BOLEH COMPLETE BIASA
             * ======================================================
             */
            if (
                in_array(
                    $masterStep->tipe_step,
                    [
                        'GATE_VERIFIKASI',
                        'GATE_PERSETUJUAN'
                    ],
                    true
                )
            ) {
                throw new RuntimeException(
                    'Step gate harus diproses melalui decideGate().'
                );
            }

            /*
             * ======================================================
             * 6. COMPLETE ASSIGNMENT
             * ======================================================
             */
            $completedAssignment =
                $this->assignmentService
                    ->complete(
                        $assignmentId,
                        $userId,
                        $catatan
                    );

            /*
             * ======================================================
             * 7. COMPLETE SLA CURRENT STEP
             * ======================================================
             *
             * Satu timestamp digunakan untuk:
             * - submission_step.completed_at
             * - submission_sla.completed_at
             *
             * SLA tetap berada dalam transaction yang sama.
             */
            $completedAt = now();

            app(\App\Services\Sla\SlaEngine::class)
                ->complete(
                    (int) $submissionStep->id,
                    $completedAt
                );

            /*
             * ======================================================
             * 8. COMPLETE SUBMISSION STEP
             * ======================================================
             */
            DB::table('submission_step')
                ->where('id', $submissionStep->id)
                ->update([
                    'actor_user_id' => $userId,
                    'action' => 'COMPLETE',
                    'status' => 'COMPLETED',
                    'catatan' => $catatan,
                    'completed_at' => $completedAt,
                    'updated_at' => now(),
                ]);

            /*
             * ======================================================
             * 9. UPDATE WORKFLOW STATUS UNTUK FINAL / SELESAI
             * ======================================================
             */
            if ($masterStep->tipe_step === 'FINAL_SAH') {

                $this->updateWorkflowStatus(
                    $submission->id,
                    'DISAHKAN'
                );
            }

            if ($masterStep->tipe_step === 'SELESAI') {

                $this->updateWorkflowStatus(
                    $submission->id,
                    'SELESAI'
                );
            }

            /*
             * ======================================================
             * 10. SELESAI
             * ======================================================
             */
            if ($masterStep->tipe_step === 'SELESAI') {

                $this->completeWorkflow(
                    $submission->id
                );

                return [
                    'assignment' => $completedAssignment,

                    'submission' =>
                        DB::table('submission')
                            ->where('id', $submission->id)
                            ->first(),

                    'submission_step' =>
                        DB::table('submission_step')
                            ->where('id', $submissionStep->id)
                            ->first(),

                    'workflow_completed' => true,

                    'transition' => 'SELESAI',
                ];
            }

            /*
             * ======================================================
             * 11. NEXT MASTER STEP
             * ======================================================
             */
            $nextStep = $this->getNextMasterStep(
                (int) $submission->master_sop_id,
                (int) $masterStep->urutan
            );

            if (!$nextStep) {
                throw new RuntimeException(
                    'Next workflow step tidak ditemukan.'
                );
            }

            /*
             * ======================================================
             * 12. FINAL_SAH HARUS MEMPUNYAI NEXT STEP
             * ======================================================
             */
            if (
                $masterStep->tipe_step === 'FINAL_SAH' &&
                !$nextStep
            ) {
                throw new RuntimeException(
                    'FINAL_SAH tidak memiliki step lanjutan.'
                );
            }

            /*
             * ======================================================
             * 13. CREATE EXECUTION STEP BERIKUTNYA
             * ======================================================
             *
             * sequence_no = URUTAN EKSEKUSI.
             *
             * BUKAN master_sop_step.urutan.
             *
             * Ini wajib supaya return/revision tetap bisa
             * direconcile dengan benar.
             */
            $nextSubmissionStepId =
                $this->createSubmissionStep(
                    $submission->id,
                    $nextStep
                );

            /*
             * ======================================================
             * 14. WORKFLOW STATUS MENJADI DIPROSES
             * ======================================================
             *
             * FINAL_SAH sudah menjadi DISAHKAN.
             * SELESAI sudah menjadi SELESAI.
             * Step lainnya tetap DIPROSES.
             */
            if (
                !in_array(
                    $masterStep->tipe_step,
                    [
                        'FINAL_SAH',
                        'SELESAI'
                    ],
                    true
                )
            ) {
                $this->updateWorkflowStatus(
                    $submission->id,
                    'DIPROSES'
                );
            }

            /*
             * ======================================================
             * 15. UPDATE CURRENT STEP
             * ======================================================
             *
             * HARUS dilakukan SEBELUM AssignmentService::assign()
             * karena AssignmentService melakukan validasi bahwa
             * submission_step yang akan di-assignment adalah
             * current runtime step.
             */
            DB::table('submission')
                ->where('id', $submission->id)
                ->update([
                    'current_step' => $nextStep->id,
                    'updated_at' => now(),
                ]);

            /*
             * ======================================================
             * 16. ROUTE + ASSIGN + ACTIVATE NEXT STEP
             * ======================================================
             *
             * Assignment lifecycle:
             *
             * PENDING
             *    ↓
             * ACTIVE
             *
             * Workbox hanya membaca ACTIVE.
             */
            $nextAssignment =
                $this->routeNextExecutionStep(
                    $submission->id,
                    $nextSubmissionStepId,
                    $submissionStep->id,
                    $userId,
                    $catatan
                );

            return [
                'assignment' => $nextAssignment,

                'completed_assignment' =>
                    $completedAssignment,

                'submission' =>
                    DB::table('submission')
                        ->where('id', $submission->id)
                        ->first(),

                'submission_step' =>
                    DB::table('submission_step')
                        ->where('id', $nextSubmissionStepId)
                        ->first(),

                'previous_submission_step' =>
                    DB::table('submission_step')
                        ->where('id', $submissionStep->id)
                        ->first(),

                'workflow_completed' => false,

                'transition' => 'NEXT',
            ];
        });
    }

    /**
     * ============================================================
     * DECIDE GATE
     * ============================================================
     *
     * decision:
     * - APPROVE
     * - RETURN
     */
    public function decideGate(
        int $assignmentId,
        int $userId,
        string $decision,
        ?string $catatan = null
    ) {
        return DB::transaction(function () use (
            $assignmentId,
            $userId,
            $decision,
            $catatan
        ) {

            $decision = strtoupper(
                trim($decision)
            );

            if (
                !in_array(
                    $decision,
                    ['APPROVE', 'RETURN'],
                    true
                )
            ) {
                throw new RuntimeException(
                    'Decision gate tidak valid. Gunakan APPROVE atau RETURN.'
                );
            }

            /*
             * ======================================================
             * 1. LOAD ASSIGNMENT
             * ======================================================
             */
            $assignment = $this->getAssignment(
                $assignmentId
            );

            /*
             * ======================================================
             * 2. RECONCILE WORKFLOW
             * ======================================================
             */
            $context = $this->getWorkflowContext(
                $assignment->submission_step_id
            );

            $submission = $context['submission'];
            $submissionStep = $context['submission_step'];
            $masterStep = $context['master_step'];

            /*
             * ======================================================
             * 3. AUTHORIZE BERDASARKAN ACTION
             * ======================================================
             */
            if ($decision === 'APPROVE') {

                $authorizedAssignment =
                    $this->assignmentAuthorization
                        ->authorizeComplete(
                            $assignmentId,
                            $userId
                        );

            } else {

                $authorizedAssignment =
                    $this->assignmentAuthorization
                        ->authorizeReturn(
                            $assignmentId,
                            $userId
                        );
            }

            if (!$authorizedAssignment) {
                throw new RuntimeException(
                    'Assignment gate tidak dapat diproses.'
                );
            }

            /*
             * ======================================================
             * 4. PASTIKAN CURRENT STEP ADALAH GATE
             * ======================================================
             */
            if (
                !in_array(
                    $masterStep->tipe_step,
                    [
                        'GATE_VERIFIKASI',
                        'GATE_PERSETUJUAN'
                    ],
                    true
                )
            ) {
                throw new RuntimeException(
                    'Current workflow step bukan gate.'
                );
            }

            /*
             * ======================================================
             * 5. VALIDASI CURRENT STEP
             * ======================================================
             */
            if (
                (int) $submission->current_step !==
                (int) $submissionStep->master_sop_step_id
            ) {
                throw new RuntimeException(
                    'Gate bukan berada pada current workflow step.'
                );
            }

            /*
             * ======================================================
             * 6. APPROVE
             * ======================================================
             */
            if ($decision === 'APPROVE') {

                $completedAssignment =
                    $this->assignmentService
                        ->complete(
                            $assignmentId,
                            $userId,
                            $catatan
                        );

                /*
                 * ==================================================
                 * COMPLETE SLA CURRENT GATE
                 * ==================================================
                 */
                $completedAt = now();

                app(\App\Services\Sla\SlaEngine::class)
                    ->complete(
                        (int) $submissionStep->id,
                        $completedAt
                    );

                DB::table('submission_step')
                    ->where('id', $submissionStep->id)
                    ->update([
                        'actor_user_id' => $userId,
                        'action' => 'APPROVE',
                        'status' => 'COMPLETED',
                        'catatan' => $catatan,
                        'completed_at' => $completedAt,
                        'updated_at' => now(),
                    ]);

                /*
                 * ==================================================
                 * NEXT STEP BERDASARKAN MASTER SOP
                 * ==================================================
                 */
                $nextStep = $this->getNextMasterStep(
                    (int) $submission->master_sop_id,
                    (int) $masterStep->urutan
                );

                if (!$nextStep) {
                    throw new RuntimeException(
                        'Gate disetujui tetapi next step tidak ditemukan.'
                    );
                }

                $nextSubmissionStepId =
                    $this->createSubmissionStep(
                        $submission->id,
                        $nextStep
                    );

                /*
                 * ==================================================
                 * WORKFLOW STATUS
                 * ==================================================
                 */
                $this->updateWorkflowStatus(
                    $submission->id,
                    'DIPROSES'
                );

                /*
                 * ==================================================
                 * UPDATE CURRENT STEP
                 * ==================================================
                 *
                 * Harus dilakukan sebelum assignment berikutnya
                 * dibuat karena AssignmentService melakukan
                 * validasi current_step.
                 */
                DB::table('submission')
                    ->where('id', $submission->id)
                    ->update([
                        'current_step' => $nextStep->id,
                        'updated_at' => now(),
                    ]);

                /*
                 * ==================================================
                 * ROUTE NEXT STEP
                 * ==================================================
                 */
                $nextAssignment =
                    $this->routeNextExecutionStep(
                        $submission->id,
                        $nextSubmissionStepId,
                        $submissionStep->id,
                        $userId,
                        $catatan
                    );

                return [
                    'assignment' => $nextAssignment,

                    'completed_assignment' =>
                        $completedAssignment,

                    'submission' =>
                        DB::table('submission')
                            ->where('id', $submission->id)
                            ->first(),

                    'submission_step' =>
                        DB::table('submission_step')
                            ->where('id', $nextSubmissionStepId)
                            ->first(),

                    'previous_submission_step' =>
                        DB::table('submission_step')
                            ->where('id', $submissionStep->id)
                            ->first(),

                    'workflow_completed' => false,

                    'transition' => 'NEXT',
                ];
            }

            /*
             * ======================================================
             * 7. RETURN
             * ======================================================
             */
            $returnedAssignment =
                $this->assignmentService
                    ->returnAssignment(
                        $assignmentId,
                        $userId,
                        $catatan
                    );

            /*
             * ======================================================
             * COMPLETE SLA CURRENT GATE BEFORE RETURN
             * ======================================================
             *
             * SLA lama ditutup sebagai history.
             * SLA tidak di-reset.
             */
            $completedAt = now();

            app(\App\Services\Sla\SlaEngine::class)
                ->complete(
                    (int) $submissionStep->id,
                    $completedAt
                );

            DB::table('submission_step')
                ->where('id', $submissionStep->id)
                ->update([
                    'actor_user_id' => $userId,
                    'action' => 'RETURN',
                    'status' => 'RETURNED',
                    'catatan' => $catatan,
                    'updated_at' => now(),
                ]);

            /*
             * ======================================================
             * 8. TARGET RETURN
             * ======================================================
             *
             * GATE_VERIFIKASI:
             * -> kembali ke step pertama.
             *
             * GATE_PERSETUJUAN:
             * -> kembali ke step sebelumnya.
             */
            if (
                $masterStep->tipe_step ===
                'GATE_VERIFIKASI'
            ) {

                $targetStep =
                    $this->getFirstMasterStep(
                        (int) $submission->master_sop_id
                    );

                $transition =
                    'RETURN_FIRST';

            } else {

                $targetStep =
                    $this->getPreviousMasterStep(
                        (int) $submission->master_sop_id,
                        (int) $masterStep->urutan
                    );

                $transition =
                    'RETURN_PREVIOUS';
            }

            if (!$targetStep) {
                throw new RuntimeException(
                    'Target return workflow step tidak ditemukan.'
                );
            }

            /*
             * ======================================================
             * 9. CREATE RETURN TARGET EXECUTION STEP
             * ======================================================
             */
            $targetSubmissionStepId =
                $this->createSubmissionStep(
                    $submission->id,
                    $targetStep
                );

            /*
             * ======================================================
             * 10. UPDATE WORKFLOW STATUS
             * ======================================================
             */
            $this->updateWorkflowStatus(
                $submission->id,
                'DIKEMBALIKAN'
            );

            /*
             * ======================================================
             * 11. UPDATE CURRENT STEP
             * ======================================================
             *
             * Harus dilakukan sebelum AssignmentService::assign().
             */
            DB::table('submission')
                ->where('id', $submission->id)
                ->update([
                    'current_step' => $targetStep->id,
                    'updated_at' => now(),
                ]);

            /*
             * ======================================================
             * 12. ROUTE RETURN TARGET
             * ======================================================
             *
             * RETURN menggunakan previous application role.
             */
            $targetAssignment =
                $this->routeReturnExecutionStep(
                    $submission->id,
                    $targetSubmissionStepId,
                    $submissionStep->id,
                    $userId,
                    $catatan
                );

            return [
                'assignment' => $targetAssignment,

                'returned_assignment' =>
                    $returnedAssignment,

                'submission' =>
                    DB::table('submission')
                        ->where('id', $submission->id)
                        ->first(),

                'submission_step' =>
                    DB::table('submission_step')
                        ->where('id', $targetSubmissionStepId)
                        ->first(),

                'returned_submission_step' =>
                    DB::table('submission_step')
                        ->where('id', $submissionStep->id)
                        ->first(),

                'workflow_completed' => false,

                'transition' => $transition,
            ];
        });
    }

    /**
     * ============================================================
     * ROUTING ROLE BERIKUTNYA
     * ============================================================
     *
     * Urutan role aplikasi sesuai baseline Rakor:
     *
     * 2 = Operator Unit
     * 3 = Reviewer Unit Teknis
     * 4 = Verifikator OKH
     * 5 = Pimpinan
     *
     * Urutan normal:
     *
     * 2 -> 3
     * 3 -> 4
     * 4 -> 5
     *
     * Role 5 tidak memiliki role workflow berikutnya.
     *
     * Catatan:
     * master_sop_step.role TIDAK digunakan sebagai users.role_id.
     * master_sop_step.role adalah actor SOP.
     */
    protected function getNextApplicationRoleId(
        int $currentRoleId
    ): ?int {

        $mapping = [
            2 => 3,
            3 => 4,
            4 => 5,
        ];

        return $mapping[$currentRoleId] ?? null;
    }

    /**
     * ============================================================
     * ROUTING ROLE SEBELUMNYA
     * ============================================================
     *
     * Urutan reverse:
     *
     * 5 -> 4
     * 4 -> 3
     * 3 -> 2
     */
    protected function getPreviousApplicationRoleId(
        int $currentRoleId
    ): ?int {

        $mapping = [
            5 => 4,
            4 => 3,
            3 => 2,
        ];

        return $mapping[$currentRoleId] ?? null;
    }

    /**
     * ============================================================
     * GET APPLICATION ROLE BY USER
     * ============================================================
     *
     * Sumber role aplikasi:
     *
     * users.role_id
     *
     * BUKAN:
     * master_sop_step.role
     */
    protected function getApplicationRoleIdByUser(
        int $userId
    ): int {

        $user = DB::table('users')
            ->where('id', $userId)
            ->first([
                'id',
                'role_id',
                'is_active',
                'unit_id',
            ]);

        if (!$user) {
            throw new RuntimeException(
                'User assignment tidak ditemukan.'
            );
        }

        if ((int) $user->is_active !== 1) {
            throw new RuntimeException(
                'User assignment tidak aktif.'
            );
        }

        if (!$user->role_id) {
            throw new RuntimeException(
                'User assignment belum memiliki role aplikasi.'
            );
        }

        return (int) $user->role_id;
    }

    /**
     * ============================================================
     * RESOLVE USER TUJUAN ROLE
     * ============================================================
     *
     * Target harus merupakan user aktual.
     *
     * Tidak melakukan broadcast ke seluruh user dalam role.
     *
     * Rule yang digunakan:
     *
     * ROLE 2 - Operator Unit
     *   -> submission.created_by
     *
     * ROLE 3 - Reviewer Unit Teknis
     *   -> role_id = 3
     *   -> unit_id = unit pengajuan
     *
     * ROLE 4 - Verifikator OKH
     *   -> role_id = 4
     *
     * ROLE 5 - Pimpinan
     *   -> role_id = 5
     *
     * AssignmentService tetap menjadi validator akhir
     * bahwa user tujuan benar-benar aktif.
     */
    protected function resolveAssignmentTarget(
        int $submissionId,
        int $roleId
    ) {

        $submission = DB::table('submission')
            ->where('id', $submissionId)
            ->whereNull('deleted_at')
            ->first();

        if (!$submission) {
            throw new RuntimeException(
                'Submission tidak ditemukan saat menentukan target assignment.'
            );
        }

        /*
         * ======================================================
         * ROLE 2 - OPERATOR UNIT
         * ======================================================
         *
         * Untuk return ke Operator, gunakan creator submission.
         *
         * Ini lebih tepat daripada memilih user role 2 secara
         * acak karena submission memang berasal dari creator.
         */
        if ($roleId === 2) {

            $operator = DB::table('users')
                ->where('id', $submission->created_by)
                ->where('role_id', 2)
                ->where('is_active', 1)
                ->first();

            if (!$operator) {
                throw new RuntimeException(
                    'Operator pembuat submission tidak ditemukan.'
                );
            }

            return $operator;
        }

        /*
         * ======================================================
         * ROLE 3 - REVIEWER UNIT TEKNIS
         * ======================================================
         *
         * Reviewer harus mengikuti unit pengajuan.
         */
        if ($roleId === 3) {

            $reviewer = DB::table('users')
                ->where('role_id', 3)
                ->where(
                    'unit_id',
                    $submission->master_unit_kerja_id
                )
                ->where('is_active', 1)
                ->orderBy('id', 'asc')
                ->first();

            if (!$reviewer) {
                throw new RuntimeException(
                    'Reviewer Unit Teknis untuk unit pengajuan belum ditemukan.'
                );
            }

            return $reviewer;
        }

        /*
         * ======================================================
         * ROLE 4 - VERIFIKATOR OKH
         * ======================================================
         *
         * Tidak menambahkan aturan unit-specific yang belum
         * ditetapkan pada baseline.
         *
         * AssignmentService akan memvalidasi status aktif user.
         */
        if ($roleId === 4) {

            $verifikator = DB::table('users')
                ->where('role_id', 4)
                ->where('is_active', 1)
                ->orderBy('id', 'asc')
                ->first();

            if (!$verifikator) {
                throw new RuntimeException(
                    'User Verifikator OKH aktif belum ditemukan.'
                );
            }

            return $verifikator;
        }

        /*
         * ======================================================
         * ROLE 5 - PIMPINAN
         * ======================================================
         */
        if ($roleId === 5) {

            $pimpinan = DB::table('users')
                ->where('role_id', 5)
                ->where('is_active', 1)
                ->orderBy('id', 'asc')
                ->first();

            if (!$pimpinan) {
                throw new RuntimeException(
                    'User Pimpinan aktif belum ditemukan.'
                );
            }

            return $pimpinan;
        }

        /*
         * Role lain tidak menjadi tujuan routing workflow
         * normal berdasarkan baseline.
         */
        return null;
    }

    /**
     * ============================================================
     * CREATE + ACTIVATE ASSIGNMENT
     * ============================================================
     *
     * Lifecycle assignment tetap:
     *
     * PENDING -> ACTIVE
     *
     * AssignmentService tetap menjadi pemilik lifecycle.
     */
    protected function createAndActivateAssignment(
        int $submissionId,
        int $submissionStepId,
        int $assignedTo,
        int $assignedBy,
        ?string $catatan = null
    ) {

        /*
         * Buat assignment terlebih dahulu.
         *
         * AssignmentService akan membuat:
         * status = PENDING
         */
        $assignment =
            $this->assignmentService
                ->assign(
                    $submissionId,
                    $submissionStepId,
                    $assignedTo,
                    $assignedBy,
                    $catatan
                );

        if (!$assignment) {
            throw new RuntimeException(
                'Assignment baru gagal dibuat.'
            );
        }

        /*
         * Langsung aktifkan assignment.
         *
         * Ini penting agar assignment masuk Workbox.
         */
        return $this->assignmentService
            ->activate(
                (int) $assignment->id,
                (int) $assignedTo
            );
    }

    /**
     * ============================================================
     * ROUTE NEXT EXECUTION STEP
     * ============================================================
     *
     * Digunakan untuk:
     * - completeAssignment()
     * - decideGate(APPROVE)
     *
     * Current role diambil dari user yang benar-benar
     * menyelesaikan assignment sebelumnya.
     */
    protected function routeNextExecutionStep(
        int $submissionId,
        int $nextSubmissionStepId,
        int $previousSubmissionStepId,
        int $assignedBy,
        ?string $catatan = null
    ) {

        /*
         * Ambil assignment terakhir untuk execution step
         * sebelumnya.
         *
         * Prioritas:
         * - ACTIVE
         * - COMPLETED
         * - RETURNED
         *
         * Untuk normal transition, assignment yang relevan
         * adalah assignment yang baru saja diselesaikan.
         */
        $previousAssignment =
            DB::table('submission_assignment')
                ->where(
                    'submission_step_id',
                    $previousSubmissionStepId
                )
                ->whereNull('deleted_at')
                ->orderByDesc('id')
                ->lockForUpdate()
                ->first();

        if (!$previousAssignment) {
            throw new RuntimeException(
                'Assignment sebelumnya tidak ditemukan untuk menentukan role tujuan.'
            );
        }

        /*
         * Role aplikasi berasal dari user assignment aktual.
         */
        $currentRoleId =
            $this->getApplicationRoleIdByUser(
                (int) $previousAssignment->assigned_to
            );

        /*
         * Tentukan role berikutnya.
         */
        $nextRoleId =
            $this->getNextApplicationRoleId(
                $currentRoleId
            );

        /*
         * Role 5 merupakan role terakhir dalam urutan
         * aplikasi yang telah ditetapkan.
         *
         * Tidak membuat assignment ke role 6/Admin.
         *
         * Jika SOP memang memiliki step lanjutan yang bersifat
         * non-user/system, step tersebut tetap dibuat oleh
         * workflow tetapi tidak dipaksakan menjadi assignment.
         */
        if (!$nextRoleId) {
            return null;
        }

        /*
         * Cari user aktual tujuan.
         */
        $targetUser =
            $this->resolveAssignmentTarget(
                $submissionId,
                $nextRoleId
            );

        if (!$targetUser) {
            throw new RuntimeException(
                'User tujuan workflow tidak ditemukan untuk role: ' .
                $nextRoleId
            );
        }

        /*
         * Assignment + activation.
         */
        return $this->createAndActivateAssignment(
            $submissionId,
            $nextSubmissionStepId,
            (int) $targetUser->id,
            $assignedBy,
            $catatan
        );
    }

    /**
     * ============================================================
     * ROUTE RETURN EXECUTION STEP
     * ============================================================
     *
     * Return berjalan mundur berdasarkan role aplikasi.
     *
     * Contoh:
     *
     * Pimpinan (5)
     *      ↓ RETURN
     * Verifikator (4)
     *
     * Verifikator (4)
     *      ↓ RETURN
     * Reviewer (3)
     *
     * Reviewer (3)
     *      ↓ RETURN
     * Operator (2)
     */
    protected function routeReturnExecutionStep(
        int $submissionId,
        int $targetSubmissionStepId,
        int $currentSubmissionStepId,
        int $assignedBy,
        ?string $catatan = null
    ) {

        /*
         * Ambil assignment gate yang baru saja melakukan RETURN.
         */
        $currentAssignment =
            DB::table('submission_assignment')
                ->where(
                    'submission_step_id',
                    $currentSubmissionStepId
                )
                ->whereNull('deleted_at')
                ->orderByDesc('id')
                ->lockForUpdate()
                ->first();

        if (!$currentAssignment) {
            throw new RuntimeException(
                'Assignment gate tidak ditemukan untuk menentukan target return.'
            );
        }

        /*
         * Role aplikasi gate berasal dari user aktual.
         */
        $currentRoleId =
            $this->getApplicationRoleIdByUser(
                (int) $currentAssignment->assigned_to
            );

        /*
         * Tentukan role sebelumnya.
         */
        $previousRoleId =
            $this->getPreviousApplicationRoleId(
                $currentRoleId
            );

        /*
         * Jika tidak ada previous role, berarti workflow
         * tidak mempunyai target application role yang valid.
         */
        if (!$previousRoleId) {
            throw new RuntimeException(
                'Role tujuan RETURN tidak dapat ditentukan dari role aplikasi saat ini.'
            );
        }

        /*
         * Cari user aktual tujuan.
         */
        $targetUser =
            $this->resolveAssignmentTarget(
                $submissionId,
                $previousRoleId
            );

        if (!$targetUser) {
            throw new RuntimeException(
                'User tujuan RETURN tidak ditemukan untuk role: ' .
                $previousRoleId
            );
        }

        /*
         * Assignment target RETURN:
         *
         * PENDING -> ACTIVE
         */
        return $this->createAndActivateAssignment(
            $submissionId,
            $targetSubmissionStepId,
            (int) $targetUser->id,
            $assignedBy,
            $catatan
        );
    }

    /**
     * ============================================================
     * LOAD ASSIGNMENT
     * ============================================================
     */
    protected function getAssignment(
        int $assignmentId
    ) {
        $assignment = DB::table('submission_assignment')
            ->where('id', $assignmentId)
            ->whereNull('deleted_at')
            ->lockForUpdate()
            ->first();

        if (!$assignment) {
            throw new RuntimeException(
                'Assignment tidak ditemukan.'
            );
        }

        return $assignment;
    }

    /**
     * ============================================================
     * WORKFLOW CONTEXT
     * ============================================================
     */
    protected function getWorkflowContext(
        int $submissionStepId
    ): array {

        $submissionStep =
            DB::table('submission_step')
                ->where('id', $submissionStepId)
                ->lockForUpdate()
                ->first();

        if (!$submissionStep) {
            throw new RuntimeException(
                'Submission step tidak ditemukan.'
            );
        }

        /*
         * Submission adalah owner current_step.
         */
        $submission =
            DB::table('submission')
                ->where(
                    'id',
                    $submissionStep->submission_id
                )
                ->lockForUpdate()
                ->first();

        if (!$submission) {
            throw new RuntimeException(
                'Submission tidak ditemukan.'
            );
        }

        /*
         * ==========================================================
         * RECONCILIATION
         * ==========================================================
         *
         * submission.current_step tetap pointer runtime utama.
         *
         * submission_step menjadi sumber rekonsiliasi apabila
         * current_step berbeda dari execution step terakhir.
         */
        $latestStep =
            DB::table('submission_step')
                ->join(
                    'master_sop_step',
                    'master_sop_step.id',
                    '=',
                    'submission_step.master_sop_step_id'
                )
                ->where(
                    'submission_step.submission_id',
                    $submission->id
                )
                ->where(
                    'master_sop_step.master_sop_id',
                    $submission->master_sop_id
                )
                ->where('master_sop_step.status', 1)
                ->whereNull('master_sop_step.deleted_at')
                ->orderBy(
                    'submission_step.sequence_no',
                    'desc'
                )
                ->orderBy(
                    'submission_step.id',
                    'desc'
                )
                ->select(
                    'submission_step.*'
                )
                ->lockForUpdate()
                ->first();

        if (!$latestStep) {
            throw new RuntimeException(
                'Belum terdapat execution step yang valid untuk submission.'
            );
        }

        if (
            $submission->current_step === null ||
            (int) $submission->current_step !==
            (int) $latestStep->master_sop_step_id
        ) {
            DB::table('submission')
                ->where('id', $submission->id)
                ->update([
                    'current_step' =>
                        $latestStep->master_sop_step_id,
                    'updated_at' => now(),
                ]);

            $submission->current_step =
                $latestStep->master_sop_step_id;
        }

        /*
         * Karena current_step adalah pointer runtime,
         * assignment harus melekat pada execution step
         * yang memang menjadi pointer saat ini.
         */
        if (
            (int) $submissionStep->master_sop_step_id !==
            (int) $submission->current_step
        ) {
            throw new RuntimeException(
                'Execution step assignment bukan current workflow step.'
            );
        }

        $masterStep =
            DB::table('master_sop_step')
                ->where(
                    'id',
                    $submissionStep->master_sop_step_id
                )
                ->where(
                    'master_sop_id',
                    $submission->master_sop_id
                )
                ->where('status', 1)
                ->whereNull('deleted_at')
                ->lockForUpdate()
                ->first();

        if (!$masterStep) {
            throw new RuntimeException(
                'Master SOP step tidak ditemukan atau tidak aktif.'
            );
        }

        return [
            'submission' => $submission,
            'submission_step' => $submissionStep,
            'master_step' => $masterStep,
        ];
    }

    /**
     * ============================================================
     * NEXT MASTER STEP
     * ============================================================
     */
    protected function getNextMasterStep(
        int $masterSopId,
        int $currentUrutan
    ) {
        return DB::table('master_sop_step')
            ->where(
                'master_sop_id',
                $masterSopId
            )
            ->where('status', 1)
            ->whereNull('deleted_at')
            ->where(
                'urutan',
                '>',
                $currentUrutan
            )
            ->orderBy('urutan', 'asc')
            ->orderBy('id', 'asc')
            ->first();
    }

    /**
     * ============================================================
     * PREVIOUS MASTER STEP
     * ============================================================
     */
    protected function getPreviousMasterStep(
        int $masterSopId,
        int $currentUrutan
    ) {
        return DB::table('master_sop_step')
            ->where(
                'master_sop_id',
                $masterSopId
            )
            ->where('status', 1)
            ->whereNull('deleted_at')
            ->where(
                'urutan',
                '<',
                $currentUrutan
            )
            ->orderBy('urutan', 'desc')
            ->orderBy('id', 'desc')
            ->first();
    }

    /**
     * ============================================================
     * FIRST MASTER STEP
     * ============================================================
     */
    protected function getFirstMasterStep(
        int $masterSopId
    ) {
        return DB::table('master_sop_step')
            ->where(
                'master_sop_id',
                $masterSopId
            )
            ->where('status', 1)
            ->whereNull('deleted_at')
            ->orderBy('urutan', 'asc')
            ->orderBy('id', 'asc')
            ->first();
    }

    /**
     * ============================================================
     * CREATE SUBMISSION STEP
     * ============================================================
     *
     * sequence_no = execution sequence.
     *
     * Contoh:
     *
     * 1 -> master step 1
     * 2 -> master step 2
     * 3 -> master step 3
     * 4 -> master step 4
     * 5 -> master step 5
     * 6 -> RETURN ke master step 4
     *
     * Maka master step tetap 4,
     * tetapi sequence_no menjadi 6.
     */
    protected function createSubmissionStep(
        int $submissionId,
        object $masterStep
    ): int {

        $lastSequence =
            DB::table('submission_step')
                ->where(
                    'submission_id',
                    $submissionId
                )
                ->lockForUpdate()
                ->max('sequence_no');

        $nextSequence =
            ((int) ($lastSequence ?? 0)) + 1;

        return DB::table('submission_step')
            ->insertGetId([
                'submission_id' => $submissionId,

                'master_sop_step_id' =>
                    $masterStep->id,

                'sequence_no' =>
                    $nextSequence,

                'actor_user_id' => null,

                /*
                 * actor_role tetap merupakan actor SOP.
                 *
                 * Tidak diisi dengan users.role_id.
                 */
                'actor_role' => null,

                'actor_unit_id' => null,

                'action' => null,

                'status' => 'PENDING',

                'catatan' => null,

                'started_at' => null,

                'completed_at' => null,

                'created_at' => now(),

                'updated_at' => now(),
            ]);
    }

    /**
     * ============================================================
     * UPDATE WORKFLOW STATUS
     * ============================================================
     *
     * Status diambil berdasarkan kode dari
     * master_workflow_status.
     */
    protected function updateWorkflowStatus(
        int $submissionId,
        string $workflowStatusCode
    ): void {

        $workflowStatus = DB::table('master_workflow_status')
            ->where(
                'kode',
                $workflowStatusCode
            )
            ->where(
                'status',
                1
            )
            ->whereNull(
                'deleted_at'
            )
            ->first();

        if (!$workflowStatus) {
            throw new RuntimeException(
                'Workflow status tidak ditemukan atau tidak aktif: ' .
                $workflowStatusCode
            );
        }

        DB::table('submission_workflow')
            ->where(
                'submission_id',
                $submissionId
            )
            ->whereNull(
                'deleted_at'
            )
            ->update([
                'workflow_status_id' =>
                    $workflowStatus->id,

                'updated_at' => now(),
            ]);

        /*
         * ============================================================
         * NOTIFICATION
         * ============================================================
         *
         * Dijalankan SETELAH update status berhasil.
         *
         * Karena method ini dipanggil dari DB::transaction()
         * WorkflowEngine, notification akan ikut rollback
         * apabila workflow transaction gagal.
         */
        $this->workflowNotificationService
            ->notifyStatusChanged(
                $submissionId,
                $workflowStatusCode
            );
    }

    /**
     * ============================================================
     * COMPLETE WORKFLOW
     * ============================================================
     *
     * current_step tetap menunjuk ke step SELESAI.
     */
    protected function completeWorkflow(
        int $submissionId
    ): void {

        /*
         * Pastikan status workflow menjadi SELESAI.
         */
        $this->updateWorkflowStatus(
            $submissionId,
            'SELESAI'
        );

        DB::table('submission_workflow')
            ->where(
                'submission_id',
                $submissionId
            )
            ->whereNull(
                'deleted_at'
            )
            ->update([
                'completed_at' => now(),
                'updated_at' => now(),
            ]);

        DB::table('submission')
            ->where(
                'id',
                $submissionId
            )
            ->update([
                'completed_at' => now(),
                'updated_at' => now(),
            ]);
    }
}