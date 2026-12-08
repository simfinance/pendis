<?php

namespace App\Services;

use App\Services\Sla\SlaEngine;
use Illuminate\Support\Facades\DB;

class WorkboxService
{
    protected SlaEngine $slaEngine;

    public function __construct(
        SlaEngine $slaEngine
    ) {
        $this->slaEngine = $slaEngine;
    }

    /**
     * ============================================================
     * GET WORKBOX FOR USER
     * ============================================================
     *
     * Read-only query layer.
     *
     * Workbox TIDAK:
     * - membuat assignment
     * - mengubah workflow
     * - mengubah current_step
     * - mengubah SLA
     * - mengubah assignment history
     */
    public function getForUser(int $userId)
    {
        /*
         * ========================================================
         * 1. AMBIL ASSIGNMENT ACTIVE MILIK USER
         * ========================================================
         *
         * Assignment adalah sumber utama pekerjaan user.
         *
         * Assignment tidak langsung dianggap valid.
         * Execution instance wajib diverifikasi pada tahap berikutnya.
         */
        $assignments = DB::table('submission_assignment as sa')
            ->join(
                'submission_step as ss',
                'ss.id',
                '=',
                'sa.submission_step_id'
            )
            ->join(
                'submission as s',
                's.id',
                '=',
                'ss.submission_id'
            )
            ->join(
                'master_sop_step as mss',
                'mss.id',
                '=',
                'ss.master_sop_step_id'
            )
            ->where('sa.assigned_to', $userId)
            ->where('sa.status', 'ACTIVE')
            ->whereNull('sa.deleted_at')
            ->whereNull('s.deleted_at')
            ->whereNull('mss.deleted_at')
            ->where('mss.status', 1)
            ->select([
                'sa.id as assignment_id',
                'sa.submission_step_id',
                'sa.assigned_to',
                'sa.assigned_at',
                'sa.status as assignment_status',
                'sa.started_at as assignment_started_at',

                'ss.submission_id',
                'ss.master_sop_step_id',
                'ss.sequence_no',
                'ss.status as submission_step_status',
                'ss.started_at as step_started_at',

                's.nomor_tracking',
                's.master_layanan_id',
                's.master_sop_id',
                's.master_unit_kerja_id',
                's.created_by',
                's.status as submission_status',
                's.current_step',
                's.deskripsi as submission_deskripsi',
                's.submitted_at',

                'mss.urutan',
                'mss.role',
                'mss.kegiatan',
                'mss.kelengkapan',
                'mss.waktu_menit',
                'mss.output',
                'mss.tipe_step',
                'mss.keterangan',
                'mss.deskripsi as step_deskripsi',
            ])
            ->orderByDesc('sa.assigned_at')
            ->get();

        /*
         * ========================================================
         * 2. FILTER CURRENT EXECUTION INSTANCE
         * ========================================================
         *
         * Tidak cukup hanya membandingkan:
         *
         * submission.current_step
         * ==
         * submission_step.master_sop_step_id
         *
         * Karena satu master step dapat memiliki lebih dari satu
         * execution instance.
         *
         * Current execution ditentukan berdasarkan:
         *
         * sequence_no DESC
         * id DESC
         */
        $currentAssignments = $assignments->filter(
            function ($item) {

                $latestStep = DB::table('submission_step')
                    ->where(
                        'submission_id',
                        $item->submission_id
                    )
                    ->orderByDesc('sequence_no')
                    ->orderByDesc('id')
                    ->first();

                /*
                 * Tidak ada execution instance.
                 */
                if (!$latestStep) {
                    return false;
                }

                /*
                 * Assignment wajib menunjuk execution instance
                 * terakhir.
                 */
                if (
                    (int) $latestStep->id !==
                    (int) $item->submission_step_id
                ) {
                    return false;
                }

                /*
                 * Master step execution wajib sinkron dengan
                 * submission.current_step.
                 */
                if (
                    (int) $item->current_step !==
                    (int) $item->master_sop_step_id
                ) {
                    return false;
                }

                return true;
            }
        );

        /*
         * ========================================================
         * 3. BENTUK WORKBOX CONTRACT
         * ========================================================
         *
         * Struktur output:
         *
         * submission
         * execution
         * assignment
         * master_step
         * sla
         * actions
         *
         * Semua data bersifat read-only.
         */
        return $currentAssignments
            ->map(function ($item) {

                /*
                 * ====================================================
                 * SLA
                 * ====================================================
                 *
                 * SLA dibaca berdasarkan execution instance.
                 *
                 * Workbox tidak menghitung SLA sendiri.
                 * Workbox hanya meminta status kepada SLA Engine.
                 */
                $sla = DB::table('submission_sla')
                    ->where(
                        'submission_step_id',
                        $item->submission_step_id
                    )
                    ->first();

                $slaStatus = null;

                if ($sla) {
                    $slaStatus =
                        $this->slaEngine->getStatus(
                            (int) $item->submission_step_id
                        );
                }

                return [

                    /*
                     * ====================================================
                     * SUBMISSION
                     * ====================================================
                     */
                    'submission' => [
                        'id' =>
                            (int) $item->submission_id,

                        'nomor_tracking' =>
                            $item->nomor_tracking,

                        'master_layanan_id' =>
                            (int) $item->master_layanan_id,

                        'master_sop_id' =>
                            (int) $item->master_sop_id,

                        'master_unit_kerja_id' =>
                            (int) $item->master_unit_kerja_id,

                        'created_by' =>
                            (int) $item->created_by,

                        'status' =>
                            $item->submission_status,

                        'current_step' =>
                            (int) $item->current_step,

                        'deskripsi' =>
                            $item->submission_deskripsi,

                        'submitted_at' =>
                            $item->submitted_at,
                    ],

                    /*
                     * ====================================================
                     * EXECUTION
                     * ====================================================
                     */
                    'execution' => [
                        'submission_step_id' =>
                            (int) $item->submission_step_id,

                        'sequence_no' =>
                            (int) $item->sequence_no,

                        'status' =>
                            $item->submission_step_status,

                        'started_at' =>
                            $item->step_started_at,
                    ],

                    /*
                     * ====================================================
                     * ASSIGNMENT
                     * ====================================================
                     */
                    'assignment' => [
                        'id' =>
                            (int) $item->assignment_id,

                        'assigned_to' =>
                            (int) $item->assigned_to,

                        'status' =>
                            $item->assignment_status,

                        'assigned_at' =>
                            $item->assigned_at,

                        'started_at' =>
                            $item->assignment_started_at,
                    ],

                    /*
                     * ====================================================
                     * MASTER SOP STEP
                     * ====================================================
                     */
                    'step' => [
                        'id' =>
                            (int) $item->master_sop_step_id,

                        'urutan' =>
                            (int) $item->urutan,

                        'role' =>
                            $item->role,

                        'kegiatan' =>
                            $item->kegiatan,

                        'kelengkapan' =>
                            $item->kelengkapan,

                        'waktu_menit' =>
                            (int) $item->waktu_menit,

                        'output' =>
                            $item->output,

                        'tipe_step' =>
                            $item->tipe_step,

                        'keterangan' =>
                            $item->keterangan,

                        'deskripsi' =>
                            $item->step_deskripsi,
                    ],

                    /*
                     * ====================================================
                     * SLA
                     * ====================================================
                     *
                     * null berarti execution instance tersebut
                     * belum memiliki record SLA.
                     *
                     * Tidak dibuat-buat menjadi PENDING.
                     */
                    'sla' => [
                        'id' =>
                            $sla
                                ? (int) $sla->id
                                : null,

                        'status' =>
                            $slaStatus,

                        'started_at' =>
                            $sla
                                ? $sla->started_at
                                : null,

                        'due_at' =>
                            $sla
                                ? $sla->due_at
                                : null,

                        'completed_at' =>
                            $sla
                                ? $sla->completed_at
                                : null,

                        'duration_value' =>
                            $sla
                                ? (int) $sla->duration_value
                                : null,

                        'duration_unit' =>
                            $sla
                                ? $sla->duration_unit
                                : null,
                    ],

                    /*
                     * ====================================================
                     * ACTIONS
                     * ====================================================
                     *
                     * Item sudah lolos:
                     *
                     * - assigned_to == user
                     * - assignment ACTIVE
                     * - assignment menunjuk current execution
                     * - current_step sinkron dengan master SOP step
                     *
                     * Receiver:
                     * - dapat membuka pekerjaan
                     * - dapat menyelesaikan assignment
                     * - dapat mengembalikan assignment
                     *
                     * Receiver TIDAK:
                     * - activate assignment
                     * - cancel assignment
                     * - reassign assignment
                     *
                     * Tidak ada role/unit authorization tambahan
                     * yang dibuat di sini.
                     */
                    'actions' => [
                        'open' =>
                            true,

                        'complete' =>
                            true,

                        'return' =>
                            true,

                        'activate' =>
                            false,

                        'cancel' =>
                            false,

                        'reassign' =>
                            false,
                    ],
                ];
            })
            ->values();
    }
}