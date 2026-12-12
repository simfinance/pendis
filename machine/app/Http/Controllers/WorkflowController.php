<?php

namespace App\Http\Controllers;

use Auth;
use App\User;
use App\History;
use App\Submission;
use App\MasterSmtpConfig;
use App\JenisDokumen;
use App\VerifikasiOkh;
use App\MasterLayanan;
use App\LegalDrafting;
use App\JenisPengajuan;
use App\ReviewSubstansi;
use App\ApprovalPimpinan;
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
            ->map(function ($configs) {
                return $configs->pluck('division_id')
                    ->map(function ($divisionId) {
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

        return view('contents.workflow.pengajuan', compact(
            'title',
            'divisi',
            'jenis_dokumen',
            'jenis_pengajuan',
            'jenis_layanan',
            'workflowConfigMap'
        ));
    }

    public function viewVerifikasi()
    {
        $title              = "Verifikasi OKH";
        $divisi             = DB::table('master_divisi')->orderBy('nama_divisi')->get();
        $jenis_dokumen      = JenisDokumen::where('is_deleted', 0)->get();
        $jenis_pengajuan    = JenisPengajuan::where('is_deleted', 0)->get();

        return view('contents.workflow.verifikasi-okh', compact('title', 'divisi', 'jenis_dokumen', 'jenis_pengajuan'));
    }

    public function viewReviewSubstansi()
    {
        $title              = "Reviu Substansi";
        $divisi = DB::table('master_divisi')->orderBy('nama_divisi')->get();
        $jenis_dokumen      = JenisDokumen::where('is_deleted', 0)->get();
        $jenis_pengajuan    = JenisPengajuan::where('is_deleted', 0)->get();

        return view('contents.workflow.review-substansi', compact('title', 'divisi', 'jenis_dokumen', 'jenis_pengajuan'));
    }

    public function viewLegalDrafting()
    {
        $title              = "Legal Drafting";
        $divisi = DB::table('master_divisi')->orderBy('nama_divisi')->get();
        $jenis_dokumen      = JenisDokumen::where('is_deleted', 0)->get();
        $jenis_pengajuan    = JenisPengajuan::where('is_deleted', 0)->get();

        return view('contents.workflow.legal-drafting', compact('title', 'divisi', 'jenis_dokumen', 'jenis_pengajuan'));
    }

    public function viewApprovalPimpinan()
    {
        $title              = "Approval Pimpinan";
        $divisi = DB::table('master_divisi')->orderBy('nama_divisi')->get();
        $jenis_dokumen      = JenisDokumen::where('is_deleted', 0)->get();
        $jenis_pengajuan    = JenisPengajuan::where('is_deleted', 0)->get();

        return view('contents.workflow.approval-pimpinan', compact('title', 'divisi', 'jenis_dokumen', 'jenis_pengajuan'));
    }

    public function detailPengajuan($id)
    {
        $submission = Submission::select(
            'submissions.*',
            'master_jenis_dokumen.nama_dokumen',
            'master_jenis_dokumen.nama_dokumen as nama_dokumen',
            'master_jenis_pengajuan.nama_pengajuan',
            DB::raw("COALESCE(master_divisi.nama_divisi, CONCAT(submissions.unit_pemohon, ' (data lama)')) AS nama_divisi_pemohon")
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

        if (!$submission) {
            abort(404);
        }

        $histories  = History::where(['id_submission' => $id])->orderBy('created_at', 'desc')->get();

        return view('contents.workflow.detail-pengajuan', [
            'title'      => 'Detail Pengajuan',
            'histories'  => $histories,
            'submission' => $submission
        ]);
    }

    public function viewVerifikasiPengajuan($id)
    {
        $submission = Submission::select(
            'submissions.*',
            'master_jenis_dokumen.nama_dokumen',
            'master_jenis_pengajuan.nama_pengajuan',
            DB::raw("COALESCE(master_divisi.nama_divisi, CONCAT(submissions.unit_pemohon, ' (data lama)')) AS nama_divisi_pemohon")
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

        if (!$submission) {
            abort(404);
        }

        $histories  = History::where(['id_submission' => $id])->orderBy('created_at', 'desc')->get();

        return view('contents.workflow.proses-verifikasi-okh', [
            'title'      => 'Verifikasi OKH',
            'histories'  => $histories,
            'submission' => $submission
        ]);
    }

    public function viewProsesReviewSubstansi($id)
    {
        $submission = Submission::select(
            'submissions.*',
            'master_jenis_dokumen.nama_dokumen',
            'master_jenis_pengajuan.nama_pengajuan',
            DB::raw("COALESCE(master_divisi.nama_divisi, CONCAT(submissions.unit_pemohon, ' (data lama)')) AS nama_divisi_pemohon")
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

        if (!$submission) {
            abort(404);
        }

        $histories          = History::where(['id_submission' => $id])->orderBy('created_at', 'desc')->get();
        $data_verifikasi    = VerifikasiOkh::where(['id_submission' => $id, 'status' => 1])->first();

        return view('contents.workflow.proses-review-substansi', [
            'title'             => 'Review Substansi',
            'histories'         => $histories,
            'submission'        => $submission,
            'data_verifikasi'   => $data_verifikasi
        ]);
    }

    public function viewProsesLegalDrafting($id)
    {
        $submission = Submission::select(
            'submissions.*',
            'master_jenis_dokumen.nama_dokumen',
            'master_jenis_pengajuan.nama_pengajuan',
            DB::raw("COALESCE(master_divisi.nama_divisi, CONCAT(submissions.unit_pemohon, ' (data lama)')) AS nama_divisi_pemohon")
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

        if (!$submission) {
            abort(404);
        }

        $histories              = History::where(['id_submission' => $id])->orderBy('created_at', 'desc')->get();
        $data_verifikasi        = VerifikasiOkh::where(['id_submission' => $id, 'status' => 1])->first();
        $data_review_substansi  = ReviewSubstansi::where(['id_submission' => $id, 'status' => 1])->first();

        return view('contents.workflow.proses-legal-drafting', [
            'title'                 => 'Legal Drafting',
            'histories'             => $histories,
            'submission'            => $submission,
            'data_verifikasi'       => $data_verifikasi,
            'data_review_substansi' => $data_review_substansi
        ]);
    }

    public function viewProsesApprovalPimpinan($id)
    {
        $submission = Submission::select(
            'submissions.*',
            'master_jenis_dokumen.nama_dokumen',
            'master_jenis_pengajuan.nama_pengajuan',
            DB::raw("COALESCE(master_divisi.nama_divisi, CONCAT(submissions.unit_pemohon, ' (data lama)')) AS nama_divisi_pemohon")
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

        if (!$submission) {
            abort(404);
        }

        $histories              = History::where(['id_submission' => $id])->orderBy('created_at', 'desc')->get();
        $data_verifikasi        = VerifikasiOkh::where(['id_submission' => $id, 'status' => 1])->first();
        $data_review_substansi  = ReviewSubstansi::where(['id_submission' => $id, 'status' => 1])->first();
        $data_legal             = LegalDrafting::where(['id_submission' => $id, 'status' => 1])->first();

        return view('contents.workflow.proses-approval-pimpinan', [
            'title'                 => 'Approval Pimpinan',
            'histories'             => $histories,
            'submission'            => $submission,
            'data_verifikasi'       => $data_verifikasi,
            'data_review_substansi' => $data_review_substansi,
            'data_legal'            => $data_legal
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

        if ((int) Auth::user()->role_id !== 1) {
            $query->where('submissions.created_by', Auth::id());
        }

        if ($request->filled('status')) {
            $query->where('submissions.submission_state', $request->status);
        }

        if ($request->filled('divisi_pemohon_id')) {
            $query->where('submissions.divisi_pemohon_id', $request->divisi_pemohon_id);
        }

        if ($request->filled('jenis_dokumen')) {
            $query->where('submissions.jenis_dokumen', $request->jenis_dokumen);
        }

        $data = $query->orderByDesc('submissions.updated_at')->get();

        foreach ($data as $value) {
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

        if (!$workflowConfig) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kombinasi Divisi Pemohon dan Jenis Layanan belum memiliki konfigurasi alur.'
            ], 422);
        }

        $firstStep = DB::table('workflow_config_steps')
            ->where('workflow_config_id', $workflowConfig->id)
            ->orderBy('urutan')
            ->first();

        if (!$firstStep) {
            return response()->json([
                'status' => 'error',
                'message' => 'Konfigurasi alur belum memiliki tahapan.'
            ], 422);
        }

        try {
            DB::beginTransaction();

            $documentPath = null;

            if ($request->hasFile('document')) {
                $documentPath = $request->file('document')
                    ->store('documents/submissions', 'public');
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

            $recipients = DB::table('users')
                ->join('menu_akses', 'menu_akses.userid', '=', 'users.user')
                ->where('users.is_active', 1)
                ->where('users.id_divisi', $submission->divisi_pemohon_id)
                ->where('menu_akses.menu_group_id', $firstStep->menu_group_id)
                ->select('users.id', 'users.email')
                ->get();

            $recipientIds = $recipients->pluck('id')->all();

            $notificationService->sendToUsers(
                $recipientIds,
                'Pengajuan Baru',
                'Pengajuan ' . $submission->code . ' memerlukan tindak lanjut pada tahap ' . $firstStep->nama_tahapan . '.',
                route('workflow.steps'),
                $submission->id,
                'WORKFLOW_ASSIGNMENT'
            );

            $serviceName = DB::table('master_jenis_pengajuan')
                ->where('id', $submission->tipe_pengajuan)
                ->value('nama_pengajuan') ?: 'Pengajuan';

            foreach ($recipients as $recipient) {
                sendSubmissionStatusEmail($recipient->email, [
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
        } catch (\Throwable $th) {
            DB::rollBack();

            report($th);

            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menyimpan pengajuan.',
                'title' => 'Oopps.. Gagal Memproses Data'
            ], 500);
        }
    }

    public function updateStatus(Request $request, NotificationService $notificationService)
    {
        try {
            Submission::where('id', $request->id)->update(['status' => $request->status]);

            $data_status    = Status::where('id', $request->status)->first();

            recordHistory($request->id, "Mengubah status pengajuan menjadi: " . $data_status->nama_status, $request->status, "", Auth::user()->id);

            if ((int) $request->status === 1) {

                // Sesuaikan role_id dengan role Verifikator OKH
                $verifikatorIds = User::where('role_id', 3)->orWhere('role_id', 1)
                    ->pluck('id')
                    ->toArray();

                $submission = Submission::where('id', $request->id)->first();

                sendSubmissionStatusEmail($submission->email_mitra, [
                    'kode_pengajuan'  => $submission->code,
                    'judul_pengajuan' => $submission->judul,
                    'jenis_pengajuan' => $submission->tipe_pengajuan,
                    'status'          => "Pengajuan Baru",
                    'waktu_pembaruan' => now()->format('d/m/Y H:i') . ' WIB',
                ]);

                $notificationService->sendToUsers(
                    $verifikatorIds,
                    'Pengajuan Baru',
                    'Pengajuan ' . $submission->code . ' memerlukan verifikasi OKH.',
                    route('workflow.detail-pengajuan', [
                        'id' => $submission->id
                    ]),
                    $submission->id,
                    'PENGAJUAN_BARU'
                );
            }

            return response()->json([
                'status'    => 'success',
                'message'   => 'Pengajuan berhasil disimpan',
                'title'     => 'Proses Sukses'
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status'    => 'error',
                'message'   => $th->getMessage(),
                'title'     => 'Oopps.. Gagal Memproses Data'
            ], 500);
        }
    }

    public function dataVerifikasiOKH(Request $request)
    {
        $data = Submission::select(
            'submissions.*',
            'master_jenis_dokumen.nama_dokumen',
            DB::raw("COALESCE(master_divisi.nama_divisi, CONCAT(submissions.unit_pemohon, ' (data lama)')) AS nama_divisi_pemohon")
        )
            ->leftJoin(
                'master_jenis_dokumen',
                'submissions.jenis_dokumen',
                '=',
                'master_jenis_dokumen.id'
            )
            ->leftJoin(
                'master_divisi',
                'submissions.divisi_pemohon_id',
                '=',
                'master_divisi.id'
            )
            ->where('submissions.status', 1);

        if ($request->filled('status')) {
            $data->where(
                'submissions.status',
                $request->status
            );
        }

        if ($request->filled('jenis_dokumen')) {
            $data->where(
                'submissions.jenis_dokumen',
                $request->jenis_dokumen
            );
        }

        if ($request->filled('divisi_pemohon_id')) {
            $data->where(
                'submissions.divisi_pemohon_id',
                $request->divisi_pemohon_id
            );
        }

        $data = $data->orderBy('submissions.updated_at', 'desc')
            ->get();

        $i = 0;

        foreach ($data as $value) {
            $btn = '<a href="' .
                route('workflow.proses-verifikasi-okh', ['id' => $value->id]) .
                '" class="btn btn-sm btn-primary">
                <i class="fas fa-search mr-1"></i>
                Periksa
            </a>';

            $status_style = '<span style="
            color: ' . $value->color . ';
            background-color: ' . $value->color . '20;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        ">' . $value->nama_status . '</span>';

            $data[$i]->btn = $btn;
            $data[$i]->status_style = $status_style;
            $data[$i]->last_updated =
                date("d/m/Y H:i", strtotime($value->updated_at));

            $i++;
        }

        return response()->json($data);
    }

    public function dataReviewSubstansi(Request $request)
    {
        $data = Submission::select(
            'submissions.*',
            'master_jenis_dokumen.nama_dokumen',
            DB::raw("COALESCE(master_divisi.nama_divisi, CONCAT(submissions.unit_pemohon, ' (data lama)')) AS nama_divisi_pemohon")
        )
            ->leftJoin(
                'master_jenis_dokumen',
                'submissions.jenis_dokumen',
                '=',
                'master_jenis_dokumen.id'
            )
            ->leftJoin(
                'master_divisi',
                'submissions.divisi_pemohon_id',
                '=',
                'master_divisi.id'
            )
            ->where('submissions.status', 2);

        if ($request->filled('status')) {
            $data->where(
                'submissions.status',
                $request->status
            );
        }

        if ($request->filled('jenis_dokumen')) {
            $data->where(
                'submissions.jenis_dokumen',
                $request->jenis_dokumen
            );
        }

        if ($request->filled('divisi_pemohon_id')) {
            $data->where(
                'submissions.divisi_pemohon_id',
                $request->divisi_pemohon_id
            );
        }

        $data = $data->orderBy('submissions.updated_at', 'desc')
            ->get();

        $i = 0;

        foreach ($data as $value) {
            $btn = '<a href="' .
                route('workflow.proses-review-substansi', ['id' => $value->id]) .
                '" class="btn btn-sm btn-primary">
                <i class="fas fa-search mr-1"></i>
                Periksa
            </a>';

            $status_style = '<span style="
            color: ' . $value->color . ';
            background-color: ' . $value->color . '20;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        ">' . $value->nama_status . '</span>';

            $data[$i]->btn = $btn;
            $data[$i]->status_style = $status_style;
            $data[$i]->last_updated =
                date("d/m/Y H:i", strtotime($value->updated_at));

            $i++;
        }

        return response()->json($data);
    }

    public function dataLegalDrafting(Request $request)
    {
        $data = Submission::select(
            'submissions.*',
            'master_jenis_dokumen.nama_dokumen',
            DB::raw("COALESCE(master_divisi.nama_divisi, CONCAT(submissions.unit_pemohon, ' (data lama)')) AS nama_divisi_pemohon")
        )
            ->leftJoin(
                'master_jenis_dokumen',
                'submissions.jenis_dokumen',
                '=',
                'master_jenis_dokumen.id'
            )
            ->leftJoin(
                'master_divisi',
                'submissions.divisi_pemohon_id',
                '=',
                'master_divisi.id'
            )
            ->where('submissions.status', 3);

        if ($request->filled('status')) {
            $data->where(
                'submissions.status',
                $request->status
            );
        }

        if ($request->filled('jenis_dokumen')) {
            $data->where(
                'submissions.jenis_dokumen',
                $request->jenis_dokumen
            );
        }

        if ($request->filled('divisi_pemohon_id')) {
            $data->where(
                'submissions.divisi_pemohon_id',
                $request->divisi_pemohon_id
            );
        }

        $data = $data->orderBy('submissions.updated_at', 'desc')
            ->get();

        $i = 0;

        foreach ($data as $value) {
            $btn = '<a href="' .
                route('workflow.proses-legal-drafting', ['id' => $value->id]) .
                '" class="btn btn-sm btn-primary">
                <i class="fas fa-search mr-1"></i>
                Periksa
            </a>';

            $status_style = '<span style="
            color: ' . $value->color . ';
            background-color: ' . $value->color . '20;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        ">' . $value->nama_status . '</span>';

            $data[$i]->btn = $btn;
            $data[$i]->status_style = $status_style;
            $data[$i]->last_updated =
                date("d/m/Y H:i", strtotime($value->updated_at));

            $i++;
        }

        return response()->json($data);
    }

    public function dataApprovalPimpinan(Request $request)
    {
        $data = Submission::select(
            'submissions.*',
            'master_jenis_dokumen.nama_dokumen',
            DB::raw("COALESCE(master_divisi.nama_divisi, CONCAT(submissions.unit_pemohon, ' (data lama)')) AS nama_divisi_pemohon")
        )
            ->leftJoin(
                'master_jenis_dokumen',
                'submissions.jenis_dokumen',
                '=',
                'master_jenis_dokumen.id'
            )
            ->leftJoin(
                'master_divisi',
                'submissions.divisi_pemohon_id',
                '=',
                'master_divisi.id'
            )
            ->where('submissions.status', 3);

        if ($request->filled('status')) {
            $data->where(
                'submissions.status',
                $request->status
            );
        }

        if ($request->filled('jenis_dokumen')) {
            $data->where(
                'submissions.jenis_dokumen',
                $request->jenis_dokumen
            );
        }

        if ($request->filled('divisi_pemohon_id')) {
            $data->where(
                'submissions.divisi_pemohon_id',
                $request->divisi_pemohon_id
            );
        }

        $data = $data->orderBy('submissions.updated_at', 'desc')
            ->get();

        $i = 0;

        foreach ($data as $value) {
            $btn = '<a href="' .
                route('workflow.proses-approval-pimpinan', ['id' => $value->id]) .
                '" class="btn btn-sm btn-primary">
                <i class="fas fa-search mr-1"></i>
                Periksa
            </a>';

            $status_style = '<span style="
            color: ' . $value->color . ';
            background-color: ' . $value->color . '20;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        ">' . $value->nama_status . '</span>';

            $data[$i]->btn = $btn;
            $data[$i]->status_style = $status_style;
            $data[$i]->last_updated =
                date("d/m/Y H:i", strtotime($value->updated_at));

            $i++;
        }

        return response()->json($data);
    }
    public function submitVerifikasiOKH(Request $request, $id, NotificationService $notificationService)
    {
        try
        {
            $request->validate([
                'hasil_verifikasi'   => 'required',
                'catatan'            => 'nullable|string',
                'dokumen_verifikasi' => 'nullable|file|mimes:pdf,doc,docx|max:10240'
            ]);

            $submission = Submission::findOrFail($id);

            /*
            * Hanya pengajuan yang sudah dikirim
            * yang dapat diproses dalam Verifikasi OKH.
            */
            if ($submission->status != 1)
            {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Pengajuan tidak dapat diproses karena statusnya sudah berubah.'
                ], 403);
            }


            /*
            * Upload dokumen verifikasi jika ada.
            */
            $documentVerifikasi = null;

            if ($request->hasFile('dokumen_verifikasi'))
            {
                $file = $request->file('dokumen_verifikasi');

                $documentVerifikasi = $file->store(
                    'documents/verifikasi',
                    'public'
                );
            }
            
            if($request->hasil_verifikasi == "disetujui")
            {
                $status         = 1;
                $next_status    = 2;
                recordHistory($request->id, "Pengajuan selesai diverifikasi OKH dan dilanjutkan untuk di reviu substansi.", 2, $request->catatan, Auth::user()->id);
            }
            else if($request->hasil_verifikasi == "ditolak")
            {
                $status         = 0;
                $next_status    = 0;
                recordHistory($request->id, "Pengajuan selesai diverifikasi OKH dan dikembalikan agar diperbaiki sesuai catatan.", 2, $request->catatan, Auth::user()->id);
            }


            /*
            * Update status pengajuan.
            */
            $submission->update([
                'status'    => $next_status
            ]);

            if ((int) $status === 1) {

                // Sesuaikan role_id dengan role Reviu
                $verifikatorIds = User::where('role_id', 4)->orWhere('role_id', 1)
                    ->pluck('id')
                    ->toArray();

                sendSubmissionStatusEmail($submission->email_mitra, [
                    'kode_pengajuan'  => $submission->code,
                    'judul_pengajuan' => $submission->judul,
                    'jenis_pengajuan' => $submission->tipe_pengajuan,
                    'status'          => "Reviu",
                    'waktu_pembaruan' => now()->format('d/m/Y H:i') . ' WIB',
                ]);

                $notificationService->sendToUsers(
                    $verifikatorIds,
                    'Reviu',
                    'Pengajuan ' . $submission->code . ' memerlukan Reviu.',
                    route('workflow.detail-pengajuan', [
                        'id' => $submission->id
                    ]),
                    $submission->id,
                    'Reviu'
                );
            }

            VerifikasiOkh::create([
                'id_submission' =>  $id,
                'status'        => $status,
                'catatan'       => $request->catatan,
                'lampiran'      => $documentVerifikasi,
                'created_by'    => Auth::user()->id
            ]);


            return response()->json([
                'status'  => 'success',
                'message' => 'Verifikasi OKH Selesai dilakukan!',
                'title'   => 'Proses Sukses'
            ]);
        }
        catch (\Throwable $th)
        {
            return response()->json([
                'status'  => 'error',
                'message' => $th->getMessage(),
                'title'   => 'Oopps.. Gagal Memproses Data'
            ], 500);
        }
    }

    public function submitReviewSubstansi(Request $request, $id, NotificationService $notificationService)
    {
        try
        {
            $request->validate([
                'hasil_review'   => 'required',
                'catatan'            => 'nullable|string',
                'dokumen_review' => 'nullable|file|mimes:pdf,doc,docx|max:10240'
            ]);

            $submission = Submission::findOrFail($id);

            /*
            * Hanya pengajuan yang sudah diverifikasi
            * yang dapat diproses dalam Reviu.
            */
            if ($submission->status != 2)
            {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Pengajuan tidak dapat diproses karena statusnya sudah berubah.'
                ], 403);
            }


            /*
            * Upload dokumen review jika ada.
            */
            $documentVerifikasi = null;

            if ($request->hasFile('dokumen_review'))
            {
                $file = $request->file('dokumen_review');

                $documentVerifikasi = $file->store(
                    'documents/review',
                    'public'
                );
            }
            
            if($request->hasil_review == "disetujui")
            {
                $status         = 1;
                $next_status    = 3;
                recordHistory($request->id, "Pengajuan selesai direviu substansi dan dilanjutkan untuk proses di Approval Pimpinan.", 3, $request->catatan, Auth::user()->id);
            }
            else if($request->hasil_review == "ditolak")
            {
                $status         = 0;
                $next_status    = 1;
                recordHistory($request->id, "Pengajuan selesai direviu substansi dan dikembalikan agar diperbaiki sesuai catatan.", 3, $request->catatan, Auth::user()->id);
            }


            /*
            * Update status pengajuan.
            */
            $submission->update([
                'status'    => $next_status
            ]);

            if ((int) $status === 1) {

                // Sesuaikan role_id dengan role Pimpinan
                $verifikatorIds = User::where('role_id', 5)->orWhere('role_id', 1)
                    ->pluck('id')
                    ->toArray();

                sendSubmissionStatusEmail($submission->email_mitra, [
                    'kode_pengajuan'  => $submission->code,
                    'judul_pengajuan' => $submission->judul,
                    'jenis_pengajuan' => $submission->tipe_pengajuan,
                    'status'          => "Approval Pimpinan",
                    'waktu_pembaruan' => now()->format('d/m/Y H:i') . ' WIB',
                ]);

                $notificationService->sendToUsers(
                    $verifikatorIds,
                    'Approval Pimpinan',
                    'Pengajuan ' . $submission->code . ' memerlukan approval pimpinan.',
                    route('workflow.detail-pengajuan', [
                        'id' => $submission->id
                    ]),
                    $submission->id,
                    'Approval'
                );
            }

            ReviewSubstansi::create([
                'id_submission' => $id,
                'status'        => $status,
                'catatan'       => $request->catatan,
                'lampiran'      => $documentVerifikasi,
                'created_by'    => Auth::user()->id
            ]);


            return response()->json([
                'status'  => 'success',
                'message' => 'Reviu Substansi Selesai dilakukan!',
                'title'   => 'Proses Sukses'
            ]);
        }
        catch (\Throwable $th)
        {
            return response()->json([
                'status'  => 'error',
                'message' => $th->getMessage(),
                'title'   => 'Oopps.. Gagal Memproses Data'
            ], 500);
        }
    }

    public function submitLegalDrafting(Request $request, $id)
    {
        try
        {
            $request->validate([
                'hasil_drafting'    => 'required',
                'catatan'           => 'nullable|string',
                'dokumen_legal'     => 'nullable|file|mimes:pdf,doc,docx|max:10240'
            ]);

            $submission = Submission::findOrFail($id);

            /*
            * Hanya pengajuan yang sudah direviu
            * yang dapat diproses dalam Legal drafting.
            */
            if ($submission->status != 3)
            {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Pengajuan tidak dapat diproses karena statusnya sudah berubah.'
                ], 403);
            }


            /*
            * Upload dokumen legal jika ada.
            */
            $documentLegal = null;

            if ($request->hasFile('dokumen_legal'))
            {
                $file = $request->file('dokumen_legal');

                $documentLegal = $file->store(
                    'documents/legal',
                    'public'
                );
            }
            
            if($request->hasil_drafting == "disetujui")
            {
                $status         = 1;
                $next_status    = 4;
                recordHistory($request->id, "Pengajuan selesai legal drafting dan dilanjutkan untuk proses approval pimpinan.", 4, $request->catatan, Auth::user()->id);
            }
            else if($request->hasil_drafting == "ditolak")
            {
                $status         = 0;
                $next_status    = 2;
                recordHistory($request->id, "Pengajuan selesai legal drafting dan dikembalikan agar diperbaiki sesuai catatan.", 4, $request->catatan, Auth::user()->id);
            }


            /*
            * Update status pengajuan.
            */
            $submission->update([
                'status'    => $next_status
            ]);

            LegalDrafting::create([
                'id_submission' => $id,
                'status'        => $status,
                'catatan'       => $request->catatan,
                'lampiran'      => $documentLegal,
                'created_by'    => Auth::user()->id
            ]);


            return response()->json([
                'status'  => 'success',
                'message' => 'Legal Drafting Selesai dilakukan!',
                'title'   => 'Proses Sukses'
            ]);
        }
        catch (\Throwable $th)
        {
            return response()->json([
                'status'  => 'error',
                'message' => $th->getMessage(),
                'title'   => 'Oopps.. Gagal Memproses Data'
            ], 500);
        }
    }

    public function submitApprovalPimpinan(Request $request, $id)
    {
        try
        {
            $request->validate([
                'hasil_approval'    => 'required',
                'catatan'           => 'nullable|string',
                'dokumen_approval'  => 'nullable|file|mimes:pdf,doc,docx|max:10240'
            ]);

            $submission = Submission::findOrFail($id);

            /*
            * Hanya pengajuan yang sudah diproses legal drafting
            * yang dapat diproses dalam Approval.
            */
            if ($submission->status != 3)
            {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Pengajuan tidak dapat diproses karena statusnya sudah berubah.'
                ], 403);
            }


            /*
            * Upload dokumen approval jika ada.
            */
            $documentApproval = null;

            if ($request->hasFile('dokumen_approval'))
            {
                $file = $request->file('dokumen_approval');

                $documentApproval = $file->store(
                    'documents/approval',
                    'public'
                );
            }
            
            if($request->hasil_approval == "disetujui")
            {
                $status         = 1;
                $next_status    = 4;
                recordHistory($request->id, "Pengajuan selesai approval pimpinan dan dilanjutkan untuk diterbitkan dalam repository.", 4, $request->catatan, Auth::user()->id);
            }
            else if($request->hasil_approval == "ditolak")
            {
                $status         = 0;
                $next_status    = 2;
                recordHistory($request->id, "Pengajuan selesai approval pimpinan dan dikembalikan agar diperbaiki sesuai catatan.", 4, $request->catatan, Auth::user()->id);
            }


            /*
            * Update status pengajuan.
            */
            $submission->update([
                'status'    => $next_status
            ]);

            if ((int) $status === 1) {

                // Sesuaikan role_id dengan role Pimpinan
                sendSubmissionStatusEmail($submission->email_mitra, [
                    'kode_pengajuan'  => $submission->code,
                    'judul_pengajuan' => $submission->judul,
                    'jenis_pengajuan' => $submission->tipe_pengajuan,
                    'status'          => "Disetujui/Selesai",
                    'waktu_pembaruan' => now()->format('d/m/Y H:i') . ' WIB',
                ]);
            }

            ApprovalPimpinan::create([
                'id_submission' => $id,
                'status'        => $status,
                'catatan'       => $request->catatan,
                'lampiran'      => $documentApproval,
                'created_by'    => Auth::user()->id
            ]);


            return response()->json([
                'status'  => 'success',
                'message' => 'Approval Pimpinan Selesai dilakukan!',
                'title'   => 'Proses Sukses'
            ]);
        }
        catch (\Throwable $th)
        {
            return response()->json([
                'status'  => 'error',
                'message' => $th->getMessage(),
                'title'   => 'Oopps.. Gagal Memproses Data'
            ], 500);
        }
    }

    public function document($id)
    {
        $submission = Submission::findOrFail($id);

        if (!$submission->dokumen_awal) {
            abort(404);
        }

        $path = $submission->dokumen_awal;

        if (!Storage::disk('public')->exists($path)) {
            abort(404);
        }

        $fullPath = Storage::disk('public')->path($path);

        return response()->file($fullPath);
    }

    public function downloadDocument($id)
    {
        $submission = Submission::findOrFail($id);

        if (!$submission->dokumen_awal) {
            abort(404);
        }

        $path = $submission->dokumen_awal;

        if (!Storage::disk('public')->exists($path)) {
            abort(404);
        }

        return Storage::disk('public')->download(
            $path,
            basename($path)
        );
    }

    public function documentVerifikasi($id)
    {
        $submission = VerifikasiOkh::findOrFail($id);

        if (!$submission->lampiran) {
            abort(404);
        }

        $path = $submission->lampiran;

        if (!Storage::disk('public')->exists($path)) {
            abort(404);
        }

        $fullPath = Storage::disk('public')->path($path);

        return response()->file($fullPath);
    }

    public function downloadDocumentVerifikasi($id)
    {
        $submission = VerifikasiOkh::findOrFail($id);

        if (!$submission->lampiran) {
            abort(404);
        }

        $path = $submission->lampiran;

        if (!Storage::disk('public')->exists($path)) {
            abort(404);
        }

        return Storage::disk('public')->download(
            $path,
            basename($path)
        );
    }

    public function documentReview($id)
    {
        $submission = ReviewSubstansi::findOrFail($id);

        if (!$submission->lampiran) {
            abort(404);
        }

        $path = $submission->lampiran;

        if (!Storage::disk('public')->exists($path)) {
            abort(404);
        }

        $fullPath = Storage::disk('public')->path($path);

        return response()->file($fullPath);
    }

    public function downloadDocumentReview($id)
    {
        $submission = ReviewSubstansi::findOrFail($id);

        if (!$submission->lampiran) {
            abort(404);
        }

        $path = $submission->lampiran;

        if (!Storage::disk('public')->exists($path)) {
            abort(404);
        }

        return Storage::disk('public')->download(
            $path,
            basename($path)
        );
    }

    public function documentLegalDrafting($id)
    {
        $submission = LegalDrafting::findOrFail($id);

        if (!$submission->lampiran) {
            abort(404);
        }

        $path = $submission->lampiran;

        if (!Storage::disk('public')->exists($path)) {
            abort(404);
        }

        $fullPath = Storage::disk('public')->path($path);

        return response()->file($fullPath);
    }

    public function downloadDocumentLegalDrafting($id)
    {
        $submission = LegalDrafting::findOrFail($id);

        if (!$submission->lampiran) {
            abort(404);
        }

        $path = $submission->lampiran;

        if (!Storage::disk('public')->exists($path)) {
            abort(404);
        }

        return Storage::disk('public')->download(
            $path,
            basename($path)
        );
    }

    public function viewSteps()
    {
        return view('contents.workflow.steps', [
            'title' => 'Tugas Workflow'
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

        if ((int) $user->role_id !== 1) {
            $query->where('submissions.divisi_pemohon_id', $user->id_divisi)
                ->whereExists(function ($accessQuery) use ($user) {
                    $accessQuery->select(DB::raw(1))
                        ->from('menu_akses')
                        ->whereColumn('menu_akses.userid', 'users.user')
                        ->whereColumn('menu_akses.menu_group_id', 'workflow_config_steps.menu_group_id')
                        ->where('menu_akses.userid', $user->user);
                })
                ->join('users', 'users.id', '=', DB::raw((int) $user->id));
        }

        $rows = $query->orderByDesc('submissions.updated_at')->get();

        foreach ($rows as $row) {
            $row->updated_label = date('d/m/Y H:i', strtotime($row->updated_at));
            $row->button = '<a class="btn btn-sm btn-primary" href="' . route('workflow.steps.process', $row->id) . '">Buka Tugas</a>';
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

        return view('contents.workflow.process-step', [
            'title' => 'Proses Pengajuan',
            'submission' => $submission,
            'histories' => $histories
        ]);
    }

    public function submitStep(Request $request, $id, NotificationService $notificationService)
    {
        $validated = $request->validate([
            'decision' => 'required|in:approve,reject',
            'catatan' => 'nullable|string|max:5000'
        ]);

        try {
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

            $nextStep = null;
            $state = 'in_progress';
            $historyTarget = (string) $currentStep->id;
            $activity = 'Tahap ' . $currentStep->nama_tahapan . ' disetujui.';

            if ($validated['decision'] === 'reject') {
                $state = 'rejected';
                $historyTarget = 'rejected';
                $activity = 'Pengajuan ditolak pada tahap ' . $currentStep->nama_tahapan . '.';
            } else {
                $nextStep = DB::table('workflow_config_steps')
                    ->where('workflow_config_id', $submission->workflow_config_id)
                    ->where('urutan', '>', $currentStep->urutan)
                    ->orderBy('urutan')
                    ->first();

                if ($nextStep) {
                    $historyTarget = (string) $nextStep->id;
                    $activity .= ' Pengajuan diteruskan ke tahap ' . $nextStep->nama_tahapan . '.';
                } else {
                    $state = 'completed';
                    $historyTarget = 'completed';
                    $activity .= ' Seluruh tahapan workflow telah selesai.';
                }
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

            if ($nextStep) {
                $recipients = $this->workflowStepRecipients(
                    $nextStep->menu_group_id,
                    $submission->divisi_pemohon_id
                );

                $recipientIds = $recipients->pluck('id')->all();

                $notificationService->sendToUsers(
                    $recipientIds,
                    'Tugas Workflow Baru',
                    'Pengajuan ' . $submission->code . ' memerlukan tindak lanjut pada tahap ' . $nextStep->nama_tahapan . '.',
                    route('workflow.steps'),
                    $submission->id,
                    'WORKFLOW_ASSIGNMENT'
                );

                $serviceName = DB::table('master_jenis_pengajuan')
                    ->where('id', $submission->tipe_pengajuan)
                    ->value('nama_pengajuan') ?: 'Pengajuan';

                foreach ($recipients as $recipient) {
                    sendSubmissionStatusEmail($recipient->email, [
                        'kode_pengajuan' => $submission->code,
                        'judul_pengajuan' => $submission->judul,
                        'jenis_pengajuan' => $serviceName,
                        'status' => $nextStep->nama_tahapan,
                        'waktu_pembaruan' => now()->format('d/m/Y H:i') . ' WIB',
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => $state === 'completed'
                    ? 'Pengajuan telah menyelesaikan seluruh tahapan.'
                    : ($state === 'rejected' ? 'Pengajuan telah ditolak.' : 'Pengajuan diteruskan ke tahap berikutnya.')
            ]);
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $exception) {
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => $exception->getMessage()
            ], $exception->getStatusCode());
        } catch (\Throwable $exception) {
            DB::rollBack();
            report($exception);

            return response()->json([
                'status' => 'error',
                'message' => 'Gagal memproses tahapan workflow.'
            ], 500);
        }
    }

    private function canProcessStep($submission)
    {
        $user = Auth::user();

        if ((int) $user->role_id === 1) {
            return true;
        }

        if ((int) $user->id_divisi !== (int) $submission->divisi_pemohon_id) {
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
            ->join('menu_akses', 'menu_akses.userid', '=', 'users.user')
            ->where('users.is_active', 1)
            ->where('users.id_divisi', $divisionId)
            ->where('menu_akses.menu_group_id', $menuGroupId)
            ->select('users.id', 'users.email')
            ->get();
    }

}