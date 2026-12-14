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

    public function viewWorkflowConfig($id = null)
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

        $workflowConfig = null;
        $workflowSteps = [
            [
                'nama' => '',
                'menu_group_id' => '',
                'allow_document_upload' => '0',
                'require_document_upload' => '0'
            ]
        ];

        if ($id) {
            $workflowConfig = DB::table('workflow_configs')
                ->where('id', $id)
                ->first();

            abort_unless($workflowConfig, 404);

            $workflowSteps = DB::table('workflow_config_steps')
                ->where('workflow_config_id', $id)
                ->orderBy('urutan')
                ->get()
                ->map(function ($step) {
                    return [
                        'nama' => $step->nama_tahapan,
                        'menu_group_id' => (string) $step->menu_group_id,
                        'allow_document_upload' => (string) $step->allow_document_upload,
                        'require_document_upload' => (string) $step->require_document_upload
                    ];
                })
                ->values()
                ->toArray();
        }

        return view(
            'contents.system.workflow-config',
            compact(
                'title',
                'divisions',
                'services',
                'menuGroups',
                'workflowConfig',
                'workflowSteps'
            )
        );
    }

    public function viewWorkflowConfigs()
    {
        abort_unless((int) auth()->user()->role_id === 1, 403);

        $title = "Data Alur Pengajuan";

        $workflowConfigs = DB::table('workflow_configs')
            ->join(
                'master_divisi',
                'master_divisi.id',
                '=',
                'workflow_configs.division_id'
            )
            ->join(
                'master_layanan',
                'master_layanan.id',
                '=',
                'workflow_configs.master_layanan_id'
            )
            ->select(
                'workflow_configs.id',
                'workflow_configs.updated_at',
                'workflow_configs.judul_alur',
                'master_divisi.nama_divisi',
                'master_layanan.nama_layanan'
            )
            ->orderBy('master_divisi.nama_divisi')
            ->orderBy('master_layanan.nama_layanan')
            ->get();

        foreach ($workflowConfigs as $config) {
            $config->jumlah_tahapan = DB::table('workflow_config_steps')
                ->where('workflow_config_id', $config->id)
                ->count();
        }

        return view(
            'contents.system.workflow-config-list',
            compact('title', 'workflowConfigs')
        );
    }

    public function saveWorkflowConfig(Request $request)
    {
        abort_unless((int) auth()->user()->role_id === 1, 403);

        $validated = $request->validate([
            'id' => 'nullable|integer|exists:workflow_configs,id',
            'judul_alur' => 'required|string|max:255',
            'division_id' => 'required|integer|exists:master_divisi,id',
            'master_layanan_id' => 'required|integer|exists:master_layanan,id',
            'steps' => 'required|array|min:1',
            'steps.*.nama' => 'required|string|max:255',
            'steps.*.menu_group_id' => 'required|integer|exists:menu_group,id',
            'steps.*.allow_document_upload' => 'required|in:0,1',
            'steps.*.require_document_upload' => 'required|in:0,1'
        ]);

        foreach ($validated['steps'] as $step)
        {
            if (
                (int) $step['require_document_upload'] === 1 &&
                (int) $step['allow_document_upload'] !== 1
            )
            {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Upload wajib hanya dapat diaktifkan jika upload dokumen tersedia.'
                ], 422);
            }
        }

        DB::beginTransaction();

        try {
            $config = DB::table('workflow_configs')
                ->where('division_id', $validated['division_id'])
                ->where('master_layanan_id', $validated['master_layanan_id'])
                ->first();

            if (!empty($validated['id'])) {
                $requestedConfig = DB::table('workflow_configs')
                    ->where('id', $validated['id'])
                    ->first();

                if (!$requestedConfig) {
                    DB::rollBack();

                    return response()->json([
                        'status' => 'error',
                        'message' => 'Data konfigurasi tidak ditemukan.'
                    ], 404);
                }

                if ($config && (int) $config->id !== (int) $requestedConfig->id) {
                    DB::rollBack();

                    return response()->json([
                        'status' => 'error',
                        'message' => 'Konfigurasi untuk divisi dan jenis layanan tersebut sudah tersedia.'
                    ], 422);
                }

                $config = $requestedConfig;
            }

            $now = now();

            if ($config)
            {
                $hasSubmissions = DB::table('submissions')
                    ->where('workflow_config_id', $config->id)
                    ->exists();

                if ($hasSubmissions)
                {
                    DB::rollBack();

                    return response()->json([
                        'status' => 'error',
                        'message' => 'Konfigurasi tidak dapat diubah karena sudah digunakan oleh pengajuan. Tahapan yang sudah dipakai dipertahankan agar riwayat pengajuan tidak berubah.'
                    ], 422);
                }

                DB::table('workflow_configs')
                    ->where('id', $config->id)
                    ->update([
                        'judul_alur' => trim($validated['judul_alur']),
                        'division_id' => $validated['division_id'],
                        'master_layanan_id' => $validated['master_layanan_id'],
                        'updated_by' => auth()->id(),
                        'updated_at' => $now
                    ]);

                $configId = $config->id;

                DB::table('workflow_config_steps')
                    ->where('workflow_config_id', $configId)
                    ->delete();
            } else {
                $configId = DB::table('workflow_configs')->insertGetId([
                    'judul_alur' => trim($validated['judul_alur']),
                    'division_id' => $validated['division_id'],
                    'master_layanan_id' => $validated['master_layanan_id'],
                    'created_by' => auth()->id(),
                    'updated_by' => auth()->id(),
                    'created_at' => $now,
                    'updated_at' => $now
                ]);
            }

            $stepRows = [];

            foreach ($validated['steps'] as $index => $step) {
                $stepRows[] = [
                    'workflow_config_id' => $configId,
                    'nama_tahapan' => trim($step['nama']),
                    'urutan' => $index + 1,
                    'menu_group_id' => $step['menu_group_id'],
                    'allow_document_upload' => $step['allow_document_upload'],
                    'require_document_upload' => $step['require_document_upload'],
                    'created_at' => $now,
                    'updated_at' => $now
                ];
            }

            DB::table('workflow_config_steps')->insert($stepRows);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Konfigurasi alur pengajuan berhasil disimpan.',
                'redirect' => route('system.workflow-config.data')
            ]);
        }
        catch (\Throwable $th)
        {
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menyimpan konfigurasi alur pengajuan.'
            ], 500);
        }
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