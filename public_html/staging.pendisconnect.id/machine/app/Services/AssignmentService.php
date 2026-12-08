<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use RuntimeException;

class AssignmentService
{
    /**
     * Membuat assignment baru untuk submission step aktif.
     *
     * Assignment selalu mengacu ke submission_step,
     * bukan langsung ke master_sop_step.
     */
    public function assign(
        int $submissionId,
        int $submissionStepId,
        int $assignedTo,
        int $assignedBy,
        ?string $catatan = null
    ) {
        return DB::transaction(function () use (
            $submissionId,
            $submissionStepId,
            $assignedTo,
            $assignedBy,
            $catatan
        ) {
            /*
             * 1. Lock submission
             */
            $submission = DB::table('submission')
                ->where('id', $submissionId)
                ->whereNull('deleted_at')
                ->lockForUpdate()
                ->first();

            if (!$submission) {
                throw new RuntimeException(
                    'Submission tidak ditemukan.'
                );
            }

            /*
             * 2. Reconciliation current_step
             *
             * submission.current_step tetap menjadi
             * pointer runtime utama.
             *
             * submission_step hanya digunakan sebagai
             * sumber reconciliation apabila terjadi divergence.
             */
            $this->reconcileCurrentStep($submissionId);

            /*
             * Ambil ulang submission setelah reconciliation.
             */
            $submission = DB::table('submission')
                ->where('id', $submissionId)
                ->whereNull('deleted_at')
                ->lockForUpdate()
                ->first();

            /*
             * 3. Lock submission_step
             */
            $submissionStep = DB::table('submission_step')
                ->where('id', $submissionStepId)
                ->where('submission_id', $submissionId)
                ->lockForUpdate()
                ->first();

            if (!$submissionStep) {
                throw new RuntimeException(
                    'Submission step tidak ditemukan.'
                );
            }

            /*
             * 4. Pastikan step yang akan di-assignment
             *    adalah current runtime step.
             */
            if ((int) $submission->current_step !== (int) $submissionStep->master_sop_step_id) {
                throw new RuntimeException(
                    'Assignment hanya dapat dilakukan pada workflow step yang sedang aktif.'
                );
            }

            /*
             * 5. Validasi user tujuan.
             */
            $assignedUser = DB::table('users')
                ->where('id', $assignedTo)
                ->first();

            if (!$assignedUser) {
                throw new RuntimeException(
                    'User tujuan assignment tidak ditemukan.'
                );
            }

            if ((int) $assignedUser->is_active !== 1) {
                throw new RuntimeException(
                    'User tujuan assignment tidak aktif.'
                );
            }

            /*
             * 6. Validasi user pemberi assignment.
             */
            $assigner = DB::table('users')
                ->where('id', $assignedBy)
                ->first();

            if (!$assigner) {
                throw new RuntimeException(
                    'User pemberi assignment tidak ditemukan.'
                );
            }

            if ((int) $assigner->is_active !== 1) {
                throw new RuntimeException(
                    'User pemberi assignment tidak aktif.'
                );
            }

            /*
             * 7. Validasi assignment aktif.
             *
             * Satu submission_step hanya boleh memiliki
             * satu assignment ACTIVE pada satu waktu.
             */
            $activeAssignment = DB::table('submission_assignment')
                ->where('submission_step_id', $submissionStepId)
                ->where('status', 'ACTIVE')
                ->whereNull('deleted_at')
                ->lockForUpdate()
                ->first();

            if ($activeAssignment) {
                throw new RuntimeException(
                    'Submission step sudah memiliki assignment aktif.'
                );
            }

            /*
             * 8. Pastikan tidak ada assignment PENDING
             *    yang masih aktif secara proses.
             *
             * Ini mencegah penumpukan assignment PENDING
             * pada step yang sama.
             */
            $pendingAssignment = DB::table('submission_assignment')
                ->where('submission_step_id', $submissionStepId)
                ->where('status', 'PENDING')
                ->whereNull('deleted_at')
                ->lockForUpdate()
                ->first();

            if ($pendingAssignment) {
                throw new RuntimeException(
                    'Submission step sudah memiliki assignment yang menunggu aktivasi.'
                );
            }

            /*
             * 9. Validasi bahwa step belum selesai/rejected/skipped.
             */
            if (in_array($submissionStep->status, [
                'COMPLETED',
                'REJECTED',
                'SKIPPED',
            ], true)) {
                throw new RuntimeException(
                    'Assignment tidak dapat dibuat untuk submission step yang sudah tidak aktif.'
                );
            }

            /*
             * 10. Buat assignment baru.
             */
            $assignmentId = DB::table('submission_assignment')
                ->insertGetId([
                    'submission_step_id' => $submissionStepId,
                    'assigned_by'        => $assignedBy,
                    'assigned_to'        => $assignedTo,
                    'assigned_at'        => now(),
                    'status'             => 'PENDING',
                    'catatan'            => $catatan,
                    'created_at'         => now(),
                    'updated_at'         => now(),
                ]);

            /*
            * ============================================================
            * NOTIFICATION ASSIGNMENT
            * ============================================================
            *
            * Penerima adalah user aktual pada assigned_to.
            */
            app(\App\Services\WorkflowNotificationService::class)
                ->notifyAssignment(
                    $submissionId,
                    $assignedTo,
                    $catatan
                );

            /*
             * AssignmentService tidak mengubah
             * submission.current_step dan tidak melakukan
             * perpindahan workflow.
             */

            return DB::table('submission_assignment')
                ->where('id', $assignmentId)
                ->first();
        });
    }

