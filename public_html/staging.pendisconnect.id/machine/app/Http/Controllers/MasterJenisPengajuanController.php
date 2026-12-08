<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\MasterJenisPengajuan;

class MasterJenisPengajuanController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    /**
     * View Master Jenis Pengajuan
     */
    public function viewMaster()
    {
        $title = 'Master Jenis Pengajuan';

        return view('master.jenis-pengajuan', compact('title'));
    }

    /**
     * Data Master Jenis Pengajuan
     */
    public function data()
    {
        $i    = 0;
        $data = MasterJenisPengajuan::orderBy('nama_pengajuan', 'asc')
                    ->get();

        foreach ($data as $value)
        {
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
                               onclick="changeJenisPengajuan(\''.$value->id.'\')">
                                Ubah Data
                            </a>
                        </li>

                        <li class="dropdown-divider"></li>

                        <li>
                            <a class="dropdown-item"
                               href="javascript:void(0)"
                               onclick="removeJenisPengajuan(\''.$value->id.'\')">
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
     * Simpan / Ubah Data Master Jenis Pengajuan
     */
    public function submit(Request $request)
    {
        if (!$request->nama_pengajuan)
        {
            return response()->json([
                'status'  => 'error',
                'title'   => 'Proses Gagal',
                'message' => 'Nama Pengajuan wajib diisi.'
            ]);
        }

        /*
         * Ubah Data
         */
        if ($request->id)
        {
            $data = MasterJenisPengajuan::where('id', $request->id)
                        ->first();

            if (!$data)
            {
                return response()->json([
                    'status'  => 'error',
                    'title'   => 'Proses Gagal',
                    'message' => 'Data Jenis Pengajuan tidak ditemukan.'
                ]);
            }

            $data->nama_pengajuan = $request->nama_pengajuan;
            $data->deskripsi      = $request->deskripsi;
            $data->status         = $request->status !== null
                                        ? $request->status
                                        : 1;

            $data->save();

            return response()->json([
                'status'  => 'success',
                'title'   => 'Proses Sukses',
                'message' => 'Jenis Pengajuan Berhasil Diubah.'
            ]);
        }

        /*
         * Tambah Data
         */
        $data = new MasterJenisPengajuan();

        $data->nama_pengajuan = $request->nama_pengajuan;
        $data->deskripsi      = $request->deskripsi;
        $data->status         = $request->status !== null
                                    ? $request->status
                                    : 1;

        $data->save();

        return response()->json([
            'status'  => 'success',
            'title'   => 'Proses Sukses',
            'message' => 'Jenis Pengajuan Berhasil Ditambahkan.'
        ]);
    }

    /**
     * Detail Data Master Jenis Pengajuan
     */
    public function detail(Request $request)
    {
        $data = MasterJenisPengajuan::where('id', $request->id)
                    ->first();

        if (!$data)
        {
            return response()->json([
                'status'  => 'error',
                'title'   => 'Proses Gagal',
                'message' => 'Data Jenis Pengajuan tidak ditemukan.'
            ]);
        }

        return response()->json($data);
    }

    /**
     * Hapus Data Master Jenis Pengajuan
     *
     * Menggunakan SoftDeletes pada model.
     */
    public function destroy(Request $request)
    {
        $data = MasterJenisPengajuan::where('id', $request->id)
                    ->first();

        if (!$data)
        {
            return response()->json([
                'status'  => 'error',
                'title'   => 'Proses Gagal',
                'message' => 'Data Jenis Pengajuan tidak ditemukan.'
            ]);
        }

        $data->delete();

        return response()->json([
            'status'  => 'success',
            'title'   => 'Proses Sukses',
            'message' => 'Jenis Pengajuan Berhasil Dihapus.'
        ]);
    }
}