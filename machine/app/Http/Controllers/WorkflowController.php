<?php

namespace App\Http\Controllers;

use Auth;
use App\History;
use App\Submission;
use App\JenisDokumen;
use App\MasterLayanan;
use App\JenisPengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Storage;

class WorkflowController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function viewPengajuan()
    {
        $title = "Pengajuan";

        $workflowConfigs = DB::table('workflow_configs')
            ->select('division_id', 'master_layanan_id')
            ->get();

        $workflowConfigMap = $workflowConfigs
            ->groupBy('master_layanan_id')
            ->map(function ($configs)
            {
                return $configs->pluck('division_id')
                    ->map(function ($divisionId)
                    {
                        return (string) $divisionId;
                    })
                    ->values()
                    ->all();
            })
            ->toArray();

        $configuredDivisionIds = $workflowConfigs->pluck('division_id')->unique();

        $divisi = DB::table('master_divisi')
            ->whereIn('id', $configuredDivisionIds)
            ->orderBy('nama_divisi')
            ->get();

        $jenis_layanan = MasterLayanan::where('is_deleted', 0)
            ->whereIn('id', array_keys($workflowConfigMap))
            ->orderBy('nama_layanan')
            ->get();

        $jenis_dokumen = JenisDokumen::where('is_deleted', 0)
            ->orderBy('nama_dokumen')
            ->get();

        $jenis_pengajuan = JenisPengajuan::where('is_deleted', 0)
            ->orderBy('nama_pengajuan')
            ->get();

        // Kompatibilitas untuk view lama yang masih membaca variabel $status.
        // Status proses saat ini tetap menggunakan submission_state dan workflow_config_steps.
        $status = collect();

        return view('contents.workflow.pengajuan', compact(
            'title',
            'divisi',
            'jenis_dokumen',
            'jenis_pengajuan',
            'jenis_layanan',
            'workflowConfigMap',
            'status'
        ));
    }

    public function detailPengajuan($id)
    {
        $submission = Submission::select(
            'submissions.*',
            'master_jenis_dokumen.nama_dokumen',
            'master_jenis_pengajuan.nama_pengajuan',
            DB::raw("master_divisi.nama_divisi AS nama_divisi_pemohon")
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
            ->where('submissions.id', $id)
            ->first();

        if (!$submission)
        {
            abort(404);
        }

        $this->ensureSubmissionAccess($submission);

        $histories = History::where(['id_submission' => $id])->orderBy('created_at', 'desc')->get();
        $currentStep = DB::table('workflow_config_steps')
            ->where('id', $submission->current_workflow_step_id)
            ->first();

        $jenis_layanan = MasterLayanan::where('is_deleted', 0)
            ->orderBy('nama_layanan')
            ->get();

        $jenis_dokumen = JenisDokumen::where('is_deleted', 0)
            ->orderBy('nama_dokumen')
            ->get();

        $jenis_pengajuan = JenisPengajuan::where('is_deleted', 0)
            ->orderBy('nama_pengajuan')
            ->get();

        $divisi = DB::table('master_divisi')
            ->orderBy('nama_divisi')
            ->get();

        $canEditSubmission = in_array($submission->submission_state, ['draft', 'rejected'], true)
            && (int) $submission->created_by === (int) Auth::id();

        $stepDocuments = DB::table('workflow_step_documents')
            ->join(
                'workflow_config_steps',
                'workflow_config_steps.id',
                '=',
                'workflow_step_documents.workflow_config_step_id'
            )
            ->leftJoin('users', 'users.id', '=', 'workflow_step_documents.uploaded_by')
            ->select(
                'workflow_step_documents.*',
                'workflow_config_steps.nama_tahapan',
                'users.nama as nama_pengunggah'
            )
            ->where('workflow_step_documents.submission_id', $id)
            ->orderBy('workflow_step_documents.created_at')
            ->get();

        return view('contents.workflow.detail-pengajuan', [
            'title' => 'Detail Pengajuan',
            'histories' => $histories,
            'submission' => $submission,
            'currentStep' => $currentStep,
            'jenis_layanan' => $jenis_layanan,
            'jenis_dokumen' => $jenis_dokumen,
            'jenis_pengajuan' => $jenis_pengajuan,
            'divisi' => $divisi,
            'canEditSubmission' => $canEditSubmission,
            'stepDocuments' => $stepDocuments
        ]);
    }

    public function dataPengajuan(Request $request)
    {
        $query = Submission::query()
            ->select(
                'submissions.*',
                'master_jenis_dokumen.nama_dokumen',
                'master_jenis_pengajuan.nama_pengajuan',
                'master_divisi.nama_divisi as nama_divisi_pemohon',
                'workflow_config_steps.nama_tahapan as nama_tahapan'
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
            ->leftJoin(
                'workflow_config_steps',
                'submissions.current_workflow_step_id',
                '=',
                'workflow_config_steps.id'
            );

        if ((int) Auth::user()->role_id !== 1)
        {
            $user = Auth::user();

            $query->where(function ($accessQuery) use ($user)
            {
                $accessQuery->where('submissions.created_by', $user->id);

                if (!empty($user->id_divisi))
                {
                    $accessQuery->orWhere('submissions.divisi_pemohon_id', $user->id_divisi);
                }
            });
        }

        if ($request->filled('status') && $request->status !== 'none')
        {
            $query->where('submissions.submission_state', $request->status);
        }

        if ($request->filled('divisi_pemohon_id') && $request->divisi_pemohon_id !== 'none')
        {
            $query->where('submissions.divisi_pemohon_id', $request->divisi_pemohon_id);
        }

        if ($request->filled('jenis_dokumen') && $request->jenis_dokumen !== 'none')
        {
            $query->where('submissions.jenis_dokumen', $request->jenis_dokumen);
        }

        $data = $query->orderByDesc('submissions.updated_at')->get();

        foreach ($data as $value)
        {
            $label = $value->submission_state === 'in_progress'
                ? ($value->nama_tahapan ?: 'Menunggu konfigurasi tahap')
                : ($value->submission_state === 'completed'
                    ? 'Selesai'
                    : ($value->submission_state === 'rejected' ? 'Ditolak' : 'Draft'));

            $color = $value->submission_state === 'completed'
                ? '#198754'
                : ($value->submission_state === 'rejected' ? '#dc3545' : '#0c6b3f');

            $value->status_style = '<span style="color: ' . $color . '; background-color: ' . $color . '20; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 600;">' . e($label) . '</span>';
            $value->last_updated = date('d/m/Y H:i', strtotime($value->updated_at));
            $value->btn = '<a href="' . route('workflow.detail-pengajuan', ['id' => $value->id]) . '">Lihat Detail</a>';
        }

        return response()->json($data);
    }

    public function submitPengajuan(Request $request, NotificationService $notificationService)
    {
        $request->validate([
            'jenis_layanan' => 'required|integer|exists:master_layanan,id',
            'service_type_id' => 'required|integer|exists:master_jenis_dokumen,id',
            'submission_type' => 'required|integer|exists:master_jenis_pengajuan,id',
            'title' => 'required|string|max:255',
            'nama_pemohon' => 'required|string|max:255',
            'email_pemohon' => 'required|email|max:255',
            'applicant_division_id' => 'required|integer|exists:master_divisi,id',
            'scope' => 'nullable|string',
            'document' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
        ]);

        $workflowConfig = DB::table('workflow_configs')
            ->where('division_id', $request->applicant_division_id)
            ->where('master_layanan_id', $request->jenis_layanan)
            ->first();

        if (!$workflowConfig)
        {
            return response()->json([
                'status' => 'error',
                'message' => 'Kombinasi Divisi Pemohon dan Jenis Layanan belum memiliki konfigurasi alur.'
            ], 422);
        }

        $firstStep = DB::table('workflow_config_steps')
            ->where('workflow_config_id', $workflowConfig->id)
            ->orderBy('urutan')
            ->first();

        if (!$firstStep)
        {
            return response()->json([
                'status' => 'error',
                'message' => 'Konfigurasi alur belum memiliki tahapan.'
            ], 422);
        }

        try
        {
            DB::beginTransaction();

            $documentPath = null;

            if ($request->hasFile('document'))
            {
                $documentPath = $request->file('document')
                    ->store('documents/submissions', 'local');
            }

            $lastSubmission = Submission::lockForUpdate()
                ->orderByDesc('id')
                ->first();

            $lastNumber = $lastSubmission && $lastSubmission->code
                ? (int) str_replace('SUB-', '', $lastSubmission->code)
                : 0;

            $code = 'SUB-' . str_pad($lastNumber + 1, 5, '0', STR_PAD_LEFT);

            $submissionId = Submission::create([
                'code' => $code,
                'id_master_layanan' => $request->jenis_layanan,
                'jenis_dokumen' => $request->service_type_id,
                'tipe_pengajuan' => $request->submission_type,
                'judul' => $request->title,
                'nama_pemohon' => $request->nama_pemohon,
                'email_pemohon' => $request->email_pemohon,
                'divisi_pemohon_id' => $request->applicant_division_id,
                'workflow_config_id' => $workflowConfig->id,
                'current_workflow_step_id' => $firstStep->id,
                'submission_state' => 'in_progress',
                'ruang_lingkup' => $request->scope,
                'dokumen_awal' => $documentPath,
                'created_by' => Auth::id(),
            ])->id;

            $submission = Submission::findOrFail($submissionId);

            recordHistory(
                $submissionId,
                'Pengajuan dibuat dan diteruskan ke tahap: ' . $firstStep->nama_tahapan,
                (string) $firstStep->id,
                '',
                Auth::id()
            );

            $recipients = $this->workflowStepRecipients(
                $firstStep->menu_group_id,
                $submission->divisi_pemohon_id
            );

            $recipientIds = $recipients->pluck('id')
                ->push((int) Auth::id())
                ->unique()
                ->values()
                ->all();

            $notificationService->sendToUsers(
                $recipientIds,
                'Pengajuan Baru',
                'Pengajuan ' . $submission->code . ' memerlukan tindak lanjut pada tahap ' . $firstStep->nama_tahapan . '.',
                route('workflow.detail-pengajuan', ['id' => $submission->id]),
                $submission->id,
                'WORKFLOW_ASSIGNMENT'
            );

            $serviceName = DB::table('master_jenis_pengajuan')
                ->where('id', $submission->tipe_pengajuan)
                ->value('nama_pengajuan') ?: 'Pengajuan';

            $emailRecipients = $recipients->pluck('email')
                ->push($submission->email_pemohon)
                ->filter(function ($email)
                {
                    return filter_var($email, FILTER_VALIDATE_EMAIL);
                })
                ->unique()
                ->values();

            foreach ($emailRecipients as $recipientEmail)
            {
                sendSubmissionStatusEmail($recipientEmail, [
                    'kode_pengajuan' => $submission->code,
                    'judul_pengajuan' => $submission->judul,
                    'jenis_pengajuan' => $serviceName,
                    'status' => $firstStep->nama_tahapan,
                    'waktu_pembaruan' => now()->format('d/m/Y H:i') . ' WIB',
                ]);
            }

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Pengajuan berhasil disimpan dan diteruskan ke tahap pertama.',
                'title' => 'Proses Sukses',
                'code' => $code
            ]);
        }
        catch (\Throwable $th)
        {
            DB::rollBack();

            report($th);

            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menyimpan pengajuan.',
                'title' => 'Oopps.. Gagal Memproses Data'
            ], 500);
        }
    }

    public function resubmitPengajuan(Request $request, $id, NotificationService $notificationService)
    {
        $submission = Submission::where('id', $id)->firstOrFail();

        $this->ensureSubmissionAccess($submission);

        abort_unless(
            in_array($submission->submission_state, ['draft', 'rejected'], true)
            && (int) $submission->created_by === (int) Auth::id(),
            403,
            'Pengajuan yang sudah diajukan tidak dapat diubah.'
        );

        $validated = $request->validate([
            'jenis_layanan' => 'required|integer|exists:master_layanan,id',
            'service_type_id' => 'required|integer|exists:master_jenis_dokumen,id',
            'submission_type' => 'required|integer|exists:master_jenis_pengajuan,id',
            'title' => 'required|string|max:255',
            'nama_pemohon' => 'required|string|max:255',
            'email_pemohon' => 'required|email|max:255',
            'applicant_division_id' => 'required|integer|exists:master_divisi,id',
            'scope' => 'nullable|string',
            'document' => 'nullable|file|mimes:pdf,doc,docx|max:10240'
        ]);

        $workflowConfig = DB::table('workflow_configs')
            ->where('division_id', $validated['applicant_division_id'])
            ->where('master_layanan_id', $validated['jenis_layanan'])
            ->first();

        abort_unless($workflowConfig, 422, 'Konfigurasi alur untuk divisi dan layanan tersebut belum tersedia.');

        $firstStep = DB::table('workflow_config_steps')
            ->where('workflow_config_id', $workflowConfig->id)
            ->orderBy('urutan')
            ->first();

        abort_unless($firstStep, 422, 'Konfigurasi alur belum memiliki tahapan.');

        try
        {
            DB::beginTransaction();

            $documentPath = $submission->dokumen_awal;

            if ($request->hasFile('document'))
            {
                $newDocumentPath = $request->file('document')
                    ->store('documents/submissions', 'local');

                if ($documentPath && Storage::disk('local')->exists($documentPath))
                {
                    Storage::disk('local')->delete($documentPath);
                }

                $documentPath = $newDocumentPath;
            }

            Submission::where('id', $id)->update([
                'id_master_layanan' => $validated['jenis_layanan'],
                'jenis_dokumen' => $validated['service_type_id'],
                'tipe_pengajuan' => $validated['submission_type'],
                'judul' => $validated['title'],
                'nama_pemohon' => $validated['nama_pemohon'],
                'email_pemohon' => $validated['email_pemohon'],
                'divisi_pemohon_id' => $validated['applicant_division_id'],
                'workflow_config_id' => $workflowConfig->id,
                'current_workflow_step_id' => $firstStep->id,
                'submission_state' => 'in_progress',
                'ruang_lingkup' => $validated['scope'] ?? null,
                'dokumen_awal' => $documentPath,
                'updated_at' => now()
            ]);

            History::create([
                'id_submission' => $id,
                'activity' => 'Pemohon memperbaiki pengajuan dan mengajukan ulang. Pengajuan diteruskan ke tahap ' . $firstStep->nama_tahapan . '.',
                'status_tujuan' => (string) $firstStep->id,
                'catatan' => null,
                'userid' => Auth::id()
            ]);

            $recipients = $this->workflowStepRecipients(
                $firstStep->menu_group_id,
                $validated['applicant_division_id']
            );

            $notificationUserIds = $recipients->pluck('id')
                ->push((int) Auth::id())
                ->unique()
                ->values()
                ->all();

            $notificationService->sendToUsers(
                $notificationUserIds,
                'Pengajuan Diajukan Ulang',
                'Pengajuan ' . $submission->code . ' telah diperbaiki dan memerlukan tindak lanjut pada tahap ' . $firstStep->nama_tahapan . '.',
                route('workflow.detail-pengajuan', ['id' => $submission->id]),
                $submission->id,
                'WORKFLOW_ASSIGNMENT'
            );

            $emailRecipients = $recipients->pluck('email')
                ->push($validated['email_pemohon'])
                ->filter(function ($email)
                {
                    return filter_var($email, FILTER_VALIDATE_EMAIL);
                })
                ->unique()
                ->values();

            foreach ($emailRecipients as $recipientEmail)
            {
                sendSubmissionStatusEmail($recipientEmail, [
                    'kode_pengajuan' => $submission->code,
                    'judul_pengajuan' => $validated['title'],
                    'jenis_pengajuan' => JenisPengajuan::where('id', $validated['submission_type'])->value('nama_pengajuan') ?: 'Pengajuan',
                    'status' => $firstStep->nama_tahapan,
                    'waktu_pembaruan' => now()->format('d/m/Y H:i') . ' WIB'
                ]);
            }

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Pengajuan berhasil diperbaiki dan diajukan ulang.'
            ]);
        }
        catch (\Throwable $exception)
        {
            DB::rollBack();
            report($exception);

            return response()->json([
                'status' => 'error',
                'message' => 'Gagal mengajukan ulang pengajuan.'
            ], 500);
        }
    }

    public function document($id)
    {
        $submission = Submission::findOrFail($id);
        $this->ensureSubmissionAccess($submission);

        $document = $this->resolveSubmissionDocument($submission->dokumen_awal);

        abort_unless($document, 404, 'Dokumen pengajuan tidak ditemukan.');

        return response()->file($document['full_path']);
    }

    public function downloadDocument($id)
    {
        $submission = Submission::findOrFail($id);
        $this->ensureSubmissionAccess($submission);

        $document = $this->resolveSubmissionDocument($submission->dokumen_awal);

        abort_unless($document, 404, 'Dokumen pengajuan tidak ditemukan.');

        return response()->download(
            $document['full_path'],
            basename($document['path'])
        );
    }

    private function resolveSubmissionDocument($storedPath)
    {
        if (empty($storedPath))
        {
            return null;
        }

        $storedPath = trim($storedPath);

        if (is_file($storedPath))
        {
            return [
                'disk' => null,
                'path' => basename($storedPath),
                'full_path' => $storedPath
            ];
        }

        $path = str_replace('\\', '/', $storedPath);
        $path = ltrim($path, '/');

        if (strpos($path, '..') !== false)
        {
            return null;
        }

        $candidates = [
            [
                'disk' => 'local',
                'path' => $path
            ],
            [
                'disk' => 'public',
                'path' => $path
            ]
        ];

        if (strpos($path, 'storage/') === 0)
        {
            $candidates[] = [
                'disk' => 'public',
                'path' => substr($path, strlen('storage/'))
            ];
        }

        foreach ($candidates as $candidate)
        {
            $disk = Storage::disk($candidate['disk']);

            if ($disk->exists($candidate['path']))
            {
                return [
                    'disk' => $candidate['disk'],
                    'path' => $candidate['path'],
                    'full_path' => $disk->path($candidate['path'])
                ];
            }
        }

        $legacyPaths = [
            public_path($path),
            storage_path('app/public/' . $path),
            storage_path('app/' . $path)
        ];

        foreach ($legacyPaths as $legacyPath)
        {
            if (is_file($legacyPath))
            {
                return [
                    'disk' => null,
                    'path' => $path,
                    'full_path' => $legacyPath
                ];
            }
        }

        return null;
    }

    public function viewSteps()
    {
        return view('contents.workflow.steps', [
            'title' => 'Worksheet Pengajuan'
        ]);
    }

    public function dataSteps()
    {
        $user = Auth::user();

        $query = DB::table('submissions')
            ->join(
                'workflow_config_steps',
                'submissions.current_workflow_step_id',
                '=',
                'workflow_config_steps.id'
            )
            ->leftJoin('master_divisi', 'submissions.divisi_pemohon_id', '=', 'master_divisi.id')
            ->leftJoin('master_jenis_pengajuan', 'submissions.tipe_pengajuan', '=', 'master_jenis_pengajuan.id')
            ->select(
                'submissions.id',
                'submissions.code',
                'submissions.judul',
                'submissions.nama_pemohon',
                'submissions.updated_at',
                'workflow_config_steps.nama_tahapan',
                'master_divisi.nama_divisi',
                'master_jenis_pengajuan.nama_pengajuan'
            )
            ->where('submissions.submission_state', 'in_progress');

        if ((int) $user->role_id !== 1)
        {
            $query->where('submissions.divisi_pemohon_id', $user->id_divisi)
                ->whereExists(function ($accessQuery) use ($user)
                {
                    $accessQuery->select(DB::raw(1))
                        ->from('menu_akses')
                        ->where('menu_akses.userid', $user->user)
                        ->whereColumn('menu_akses.menu_group_id', 'workflow_config_steps.menu_group_id');
                });
        }

        $rows = $query->orderByDesc('submissions.updated_at')->get();

        foreach ($rows as $row)
        {
            $row->updated_label = date('d/m/Y H:i', strtotime($row->updated_at));
            $row->button = '<a class="btn btn-sm btn-primary" href="' . route('workflow.steps.process', $row->id) . '">Buka Pengajuan</a>';
        }

        return response()->json($rows);
    }

    public function processStep($id)
    {
        $submission = DB::table('submissions')
            ->join('workflow_config_steps', 'submissions.current_workflow_step_id', '=', 'workflow_config_steps.id')
            ->leftJoin('master_divisi', 'submissions.divisi_pemohon_id', '=', 'master_divisi.id')
            ->leftJoin('master_jenis_dokumen', 'submissions.jenis_dokumen', '=', 'master_jenis_dokumen.id')
            ->leftJoin('master_jenis_pengajuan', 'submissions.tipe_pengajuan', '=', 'master_jenis_pengajuan.id')
            ->select(
                'submissions.*',
                'workflow_config_steps.nama_tahapan',
                'workflow_config_steps.menu_group_id',
                'workflow_config_steps.allow_document_upload',
                'workflow_config_steps.require_document_upload',
                'master_divisi.nama_divisi',
                'master_jenis_dokumen.nama_dokumen',
                'master_jenis_pengajuan.nama_pengajuan'
            )
            ->where('submissions.id', $id)
            ->where('submissions.submission_state', 'in_progress')
            ->first();

        abort_unless($submission, 404);
        abort_unless($this->canProcessStep($submission), 403);

        $histories = History::where('id_submission', $id)
            ->orderBy('created_at')
            ->get();

        $stepDocuments = DB::table('workflow_step_documents')
            ->join(
                'workflow_config_steps',
                'workflow_config_steps.id',
                '=',
                'workflow_step_documents.workflow_config_step_id'
            )
            ->leftJoin('users', 'users.id', '=', 'workflow_step_documents.uploaded_by')
            ->select(
                'workflow_step_documents.*',
                'workflow_config_steps.nama_tahapan',
                'users.nama as nama_pengunggah'
            )
            ->where('workflow_step_documents.submission_id', $id)
            ->orderBy('workflow_step_documents.created_at')
            ->get();

        return view('contents.workflow.process-step', [
            'title' => 'Proses Pengajuan',
            'submission' => $submission,
            'histories' => $histories,
            'stepDocuments' => $stepDocuments
        ]);
    }

    public function submitStep(Request $request, $id, NotificationService $notificationService)
    {
        $validated = $request->validate([
            'decision' => 'required|in:approve,reject',
            'catatan' => 'nullable|string|max:5000'
        ]);

        $initialSubmission = DB::table('submissions')
            ->where('id', $id)
            ->first();

        abort_unless($initialSubmission, 404);
        abort_unless($initialSubmission->submission_state === 'in_progress', 422);

        $initialStep = DB::table('workflow_config_steps')
            ->where('id', $initialSubmission->current_workflow_step_id)
            ->where('workflow_config_id', $initialSubmission->workflow_config_id)
            ->first();

        abort_unless($initialStep, 422);
        abort_unless($this->canProcessStep((object) array_merge((array) $initialSubmission, [
            'menu_group_id' => $initialStep->menu_group_id
        ])), 403);

        if (
            (int) $initialStep->allow_document_upload !== 1 &&
            $request->hasFile('step_document')
        )
        {
            return response()->json([
                'status' => 'error',
                'message' => 'Upload dokumen tidak tersedia pada tahapan ini.'
            ], 422);
        }

        $request->validate([
            'step_document' => (int) $initialStep->require_document_upload === 1
                ? 'required|file|mimes:pdf,doc,docx|max:10240'
                : 'nullable|file|mimes:pdf,doc,docx|max:10240'
        ]);

        $storedStepDocument = null;
        $uploadedStepDocumentName = null;

        try
        {
            DB::beginTransaction();

            $submission = DB::table('submissions')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            abort_unless($submission, 404);
            abort_unless($submission->submission_state === 'in_progress', 422);

            $currentStep = DB::table('workflow_config_steps')
                ->where('id', $submission->current_workflow_step_id)
                ->where('workflow_config_id', $submission->workflow_config_id)
                ->first();

            abort_unless($currentStep, 422);
            abort_unless($this->canProcessStep((object) array_merge((array) $submission, [
                'menu_group_id' => $currentStep->menu_group_id
            ])), 403);

            if (
                (int) $currentStep->allow_document_upload !== 1 &&
                $request->hasFile('step_document')
            )
            {
                abort(422, 'Upload dokumen tidak tersedia pada tahapan ini.');
            }

            if (
                (int) $currentStep->require_document_upload === 1 &&
                !$request->hasFile('step_document')
            )
            {
                abort(422, 'Dokumen wajib diunggah sebelum tahapan diproses.');
            }

            if ($request->hasFile('step_document'))
            {
                $uploadedFile = $request->file('step_document');
                $uploadedStepDocumentName = substr($uploadedFile->getClientOriginalName(), 0, 255);
                $storedStepDocument = $uploadedFile->store('documents/workflow-steps', 'local');

                DB::table('workflow_step_documents')->insert([
                    'submission_id' => $submission->id,
                    'workflow_config_step_id' => $currentStep->id,
                    'uploaded_by' => Auth::id(),
                    'original_name' => $uploadedStepDocumentName,
                    'file_path' => $storedStepDocument,
                    'mime_type' => $uploadedFile->getClientMimeType(),
                    'file_size' => $uploadedFile->getSize(),
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }

            $nextStep = null;
            $state = 'in_progress';
            $historyTarget = (string) $currentStep->id;
            $activity = 'Tahap ' . $currentStep->nama_tahapan . ' disetujui.';

            if ($validated['decision'] === 'reject')
            {
                $state = 'rejected';
                $historyTarget = 'rejected';
                $activity = 'Pengajuan ditolak pada tahap ' . $currentStep->nama_tahapan . '.';
            }
            else
            {
                $nextStep = DB::table('workflow_config_steps')
                    ->where('workflow_config_id', $submission->workflow_config_id)
                    ->where('urutan', '>', $currentStep->urutan)
                    ->orderBy('urutan')
                    ->first();

                if ($nextStep)
                {
                    $historyTarget = (string) $nextStep->id;
                    $activity .= ' Pengajuan diteruskan ke tahap ' . $nextStep->nama_tahapan . '.';
                }
                else
                {
                    $state = 'completed';
                    $historyTarget = 'completed';
                    $activity .= ' Seluruh tahapan workflow telah selesai.';
                }
            }

            if ($storedStepDocument)
            {
                $activity .= ' Dokumen tahapan diunggah: ' . $uploadedStepDocumentName . '.';
            }

            DB::table('submissions')
                ->where('id', $id)
                ->update([
                    'current_workflow_step_id' => $nextStep ? $nextStep->id : null,
                    'submission_state' => $state,
                    'updated_at' => now()
                ]);

            History::create([
                'id_submission' => $id,
                'activity' => $activity,
                'status_tujuan' => $historyTarget,
                'catatan' => $validated['catatan'] ?? null,
                'userid' => Auth::id()
            ]);

            $recipients = collect();
            $statusLabel = $state === 'completed'
                ? 'Selesai'
                : ($state === 'rejected'
                    ? 'Ditolak'
                    : ($nextStep ? $nextStep->nama_tahapan : 'Dalam Proses'));

            if ($nextStep)
            {
                $recipients = $this->workflowStepRecipients(
                    $nextStep->menu_group_id,
                    $submission->divisi_pemohon_id
                );
            }

            $notificationUserIds = $recipients->pluck('id')
                ->push((int) $submission->created_by)
                ->unique()
                ->values()
                ->all();

            $notificationTitle = $nextStep
                ? 'Tugas Workflow Baru'
                : ($state === 'completed' ? 'Pengajuan Selesai' : 'Pengajuan Ditolak');

            $notificationMessage = $nextStep
                ? 'Pengajuan ' . $submission->code . ' memerlukan tindak lanjut pada tahap ' . $nextStep->nama_tahapan . '.'
                : 'Pengajuan ' . $submission->code . ' telah ' . strtolower($statusLabel) . '.';

            $notificationService->sendToUsers(
                $notificationUserIds,
                $notificationTitle,
                $notificationMessage,
                route('workflow.detail-pengajuan', ['id' => $submission->id]),
                $submission->id,
                'WORKFLOW_ASSIGNMENT'
            );

            $serviceName = DB::table('master_jenis_pengajuan')
                ->where('id', $submission->tipe_pengajuan)
                ->value('nama_pengajuan') ?: 'Pengajuan';

            $emailRecipients = $recipients->pluck('email')
                ->push($submission->email_pemohon)
                ->filter(function ($email)
                {
                    return filter_var($email, FILTER_VALIDATE_EMAIL);
                })
                ->unique()
                ->values();

            foreach ($emailRecipients as $recipientEmail)
            {
                sendSubmissionStatusEmail($recipientEmail, [
                    'kode_pengajuan' => $submission->code,
                    'judul_pengajuan' => $submission->judul,
                    'jenis_pengajuan' => $serviceName,
                    'status' => $statusLabel,
                    'waktu_pembaruan' => now()->format('d/m/Y H:i') . ' WIB',
                ]);
            }

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => $state === 'completed'
                    ? 'Pengajuan telah menyelesaikan seluruh tahapan.'
                    : ($state === 'rejected' ? 'Pengajuan telah ditolak.' : 'Pengajuan diteruskan ke tahap berikutnya.')
            ]);
        }
        catch (\Symfony\Component\HttpKernel\Exception\HttpException $exception)
        {
            DB::rollBack();

            if ($storedStepDocument)
            {
                Storage::disk('local')->delete($storedStepDocument);
            }

            return response()->json([
                'status' => 'error',
                'message' => $exception->getMessage()
            ], $exception->getStatusCode());
        }
        catch (\Throwable $exception)
        {
            DB::rollBack();

            if ($storedStepDocument)
            {
                Storage::disk('local')->delete($storedStepDocument);
            }

            report($exception);

            return response()->json([
                'status' => 'error',
                'message' => 'Gagal memproses tahapan workflow.'
            ], 500);
        }
    }

    public function viewStepDocument($id)
    {
        $document = DB::table('workflow_step_documents')
            ->where('id', $id)
            ->first();

        abort_unless($document, 404, 'Dokumen tahapan tidak ditemukan.');

        $submission = Submission::findOrFail($document->submission_id);
        $this->ensureSubmissionAccess($submission);

        abort_unless(
            Storage::disk('local')->exists($document->file_path),
            404,
            'File dokumen tidak ditemukan.'
        );

        return response()->file(
            Storage::disk('local')->path($document->file_path)
        );
    }

    public function downloadStepDocument($id)
    {
        $document = DB::table('workflow_step_documents')
            ->where('id', $id)
            ->first();

        abort_unless($document, 404, 'Dokumen tahapan tidak ditemukan.');

        $submission = Submission::findOrFail($document->submission_id);
        $this->ensureSubmissionAccess($submission);

        abort_unless(
            Storage::disk('local')->exists($document->file_path),
            404,
            'File dokumen tidak ditemukan.'
        );

        return response()->download(
            Storage::disk('local')->path($document->file_path),
            $document->original_name
        );
    }

    private function ensureSubmissionAccess($submission)
    {
        $user = Auth::user();

        if ((int) $user->role_id === 1)
        {
            return;
        }

        if (
            (int) $user->id !== (int) $submission->created_by &&
            (int) $user->id_divisi !== (int) $submission->divisi_pemohon_id
        )
        {
            abort(403);
        }
    }

    private function canProcessStep($submission)
    {
        $user = Auth::user();

        if ((int) $user->role_id === 1)
        {
            return true;
        }

        if ((int) $user->id_divisi !== (int) $submission->divisi_pemohon_id)
        {
            return false;
        }

        return DB::table('menu_akses')
            ->where('userid', $user->user)
            ->where('menu_group_id', $submission->menu_group_id)
            ->exists();
    }

    private function workflowStepRecipients($menuGroupId, $divisionId)
    {
        return DB::table('users')
            ->leftJoin('menu_akses', 'menu_akses.userid', '=', 'users.user')
            ->where('users.is_active', 1)
            ->where(function ($query) use ($menuGroupId, $divisionId)
            {
                $query->where('users.role_id', 1)
                    ->orWhere(function ($accessQuery) use ($menuGroupId, $divisionId)
                    {
                        $accessQuery->where('users.id_divisi', $divisionId)
                            ->where('menu_akses.menu_group_id', $menuGroupId);
                    });
            })
            ->select('users.id', 'users.email')
            ->distinct()
            ->get();
    }

}