    /**
     * Mengaktifkan assignment.
     */
    public function activate(
        int $assignmentId,
        int $userId
    ) {
        return DB::transaction(function () use (
            $assignmentId,
            $userId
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

            if ((int) $assignment->assigned_to !== $userId) {
                throw new RuntimeException(
                    'User tidak berhak mengaktifkan assignment ini.'
                );
            }

            if ($assignment->status !== 'PENDING') {
                throw new RuntimeException(
                    'Hanya assignment PENDING yang dapat diaktifkan.'
                );
            }

            /*
            * Ambil submission_step dan submission.
            */
            $submissionStep = DB::table('submission_step')
                ->where('id', $assignment->submission_step_id)
                ->lockForUpdate()
                ->first();

            if (!$submissionStep) {
                throw new RuntimeException(
                    'Submission step tidak ditemukan.'
                );
            }

            $submission = DB::table('submission')
                ->where('id', $submissionStep->submission_id)
                ->whereNull('deleted_at')
                ->lockForUpdate()
                ->first();

            if (!$submission) {
                throw new RuntimeException(
                    'Submission tidak ditemukan.'
                );
            }

            /*
            * Reconciliation.
            */
            $this->reconcileCurrentStep($submission->id);

            $submission = DB::table('submission')
                ->where('id', $submission->id)
                ->lockForUpdate()
                ->first();

            /*
            * Assignment harus tetap berada pada current step.
            */
            if (
                (int) $submission->current_step !==
                (int) $submissionStep->master_sop_step_id
            ) {
                throw new RuntimeException(
                    'Assignment bukan bagian dari workflow step aktif.'
                );
            }

            /*
            * Pastikan tidak ada assignment ACTIVE lain.
            */
            $activeAssignment = DB::table('submission_assignment')
                ->where(
                    'submission_step_id',
                    $assignment->submission_step_id
                )
                ->where('status', 'ACTIVE')
                ->whereNull('deleted_at')
                ->where('id', '<>', $assignmentId)
                ->lockForUpdate()
                ->first();

            if ($activeAssignment) {
                throw new RuntimeException(
                    'Submission step sudah memiliki assignment aktif.'
                );
            }

            /*
            * ============================================================
            * AKTIVASI
            * ============================================================
            *
            * Satu timestamp digunakan bersama untuk:
            * - submission_assignment.started_at
            * - submission_step.started_at
            * - SLA.started_at
            *
            * Agar seluruh boundary waktu identik.
            */
            $startedAt = now();

            DB::table('submission_assignment')
                ->where('id', $assignmentId)
                ->update([
                    'status'     => 'ACTIVE',
                    'started_at' => $startedAt,
                    'updated_at' => now(),
                ]);

            DB::table('submission_step')
                ->where('id', $submissionStep->id)
                ->update([
                    'started_at' => $startedAt,
                    'updated_at' => now(),
                ]);

            /*
            * ============================================================
            * START SLA
            * ============================================================
            *
            * SLA menggunakan master_sop_step.waktu_menit
            * melalui SlaEngine.
            *
            * Tidak membuat transaction baru.
            * Mengikuti transaction activate().
            */
            app(\App\Services\Sla\SlaEngine::class)
                ->start(
                    (int) $submissionStep->id,
                    $startedAt
                );

            return DB::table('submission_assignment')
                ->where('id', $assignmentId)
                ->first();
        });
    }

