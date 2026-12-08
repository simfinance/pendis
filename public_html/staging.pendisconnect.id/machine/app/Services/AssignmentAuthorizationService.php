<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use RuntimeException;

class AssignmentAuthorizationService
{
    protected ActorRoleResolver $actorRoleResolver;

    public function __construct(
        ActorRoleResolver $actorRoleResolver
    ) {
        $this->actorRoleResolver = $actorRoleResolver;
    }

    /**
     * Validasi dasar user.
     */
    public function authorizeUser(
        int $userId
    ): object {
        $user = $this->actorRoleResolver
            ->getUserIdentity($userId);

        if (!$user) {
            throw new RuntimeException(
                'User tidak ditemukan.'
            );
        }

        if ((int) $user->is_active !== 1) {
            throw new RuntimeException(
                'User tidak aktif.'
            );
        }

        if (!$user->role_id) {
            throw new RuntimeException(
                'User belum memiliki role aplikasi.'
            );
        }

        if (!$user->unit_id) {
            throw new RuntimeException(
                'User belum memiliki unit kerja.'
            );

        }

        if (empty($user->role_name)) {
            throw new RuntimeException(
                'Role aplikasi user tidak ditemukan.'
            );
        }

        return $user;
    }

    /**
     * Validasi bahwa submission step adalah
     * current runtime step.
     */
    public function authorizeCurrentStep(
        int $submissionStepId,
        int $userId
    ): object {
        $this->authorizeUser($userId);

        $step = DB::table('submission_step')
            ->join(
                'submission',
                'submission.id',
                '=',
                'submission_step.submission_id'
            )
            ->where('submission_step.id', $submissionStepId)
            ->whereNull('submission.deleted_at')
            ->select([
                'submission_step.*',
                'submission.current_step',
            ])
            ->first();

        if (!$step) {
            throw new RuntimeException(
                'Submission step tidak ditemukan.'
            );
        }

        if (
            $step->current_step === null ||
            (int) $step->current_step !==
            (int) $step->master_sop_step_id
        ) {
            throw new RuntimeException(
                'Submission step bukan workflow step yang sedang aktif.'
            );
        }

        return $step;
    }

    /**
     * Authorization untuk membuat assignment.
     *
     * Catatan:
     * Mapping actor SOP -> role aplikasi belum
     * di-hardcode di sini.
     */
    public function authorizeAssign(
        int $submissionStepId,
        int $assignedBy
    ): object {
        $user = $this->authorizeUser($assignedBy);

        $step = $this->authorizeCurrentStep(
            $submissionStepId,
            $assignedBy
        );

        /*
         * Ambil actor SOP.
         */
        $sopActor = $this->actorRoleResolver
            ->getSopActorBySubmissionStep(
                $submissionStepId
            );

        /*
         * Authorization actor -> application role
         * harus menggunakan resolver konfigurasi.
         *
         * Jangan hard-code di sini.
         */
        $this->validateAssignmentAuthority(
            $sopActor,
            $user
        );

        /*
         * Step tidak boleh sudah selesai.
         */
        if (in_array($step->status, [
            'COMPLETED',
            'REJECTED',
            'SKIPPED',
        ], true)) {
            throw new RuntimeException(
                'Assignment tidak dapat dibuat pada step yang sudah selesai.'
            );
        }

        return $step;
    }

    /**
     * Authorization untuk aktivasi assignment.
     *
     * Hanya assigned_to yang boleh mengaktifkan
     * assignment miliknya.
     */
    public function authorizeActivate(
        int $assignmentId,
        int $userId
    ): object {
        $user = $this->authorizeUser($userId);

        $assignment = $this->getAssignment(
            $assignmentId
        );

        if (
            (int) $assignment->assigned_to !==
            $userId
        ) {
            throw new RuntimeException(
                'User bukan penerima assignment.'
            );
        }

        if ($assignment->status !== 'PENDING') {
            throw new RuntimeException(
                'Assignment bukan berstatus PENDING.'
            );
        }

        $this->authorizeCurrentStep(
            $assignment->submission_step_id,
            $userId
        );

        return $assignment;
    }

