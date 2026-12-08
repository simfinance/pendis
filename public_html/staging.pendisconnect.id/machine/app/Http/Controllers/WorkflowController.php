<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use App\Submission;
use App\SubmissionDetail;
use App\SubmissionDocument;
use App\MasterLayanan;
use App\MasterSop;
use App\MasterUnitKerja;
use App\MasterDokumenPendukung;
use App\Services\SubmissionWorkflowService;
use App\Services\WorkboxService;
use RuntimeException;

class WorkflowController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function viewKotakKerja()
    {
        return view('workflow.kotak-kerja');    
    }

    public function create()
    {
        $title = 'Buat Pengajuan Baru';

        $layanan    = MasterLayanan::whereNull('deleted_at')->where('status', 1)->orderBy('nama_layanan', 'asc')->get();
        $unitKerja  = MasterUnitKerja::where('is_deleted', 0)->orderBy('nama', 'asc')->get();
        $masterSop  = MasterSop::whereNull('deleted_at')
                        ->where('status', 1)
                        ->orderBy('nama_sop', 'asc')
                        ->get();

        return view('submissions.create', compact('title', 'layanan', 'unitKerja', 'masterSop'));
    }

    public function getDokumenSyarat(Request $request)
    {
        $data = MasterDokumenPendukung::where('master_sop_id', $request->sop_id)
                    ->whereNull('deleted_at')
                    ->where('status', 1)
                    ->orderBy('urutan', 'asc')
                    ->get();

        return response()->json($data);
    }

    public function store(Request $request)
    {
        if (
            empty($request->master_layanan_id) ||
            empty($request->master_sop_id) ||
            empty($request->master_unit_kerja_id)
        )
        {
            return response()->json([
                'status'  => 'error',
                'title'   => 'Proses Gagal',
                'message' => 'Layanan, SOP, dan Unit Kerja wajib diisi.'
            ]);
        }

        DB::beginTransaction();

        try
        {
            $now = Carbon::now();

            /*
            |--------------------------------------------------------------------------
            | 1. Tentukan nomor tracking
            |--------------------------------------------------------------------------
            */
            $prefix = 'REQ-' . $now->format('Ymd') . '-';

            $lastRecord = Submission::where(
                'nomor_tracking',
                'like',
                $prefix . '%'
            )
            ->orderBy('id', 'desc')
            ->first();

            $urutan = 1;

            if ($lastRecord)
            {
                $lastUrutan = (int) substr(
                    $lastRecord->nomor_tracking,
                    -4
                );

                $urutan = $lastUrutan + 1;
            }

            $nomorTracking = $prefix .
                str_pad(
                    $urutan,
                    4,
                    '0',
                    STR_PAD_LEFT
                );

            /*
            |--------------------------------------------------------------------------
            | 2. Ambil STEP PERTAMA dari SOP
            |--------------------------------------------------------------------------
            | Jangan hardcode master_sop_step_id = 1.
            | Step pertama ditentukan berdasarkan SOP yang dipilih.
            |--------------------------------------------------------------------------
            */
            $firstMasterStep = DB::table('master_sop_step')
                ->where(
                    'master_sop_id',
                    $request->master_sop_id
                )
                ->where('urutan', 1)
                ->where('status', 1)
                ->whereNull('deleted_at')
                ->orderBy('id', 'asc')
                ->first();

            if (!$firstMasterStep)
            {
                DB::rollBack();

                return response()->json([
                    'status'  => 'error',
                    'title'   => 'Proses Gagal',
                    'message' => 'Step pertama untuk SOP yang dipilih tidak ditemukan.'
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | 3. Buat SUBMISSION
            |--------------------------------------------------------------------------
            */
            $submission = new Submission();

            $submission->nomor_tracking     = $nomorTracking;
            $submission->master_layanan_id  = $request->master_layanan_id;
            $submission->master_sop_id      = $request->master_sop_id;
            $submission->master_unit_kerja_id = $request->master_unit_kerja_id;
            $submission->created_by         = Auth::id();
            $submission->status             = 1;

            /*
            |--------------------------------------------------------------------------
            | current_step harus menunjuk ke MASTER SOP STEP,
            | bukan angka sequence.
            |--------------------------------------------------------------------------
            */
            $submission->current_step       = $firstMasterStep->id;

            $submission->deskripsi           = $request->deskripsi;
            $submission->submitted_at        = $now;

            $submission->save();

            /*
            |--------------------------------------------------------------------------
            | 4. Buat SUBMISSION DETAIL
            |--------------------------------------------------------------------------
            */
            $detail = new SubmissionDetail();

            $detail->submission_id          = $submission->id;
            $detail->nama_pegawai           = $request->nama_pegawai;
            $detail->jabatan_fungsional     = $request->jabatan_fungsional;
            $detail->unit_struktur_usulan   = $request->unit_struktur_usulan;
            $detail->nama_mitra_kerja_sama  = $request->nama_mitra_kerja_sama;
            $detail->nama_mitra_sasaran     = $request->nama_mitra_sasaran;

            $detail->save();

            /*
            |--------------------------------------------------------------------------
            | 5. Upload dokumen persyaratan
            |--------------------------------------------------------------------------
            */
            $dokumenSyarat = MasterDokumenPendukung::where(
                'master_sop_id',
                $request->master_sop_id
            )
            ->whereNull('deleted_at')
            ->where('status', 1)
            ->get();

            foreach ($dokumenSyarat as $syarat)
            {
                $inputName = 'dokumen_' . $syarat->id;

                if ($request->hasFile($inputName))
                {
                    $file = $request->file($inputName);

                    $originalName = $file->getClientOriginalName();
                    $extension    = $file->getClientOriginalExtension();
                    $mimeType     = $file->getMimeType();
                    $fileSize     = $file->getSize();
                    $checksum     = md5_file($file->getRealPath());

                    $storedName = time() .
                        '_' .
                        $syarat->id .
                        '_' .
                        preg_replace(
                            '/\s+/',
                            '_',
                            $originalName
                        );

                    $folderPath = 'submission_documents/' .
                        $now->format('Ym');

                    $filePath = $file->storeAs(
                        $folderPath,
                        $storedName
                    );

                    $subDoc = new SubmissionDocument();

                    $subDoc->submission_id        = $submission->id;

                    /*
                    |--------------------------------------------------------------------------
                    | Dokumen dikaitkan dengan MASTER STEP pertama
                    |--------------------------------------------------------------------------
                    */
                    $subDoc->master_sop_step_id   = $firstMasterStep->id;

                    $subDoc->jenis_dokumen        = $syarat->kode;
                    $subDoc->nama_dokumen         = $syarat->nama_dokumen;
                    $subDoc->versi                = 1;
                    $subDoc->is_latest            = true;
                    $subDoc->original_filename    = $originalName;
                    $subDoc->stored_filename      = $storedName;
                    $subDoc->file_path            = $filePath;
                    $subDoc->file_extension       = $extension;
                    $subDoc->mime_type            = $mimeType;
                    $subDoc->file_size             = $fileSize;
                    $subDoc->file_checksum         = $checksum;
                    $subDoc->owner_user_id         = Auth::id();
                    $subDoc->owner_unit_kerja_id   = $request->master_unit_kerja_id;
                    $subDoc->access_scope          = 'INTERNAL';
                    $subDoc->status                = 1;
                    $subDoc->uploaded_by           = Auth::id();
                    $subDoc->uploaded_at           = $now;

                    $subDoc->save();
                }
                else
                {
                    if ($syarat->wajib == 1)
                    {
                        DB::rollBack();

                        return response()->json([
                            'status'  => 'error',
                            'title'   => 'Validasi Gagal',
                            'message' => 'Dokumen wajib belum diunggah: ' .
                                $syarat->nama_dokumen
                        ]);
                    }
                }
            }

            /*
            |--------------------------------------------------------------------------
            | 6. Buat EXECUTION INSTANCE submission_step
            |--------------------------------------------------------------------------
            */
            $submissionStepId = DB::table('submission_step')
                ->insertGetId([
                    'submission_id'      => $submission->id,
                    'master_sop_step_id' => $firstMasterStep->id,
                    'sequence_no'        => 1,
                    'actor_user_id'      => null,
                    'actor_role'         => $firstMasterStep->role,
                    'actor_unit_id'      => $request->master_unit_kerja_id,
                    'action'             => null,
                    'status'             => 'PENDING',
                    'catatan'            => null,
                    'started_at'         => null,
                    'completed_at'       => null,
                    'created_at'         => $now,
                    'updated_at'         => $now,
                ]);

            /*
            |--------------------------------------------------------------------------
            | 7. Cari REVIEWER UNIT TEKNIS
            |--------------------------------------------------------------------------
            |
            | Role aplikasi:
            | 3 = Reviewer Unit Teknis
            |
            | Reviewer dicari berdasarkan:
            | - role_id = 3
            | - unit_id = unit pengajuan
            |
            | Status aktif TIDAK di-hardcode di sini karena validasi
            | user aktif sudah menjadi tanggung jawab AssignmentService.
            |--------------------------------------------------------------------------
            */
            $reviewer = DB::table('users')
                ->where('role_id', 3)
                ->where(
                    'unit_id',
                    $request->master_unit_kerja_id
                )
                ->where('is_active', 1)
                ->orderBy('id', 'asc')
                ->first();

            if (!$reviewer)
            {
                throw new RuntimeException(
                    'Reviewer Unit Teknis untuk unit pengajuan belum ditemukan.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 8. INITIAL ASSIGNMENT
            |--------------------------------------------------------------------------
            |
            | AssignmentService yang sudah diuji akan melakukan:
            | - reconciliation
            | - current step validation
            | - user validation
            | - duplicate assignment validation
            | - insert status PENDING
            |--------------------------------------------------------------------------
            */
            $assignmentService = app(
                \App\Services\AssignmentService::class
                );

                $assignment = $assignmentService->assign(
                (int) $submission->id,
                (int) $submissionStepId,
                (int) $reviewer->id,
                (int) Auth::id(),
                'Assignment awal otomatis kepada Reviewer Unit Teknis.'
            );

            /*
            |--------------------------------------------------------------------------
            | Aktifkan assignment awal
            |--------------------------------------------------------------------------
            |
            | AssignmentService::assign() menghasilkan PENDING.
            | Workbox hanya menampilkan assignment ACTIVE.
            |
            | Karena submission baru langsung dirouting kepada
            | Reviewer Unit Teknis, assignment harus langsung
            | diaktifkan agar:
            |
            | PENDING -> ACTIVE
            |
            | sekaligus memulai SLA step.
            |
            */
            $assignmentService->activate(
                (int) $assignment->id,
                (int) $reviewer->id
            );

            /*
            |--------------------------------------------------------------------------
            | 9. Commit seluruh transaksi
            |--------------------------------------------------------------------------
            */
            DB::commit();

            return response()->json([
                'status'  => 'success',
                'title'   => 'Pengajuan Berhasil',
                'message' => 'Pengajuan berhasil dikirim dengan Nomor: ' .
                    $nomorTracking
            ]);
        }
        catch (\Exception $e)
        {
            DB::rollBack();

            return response()->json([
                'status'  => 'error',
                'title'   => 'Sistem Bermasalah',
                'message' => 'Gagal memproses pengajuan. Pesan: ' .
                    $e->getMessage()
            ], 500);
        }
    }

    /**
     * Tampilkan Halaman Daftar Pengajuan
     */
    public function index()
    {
        $title = 'Data Pengajuan Layanan';

        return view('submissions.index', compact('title'));
    }

    /**
     * JSON Data Pengajuan untuk DataTables
     */
    public function data()
    {
        $i = 0;
        
        // Asumsi relasi ke master_unit_kerja menggunakan flag is_deleted = 0
        $data = Submission::select(
                    'submission.*',
                    'master_layanan.nama_layanan',
                    'master_sop.nama_sop',
                    'master_unit_kerja.nama as nama_unit_kerja'
                )
                ->leftJoin('master_layanan', 'master_layanan.id', '=', 'submission.master_layanan_id')
                ->leftJoin('master_sop', 'master_sop.id', '=', 'submission.master_sop_id')
                ->leftJoin('master_unit_kerja', 'master_unit_kerja.id', '=', 'submission.master_unit_kerja_id')
                ->whereNull('submission.deleted_at')
                ->orderBy('submission.created_at', 'desc')
                ->get();

        foreach ($data as $value)
        {
            // Format Tanggal Pengajuan
            $tanggal = Carbon::parse($value->submitted_at)->translatedFormat('d M Y H:i');
            
            // Format Layanan & SOP
            $layananSop = '<div class="text-dark font-weight-bold">' . $value->nama_layanan . '</div>
                           <div class="text-muted" style="font-size: 11.5px;">' . $value->nama_sop . '</div>';

            // Status Pengajuan (Draft / Baru)
            $status = '';
            if ($value->status == 1)
            {
                $status = '<span class="status-active bg-info text-white border-0">Pengajuan Baru</span>';
            }
            else
            {
                $status = '<span class="status-inactive">Diproses</span>';
            }

            // Tombol Aksi (Hanya Lihat Detail untuk saat ini)
            $btn = '<div class="d-flex justify-content-center" style="gap: 6px;">
                <button type="button" class="btn btn-action btn-action-edit" title="Lihat Detail Pengajuan" onclick="lihatDetail(\''.$value->id.'\')">
                    <i class="fas fa-eye"></i>
                </button>
            </div>';

            $data[$i]->tanggal_style = $tanggal;
            $data[$i]->layanan_sop   = $layananSop;
            $data[$i]->status_style  = $status;
            $data[$i]->btn           = $btn;

            $i++;
        }

        return $data;
    }

    /**
     * Tampilkan Halaman Detail Pengajuan
     */
    public function show($id)
    {
        $title = 'Detail Pengajuan Layanan';

        // Mengambil data header pengajuan beserta relasi master
        $submission = Submission::select(
                    'submission.*',
                    'master_layanan.nama_layanan',
                    'master_sop.nama_sop',
                    'master_sop.nomor_sop',
                    'master_unit_kerja.nama as nama_unit_kerja'
                )
                ->leftJoin('master_layanan', 'master_layanan.id', '=', 'submission.master_layanan_id')
                ->leftJoin('master_sop', 'master_sop.id', '=', 'submission.master_sop_id')
                ->leftJoin('master_unit_kerja', 'master_unit_kerja.id', '=', 'submission.master_unit_kerja_id')
                ->where('submission.id', $id)
                ->whereNull('submission.deleted_at')
                ->first();

        if (!$submission)
        {
            abort(404, 'Data pengajuan tidak ditemukan.');
        }

        // Mengambil data detail spesifik
        $submissionDetail = SubmissionDetail::where('submission_id', $id)
                                ->whereNull('deleted_at')
                                ->first();

        // Mengambil daftar dokumen yang diunggah
        $submissionDocuments = SubmissionDocument::where('submission_id', $id)
                                ->whereNull('deleted_at')
                                ->get();

        return view('submissions.show', compact('title', 'submission', 'submissionDetail', 'submissionDocuments'));
    }

    /**
     * ============================================================
     * DATA KOTAK KERJA
     * ============================================================
     *
     * Read-only endpoint.
     *
     * Controller hanya:
     * - mengambil user login
     * - memanggil WorkboxService
     * - mengembalikan JSON
     *
     * Controller TIDAK:
     * - menentukan assignment
     * - menentukan current execution
     * - menghitung SLA
     * - mengubah workflow
     * - mengubah assignment
     */
    public function workboxData()
    {
        $workboxService = app(
            WorkboxService::class
        );

        $data = $workboxService->getForUser(
            (int) Auth::user()->id
        );

        return response()->json([
            'status' => 'success',
            'data'   => $data,
        ]);
    }

    /**
     * Menyelesaikan assignment workflow:
     * - NORMAL
     * - FINAL_SAH
     * - SELESAI
     */
    public function completeWorkflowAssignment(Request $request)
    {
        $request->validate([
            'assignment_id' => [
                'required',
                'integer',
            ],
            'catatan' => [
                'nullable',
                'string',
            ],
        ]);

        try {

            $workflowService = app(
                SubmissionWorkflowService::class
            );

            $result = $workflowService
                ->completeAssignment(
                    (int) $request->assignment_id,
                    (int) Auth::user()->id,
                    $request->catatan
                );

            return response()->json([
                'status' => 'success',
                'message' => $result['workflow_completed'] ?? false
                    ? 'Workflow berhasil diselesaikan.'
                    : 'Step workflow berhasil diselesaikan.',
                'data' => $result,
            ]);

        } catch (RuntimeException $e) {

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 422);
        }
    }


    /**
     * Memproses gate workflow:
     * - GATE_VERIFIKASI
     * - GATE_PERSETUJUAN
     *
     * Decision:
     * - APPROVE
     * - RETURN
     */
    public function decideWorkflowGate(Request $request)
    {
        $request->validate([
            'assignment_id' => [
                'required',
                'integer',
            ],
            'decision' => [
                'required',
                'string',
                'in:APPROVE,RETURN',
            ],
            'catatan' => [
                'nullable',
                'string',
                'required_if:decision,RETURN',
            ],
        ]);

        try {

            $workflowService = app(
                SubmissionWorkflowService::class
            );

            $result = $workflowService
                ->decideGate(
                    (int) $request->assignment_id,
                    (int) Auth::user()->id,
                    strtoupper(trim($request->decision)),
                    $request->catatan
                );

            $message = strtoupper(trim($request->decision)) === 'RETURN'
                ? 'Workflow berhasil dikembalikan.'
                : 'Workflow gate berhasil disetujui.';

            return response()->json([
                'status' => 'success',
                'message' => $message,
                'data' => $result,
            ]);

        } catch (RuntimeException $e) {

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}