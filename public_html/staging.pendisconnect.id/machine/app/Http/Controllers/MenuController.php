<?php

namespace App\Http\Controllers;

use App\MasterMenu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function data()
    {
        $i      = 0;
        $menu   = new MasterMenu;

        $data   = $menu->get();

        foreach($data as $value)
        {
            $button = '<div class="btn-group-vertical">
            <div class="btn-group">
                <button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown" aria-expanded="false"></button>
                <ul class="dropdown-menu" style="">
                    <li><a class="dropdown-item" href="javascript:void(0)" onclick="updateForm('.$value->id.')">Ubah</a></li>
                    <li><a class="dropdown-item text-danger" href="javascript:void(0)" onclick="remove(\''.$value->id.'\')">Hapus</a></li>
                </ul>
            </div>
        </div>
        ';

            $data[$i]->button           = $button;

            $i++;
            
        }

        return $data;
    }

    public function destroy(Request $request)
    {
        $menu = new MasterMenu;

        try
        {
            
            $menu->where('id', $request->id)->delete();

            return response()->json([
                'status'    => 'success',
                'message'   => 'Menu Berhasil Dihapus',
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

    public function detail(Request $request)
    {
        $menu   = new MasterMenu;

        $data   = $menu->where('id', $request->id)->first();

        return $data;
    }

    public function submit(Request $request)
    {
        $menu = new MasterMenu;

        try
        {

            $id_header  = null;
            
            if($request->tipe == "child")
            {
                $id_header = $request->menu_header;
            }

            $no_urut    = $request->no_urut;
            $count      = $menu->where('id', $request->id)->count();

            if($request->tipe == "header")
            {
                $data  = $menu->where('no_urut', '>=', $request->no_urut)->where('type_menu', 'header')->get();

                foreach($data as $value)
                {
                    $no_urut += 1;

                    $menu->where('id', $value->id)->update(['no_urut' => $no_urut]);
                }
            }

            if($count == 0)
            {
                $menu->create([
                    'no_urut'       => $request->no_urut,
                    'id_header'     => $id_header,
                    'modul'         => $request->modul,
                    'nama_menu'     => $request->nama_menu,
                    'type_menu'     => $request->tipe,
                    'icon'          => $request->icon,
                    'route_name'    => $request->nama_route,
                    'class'         => $request->class_css,
                    'controller'    => $request->controller,
                    'url'           => $request->url,
                ]);
            }
            else
            {
                $menu->where('id', $request->id)->update([
                    'no_urut'       => $request->no_urut,
                    'id_header'     => $id_header,
                    'modul'         => $request->modul,
                    'nama_menu'     => $request->nama_menu,
                    'type_menu'     => $request->tipe,
                    'icon'          => $request->icon,
                    'route_name'    => $request->nama_route,
                    'class'         => $request->class_css,
                    'controller'    => $request->controller,
                    'url'           => $request->url
                ]);
            }            
            
            return response()->json([
                'status'    => 'success',
                'message'   => 'Menu Berhasil Ditambahkan',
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
