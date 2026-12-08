<?php

namespace App\Http\Controllers;

use App\Submission;
use App\History;
use Illuminate\Http\Request;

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
         * Join status menggunakan kolom status yang ada di tabel submissions.
         * Unit kerja dihubungkan melalui unit_pemohon, karena kolom tersebut
         * tersedia di submissions dan nama kolom master adalah nama_unit_kerja.
         *
         * Join unit kerja dibuat LEFT JOIN agar hasil tetap tampil jika
         * unit_pemohon bukan ID master_unit_kerja.
         */
        $submissions = Submission::query()
            ->select(
                'submissions.*',
                'master_status.nama_status as nama_status',
                'master_status.deskripsi as deskripsi',
                'master_unit_kerja.nama_unit_kerja as nama_unit_kerja'
            )
            ->leftJoin(
                'master_status',
                'submissions.status',
                '=',
                'master_status.id'
            )
            ->leftJoin(
                'master_unit_kerja',
                'submissions.unit_pemohon',
                '=',
                'master_unit_kerja.id'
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