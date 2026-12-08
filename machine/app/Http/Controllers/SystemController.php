<?php

namespace App\Http\Controllers;

use App\JenisDokumen;
use App\MasterLayanan;
use Illuminate\Http\Request;

class SystemController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function viewUsers()
    {
        $title  = "Users";

        return view('contents.system.users', compact('title'));
    }

    public function viewMenu()
    {
        $title  = "Data Menu";

        return view('contents.system.menu', compact('title'));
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
}
