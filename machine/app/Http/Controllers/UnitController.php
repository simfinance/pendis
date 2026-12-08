<?php

namespace App\Http\Controllers;

use App\UnitKerja;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function viewMaster()
    {
        $title  = "Master Unit Kerja";

        return view('contents.master.unit-kerja', compact('title'));    
    }
    
    public function data()
    {
        $i      = 0;
        $data   = UnitKerja::where('is_deleted', 0)->get();

        foreach($data as $value)
        {
            $button = '<div class="btn-group-vertical">
                <div class="btn-group">
                    <button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown" aria-expanded="false"></button>
                    <ul class="dropdown-menu" style="">
                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="changeUnitKerja(\''.$value->id.'\')">Ubah Data</a></li>
                        <li class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="removeUnit(\''.$value->id.'\')">Hapus Data</a></li>
                    </ul>
                </div>
            </div>
            ';

            $data[$i]->button   = $button;

            $i++;
            
        }

        return $data;
    }

    public function submit(Request $request)
    {
        try
        {
            $cek    = UnitKerja::where('id', $request->id)->count();

            if($cek == 0)
            {
                UnitKerja::create([
                    'nama_unit_kerja'   => $request->nama_unit_kerja,
                    'catatan'           => $request->catatan
                ]);

                return response()->json([
                    'status'    => 'success',
                    'message'   => 'Unit Kerja Berhasil Ditambahkan',
                    'title'     => 'Proses Sukses'
                ]);    
            }
            else
            {
                UnitKerja::where('id', $request->id)->update([
                    'nama_unit_kerja'   => $request->nama_unit_kerja,
                    'catatan'           => $request->catatan
                ]);

                return response()->json([
                    'status'    => 'success',
                    'message'   => 'Unit Kerja Berhasil Diubah',
                    'title'     => 'Proses Sukses'
                ]);   
            }
            
        }
        catch (\Throwable $th)
        {
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage(),
                'title' => 'Oopps.. Gagal Memproses Data'
            ]);    
        }
    }

    public function detail(Request $request)
    {
        $data   = UnitKerja::where('id', $request->id)->first();
        
        return $data;
    }

    public function destroy(Request $request)
    {
        try
        {
            
            UnitKerja::where('id', $request->id)->update(['is_deleted' => 0]);

            return response()->json([
                'status'    => 'success',
                'message'   => 'Data Berhasil Dihapus',
                'title'     => 'Proses Sukses'
            ]);
        }
        catch (\Throwable $th)
        {
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage(),
                'title' => 'Oopps.. Gagal Memproses Data'
            ]);    
        }
    }
}
