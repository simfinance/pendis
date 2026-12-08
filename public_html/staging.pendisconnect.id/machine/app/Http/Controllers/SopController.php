<?php

namespace App\Http\Controllers;

use App\MasterSop;
use App\MenuGroup;
use App\MasterSopStep;

use Carbon\Carbon;
use Illuminate\Http\Request;

class SopController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    /* ==============================================================================
     * MASTER SOP (HEADER)
     * ============================================================================== */

    /**
     * View Master SOP
     */
    public function viewMaster()
    {
        $title = 'Master SOP';

        return view('master.sop', compact('title'));
    }

    /**
     * Data Master SOP
     */
    public function data()
    {
        $i    = 0;
        $data = MasterSop::whereNull('deleted_at')
                    ->orderBy('nama_sop', 'asc')
                    ->get();

        foreach ($data as $value)
        {
            $status = '';

            if ($value->status == 1)
            {
                $status = '<span class="status-active">Aktif</span>';
            }
            else
            {
                $status = '<span class="status-inactive">Tidak Aktif</span>';
            }

            $slaFormat = [];
            if ($value->sla_hari > 0) 
            {
                $slaFormat[] = $value->sla_hari . ' Hari';
            }
            if ($value->sla_menit > 0) 
            {
                $slaFormat[] = $value->sla_menit . ' Menit';
            }
            $sla_string = count($slaFormat) > 0 ? implode(' ', $slaFormat) : '0 Menit';

            $jsonValue = htmlspecialchars(json_encode($value), ENT_QUOTES, 'UTF-8');

            $btn = '<div class="d-flex justify-content-center" style="gap: 6px;">
                <button type="button" 
                        class="btn btn-action btn-action-edit" 
                        onclick="editSop('.$jsonValue.')" 
                        title="Edit">
                    <i class="fas fa-edit"></i>
                </button>
                <button type="button" 
                        class="btn btn-action btn-action-delete" 
                        onclick="removeSop(\''.$value->id.'\')" 
                        title="Hapus">
                    <i class="fas fa-trash-alt"></i>
                </button>
            </div>';

            $data[$i]->status_style = $status;
            $data[$i]->sla          = $sla_string;
            $data[$i]->btn          = $btn;

            $i++;
        }

        return $data;
    }

    /**
     * Simpan / Ubah Data Master SOP
     */
    public function submit(Request $request)
    {
        if (!$request->nama_sop || !$request->nomor_sop)
        {
            return response()->json([
                'status'  => 'error',
                'title'   => 'Proses Gagal',
                'message' => 'Nomor dan Nama SOP wajib diisi.'
            ]);
        }

        if ($request->id)
        {
            $data = MasterSop::where('id', $request->id)
                        ->whereNull('deleted_at')
                        ->first();

            if (!$data)
            {
                return response()->json([
                    'status'  => 'error',
                    'title'   => 'Proses Gagal',
                    'message' => 'Data SOP tidak ditemukan.'
                ]);
            }

            $data->kode                  = $request->kode;
            $data->nomor_sop             = $request->nomor_sop;
            $data->nama_sop              = $request->nama_sop;
            $data->tanggal_pembuatan     = $request->tanggal_pembuatan;
            $data->tanggal_revisi        = $request->tanggal_revisi;
            $data->tanggal_efektif       = $request->tanggal_efektif;
            $data->dasar_hukum           = $request->dasar_hukum;
            $data->kualifikasi_pelaksana = $request->kualifikasi_pelaksana;
            $data->peringatan            = $request->peringatan;
            $data->output_sop            = $request->output_sop;
            $data->sla_menit             = $request->sla_menit;
            $data->sla_hari              = $request->sla_hari;
            $data->role_awal             = $request->role_awal;
            $data->deskripsi             = $request->deskripsi;
            $data->status                = $request->status !== null ? $request->status : 1;

            $data->save();

            return response()->json([
                'status'  => 'success',
                'title'   => 'Proses Sukses',
                'message' => 'Data SOP Berhasil Diubah.'
            ]);
        }

        $data = new MasterSop();
        $data->kode                  = $request->kode;
        $data->nomor_sop             = $request->nomor_sop;
        $data->nama_sop              = $request->nama_sop;
        $data->tanggal_pembuatan     = $request->tanggal_pembuatan;
        $data->tanggal_revisi        = $request->tanggal_revisi;
        $data->tanggal_efektif       = $request->tanggal_efektif;
        $data->dasar_hukum           = $request->dasar_hukum;
        $data->kualifikasi_pelaksana = $request->kualifikasi_pelaksana;
        $data->peringatan            = $request->peringatan;
        $data->output_sop            = $request->output_sop;
        $data->sla_menit             = $request->sla_menit;
        $data->sla_hari              = $request->sla_hari;
        $data->role_awal             = $request->role_awal;
        $data->deskripsi             = $request->deskripsi;
        $data->status                = $request->status !== null ? $request->status : 1;

        $data->save();

        return response()->json([
            'status'  => 'success',
            'title'   => 'Proses Sukses',
            'message' => 'Data SOP Berhasil Ditambahkan.'
        ]);
    }

    /**
     * Hapus Data Master SOP
     */
    public function destroy(Request $request)
    {
        $data = MasterSop::where('id', $request->id)
                    ->whereNull('deleted_at')
                    ->first();

        if (!$data)
        {
            return response()->json([
                'status'  => 'error',
                'title'   => 'Proses Gagal',
                'message' => 'Data SOP tidak ditemukan.'
            ]);
        }

        $data->deleted_at = Carbon::now();
        $data->save();

        return response()->json([
            'status'  => 'success',
            'title'   => 'Proses Sukses',
            'message' => 'Data SOP Berhasil Dihapus.'
        ]);
    }


    /* ==============================================================================
     * MASTER STEP SOP (DETAIL)
     * ============================================================================== */

    /**
     * View Master Step SOP
     */
    /**
     * View Master Step SOP
     */
    public function viewMasterStepSop()
    {
        $title = 'Master Step SOP';

        // Mengambil data SOP aktif untuk dropdown
        $master_sop = MasterSop::whereNull('deleted_at')->orderBy('nama_sop', 'asc')->get();

        // Mengambil data Role dari tabel menu_group
        $menu_groups = MenuGroup::where('is_deleted', 0)->orderBy('nama', 'asc')->get();

        return view('master.sop_step', compact('title', 'master_sop', 'menu_groups'));
    }

    /**
     * Data Master Step SOP
     */
    public function stepData()
    {
        $i    = 0;
        // Join dengan tabel master_sop agar view DataTable bisa langsung membaca nama/nomor SOP
        $data = MasterSopStep::select('master_sop_step.*', 'master_sop.nama_sop', 'master_sop.nomor_sop')
                    ->leftJoin('master_sop', 'master_sop.id', '=', 'master_sop_step.master_sop_id')
                    ->whereNull('master_sop_step.deleted_at')
                    ->orderBy('master_sop.nama_sop', 'asc')
                    ->orderBy('master_sop_step.urutan', 'asc')
                    ->get();

        foreach ($data as $value)
        {
            $status = '';

            if ($value->status == 1)
            {
                $status = '<span class="status-active">Aktif</span>';
            }
            else
            {
                $status = '<span class="status-inactive">Tidak Aktif</span>';
            }

            $jsonValue = htmlspecialchars(json_encode($value), ENT_QUOTES, 'UTF-8');

            $btn = '<div class="d-flex justify-content-center" style="gap: 6px;">
                <button type="button" 
                        class="btn btn-action btn-action-edit" 
                        onclick="editStepSop('.$jsonValue.')" 
                        title="Edit">
                    <i class="fas fa-edit"></i>
                </button>
                <button type="button" 
                        class="btn btn-action btn-action-delete" 
                        onclick="removeStepSop(\''.$value->id.'\')" 
                        title="Hapus">
                    <i class="fas fa-trash-alt"></i>
                </button>
            </div>';

            $data[$i]->status_style = $status;
            $data[$i]->btn          = $btn;

            $i++;
        }

        return $data;
    }

    /**
     * Simpan / Ubah Data Master Step SOP
     */
    public function stepSubmit(Request $request)
    {
        /*
         * Validasi dasar
         */
        if (!$request->master_sop_id || !$request->role || !$request->kegiatan)
        {
            return response()->json([
                'status'  => 'error',
                'title'   => 'Proses Gagal',
                'message' => 'SOP, Role, dan Kegiatan wajib diisi.'
            ]);
        }

        /*
         * Ubah Data
         */
        if ($request->id)
        {
            $data = MasterSopStep::where('id', $request->id)
                        ->whereNull('deleted_at')
                        ->first();

            if (!$data)
            {
                return response()->json([
                    'status'  => 'error',
                    'title'   => 'Proses Gagal',
                    'message' => 'Data Step SOP tidak ditemukan.'
                ]);
            }

            $data->master_sop_id = $request->master_sop_id;
            $data->urutan        = $request->urutan;
            $data->role          = $request->role;
            $data->kegiatan      = $request->kegiatan;
            $data->kelengkapan   = $request->kelengkapan;
            $data->waktu_menit   = $request->waktu_menit;
            $data->output        = $request->output;
            $data->tipe_step     = $request->tipe_step;
            $data->keterangan    = $request->keterangan;
            $data->deskripsi     = $request->deskripsi;
            $data->status        = $request->status !== null ? $request->status : 1;

            $data->save();

            return response()->json([
                'status'  => 'success',
                'title'   => 'Proses Sukses',
                'message' => 'Data Step SOP Berhasil Diubah.'
            ]);
        }

        /*
         * Tambah Data
         */
        $data = new MasterSopStep();

        $data->master_sop_id = $request->master_sop_id;
        $data->urutan        = $request->urutan;
        $data->role          = $request->role;
        $data->kegiatan      = $request->kegiatan;
        $data->kelengkapan   = $request->kelengkapan;
        $data->waktu_menit   = $request->waktu_menit;
        $data->output        = $request->output;
        $data->tipe_step     = $request->tipe_step;
        $data->keterangan    = $request->keterangan;
        $data->deskripsi     = $request->deskripsi;
        $data->status        = $request->status !== null ? $request->status : 1;

        $data->save();

        return response()->json([
            'status'  => 'success',
            'title'   => 'Proses Sukses',
            'message' => 'Data Step SOP Berhasil Ditambahkan.'
        ]);
    }

    /**
     * Hapus Data Master Step SOP
     */
    public function stepDestroy(Request $request)
    {
        $data = MasterSopStep::where('id', $request->id)
                    ->whereNull('deleted_at')
                    ->first();

        if (!$data)
        {
            return response()->json([
                'status'  => 'error',
                'title'   => 'Proses Gagal',
                'message' => 'Data Step SOP tidak ditemukan.'
            ]);
        }

        $data->deleted_at = Carbon::now();
        $data->save();

        return response()->json([
            'status'  => 'success',
            'title'   => 'Proses Sukses',
            'message' => 'Data Step SOP Berhasil Dihapus.'
        ]);
    }
}