<?php

namespace App\Http\Controllers;

use App\JenisDokumen;
use App\MasterLayanan;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class SystemController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function viewUsers()
    {
        abort_unless((int) auth()->user()->role_id === 1, 403);

        $title  = "Users";

        $menuGroups = DB::table('menu_group')->orderBy('nama')->get();
        $divisions = DB::table('master_divisi')->orderBy('id')->get();

        return view('contents.system.users', compact('title', 'menuGroups', 'divisions'));
    }

    public function viewMenu()
    {
        $title  = "Data Menu";

        return view('contents.system.menu', compact('title'));
    }

    public function viewWorkflowConfig()
    {
        abort_unless((int) auth()->user()->role_id === 1, 403);

        $title = "Konfigurasi Alur Pengajuan";

        $divisions = DB::table('master_divisi')
            ->orderBy('nama_divisi')
            ->get();

        $services = MasterLayanan::where('is_deleted', 0)
            ->orderBy('nama_layanan')
            ->get();

        $menuGroups = DB::table('menu_group')
            ->orderBy('nama')
            ->get();

        return view(
            'contents.system.workflow-config',
            compact('title', 'divisions', 'services', 'menuGroups')
        );
    }

    public function masterLayanan()
    {
        $data = MasterLayanan::where('is_deleted', 0)->get();

        return $data;
    }

    public function jenisDokumen(Request $request)
    {
        $data = JenisDokumen::where('id_master_layanan', $request->id_master_layanan)->get();

        return $data;
    }
}