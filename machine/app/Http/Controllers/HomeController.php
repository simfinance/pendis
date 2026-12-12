<?php

namespace App\Http\Controllers;

use App\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $title = 'Dashboard';
        $user = Auth::user();

        $divisiQuery = DB::table('master_divisi')
            ->orderBy('nama_divisi', 'asc');

        $selectedDivisiId = $request->input('divisi_id');

        if ((int) $user->role_id !== 1)
        {
            $selectedDivisiId = $user->id_divisi;
            $divisiQuery->where('id', $user->id_divisi);
        }
        elseif (
            $selectedDivisiId === null ||
            $selectedDivisiId === '' ||
            $selectedDivisiId === 'all'
        )
        {
            $selectedDivisiId = 'all';
        }

        $divisi = $divisiQuery->get();
        $selectedDivisiName = null;

        if ($selectedDivisiId !== null && $selectedDivisiId !== '' && $selectedDivisiId !== 'all')
        {
            $selectedDivisiName = DB::table('master_divisi')
                ->where('id', $selectedDivisiId)
                ->value('nama_divisi');
        }

        $baseQuery = Submission::query();

        if ((int) $user->role_id !== 1)
        {
            if (!empty($user->id_divisi))
            {
                $baseQuery->where('submissions.divisi_pemohon_id', $user->id_divisi);
            }
            else
            {
                $baseQuery->where('submissions.created_by', $user->id);
            }
        }
        elseif ($selectedDivisiId !== 'all')
        {
            $baseQuery->where('submissions.divisi_pemohon_id', $selectedDivisiId);
        }

        $total_pengajuan = (clone $baseQuery)->count();

        $total_proses = (clone $baseQuery)
            ->where('submission_state', 'in_progress')
            ->count();

        $total_selesai = (clone $baseQuery)
            ->where('submission_state', 'completed')
            ->count();

        $total_ditolak = (clone $baseQuery)
            ->where('submission_state', 'rejected')
            ->count();

        $workflowStepsQuery = DB::table('workflow_config_steps')
            ->join(
                'workflow_configs',
                'workflow_config_steps.workflow_config_id',
                '=',
                'workflow_configs.id'
            )
            ->leftJoin('submissions', function ($join) use ($selectedDivisiId, $user)
            {
                $join->on(
                    'submissions.current_workflow_step_id',
                    '=',
                    'workflow_config_steps.id'
                )
                    ->where('submissions.submission_state', 'in_progress');

                if ((int) $user->role_id !== 1 && !empty($user->id_divisi))
                {
                    $join->where('submissions.divisi_pemohon_id', $user->id_divisi);
                }
                elseif ((int) $user->role_id === 1 && $selectedDivisiId !== 'all')
                {
                    $join->where('submissions.divisi_pemohon_id', $selectedDivisiId);
                }
                elseif ((int) $user->role_id !== 1)
                {
                    $join->where('submissions.created_by', $user->id);
                }
            })
            ->select(
                'workflow_config_steps.id',
                'workflow_config_steps.nama_tahapan',
                'workflow_config_steps.urutan',
                DB::raw('COUNT(submissions.id) AS jumlah')
            )
            ->groupBy(
                'workflow_config_steps.id',
                'workflow_config_steps.nama_tahapan',
                'workflow_config_steps.urutan'
            )
            ->orderBy('workflow_config_steps.urutan');

        if ((int) $user->role_id !== 1 && !empty($user->id_divisi))
        {
            $workflowStepsQuery->where('workflow_configs.division_id', $user->id_divisi);
        }
        elseif ((int) $user->role_id === 1 && $selectedDivisiId !== 'all')
        {
            $workflowStepsQuery->where('workflow_configs.division_id', $selectedDivisiId);
        }
        elseif ((int) $user->role_id !== 1)
        {
            $workflowStepsQuery->whereExists(function ($query) use ($user)
            {
                $query->select(DB::raw(1))
                    ->from('submissions')
                    ->whereColumn('submissions.workflow_config_id', 'workflow_configs.id')
                    ->where('submissions.created_by', $user->id);
            });
        }

        $workflow_steps = $workflowStepsQuery->get();

        $pengajuan_terbaru = (clone $baseQuery)
            ->select(
                'submissions.*',
                'master_jenis_dokumen.nama_dokumen',
                'master_jenis_pengajuan.nama_pengajuan',
                'master_divisi.nama_divisi',
                DB::raw("COALESCE(workflow_config_steps.nama_tahapan, CASE WHEN submissions.submission_state = 'completed' THEN 'Selesai' WHEN submissions.submission_state = 'rejected' THEN 'Ditolak' ELSE 'Dalam Proses' END) AS nama_status"),
                DB::raw("CASE WHEN submissions.submission_state = 'completed' THEN '#198754' WHEN submissions.submission_state = 'rejected' THEN '#dc3545' ELSE '#0c6b3f' END AS color")
            )
            ->leftJoin(
                'workflow_config_steps',
                'submissions.current_workflow_step_id',
                '=',
                'workflow_config_steps.id'
            )
            ->leftJoin(
                'master_jenis_dokumen',
                'submissions.jenis_dokumen',
                '=',
                'master_jenis_dokumen.id'
            )
            ->leftJoin(
                'master_jenis_pengajuan',
                'submissions.tipe_pengajuan',
                '=',
                'master_jenis_pengajuan.id'
            )
            ->leftJoin(
                'master_divisi',
                'submissions.divisi_pemohon_id',
                '=',
                'master_divisi.id'
            )
            ->orderByDesc('submissions.created_at')
            ->limit(10)
            ->get();

        foreach ($pengajuan_terbaru as $submission)
        {
            $submission->created_at_label = $submission->created_at
                ? date('d/m/Y', strtotime($submission->created_at))
                : '-';
        }

        if ($request->ajax())
        {
            return response()->json([
                'success' => true,
                'filter' => [
                    'divisi_id' => $selectedDivisiId,
                    'divisi_name' => $selectedDivisiName,
                ],
                'summary' => [
                    'total_pengajuan' => $total_pengajuan,
                    'total_proses' => $total_proses,
                    'total_selesai' => $total_selesai,
                    'total_ditolak' => $total_ditolak,
                ],
                'workflow' => [
                    'steps' => $workflow_steps,
                ],
                'pengajuan_terbaru' => $pengajuan_terbaru,
            ]);
        }

        return view('welcome', compact(
            'title',
            'total_pengajuan',
            'total_proses',
            'total_selesai',
            'total_ditolak',
            'workflow_steps',
            'pengajuan_terbaru',
            'divisi',
            'selectedDivisiId',
            'selectedDivisiName'
        ));
    }
}
