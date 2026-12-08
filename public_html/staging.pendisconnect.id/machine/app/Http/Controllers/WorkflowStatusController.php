<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\MasterWorkflowStatus;
use Carbon\Carbon;

class WorkflowStatusController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    /**
     * View Master Workflow Status
     */
    public function viewMaster()
    {
        $title = 'Master Workflow Status';

        return view('master.workflow_status', compact('title'));
    }

    /**
     * Data Master Workflow Status
     */
    public function data()
    {
        $i    = 0;
        $data = MasterWorkflowStatus::whereNull('deleted_at')
                    ->orderBy('urutan', 'asc')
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
                        onclick="editWorkflowStatus('.$jsonValue.')" 
                        title="Edit">
                    <i class="fas fa-edit"></i>
                </button>
                <button type="button" 
                        class="btn btn-action btn-action-delete" 
                        onclick="removeWorkflowStatus(\''.$value->id.'\')" 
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
     * Simpan / Ubah Data Master Workflow Status
     */
    public function submit(Request $request)
    {
        /*
         * Validasi dasar
         */
        if (!$request->kode || !$request->nama)
        {
            return response()->json([
                'status'  => 'error',
                'title'   => 'Proses Gagal',
                'message' => 'Kode dan Nama Status wajib diisi.'
            ]);
        }

        /*
         * Ubah Data
         */
        if ($request->id)
        {
            $data = MasterWorkflowStatus::where('id', $request->id)
                        ->whereNull('deleted_at')
                        ->first();

            if (!$data)
            {
                return response()->json([
                    'status'  => 'error',
                    'title'   => 'Proses Gagal',
                    'message' => 'Data Workflow Status tidak ditemukan.'
                ]);
            }

            $data->kode      = $request->kode;
            $data->nama      = $request->nama;
            $data->urutan    = $request->urutan;
            $data->deskripsi = $request->deskripsi;
            $data->status    = $request->status !== null ? $request->status : 1;

            $data->save();

            return response()->json([
                'status'  => 'success',
                'title'   => 'Proses Sukses',
                'message' => 'Data Workflow Status Berhasil Diubah.'
            ]);
        }

        /*
         * Tambah Data
         */
        $data = new MasterWorkflowStatus();

        $data->kode      = $request->kode;
        $data->nama      = $request->nama;
        $data->urutan    = $request->urutan;
        $data->deskripsi = $request->deskripsi;
        $data->status    = $request->status !== null ? $request->status : 1;

        $data->save();

        return response()->json([
            'status'  => 'success',
            'title'   => 'Proses Sukses',
            'message' => 'Data Workflow Status Berhasil Ditambahkan.'
        ]);
    }

    /**
     * Hapus Data Master Workflow Status
     */
    public function destroy(Request $request)
    {
        $data = MasterWorkflowStatus::where('id', $request->id)
                    ->whereNull('deleted_at')
                    ->first();

        if (!$data)
        {
            return response()->json([
                'status'  => 'error',
                'title'   => 'Proses Gagal',
                'message' => 'Data Workflow Status tidak ditemukan.'
            ]);
        }

        $data->deleted_at = Carbon::now();
        $data->save();

        return response()->json([
            'status'  => 'success',
            'title'   => 'Proses Sukses',
            'message' => 'Data Workflow Status Berhasil Dihapus.'
        ]);
    }
}