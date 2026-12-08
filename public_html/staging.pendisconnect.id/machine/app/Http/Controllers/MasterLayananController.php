<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\MasterLayanan;
use Carbon\Carbon;

class MasterLayananController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    /**
     * View Master Layanan
     */
    public function viewMaster()
    {
        $title = 'Master Layanan';

        return view('master.layanan', compact('title'));
    }

    /**
     * Data Master Layanan
     */
    public function data()
    {
        $i    = 0;
        $data = MasterLayanan::whereNull('deleted_at')
                    ->orderBy('nama_layanan', 'asc')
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
                               onclick="changeLayanan(\''.$value->id.'\')">
                                Ubah Data
                            </a>
                        </li>

                        <li class="dropdown-divider"></li>

                        <li>
                            <a class="dropdown-item"
                               href="javascript:void(0)"
                               onclick="removeLayanan(\''.$value->id.'\')">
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
     * Simpan / Ubah Data Master Layanan
     */
    public function submit(Request $request)
    {
        /*
         * Validasi dasar
         */
        if (!$request->nama_layanan)
        {
            return response()->json([
                'status'  => 'error',
                'title'   => 'Proses Gagal',
                'message' => 'Nama Layanan wajib diisi.'
            ]);
        }

        /*
         * Ubah Data
         */
        if ($request->id)
        {
            $data = MasterLayanan::where('id', $request->id)
                        ->whereNull('deleted_at')
                        ->first();

            if (!$data)
            {
                return response()->json([
                    'status'  => 'error',
                    'title'   => 'Proses Gagal',
                    'message' => 'Data Layanan tidak ditemukan.'
                ]);
            }

            $data->nama_layanan = $request->nama_layanan;
            $data->deskripsi    = $request->deskripsi;
            $data->status       = $request->status !== null
                                    ? $request->status
                                    : 1;

            $data->save();

            return response()->json([
                'status'  => 'success',
                'title'   => 'Proses Sukses',
                'message' => 'Layanan Berhasil Diubah.'
            ]);
        }

        /*
         * Tambah Data
         */
        $data = new MasterLayanan();

        $data->nama_layanan = $request->nama_layanan;
        $data->deskripsi    = $request->deskripsi;
        $data->status       = $request->status !== null
                                ? $request->status
                                : 1;

        $data->save();

        return response()->json([
            'status'  => 'success',
            'title'   => 'Proses Sukses',
            'message' => 'Layanan Berhasil Ditambahkan.'
        ]);
    }

    /**
     * Detail Data Master Layanan
     */
    public function detail(Request $request)
    {
        $data = MasterLayanan::where('id', $request->id)
                    ->whereNull('deleted_at')
                    ->first();

        if (!$data)
        {
            return response()->json([
                'status'  => 'error',
                'title'   => 'Proses Gagal',
                'message' => 'Data Layanan tidak ditemukan.'
            ]);
        }

        return response()->json($data);
    }

    /**
     * Hapus Data Master Layanan
     *
     * Menggunakan soft delete melalui deleted_at.
     */
    public function destroy(Request $request)
    {
        $data = MasterLayanan::where('id', $request->id)
                    ->whereNull('deleted_at')
                    ->first();

        if (!$data)
        {
            return response()->json([
                'status'  => 'error',
                'title'   => 'Proses Gagal',
                'message' => 'Data Layanan tidak ditemukan.'
            ]);
        }

        $data->deleted_at = Carbon::now();
        $data->save();

        return response()->json([
            'status'  => 'success',
            'title'   => 'Proses Sukses',
            'message' => 'Layanan Berhasil Dihapus.'
        ]);
    }
}