<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\MasterDokumenPendukung;
use App\MasterSop;
use Carbon\Carbon;

class DokumenPendukungController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    /**
     * View Master Dokumen Pendukung
     */
    public function viewMaster()
    {
        $title = 'Master Dokumen Pendukung';

        // Mengambil data SOP aktif untuk keperluan dropdown di form
        $master_sop = MasterSop::whereNull('deleted_at')
                        ->orderBy('nama_sop', 'asc')
                        ->get();

        return view('master.dokumen_pendukung', compact('title', 'master_sop'));
    }

    /**
     * Data Master Dokumen Pendukung
     */
    public function data()
    {
        $i    = 0;
        // Join ke tabel master_sop agar mempermudah tampilan di DataTable
        $data = MasterDokumenPendukung::select(
                    'master_dokumen_pendukung.*', 
                    'master_sop.nama_sop', 
                    'master_sop.nomor_sop'
                )
                ->leftJoin('master_sop', 'master_sop.id', '=', 'master_dokumen_pendukung.master_sop_id')
                ->whereNull('master_dokumen_pendukung.deleted_at')
                ->orderBy('master_sop.nama_sop', 'asc')
                ->orderBy('master_dokumen_pendukung.urutan', 'asc')
                ->get();

        foreach ($data as $value)
        {
            // Status Keaktifan
            $status = '';
            if ($value->status == 1)
            {
                $status = '<span class="status-active">Aktif</span>';
            }
            else
            {
                $status = '<span class="status-inactive">Tidak Aktif</span>';
            }

            // Status Wajib / Opsional
            $wajib = '';
            if ($value->wajib == 1)
            {
                $wajib = '<span class="badge badge-danger">Wajib</span>';
            }
            else
            {
                $wajib = '<span class="badge badge-secondary">Opsional</span>';
            }

            $jsonValue = htmlspecialchars(json_encode($value), ENT_QUOTES, 'UTF-8');

            $btn = '<div class="d-flex justify-content-center" style="gap: 6px;">
                <button type="button" 
                        class="btn btn-action btn-action-edit" 
                        onclick="editDokumenPendukung('.$jsonValue.')" 
                        title="Edit">
                    <i class="fas fa-edit"></i>
                </button>
                <button type="button" 
                        class="btn btn-action btn-action-delete" 
                        onclick="removeDokumenPendukung(\''.$value->id.'\')" 
                        title="Hapus">
                    <i class="fas fa-trash-alt"></i>
                </button>
            </div>';

            $data[$i]->status_style = $status;
            $data[$i]->wajib_style  = $wajib;
            $data[$i]->btn          = $btn;

            $i++;
        }

        return $data;
    }

    /**
     * Simpan / Ubah Data Master Dokumen Pendukung
     */
    public function submit(Request $request)
    {
        /*
         * Validasi dasar
         */
        if (!$request->master_sop_id || !$request->nama_dokumen)
        {
            return response()->json([
                'status'  => 'error',
                'title'   => 'Proses Gagal',
                'message' => 'SOP Terkait dan Nama Dokumen wajib diisi.'
            ]);
        }

        /*
         * Ubah Data
         */
        if ($request->id)
        {
            $data = MasterDokumenPendukung::where('id', $request->id)
                        ->whereNull('deleted_at')
                        ->first();

            if (!$data)
            {
                return response()->json([
                    'status'  => 'error',
                    'title'   => 'Proses Gagal',
                    'message' => 'Data Dokumen Pendukung tidak ditemukan.'
                ]);
            }

            $data->master_sop_id = $request->master_sop_id;
            $data->kode          = $request->kode;
            $data->nama_dokumen  = $request->nama_dokumen;
            $data->keterangan    = $request->keterangan;
            $data->wajib         = $request->wajib !== null ? $request->wajib : 1;
            $data->urutan        = $request->urutan;
            $data->format_file   = $request->format_file;
            $data->maks_size_mb  = $request->maks_size_mb;
            $data->deskripsi     = $request->deskripsi;
            $data->status        = $request->status !== null ? $request->status : 1;

            $data->save();

            return response()->json([
                'status'  => 'success',
                'title'   => 'Proses Sukses',
                'message' => 'Data Dokumen Pendukung Berhasil Diubah.'
            ]);
        }

        /*
         * Tambah Data
         */
        $data = new MasterDokumenPendukung();

        $data->master_sop_id = $request->master_sop_id;
        $data->kode          = $request->kode;
        $data->nama_dokumen  = $request->nama_dokumen;
        $data->keterangan    = $request->keterangan;
        $data->wajib         = $request->wajib !== null ? $request->wajib : 1;
        $data->urutan        = $request->urutan;
        $data->format_file   = $request->format_file;
        $data->maks_size_mb  = $request->maks_size_mb;
        $data->deskripsi     = $request->deskripsi;
        $data->status        = $request->status !== null ? $request->status : 1;

        $data->save();

        return response()->json([
            'status'  => 'success',
            'title'   => 'Proses Sukses',
            'message' => 'Data Dokumen Pendukung Berhasil Ditambahkan.'
        ]);
    }

    /**
     * Hapus Data Master Dokumen Pendukung
     */
    public function destroy(Request $request)
    {
        $data = MasterDokumenPendukung::where('id', $request->id)
                    ->whereNull('deleted_at')
                    ->first();

        if (!$data)
        {
            return response()->json([
                'status'  => 'error',
                'title'   => 'Proses Gagal',
                'message' => 'Data Dokumen Pendukung tidak ditemukan.'
            ]);
        }

        $data->deleted_at = Carbon::now();
        $data->save();

        return response()->json([
            'status'  => 'success',
            'title'   => 'Proses Sukses',
            'message' => 'Data Dokumen Pendukung Berhasil Dihapus.'
        ]);
    }
}