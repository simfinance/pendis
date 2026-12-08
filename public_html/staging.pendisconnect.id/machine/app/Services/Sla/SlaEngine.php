<?php

namespace App\Services\Sla;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class SlaEngine
{
    protected SlaDurationCalculator $durationCalculator;

    public function __construct(
        SlaDurationCalculator $durationCalculator
    ) {
        $this->durationCalculator = $durationCalculator;
    }

    /**
     * ============================================================
     * START SLA
     * ============================================================
     *
     * Dipanggil ketika execution step mulai berjalan.
     *
     * Boundary transaction mengikuti caller.
     * SlaEngine TIDAK membuat DB::transaction() sendiri.
     */
    public function start(
        int $submissionStepId,
        ?Carbon $startedAt = null
    ) {
        /*
         * Lock execution step.
         *
         * Ini juga membantu menjaga idempotency ketika
         * start dipanggil lebih dari satu kali.
         */
        $submissionStep = DB::table('submission_step')
            ->where('id', $submissionStepId)
            ->lockForUpdate()
            ->first();

        if (!$submissionStep) {
            throw new RuntimeException(
                'Submission step tidak ditemukan.'
            );
        }

        /*
         * Jika SLA sudah ada, jangan membuat record kedua.
         */
        $existing = DB::table('submission_sla')
            ->where(
                'submission_step_id',
                $submissionStepId
            )
            ->lockForUpdate()
            ->first();

        if ($existing) {
            return $existing;
        }

        /*
         * Load submission.
         */
        $submission = DB::table('submission')
            ->where('id', $submissionStep->submission_id)
            ->lockForUpdate()
            ->first();

        if (!$submission) {
            throw new RuntimeException(
                'Submission tidak ditemukan.'
            );
        }

        /*
         * Load master SLA definition.
         */
        $masterStep = DB::table('master_sop_step')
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

        /*
         * SLA source:
         *
         * master_sop_step.waktu_menit
         */
        $durationValue = (int) $masterStep->waktu_menit;

        if ($durationValue < 1) {
            throw new RuntimeException(
                'Master SOP step memiliki durasi SLA tidak valid.'
            );
        }

        /*
         * Semua SLA saat ini disimpan sebagai MINUTE.
         */
        $durationUnit = 'MINUTE';

        /*
         * Jika tidak diberikan oleh caller,
         * gunakan waktu sekarang.
         */
        $startedAt = $startedAt
            ? $startedAt->copy()
            : Carbon::now();

        /*
         * Hitung deadline.
         */
        $dueAt = $this->durationCalculator
            ->calculateDueAt(
                $startedAt,
                $durationValue,
                $durationUnit
            );

        /*
         * Simpan SLA runtime.
         */
        $slaId = DB::table('submission_sla')
            ->insertGetId([
                'submission_id' => $submission->id,

                'submission_step_id' =>
                    $submissionStep->id,

                /*
                 * Snapshot definition.
                 */
                'duration_value' =>
                    $durationValue,

                'duration_unit' =>
                    $durationUnit,

                'started_at' =>
                    $startedAt,

                'due_at' =>
                    $dueAt,

                'completed_at' =>
                    null,

                'sla_status' =>
                    'RUNNING',

                'created_at' =>
                    now(),

                'updated_at' =>
                    now(),
            ]);

        return DB::table('submission_sla')
            ->where('id', $slaId)
            ->first();
    }

    /**
     * ============================================================
     * EVALUATE SLA
     * ============================================================
     *
     * Tidak mengubah workflow.
     *
     * Tidak mengubah database.
     *
     * Hanya menentukan status SLA berdasarkan waktu.
     */
    public function evaluate(
        int $submissionStepId,
        ?Carbon $now = null
    ): string {
        $sla = DB::table('submission_sla')
            ->where(
                'submission_step_id',
                $submissionStepId
            )
            ->first();

        if (!$sla) {
            throw new RuntimeException(
                'SLA runtime untuk submission step tidak ditemukan.'
            );
        }

        /*
         * Jika sudah selesai, status final tidak dihitung ulang.
         */
        if ($sla->completed_at !== null) {
            return $sla->sla_status;
        }

        if ($sla->started_at === null) {
            return 'PENDING';
        }

        if ($sla->due_at === null) {
            throw new RuntimeException(
                'SLA runtime memiliki due_at kosong.'
            );
        }

        $now = $now
            ? $now->copy()
            : Carbon::now();

        $dueAt = Carbon::parse(
            $sla->due_at
        );

        /*
         * Boundary:
         *
         * now <= due_at
         *     RUNNING
         *
         * now > due_at
         *     OVERDUE
         */
        if ($now->gt($dueAt)) {
            return 'OVERDUE';
        }

        return 'RUNNING';
    }

    /**
     * ============================================================
     * COMPLETE SLA
     * ============================================================
     *
     * Dipanggil ketika execution step selesai.
     */
    public function complete(
        int $submissionStepId,
        ?Carbon $completedAt = null
    ) {
        /*
         * Lock SLA runtime.
         */
        $sla = DB::table('submission_sla')
            ->where(
                'submission_step_id',
                $submissionStepId
            )
            ->lockForUpdate()
            ->first();

        if (!$sla) {
            throw new RuntimeException(
                'SLA runtime untuk submission step tidak ditemukan.'
            );
        }

        /*
         * Idempotent:
         *
         * Jika sudah completed, jangan menghitung ulang
         * dan jangan mengubah history.
         */
        if ($sla->completed_at !== null) {
            return $sla;
        }

        if ($sla->started_at === null) {
            throw new RuntimeException(
                'SLA belum dimulai.'
            );
        }

        if ($sla->due_at === null) {
            throw new RuntimeException(
                'SLA tidak memiliki due_at.'
            );
        }

        $completedAt = $completedAt
            ? $completedAt->copy()
            : Carbon::now();

        $dueAt = Carbon::parse(
            $sla->due_at
        );

        /*
         * Boundary SLA:
         *
         * completed_at <= due_at
         *     COMPLETED_ON_TIME
         *
         * completed_at > due_at
         *     COMPLETED_OVERDUE
         */
        $slaStatus = $completedAt->lte($dueAt)
            ? 'COMPLETED_ON_TIME'
            : 'COMPLETED_OVERDUE';

        DB::table('submission_sla')
            ->where('id', $sla->id)
            ->update([
                'completed_at' =>
                    $completedAt,

                'sla_status' =>
                    $slaStatus,

                'updated_at' =>
                    now(),
            ]);

        return DB::table('submission_sla')
            ->where('id', $sla->id)
            ->first();
    }

    /**
     * ============================================================
     * GET STATUS
     * ============================================================
     *
     * Alias semantik untuk membaca status SLA.
     *
     * Tidak melakukan mutasi workflow.
     */
    public function getStatus(
        int $submissionStepId,
        ?Carbon $now = null
    ): string {
        return $this->evaluate(
            $submissionStepId,
            $now
        );
    }
}