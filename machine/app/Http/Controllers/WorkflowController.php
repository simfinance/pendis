<?php

namespace App\Http\Controllers;

use Auth;
use App\User;
use App\Status;
use App\History;
use App\UnitKerja;
use App\Submission;
use App\JenisDokumen;
use App\VerifikasiOkh;
use App\MasterLayanan;
use App\LegalDrafting;
use App\JenisPengajuan;
use App\ReviewSubstansi;
use App\ApprovalPimpinan;
use Illuminate\Http\Request;
use App\Services\NotificationService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class WorkflowController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    private function authorizeDivisionAccess(Submission $submission)
    {
        $user = Auth::user();

        if ((int) $user->role_id === 1) {
            return;
        }

        abort_unless(
            !empty($user->id_divisi)
            && (int) $submission->id_divisi_tujuan === (int) $user->id_divisi,
            403
        );
    }

    private function authorizeDivisionHandling(Submission $submission)
    {
        $user = Auth::user();

        abort_unless((int) $user->is_active === 1, 403);

        abort_unless(
            !empty($user->id_divisi)
            && !empty($submission->id_divisi_tujuan)
            && (int) $submission->id_divisi_tujuan === (int) $user->id_divisi,
            403
        );
    }

    public function viewPengajuan()
    {
        $title              = "Pengajuan";
        $status             = Status::get();
        $unit               = UnitKerja::where('is_deleted', 0)->get();
        $jenis_layanan      = MasterLayanan::where('is_deleted', 0)->orderBy('nama_layanan')->get();
        $jenis_dokumen      = JenisDokumen::where('is_deleted', 0)->orderBy('nama_dokumen')->get();
        $jenis_pengajuan    = JenisPengajuan::where('is_deleted', 0)->orderBy('nama_pengajuan')->get();
        $divisions          = DB::table('master_divisi')->orderBy('id')->get();

        return view('contents.workflow.pengajuan', compact('title', 'unit', 'jenis_dokumen', 'jenis_pengajuan', 'status', 'jenis_layanan', 'divisions'));
    }

    public function viewVerifikasi()
    {
        $title              = "Verifikasi OKH";
        $unit               = UnitKerja::where('is_deleted', 0)->get();
        $jenis_dokumen      = JenisDokumen::where('is_deleted', 0)->get();
        $jenis_pengajuan    = JenisPengajuan::where('is_deleted', 0)->get();

        return view('contents.workflow.verifikasi-okh', compact('title', 'unit', 'jenis_dokumen', 'jenis_pengajuan'));
    }

    public function viewReviewSubstansi()
    {
        $title              = "Reviu Substansi";
        $unit               = UnitKerja::where('is_deleted', 0)->get();
        $jenis_dokumen      = JenisDokumen::where('is_deleted', 0)->get();
        $jenis_pengajuan    = JenisPengajuan::where('is_deleted', 0)->get();

        return view('contents.workflow.review-substansi', compact('title', 'unit', 'jenis_dokumen', 'jenis_pengajuan'));
    }

    public function viewLegalDrafting()
    {
        $title              = "Legal Drafting";
        $unit               = UnitKerja::where('is_deleted', 0)->get();
        $jenis_dokumen      = JenisDokumen::where('is_deleted', 0)->get();
        $jenis_pengajuan    = JenisPengajuan::where('is_deleted', 0)->get();

        return view('contents.workflow.legal-drafting', compact('title', 'unit', 'jenis_dokumen', 'jenis_pengajuan'));
    }

    public function viewApprovalPimpinan()
    {
        $title              = "Approval Pimpinan";
        $unit               = UnitKerja::where('is_deleted', 0)->get();
        $jenis_dokumen      = JenisDokumen::where('is_deleted', 0)->get();
        $jenis_pengajuan    = JenisPengajuan::where('is_deleted', 0)->get();

        return view('contents.workflow.approval-pimpinan', compact('title', 'unit', 'jenis_dokumen', 'jenis_pengajuan'));
    }

    public function detailPengajuan($id)
    {
        $submission = Submission::select(
            'submissions.*',
            'master_jenis_dokumen.nama_dokumen',
            'master_jenis_dokumen.nama_dokumen as nama_dokumen',
            'master_jenis_pengajuan.nama_pengajuan',
            'master_unit_kerja.nama_unit_kerja'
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
                'master_unit_kerja',
                'submissions.unit_pemohon',
                '=',
                'master_unit_kerja.id'
            )
            ->where('submissions.id', $id)
            ->first();

        if (!$submission) {
            abort(404);
        }

        $this->authorizeDivisionAccess($submission);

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
            'master_unit_kerja.nama_unit_kerja'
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
                'master_unit_kerja',
                'submissions.unit_pemohon',
                '=',
                'master_unit_kerja.id'
            )
            ->where('submissions.id', $id)
            ->first();

        if (!$submission) {
            abort(404);
        }

        $this->authorizeDivisionAccess($submission);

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
            'master_unit_kerja.nama_unit_kerja'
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
                'master_unit_kerja',
                'submissions.unit_pemohon',
                '=',
                'master_unit_kerja.id'
            )
            ->where('submissions.id', $id)
            ->first();

        if (!$submission) {
            abort(404);
        }

        $this->authorizeDivisionAccess($submission);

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
            'master_unit_kerja.nama_unit_kerja'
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
                'master_unit_kerja',
                'submissions.unit_pemohon',
                '=',
                'master_unit_kerja.id'
            )
            ->where('submissions.id', $id)
            ->first();

        if (!$submission) {
            abort(404);
        }

        $this->authorizeDivisionAccess($submission);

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
            'master_unit_kerja.nama_unit_kerja'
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
                'master_unit_kerja',
                'submissions.unit_pemohon',
                '=',
                'master_unit_kerja.id'
            )
            ->where('submissions.id', $id)
            ->first();

        if (!$submission) {
            abort(404);
        }

        $this->authorizeDivisionAccess($submission);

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
        $i      = 0;
        $data   = Submission::select('*', 'submissions.id as id', 'submissions.updated_at as updated_at');

        if ((int) Auth::user()->role_id !== 1) {
            $data->where('id_divisi_tujuan', Auth::user()->id_divisi ?: 0);
        }

        if (!empty($request->status)) {
            $data   = $data->where('status', $request->status);
        }

        if (!empty($request->unit_pemohon)) {
            $data   = $data->where('unit_pemohon', $request->unit_pemohon);
        }

        if (!empty($request->jenis_dokumen)) {
            $data   = $data->where('jenis_dokumen', $request->jenis_dokumen);
        }

        $data   = $data
            ->leftJoin('master_jenis_dokumen', 'submissions.jenis_dokumen', '=', 'master_jenis_dokumen.id')
            ->leftJoin('master_jenis_pengajuan', 'submissions.tipe_pengajuan', '=', 'master_jenis_pengajuan.id')
            ->leftJoin('master_unit_kerja', 'submissions.unit_pemohon', '=', 'master_unit_kerja.id')
            ->leftJoin('master_status', 'submissions.status', '=', 'master_status.id')
            ->leftJoin('master_divisi', 'submissions.id_divisi_tujuan', '=', 'master_divisi.id')
            ->get();

        foreach ($data as $value) {
            $btn = '<a href="' . route('workflow.detail-pengajuan', ['id' => $value->id]) . '">Lihat Detail</a>';

            if ((int) Auth::user()->role_id === 1 && empty($value->id_divisi_tujuan)) {
                $btn .= '<br><a href="javascript:void(0)" onclick="openAssignDivision(' . $value->id . ')">Tentukan Divisi</a>';
            }
            $status_style   = '<span style="color: ' . $value->color . '; background-color: ' . $value->color . '20; padding: 4px 10px; border-radius: 12px;font-size: 12px; font-weight: 600;
            ">' . $value->nama_status . '</span>';

            $data[$i]->btn          = $btn;
            $data[$i]->status_style = $status_style;
            $data[$i]->last_updated = date("d/m/Y H:i", strtotime($value->updated_at));

            $i++;
        }

        return $data;
    }

    public function submitPengajuan(Request $request,  NotificationService $notificationService)
    {
        try {
            /*
            |--------------------------------------------------------------------------
            | Validasi
            |--------------------------------------------------------------------------
            */
            $request->validate([
                'jenis_layanan'       => 'required',
                'service_type_id'     => 'required',
                'submission_type'     => 'required',
                'title'               => 'required|string|max:255',
                'partner_name'        => 'nullable|string|max:255',
                'partner_email'       => 'required',
                'applicant_unit_id'   => 'required',
                'id_divisi_tujuan'   => 'required|integer|exists:master_divisi,id',
                'scope'               => 'nullable|string',
                'document'            => 'nullable|file|mimes:pdf,doc,docx|max:10240',
            ]);


            /*
            |--------------------------------------------------------------------------
            | Upload Dokumen
            |--------------------------------------------------------------------------
            */

            $documentPath = null;

            if ($request->hasFile('document')) {
                $file = $request->file('document');

                // Simpan ke storage/app/public/documents/submissions
                $documentPath = $file->store(
                    'documents/submissions',
                    'public'
                );
            }


            /*
            |--------------------------------------------------------------------------
            | Generate Code Pengajuan
            |--------------------------------------------------------------------------
            */

            $lastSubmission = Submission::orderBy('id', 'desc')->first();

            if ($lastSubmission && !empty($lastSubmission->code)) {
                $lastNumber = (int) str_replace(
                    'SUB-',
                    '',
                    $lastSubmission->code
                );

                $nextNumber = $lastNumber + 1;
            } else {
                $nextNumber = 1;
            }

            $code = 'SUB-' . str_pad(
                $nextNumber,
                5,
                '0',
                STR_PAD_LEFT
            );


            /*
            |--------------------------------------------------------------------------
            | Simpan ke Database
            |--------------------------------------------------------------------------
            */

            $id_submission  = Submission::create([
                'code'              => $code,
                'id_master_layanan' => $request->jenis_layanan,
                'jenis_dokumen'     => $request->service_type_id,
                'tipe_pengajuan'    => $request->submission_type,
                'judul'             => $request->title,
                'nama_mitra'        => $request->partner_name,
                'email_mitra'       => $request->partner_email,
                'unit_pemohon'      => $request->applicant_unit_id,
                'id_divisi_tujuan'  => $request->id_divisi_tujuan,
                'ruang_lingkup'     => $request->scope,
                'dokumen_awal'      => $documentPath,
                'status'            => $request->status,
                'created_by'        => auth()->id(),
            ])->id;

            if($request->status == 0)
            {
                $activity   = "Membuat draft pengajuan baru dengan kode: " . $code;
            }
            else
            {
                $activity   = "Membuat pengajuan baru dengan kode: " . $code;
            }

            recordHistory($id_submission, $activity, $request->status, "", Auth::user()->id);
            
            $submission = Submission::where('id', $id_submission)->first();

            if ((int) $request->status === 1) {

                // Sesuaikan role_id dengan role Verifikator OKH
                $verifikatorIds = User::where('id_divisi', $submission->id_divisi_tujuan)
                    ->where('is_active', 1)
                    ->pluck('id')
                    ->toArray();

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


            /*
            |--------------------------------------------------------------------------
            | Response AJAX
            |--------------------------------------------------------------------------
            */

            return response()->json([
                'status'    => 'success',
                'message'   => 'Pengajuan berhasil disimpan',
                'title'     => 'Proses Sukses',
                'code'      => $code
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status'    => 'error',
                'message'   => $th->getMessage(),
                'title'     => 'Oopps.. Gagal Memproses Data'
            ], 500);
        }
    }

    public function assignDivision(Request $request)
    {
        abort_unless((int) Auth::user()->role_id === 1, 403);

        $request->validate([
            'submission_id' => 'required|integer|exists:submissions,id',
            'id_divisi_tujuan' => 'required|integer|exists:master_divisi,id'
        ]);

        $updated = Submission::where('id', $request->submission_id)
            ->whereNull('id_divisi_tujuan')
            ->update([
                'id_divisi_tujuan' => $request->id_divisi_tujuan
            ]);

        if (!$updated) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pengajuan sudah memiliki divisi tujuan atau tidak ditemukan.',
                'title' => 'Tidak dapat menetapkan divisi'
            ], 409);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Divisi tujuan pengajuan berhasil ditetapkan.',
            'title' => 'Proses Sukses'
        ]);
    }

    public function updateStatus(Request $request, NotificationService $notificationService)
    {
        try {
            $submission = Submission::findOrFail($request->id);
            $this->authorizeDivisionHandling($submission);
            $submission->update(['status' => $request->status]);

            $data_status    = Status::where('id', $request->status)->first();

            recordHistory($request->id, "Mengubah status pengajuan menjadi: " . $data_status->nama_status, $request->status, "", Auth::user()->id);

            if ((int) $request->status === 1) {

                // Sesuaikan role_id dengan role Verifikator OKH
                $verifikatorIds = User::where('id_divisi', $submission->id_divisi_tujuan)
                    ->where('is_active', 1)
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
            if ($th instanceof \Symfony\Component\HttpKernel\Exception\HttpException) {
                throw $th;
            }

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
            'master_unit_kerja.nama_unit_kerja'
        )
            ->leftJoin(
                'master_jenis_dokumen',
                'submissions.jenis_dokumen',
                '=',
                'master_jenis_dokumen.id'
            )
            ->leftJoin(
                'master_unit_kerja',
                'submissions.unit_pemohon',
                '=',
                'master_unit_kerja.id'
            )
            ->where('submissions.status', 1);

        if ((int) Auth::user()->role_id !== 1) {
            $data->where('submissions.id_divisi_tujuan', Auth::user()->id_divisi ?: 0);
        }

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

        if ($request->filled('unit_pemohon')) {
            $data->where(
                'submissions.unit_pemohon',
                $request->unit_pemohon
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
            'master_unit_kerja.nama_unit_kerja'
        )
            ->leftJoin(
                'master_jenis_dokumen',
                'submissions.jenis_dokumen',
                '=',
                'master_jenis_dokumen.id'
            )
            ->leftJoin(
                'master_unit_kerja',
                'submissions.unit_pemohon',
                '=',
                'master_unit_kerja.id'
            )
            ->where('submissions.status', 2);

        if ((int) Auth::user()->role_id !== 1) {
            $data->where('submissions.id_divisi_tujuan', Auth::user()->id_divisi ?: 0);
        }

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

        if ($request->filled('unit_pemohon')) {
            $data->where(
                'submissions.unit_pemohon',
                $request->unit_pemohon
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
            'master_unit_kerja.nama_unit_kerja'
        )
            ->leftJoin(
                'master_jenis_dokumen',
                'submissions.jenis_dokumen',
                '=',
                'master_jenis_dokumen.id'
            )
            ->leftJoin(
                'master_unit_kerja',
                'submissions.unit_pemohon',
                '=',
                'master_unit_kerja.id'
            )
            ->where('submissions.status', 3);

        if ((int) Auth::user()->role_id !== 1) {
            $data->where('submissions.id_divisi_tujuan', Auth::user()->id_divisi ?: 0);
        }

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

        if ($request->filled('unit_pemohon')) {
            $data->where(
                'submissions.unit_pemohon',
                $request->unit_pemohon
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
            'master_unit_kerja.nama_unit_kerja'
        )
            ->leftJoin(
                'master_jenis_dokumen',
                'submissions.jenis_dokumen',
                '=',
                'master_jenis_dokumen.id'
            )
            ->leftJoin(
                'master_unit_kerja',
                'submissions.unit_pemohon',
                '=',
                'master_unit_kerja.id'
            )
            ->where('submissions.status', 3);

        if ((int) Auth::user()->role_id !== 1) {
            $data->where('submissions.id_divisi_tujuan', Auth::user()->id_divisi ?: 0);
        }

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

        if ($request->filled('unit_pemohon')) {
            $data->where(
                'submissions.unit_pemohon',
                $request->unit_pemohon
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
            $this->authorizeDivisionHandling($submission);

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
                $verifikatorIds = User::where('id_divisi', $submission->id_divisi_tujuan)
                    ->where('is_active', 1)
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
            if ($th instanceof \Symfony\Component\HttpKernel\Exception\HttpException) {
                throw $th;
            }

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
            $this->authorizeDivisionHandling($submission);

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
                $verifikatorIds = User::where('id_divisi', $submission->id_divisi_tujuan)
                    ->where('is_active', 1)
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
            if ($th instanceof \Symfony\Component\HttpKernel\Exception\HttpException) {
                throw $th;
            }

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
            $this->authorizeDivisionHandling($submission);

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
            if ($th instanceof \Symfony\Component\HttpKernel\Exception\HttpException) {
                throw $th;
            }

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
            $this->authorizeDivisionHandling($submission);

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
            if ($th instanceof \Symfony\Component\HttpKernel\Exception\HttpException) {
                throw $th;
            }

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
        $this->authorizeDivisionAccess($submission);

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
        $this->authorizeDivisionAccess($submission);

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
        $this->authorizeDivisionAccess(Submission::findOrFail($submission->id_submission));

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
        $this->authorizeDivisionAccess(Submission::findOrFail($submission->id_submission));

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
        $this->authorizeDivisionAccess(Submission::findOrFail($submission->id_submission));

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
        $this->authorizeDivisionAccess(Submission::findOrFail($submission->id_submission));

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
        $this->authorizeDivisionAccess(Submission::findOrFail($submission->id_submission));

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
        $this->authorizeDivisionAccess(Submission::findOrFail($submission->id_submission));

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
}
