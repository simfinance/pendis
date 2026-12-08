<?php

namespace App\Http\Controllers;

use App\MasterLayanan;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function viewMaster()
    {
        $title = "Master Jenis Layanan";

        return view('contents.master.jenis-layanan', compact('title'));
    }

    public function data()
    {
        $i = 0;

        $data = MasterLayanan::where('is_deleted', 0)
            ->orderBy('id', 'desc')
            ->get();

        foreach ($data as $value)
        {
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
                               onclick="changeJenisLayanan(\''.$value->id.'\')">
                                <i class="fas fa-edit mr-2 text-success"></i>
                                Ubah Data
                            </a>
                        </li>

                        <li class="dropdown-divider"></li>

                        <li>
                            <a class="dropdown-item"
                               href="javascript:void(0)"
                               onclick="removeJenisLayanan(\''.$value->id.'\')">
                                <i class="fas fa-trash-alt mr-2 text-danger"></i>
                                Hapus Data
                            </a>
                        </li>
                    </ul>
                </div>
            </div>';

            $data[$i]->button = $button;

            $i++;
        }

        return $data;
    }

    public function submit(Request $request)
    {
        try
        {
            $cek = MasterLayanan::where('id', $request->id)->count();

            if ($cek == 0)
            {
                MasterLayanan::create([
                    'nama_layanan' => $request->nama_layanan,
                    'deskripsi'    => $request->deskripsi,
                    'is_deleted'   => 0
                ]);

                return response()->json([
                    'status'  => 'success',
                    'message' => 'Jenis Layanan Berhasil Ditambahkan',
                    'title'   => 'Proses Sukses'
                ]);
            }
            else
            {
                MasterLayanan::where('id', $request->id)->update([
                    'nama_layanan' => $request->nama_layanan,
                    'deskripsi'    => $request->deskripsi
                ]);

                return response()->json([
                    'status'  => 'success',
                    'message' => 'Jenis Layanan Berhasil Diubah',
                    'title'   => 'Proses Sukses'
                ]);
            }
        }
        catch (\Throwable $th)
        {
            return response()->json([
                'status'  => 'error',
                'message' => $th->getMessage(),
                'title'   => 'Oopps.. Gagal Memproses Data'
            ]);
        }
    }

    public function detail(Request $request)
    {
        $data = MasterLayanan::where('id', $request->id)
            ->where('is_deleted', 0)
            ->first();

        return $data;
    }

    public function destroy(Request $request)
    {
        try
        {
            MasterLayanan::where('id', $request->id)
                ->update([
                    'is_deleted' => 1
                ]);

            return response()->json([
                'status'  => 'success',
                'message' => 'Data Jenis Layanan Berhasil Dihapus',
                'title'   => 'Proses Sukses'
            ]);
        }
        catch (\Throwable $th)
        {
            return response()->json([
                'status'  => 'error',
                'message' => $th->getMessage(),
                'title'   => 'Oopps.. Gagal Memproses Data'
            ]);
        }
    }
}