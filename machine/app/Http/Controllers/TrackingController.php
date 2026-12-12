<?php

namespace App\Http\Controllers;

use App\Submission;
use App\History;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TrackingController extends Controller
{
    /**
     * Pencarian pengajuan berdasarkan nomor tracking atau judul.
     * Maksimal 10 hasil ditampilkan.
     */
    public function search(Request $request)
    {
        $request->validate([
            'query' => 'required|string|max:255',
        ], [
            'query.required' => 'Masukkan nomor tracking atau judul pengajuan.',
            'query.string'   => 'Kata kunci pencarian tidak valid.',
            'query.max'      => 'Kata kunci pencarian maksimal 255 karakter.',
        ]);

        $searchTerm = trim($request->input('query'));

        /*
         * Cari submission berdasarkan code atau judul.
         * Status aktif diambil dari workflow_config_steps.
         * Divisi pemohon dihubungkan melalui divisi_pemohon_id.
         * Status pengajuan mengikuti tahap aktif dari konfigurasi workflow.
         */
        $submissions = Submission::query()
            ->select(
                'submissions.*',
                DB::raw("COALESCE(workflow_config_steps.nama_tahapan, CASE WHEN submissions.submission_state = 'completed' THEN 'Selesai' WHEN submissions.submission_state = 'rejected' THEN 'Ditolak' ELSE 'Dalam Proses' END) AS nama_status"),
                DB::raw("COALESCE(workflow_config_steps.nama_tahapan, CASE WHEN submissions.submission_state = 'completed' THEN 'Selesai' WHEN submissions.submission_state = 'rejected' THEN 'Ditolak' ELSE 'Dalam Proses' END) AS deskripsi"),
                DB::raw("master_divisi.nama_divisi AS nama_divisi_pemohon")
            )
            ->leftJoin(
                'workflow_config_steps',
                'submissions.current_workflow_step_id',
                '=',
                'workflow_config_steps.id'
            )
            ->leftJoin(
                'master_divisi',
                'submissions.divisi_pemohon_id',
                '=',
                'master_divisi.id'
            )
            ->where(function ($query) use ($searchTerm) {
                $query->where('submissions.code', 'like', '%' . $searchTerm . '%')
                    ->orWhere('submissions.judul', 'like', '%' . $searchTerm . '%');
            })
            ->orderByDesc('submissions.created_at')
            ->limit(10)
            ->get();

        /*
         * Ambil seluruh riwayat dari maksimal 10 hasil dalam satu query,
         * lalu kelompokkan berdasarkan id_submission.
         */
        $histories = collect();

        if ($submissions->isNotEmpty()) {
            $histories = History::query()
                ->whereIn('id_submission', $submissions->pluck('id'))
                ->orderBy('created_at', 'asc')
                ->get()
                ->groupBy('id_submission');
        }

        return view('tracking.result', [
            'submissions'   => $submissions,
            'histories'     => $histories,
            'query'         => $searchTerm,
            'trackingError' => $submissions->isEmpty()
                ? 'Data pengajuan tidak ditemukan. Silakan periksa kembali nomor tracking atau judul pengajuan yang Anda masukkan.'
                : null,
        ]);
    }
}