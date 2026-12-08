<?php

namespace App\Http\Controllers;

use App\Submission;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $title              = 'Dashboard';
        // $total_proses       = Submission::whereIn('status', [1, 2, 3, 4])->count();
        // $total_selesai      = Submission::where('status', '>', 4)->count();
        // $total_pengajuan    = Submission::where('status', '>', 0)->count();
        
        // $workflow_draft             = Submission::where('status', '=', 0)->count();
        // $workflow_pengajuan_baru    = Submission::where('status', '=', 1)->count();
        // $workflow_verifikasi_okh    = Submission::where('status', '=', 2)->count();
        // $workflow_review            = Submission::where('status', '=', 3)->count();
        // $workflow_legal             = Submission::where('status', '=', 4)->count();
        // $workflow_persetujuan       = Submission::where('status', '=', 5)->count();
        // $workflow_selesai           = Submission::where('status', '=', 6)->count();

        // $pengajuan_terbaru          = Submission::select('*', 'submissions.id as id')
        //                                 ->leftJoin('master_status', 'submissions.status', '=', 'master_status.id')
        //                                 ->leftJoin('master_jenis_dokumen', 'submissions.jenis_dokumen', '=', 'master_jenis_dokumen.id')
        //                                 ->where('status', '>', 0)->orderBy('submissions.created_at', 'desc')->limit(10)->get();

        // return view('welcome', compact('title', 'total_pengajuan', 'total_proses', 'total_selesai', 'workflow_draft', 'workflow_pengajuan_baru', 'workflow_verifikasi_okh', 'workflow_review', 'workflow_legal', 'workflow_persetujuan', 'workflow_selesai', 'pengajuan_terbaru'));

        return view('welcome', compact('title'));
    }
}