    /**
     * Authorization untuk menyelesaikan assignment.
     *
     * Hanya assigned_to yang dapat menyelesaikan.
     */
    public function authorizeComplete(
        int $assignmentId,
        int $userId
    ): object {
        $user = $this->authorizeUser($userId);

        $assignment = $this->getAssignment(
            $assignmentId
        );

        if (
            (int) $assignment->assigned_to !==
            $userId
        ) {
            throw new RuntimeException(
                'User bukan penerima assignment.'
            );
        }

        if ($assignment->status !== 'ACTIVE') {
            throw new RuntimeException(
                'Hanya assignment ACTIVE yang dapat diselesaikan.'
            );
        }

        $this->authorizeCurrentStep(
            $assignment->submission_step_id,
            $userId
        );

        return $assignment;
    }

    /**
     * Authorization untuk return.
     *
     * Return dilakukan oleh user penerima assignment.
     */
    public function authorizeReturn(
        int $assignmentId,
        int $userId
    ): object {
        $user = $this->authorizeUser($userId);

        $assignment = $this->getAssignment(
            $assignmentId
        );

        if (
            (int) $assignment->assigned_to !==
            $userId
        ) {
            throw new RuntimeException(
                'User bukan penerima assignment.'
            );
        }

        if ($assignment->status !== 'ACTIVE') {
            throw new RuntimeException(
                'Hanya assignment ACTIVE yang dapat dikembalikan.'
            );
        }

        $this->authorizeCurrentStep(
            $assignment->submission_step_id,
            $userId
        );

        return $assignment;
    }

    /**
     * Authorization untuk cancel.
     *
     * Pemberi assignment yang melakukan cancel.
     */
    public function authorizeCancel(
        int $assignmentId,
        int $userId
    ): object {
        $user = $this->authorizeUser($userId);

        $assignment = $this->getAssignment(
            $assignmentId
        );

        if (
            (int) $assignment->assigned_by !==
            $userId
        ) {
            throw new RuntimeException(
                'Hanya pemberi assignment yang dapat membatalkan assignment.'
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

        $this->authorizeCurrentStep(
            $assignment->submission_step_id,
            $userId
        );

        return $assignment;
    }

    /**
     * Authorization untuk reassignment.
     *
     * Reassignment dilakukan oleh pihak yang sebelumnya
     * memberikan assignment.
     */
    public function authorizeReassign(
        int $assignmentId,
        int $assignedBy
    ): object {
        $user = $this->authorizeUser($assignedBy);

        $assignment = $this->getAssignment(
            $assignmentId
        );

        if (
            (int) $assignment->assigned_by !==
            $assignedBy
        ) {
            throw new RuntimeException(
                'Hanya pemberi assignment yang dapat melakukan reassignment.'
            );
        }

        if (!in_array($assignment->status, [
            'PENDING',
            'ACTIVE',
        ], true)) {
            throw new RuntimeException(
                'Assignment tidak dapat direassign pada status saat ini.'
            );
        }

        $this->authorizeCurrentStep(
            $assignment->submission_step_id,
            $assignedBy
        );

        return $assignment;
    }

    /**
     * Validasi authority pemberi assignment.
     *
     * Mapping konkret actor SOP -> application role
     * tidak dibuat dengan asumsi.
     */
    protected function validateAssignmentAuthority(
        string $sopActor,
        object $user
    ): void {
        /*
         * Saat ini resolver mapping actor -> role aplikasi
         * belum mempunyai sumber konfigurasi eksplisit.
         *
         * Karena itu jangan mengizinkan assignment berdasarkan
         * asumsi nama role.
         */
        try {
            $requiredRole = $this->actorRoleResolver
                ->resolveApplicationRole($sopActor);
        } catch (\Throwable $e) {
            throw new RuntimeException(
                'Authority assignment untuk actor SOP "' .
                $sopActor .
                '" belum dikonfigurasi.'
            );
        }

        if (
            mb_strtolower(trim($user->role_name))
            !== mb_strtolower(trim($requiredRole))
        ) {
            throw new RuntimeException(
                'Role aplikasi user tidak memiliki authority '
                . 'untuk assignment pada actor SOP "' .
                $sopActor .
                '".'
            );
        }
    }

    /**
     * Ambil assignment.
     */
    protected function getAssignment(
        int $assignmentId
    ): object {
        $assignment = DB::table('submission_assignment')
            ->where('id', $assignmentId)
            ->whereNull('deleted_at')
            ->first();

        if (!$assignment) {
            throw new RuntimeException(
                'Assignment tidak ditemukan.'
            );
        }

        return $assignment;
    }
}