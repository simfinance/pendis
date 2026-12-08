<?php

namespace App\Http\Controllers;

use App\MenuGroup;
use App\JenisDokumen;
use App\MasterLayanan;
use App\MasterUnitKerja;
use Illuminate\Http\Request;

class SystemController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function viewUsers()
    {
        $title      = "Users";
        $data_unit  = MasterUnitKerja::where('is_deleted', 0)->get();
        $data_role  = MenuGroup::where('is_deleted', 0)->get();

        return view('contents.system.users', compact('title', 'data_unit', 'data_role'));
    }

    public function viewMenu()
    {
        $title  = "Data Menu";

        return view('contents.system.menu', compact('title'));
    }

    public function viewRole()
    {
        $title  = "Master Role User";

        return view('contents.system.role', compact('title'));
    }

    public function masterLayanan() 
    {
        $data   = MasterLayanan::where('is_deleted', 0)->get();
        
        return $data;
    }

    public function jenisDokumen(Request $request)
    {
        $data   = JenisDokumen::where('id_master_layanan', $request->id_master_layanan)->get();

        return $data;
    }

    public function dataRole(Request $request)
    {
        $i      = 0;
        $data   = MenuGroup::where('is_deleted', 0)->get();

        foreach($data as $value)
        {
            $button = '<div class="btn-group-vertical">
                <div class="btn-group">
                    <button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown" aria-expanded="false"></button>
                    <ul class="dropdown-menu" style="">
                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="editRole(\''.$value->id.'\', \''.$value->nama.'\')">Ubah Data</a></li>
                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="removeRole(\''.$value->id.'\')">Hapus Data</a></li>
                    </ul>
                </div>
            </div>
        ';

            $data[$i]->button           = $button;
            $data[$i]->tanggal_register = date("d/m/Y H:i", strtotime($value->created_at));

            $i++;
            
        }

        return $data;
    }

    public function submitRole(Request $request)
    {
        try
        {
            $cek    = MenuGroup::where('id', $request->id)->count();

            if($cek == 0)
            {
                MenuGroup::create(['nama'  => $request->nama]);

                return response()->json([
                    'status'    => 'success',
                    'message'   => 'Role berhasil ditambahkan',
                    'title'     => 'Proses Sukses'
                ]);
            }
            else
            {
                MenuGroup::where('id', $request->id)->update(['nama'  => $request->nama]);

                return response()->json([
                    'status'    => 'success',
                    'message'   => 'Role berhasil diubah',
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

    public function destroyRole(Request $request)
    {
        try
        {
            MenuGroup::where('id', $request->id)->update(['is_deleted'  => 1]);

            return response()->json([
                'status'    => 'success',
                'message'   => 'Role berhasil diubah',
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
