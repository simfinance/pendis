<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\MasterUnitKerja;

class UnitController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    /**
     * View Master Unit Kerja
     */
    public function viewMaster()
    {
        $title = 'Master Unit Kerja';

        return view('master.unit', compact('title'));
    }

    /**
     * Data Master Unit Kerja
     */
    public function data()
    {
        $i      = 0;
        $data   = MasterUnitKerja::where('is_deleted', 0)->orderBy('id')->get();

        foreach ($data as $value)
        {
            $button = '<div class="btn-group-vertical">
                <div class="btn-group">
                    <button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown" aria-expanded="false"></button>
                    <ul class="dropdown-menu" style="">
                        <li>
                            <a class="dropdown-item" href="javascript:void(0)" onclick="changeUnitKerja(\''.$value->id.'\')">
                                Ubah Data
                            </a>
                        </li>
                        <li class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="javascript:void(0)" onclick="removeUnit(\''.$value->id.'\')">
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

    /**
     * Simpan / Ubah Data Master Unit Kerja
     */
    public function submit(Request $request)
    {
        if ($request->id)
        {
            $data = MasterUnitKerja::where('id', $request->id)
                ->where('is_deleted', 0)
                ->first();

            if (!$data)
            {
                return response()->json([
                    'status'  => false,
                    'title'   => 'Proses Gagal',
                    'message' => 'Data Unit Kerja tidak ditemukan.'
                ]);
            }

            $data->nama        = $request->nama;
            $data->catatan     = $request->catatan;
            $data->save();

            return response()->json([
                'status'  => true,
                'title'   => 'Proses Sukses',
                'message' => 'Unit Kerja Berhasil Diubah.'
            ]);
        }

        $data = new MasterUnitKerja();

        $data->nama        = $request->nama;
        $data->catatan     = $request->catatan;
        $data->is_deleted  = 0;
        $data->save();

        return response()->json([
            'status'  => true,
            'title'   => 'Proses Sukses',
            'message' => 'Unit Kerja Berhasil Ditambahkan.'
        ]);
    }

    /**
     * Detail Data Master Unit Kerja
     */
    public function detail(Request $request)
    {
        $data = MasterUnitKerja::where('id', $request->id)
            ->where('is_deleted', 0)
            ->first();

        return $data;
    }

    /**
     * Hapus Data Master Unit Kerja
     */
    public function destroy(Request $request)
    {
        $data = MasterUnitKerja::where('id', $request->id)
            ->where('is_deleted', 0)
            ->first();

        if (!$data)
        {
            return response()->json([
                'status'  => false,
                'title'   => 'Proses Gagal',
                'message' => 'Data Unit Kerja tidak ditemukan.'
            ]);
        }

        $data->is_deleted = 1;
        $data->save();

        return response()->json([
            'status'  => true,
            'title'   => 'Proses Sukses',
            'message' => 'Unit Kerja Berhasil Dihapus.'
        ]);
    }
}