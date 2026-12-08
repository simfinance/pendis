<?php

namespace App\Services;

use App\Notification;
use Illuminate\Support\Facades\DB;

class WorkflowNotificationService
{
    /**
     * ============================================================
     * NOTIFIKASI STATUS WORKFLOW
     * ============================================================
     *
     * Penerima:
     * - submission.created_by
     *
     * Tidak mengirim berdasarkan role.
     *
     * Service tidak membuat transaction / commit sendiri.
     * Transaction mengikuti caller.
     */
    public function notifyStatusChanged(
        int $submissionId,
        string $workflowStatusCode
    ): ?Notification {

        $submission = DB::table('submission')
            ->where('id', $submissionId)
            ->whereNull('deleted_at')
            ->first();

        if (!$submission) {
            return null;
        }

        if (empty($submission->created_by)) {
            return null;
        }

        /*
         * Ambil nama/status berdasarkan master workflow status.
         */
        $workflowStatus = DB::table('master_workflow_status')
            ->where('kode', $workflowStatusCode)
            ->whereNull('deleted_at')
            ->first();

        $statusLabel = $workflowStatus
            ? ($workflowStatus->nama ?? $workflowStatusCode)
            : $workflowStatusCode;

        return Notification::create([
            'user_id'       => (int) $submission->created_by,
            'submission_id' => $submissionId,
            'type'          => 'status_changed',
            'title'         => 'Status Pengajuan Berubah',
            'message'       => 'Status pengajuan berubah menjadi ' . $statusLabel . '.',
            'is_read'       => false,
            'read_at'       => null,
        ]);
    }

    /**
     * ============================================================
     * NOTIFIKASI ASSIGNMENT
     * ============================================================
     *
     * Penerima:
     * - actual assigned user
     *
     * BUKAN berdasarkan role.
     *
     * Jika assigned user adalah creator submission,
     * notification assignment tidak dibuat di sini karena
     * creator sudah menerima notification status untuk event
     * status yang sama.
     */
    public function notifyAssignment(
        int $submissionId,
        int $assignedTo,
        ?string $catatan = null
    ): ?Notification {

        $submission = DB::table('submission')
            ->where('id', $submissionId)
            ->whereNull('deleted_at')
            ->first();

        if (!$submission) {
            return null;
        }

        /*
         * Hindari duplicate notification apabila creator
         * dan assignee adalah user yang sama.
         */
        if (
            !empty($submission->created_by) &&
            (int) $submission->created_by === (int) $assignedTo
        ) {
            return null;
        }

        $message = 'Anda mendapatkan tugas untuk memproses pengajuan.';

        if ($catatan !== null && trim($catatan) !== '') {
            $message .= ' Catatan: ' . trim($catatan);
        }

        return Notification::create([
            'user_id'       => $assignedTo,
            'submission_id' => $submissionId,
            'type'          => 'assignment',
            'title'         => 'Pengajuan Menunggu Tindakan',
            'message'       => $message,
            'is_read'       => false,
            'read_at'       => null,
        ]);
    }

    /**
     * ============================================================
     * NOTIFIKASI REASSIGNMENT
     * ============================================================
     *
     * Digunakan ketika assignment lama dibatalkan dan
     * assignment baru diberikan kepada user lain.
     */
    public function notifyReassignment(
        int $submissionId,
        int $assignedTo,
        ?string $catatan = null
    ): ?Notification {
        return $this->notifyAssignment(
            $submissionId,
            $assignedTo,
            $catatan
        );
    }
}