    /**
     * Menyelesaikan assignment.
     *
     * Tidak melakukan perpindahan workflow.
     * Perpindahan workflow tetap menjadi tanggung jawab WorkflowEngine.
     */
    public function complete(
        int $assignmentId,
        int $userId,
        ?string $catatan = null
    ) {
        return DB::transaction(function () use (
            $assignmentId,
            $userId,
            $catatan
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

            if ((int) $assignment->assigned_to !== $userId) {
                throw new RuntimeException(
                    'User tidak berhak menyelesaikan assignment ini.'
                );
            }

            if ($assignment->status !== 'ACTIVE') {
                throw new RuntimeException(
                    'Hanya assignment ACTIVE yang dapat diselesaikan.'
                );
            }

            DB::table('submission_assignment')
                ->where('id', $assignmentId)
                ->update([
                    'status'       => 'COMPLETED',
                    'completed_at' => now(),
                    'catatan'      => $catatan ?? $assignment->catatan,
                    'updated_at'   => now(),
                ]);

            return DB::table('submission_assignment')
                ->where('id', $assignmentId)
                ->first();
        });
    }

    /**
     * Mengembalikan assignment.
     */
    public function returnAssignment(
        int $assignmentId,
        int $userId,
        ?string $catatan = null
    ) {
        return DB::transaction(function () use (
            $assignmentId,
            $userId,
            $catatan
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

            if ((int) $assignment->assigned_to !== $userId) {
                throw new RuntimeException(
                    'User tidak berhak mengembalikan assignment ini.'
                );
            }

            if ($assignment->status !== 'ACTIVE') {
                throw new RuntimeException(
                    'Hanya assignment ACTIVE yang dapat dikembalikan.'
                );
            }

            DB::table('submission_assignment')
                ->where('id', $assignmentId)
                ->update([
                    'status'      => 'RETURNED',
                    'returned_at' => now(),
                    'catatan'     => $catatan,
                    'updated_at'  => now(),
                ]);

            return DB::table('submission_assignment')
                ->where('id', $assignmentId)
                ->first();
        });
    }

    /**
     * Membatalkan assignment.
     */
    public function cancel(
        int $assignmentId,
        int $userId,
        ?string $catatan = null
    ) {
        return DB::transaction(function () use (
            $assignmentId,
            $userId,
            $catatan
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

            if ((int) $assignment->assigned_by !== $userId) {
                throw new RuntimeException(
                    'Hanya pemberi assignment yang dapat membatalkan assignment ini.'
                );
            }

            if (!in_array($assignment->status, [
                'PENDING',
                'ACTIVE',
            ], true)) {
                throw new RuntimeException(
                    'Assignment tidak dapat dibatalkan pada status saat ini.'
                );
            }

            DB::table('submission_assignment')
                ->where('id', $assignmentId)
                ->update([
                    'status'        => 'CANCELLED',
                    'cancelled_at'  => now(),
                    'catatan'       => $catatan ?? $assignment->catatan,
                    'updated_at'    => now(),
                ]);

            return DB::table('submission_assignment')
                ->where('id', $assignmentId)
                ->first();
        });
    }

