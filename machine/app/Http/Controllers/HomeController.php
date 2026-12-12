<?php

/* ================================================================
 | FILE 1
 | app/Http/Controllers/HomeController.php
 * ================================================================ */

namespace App\Http\Controllers;

use App\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        $title = 'Dashboard';

        /*
        |--------------------------------------------------------------------------
        | Master Divisi
        |--------------------------------------------------------------------------
        */
        $divisi = DB::table('master_divisi')
            ->where('is_deleted', 0)
            ->orderBy('nama_divisi', 'asc')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Filter Divisi
        |--------------------------------------------------------------------------
        |
        | submissions.divisi_pemohon_id bertipe VARCHAR.
        |
        | Karena data lama dapat tersimpan sebagai nama unit maupun ID,
        | filter dibuat dapat mencocokkan keduanya.
        |
        */
        $selectedDivisiId = $request->input('divisi_id');
        $selectedDivisiName = null;

        if (
            $selectedDivisiId !== null &&
            $selectedDivisiId !== '' &&
            $selectedDivisiId !== 'all'
        ) {
            $selectedDivisi = DB::table('master_divisi')
                ->where('id', $selectedDivisiId)
                ->where('is_deleted', 0)
                ->first();

            if ($selectedDivisi) {
                $selectedDivisiName = $selectedDivisi->nama_divisi;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Base Query
        |--------------------------------------------------------------------------
        */
        $baseQuery = Submission::query();

        /*
        |--------------------------------------------------------------------------
        | Terapkan Filter Divisi
        |--------------------------------------------------------------------------
        */
        if (
            $selectedDivisiName !== null &&
            $selectedDivisiId !== null
        ) {
            $baseQuery->where(function ($query) use (
                $selectedDivisiId,
                $selectedDivisiName
            ) {
                /*
                 * Cocokkan dengan nama divisi.
                 * TRIM + LOWER agar tidak sensitif terhadap spasi/huruf.
                 */
                $query->whereRaw(
                    'LOWER(TRIM(submissions.divisi_pemohon_id)) = LOWER(TRIM(?))',
                    [$selectedDivisiName]
                );

                /*
                 * Antisipasi jika divisi_pemohon_id menyimpan ID divisi.
                 */
                $query->orWhere(
                    'submissions.divisi_pemohon_id',
                    (string) $selectedDivisiId
                );
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Dashboard Summary
        |--------------------------------------------------------------------------
        */
        $total_proses = (clone $baseQuery)
            ->whereIn('status', [1, 2, 3])
            ->count();

        $total_selesai = (clone $baseQuery)
            ->where('status', '>', 3)
            ->count();

        $total_pengajuan = (clone $baseQuery)
            ->where('status', '>', 0)
            ->count();

        /*
        |--------------------------------------------------------------------------
        | Workflow
        |--------------------------------------------------------------------------
        |
        | Legal Drafting sengaja dihapus.
        |--------------------------------------------------------------------------
        */
        $workflow_draft = (clone $baseQuery)
            ->where('status', 0)
            ->count();

        $workflow_pengajuan_baru = (clone $baseQuery)
            ->where('status', 1)
            ->count();

        $workflow_verifikasi_okh = (clone $baseQuery)
            ->where('status', 2)
            ->count();

        $workflow_review = (clone $baseQuery)
            ->where('status', 3)
            ->count();

        $workflow_persetujuan = (clone $baseQuery)
            ->where('status', 4)
            ->count();

        $workflow_selesai = (clone $baseQuery)
            ->where('status', 4)
            ->count();

        /*
        |--------------------------------------------------------------------------
        | Pengajuan Terbaru
        |--------------------------------------------------------------------------
        */
        $pengajuan_terbaru = (clone $baseQuery)
            ->select(
                'submissions.*',
                'submissions.id as id',
                'master_status.color as color',
                'master_status.nama_status as nama_status',
                'master_jenis_dokumen.nama_dokumen as nama_dokumen'
            )
            ->leftJoin(
                'master_status',
                'submissions.status',
                '=',
                'master_status.id'
            )
            ->leftJoin(
                'master_jenis_dokumen',
                'submissions.jenis_dokumen',
                '=',
                'master_jenis_dokumen.id'
            )
            ->where('submissions.status', '>', 0)
            ->orderBy('submissions.created_at', 'desc')
            ->limit(10)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | AJAX
        |--------------------------------------------------------------------------
        |
        | Tidak redirect.
        | Tidak mengubah address bar.
        | Response berupa JSON.
        |--------------------------------------------------------------------------
        */
        if ($request->ajax()) {

            return response()->json([
                'success' => true,

                'filter' => [
                    'divisi_id'   => $selectedDivisiId,
                    'divisi_name' => $selectedDivisiName,
                ],

                'summary' => [
                    'total_pengajuan' => $total_pengajuan,
                    'total_proses'    => $total_proses,
                    'total_selesai'   => $total_selesai,
                ],

                'workflow' => [
                    'draft'          => $workflow_draft,
                    'pengajuan_baru' => $workflow_pengajuan_baru,
                    'verifikasi_okh' => $workflow_verifikasi_okh,
                    'review'         => $workflow_review,
                    'persetujuan'    => $workflow_persetujuan,
                    'selesai'        => $workflow_selesai,
                ],

                'pengajuan_terbaru' => $pengajuan_terbaru,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Normal Page Load
        |--------------------------------------------------------------------------
        */
        return view(
            'welcome',
            compact(
                'title',
                'total_pengajuan',
                'total_proses',
                'total_selesai',
                'workflow_draft',
                'workflow_pengajuan_baru',
                'workflow_verifikasi_okh',
                'workflow_review',
                'workflow_persetujuan',
                'workflow_selesai',
                'pengajuan_terbaru',
                'divisi',
                'selectedDivisiId',
                'selectedDivisiName'
            )
        );
    }
}