<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\MasterJenisDokumen;
use Carbon\Carbon;

class DokumenController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    /**
     * View Master Jenis Dokumen
     */
    public function viewMaster()
    {
        $title = 'Master Jenis Dokumen';

        return view('master.jenis_dokumen', compact('title'));
    }

    /**
     * Data Master Jenis Dokumen
     */
    public function data()
    {
        $i    = 0;
        $data = MasterJenisDokumen::whereNull('deleted_at')
                    ->orderBy('nama_dokumen', 'asc')
                    ->get();

        foreach ($data as $value)
        {
            $status = '';

            if ($value->status == 1)
            {
                $status = '<span class="badge badge-success">
                    Aktif
                </span>';
            }
            else
            {
                $status = '<span class="badge badge-secondary">
                    Tidak Aktif
                </span>';
            }

            $button = '<div class="btn-group-vertical">
                <div class="btn-group">
                    <button type="button"
                        class="btn btn-success dropdown-toggle"
                        data-toggle="dropdown"
                        aria-expanded="false">
                    </button>

                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item"
                               href="javascript:void(0)"
                               onclick="changeDokumen(\''.$value->id.'\')">
                                Ubah Data
                            </a>
                        </li>

                        <li class="dropdown-divider"></li>

                        <li>
                            <a class="dropdown-item"
                               href="javascript:void(0)"
                               onclick="removeDokumen(\''.$value->id.'\')">
                                Hapus Data
                            </a>
                        </li>
                    </ul>
                </div>
            </div>';

            $data[$i]->status_style = $status;
            $data[$i]->button       = $button;

            $i++;
        }

        return $data;
    }

    /**
     * Simpan / Ubah Data Master Jenis Dokumen
     */
    public function submit(Request $request)
    {
        /*
         * Validasi dasar
         */
        if (!$request->nama_dokumen)
        {
            return response()->json([
                'status'  => 'error',
                'title'   => 'Proses Gagal',
                'message' => 'Nama Dokumen wajib diisi.'
            ]);
        }

        /*
         * Ubah Data
         */
        if ($request->id)
        {
            $data = MasterJenisDokumen::where('id', $request->id)
                        ->whereNull('deleted_at')
                        ->first();

            if (!$data)
            {
                return response()->json([
                    'status'  => 'error',
                    'title'   => 'Proses Gagal',
                    'message' => 'Data Dokumen tidak ditemukan.'
                ]);
            }

            $data->nama_dokumen = $request->nama_dokumen;
            $data->deskripsi    = $request->deskripsi;
            $data->status       = $request->status !== null
                                    ? $request->status
                                    : 1;

            $data->save();

            return response()->json([
                'status'  => 'success',
                'title'   => 'Proses Sukses',
                'message' => 'Dokumen Berhasil Diubah.'
            ]);
        }

        /*
         * Tambah Data
         */
        $data = new MasterJenisDokumen();

        $data->nama_dokumen = $request->nama_dokumen;
        $data->deskripsi    = $request->deskripsi;
        $data->status       = $request->status !== null
                                ? $request->status
                                : 1;

        $data->save();

        return response()->json([
            'status'  => 'success',
            'title'   => 'Proses Sukses',
            'message' => 'Dokumen Berhasil Ditambahkan.'
        ]);
    }

    /**
     * Detail Data Master Jenis Dokumen
     */
    public function detail(Request $request)
    {
        $data = MasterJenisDokumen::where('id', $request->id)
                    ->whereNull('deleted_at')
                    ->first();

        if (!$data)
        {
            return response()->json([
                'status'  => 'error',
                'title'   => 'Proses Gagal',
                'message' => 'Data Dokumen tidak ditemukan.'
            ]);
        }

        return response()->json($data);
    }

    /**
     * Hapus Data Master Jenis Dokumen
     *
     * Menggunakan soft delete manual via deleted_at.
     */
    public function destroy(Request $request)
    {
        $data = MasterJenisDokumen::where('id', $request->id)
                    ->whereNull('deleted_at')
                    ->first();

        if (!$data)
        {
            return response()->json([
                'status'  => 'error',
                'title'   => 'Proses Gagal',
                'message' => 'Data Dokumen tidak ditemukan.'
            ]);
        }

        $data->deleted_at = Carbon::now();
        $data->save();

        return response()->json([
            'status'  => 'success',
            'title'   => 'Proses Sukses',
            'message' => 'Dokumen Berhasil Dihapus.'
        ]);
    }
}