    /**
     * Reassignment:
     *
     * assignment lama -> CANCELLED
     * assignment baru -> PENDING
     */
    public function reassign(
        int $assignmentId,
        int $newAssignedTo,
        int $assignedBy,
        ?string $catatan = null
    ) {
        return DB::transaction(function () use (
            $assignmentId,
            $newAssignedTo,
            $assignedBy,
            $catatan
        ) {
            $oldAssignment = DB::table('submission_assignment')
                ->where('id', $assignmentId)
                ->whereNull('deleted_at')
                ->lockForUpdate()
                ->first();

            if (!$oldAssignment) {
                throw new RuntimeException(
                    'Assignment lama tidak ditemukan.'
                );
            }

            if (!in_array($oldAssignment->status, [
                'PENDING',
                'ACTIVE',
            ], true)) {
                throw new RuntimeException(
                    'Assignment lama tidak dapat direassign.'
                );
            }

            /*
             * Validasi user baru.
             */
            $newUser = DB::table('users')
                ->where('id', $newAssignedTo)
                ->first();

            if (!$newUser) {
                throw new RuntimeException(
                    'User tujuan reassignment tidak ditemukan.'
                );
            }

            if ((int) $newUser->is_active !== 1) {
                throw new RuntimeException(
                    'User tujuan reassignment tidak aktif.'
                );
            }

            /*
             * Validasi pemberi reassignment.
             */
            $assigner = DB::table('users')
                ->where('id', $assignedBy)
                ->first();

            if (!$assigner) {
                throw new RuntimeException(
                    'User pemberi reassignment tidak ditemukan.'
                );
            }

            if ((int) $assigner->is_active !== 1) {
                throw new RuntimeException(
                    'User pemberi reassignment tidak aktif.'
                );
            }

            /*
             * Lock submission_step.
             */
            $submissionStep = DB::table('submission_step')
                ->where('id', $oldAssignment->submission_step_id)
                ->lockForUpdate()
                ->first();

            if (!$submissionStep) {
                throw new RuntimeException(
                    'Submission step tidak ditemukan.'
                );
            }

            /*
             * Lock submission.
             */
            $submission = DB::table('submission')
                ->where('id', $submissionStep->submission_id)
                ->whereNull('deleted_at')
                ->lockForUpdate()
                ->first();

            if (!$submission) {
                throw new RuntimeException(
                    'Submission tidak ditemukan.'
                );
            }

            /*
             * Reconciliation.
             */
            $this->reconcileCurrentStep($submission->id);

            $submission = DB::table('submission')
                ->where('id', $submission->id)
                ->lockForUpdate()
                ->first();

            if ((int) $submission->current_step !== (int) $submissionStep->master_sop_step_id) {
                throw new RuntimeException(
                    'Assignment bukan bagian dari workflow step aktif.'
                );
            }

            /*
             * Assignment lama ditutup dengan CANCELLED.
             */
            DB::table('submission_assignment')
                ->where('id', $oldAssignment->id)
                ->update([
                    'status'       => 'CANCELLED',
                    'cancelled_at' => now(),
                    'catatan'      => $catatan ?? $oldAssignment->catatan,
                    'updated_at'   => now(),
                ]);

            /*
             * Assignment baru dibuat sebagai PENDING.
             */
            $newAssignmentId = DB::table('submission_assignment')
                ->insertGetId([
                    'submission_step_id' => $oldAssignment->submission_step_id,
                    'assigned_by'        => $assignedBy,
                    'assigned_to'        => $newAssignedTo,
                    'assigned_at'        => now(),
                    'status'             => 'PENDING',
                    'catatan'            => $catatan,
                    'created_at'         => now(),
                    'updated_at'         => now(),
                ]);

            /*
            * ============================================================
            * NOTIFICATION REASSIGNMENT
            * ============================================================
            */
            app(\App\Services\WorkflowNotificationService::class)
                ->notifyReassignment(
                    (int) $submission->id,
                    (int) $newAssignedTo,
                    $catatan
                );

            return DB::table('submission_assignment')
                ->where('id', $newAssignmentId)
                ->first();
        });
    }

    /**
     * Mengambil assignment ACTIVE untuk submission step.
     */
    public function getActiveAssignment(
        int $submissionStepId
    ) {
        return DB::table('submission_assignment')
            ->where('submission_step_id', $submissionStepId)
            ->where('status', 'ACTIVE')
            ->whereNull('deleted_at')
            ->orderByDesc('id')
            ->first();
    }

    /**
     * Reconciliation:
     *
     * submission.current_step adalah pointer runtime utama.
     *
     * Jika berbeda dengan step terakhir yang valid pada
     * submission_step, current_step diperbarui mengikuti
     * master_sop_step_id dari submission_step terakhir.
     */
    protected function reconcileCurrentStep(int $submissionId): void
    {
        $lastStep = DB::table('submission_step')
            ->where('submission_id', $submissionId)
            ->orderByDesc('sequence_no')
            ->orderByDesc('id')
            ->first();

        if (!$lastStep) {
            return;
        }

        $submission = DB::table('submission')
            ->where('id', $submissionId)
            ->whereNull('deleted_at')
            ->lockForUpdate()
            ->first();

        if (!$submission) {
            throw new RuntimeException(
                'Submission tidak ditemukan saat reconciliation.'
            );
        }

        if (
            $submission->current_step === null ||
            (int) $submission->current_step !== (int) $lastStep->master_sop_step_id
        ) {
            DB::table('submission')
                ->where('id', $submissionId)
                ->update([
                    'current_step' => $lastStep->master_sop_step_id,
                    'updated_at'   => now(),
                ]);
        }
    }
}