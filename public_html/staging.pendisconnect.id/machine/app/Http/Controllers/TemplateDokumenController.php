<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\MasterTemplateDokumen;
use App\MasterSop;
use Carbon\Carbon;

class TemplateDokumenController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    /**
     * View Master Template Dokumen
     */
    public function viewMaster()
    {
        $title = 'Master Template Dokumen';

        // Mengambil data SOP aktif untuk keperluan dropdown di form
        $master_sop = MasterSop::whereNull('deleted_at')
                        ->orderBy('nama_sop', 'asc')
                        ->get();

        return view('master.template_dokumen', compact('title', 'master_sop'));
    }

    /**
     * Data Master Template Dokumen
     */
    public function data()
    {
        $i    = 0;
        // Join ke tabel master_sop agar mempermudah tampilan di DataTable
        $data = MasterTemplateDokumen::select(
                    'master_template_dokumen.*', 
                    'master_sop.nama_sop', 
                    'master_sop.nomor_sop'
                )
                ->leftJoin('master_sop', 'master_sop.id', '=', 'master_template_dokumen.master_sop_id')
                ->whereNull('master_template_dokumen.deleted_at')
                ->orderBy('master_sop.nama_sop', 'asc')
                ->orderBy('master_template_dokumen.urutan', 'asc')
                ->get();

        foreach ($data as $value)
        {
            // Status Keaktifan
            $status = '';
            
            if ($value->status == 1)
            {
                $status = '<span class="status-active">Aktif</span>';
            }
            else
            {
                $status = '<span class="status-inactive">Tidak Aktif</span>';
            }

            // Encode data ke JSON
            $jsonValue = htmlspecialchars(json_encode($value), ENT_QUOTES, 'UTF-8');

            // Tombol Aksi (Tombol Download di-*generate* di JavaScript view, tapi Edit & Hapus disiapkan di sini)
            // Namun untuk konsistensi, kita kirimkan data mentahnya agar diolah 100% oleh JS di view.
            $data[$i]->status_style = $status;
            
            $i++;
        }

        return $data;
    }

    /**
     * Simpan / Ubah Data Master Template Dokumen beserta File
     */
    public function submit(Request $request)
    {
        /*
         * Validasi dasar
         */
        if (!$request->master_sop_id || !$request->nama_template)
        {
            return response()->json([
                'status'  => 'error',
                'title'   => 'Proses Gagal',
                'message' => 'SOP Terkait dan Nama Template wajib diisi.'
            ]);
        }

        /*
         * Ubah Data
         */
        if ($request->id)
        {
            $data = MasterTemplateDokumen::where('id', $request->id)
                        ->whereNull('deleted_at')
                        ->first();

            if (!$data)
            {
                return response()->json([
                    'status'  => 'error',
                    'title'   => 'Proses Gagal',
                    'message' => 'Data Template Dokumen tidak ditemukan.'
                ]);
            }

            // Proses Upload File Baru (Jika ada file yang diunggah)
            if ($request->hasFile('file_template'))
            {
                $file = $request->file('file_template');
                
                // Buat nama file unik agar tidak bentrok
                $fileName = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
                
                // Simpan ke storage/app/template_dokumen (Folder aman)
                $path = $file->storeAs('template_dokumen', $fileName);

                // Hapus file fisik lama jika ada
                if ($data->path_file && Storage::exists($data->path_file))
                {
                    Storage::delete($data->path_file);
                }

                // Update kolom file
                $data->nama_file = $fileName;
                $data->path_file = $path;
            }

            $data->master_sop_id = $request->master_sop_id;
            $data->kode          = $request->kode;
            $data->nama_template = $request->nama_template;
            $data->jenis_output  = $request->jenis_output;
            $data->format_file   = $request->format_file;
            $data->keterangan    = $request->keterangan;
            $data->urutan        = $request->urutan;
            $data->deskripsi     = $request->deskripsi;
            $data->status        = $request->status !== null ? $request->status : 1;

            $data->save();

            return response()->json([
                'status'  => 'success',
                'title'   => 'Proses Sukses',
                'message' => 'Data Template Dokumen Berhasil Diubah.'
            ]);
        }

        /*
         * Tambah Data
         */
        $data = new MasterTemplateDokumen();

        // Proses Upload File
        if ($request->hasFile('file_template'))
        {
            $file = $request->file('file_template');
            
            $fileName = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $path     = $file->storeAs('template_dokumen', $fileName);

            $data->nama_file = $fileName;
            $data->path_file = $path;
        }

        $data->master_sop_id = $request->master_sop_id;
        $data->kode          = $request->kode;
        $data->nama_template = $request->nama_template;
        $data->jenis_output  = $request->jenis_output;
        $data->format_file   = $request->format_file;
        $data->keterangan    = $request->keterangan;
        $data->urutan        = $request->urutan;
        $data->deskripsi     = $request->deskripsi;
        $data->status        = $request->status !== null ? $request->status : 1;

        $data->save();

        return response()->json([
            'status'  => 'success',
            'title'   => 'Proses Sukses',
            'message' => 'Data Template Dokumen Berhasil Ditambahkan.'
        ]);
    }

    /**
     * Download File Fisik Template Dokumen
     */
    public function download($id)
    {
        $data = MasterTemplateDokumen::where('id', $id)
                    ->whereNull('deleted_at')
                    ->first();

        // Pengecekan data dan keberadaan file fisik di storage
        if (!$data || !$data->path_file || !Storage::exists($data->path_file))
        {
            abort(404, 'File template dokumen tidak ditemukan atau telah dihapus.');
        }

        // Return response download dari facade Storage
        return Storage::download($data->path_file, $data->nama_file);
    }

    /**
     * Hapus Data Master Template Dokumen (Soft Delete)
     */
    public function destroy(Request $request)
    {
        $data = MasterTemplateDokumen::where('id', $request->id)
                    ->whereNull('deleted_at')
                    ->first();

        if (!$data)
        {
            return response()->json([
                'status'  => 'error',
                'title'   => 'Proses Gagal',
                'message' => 'Data Template Dokumen tidak ditemukan.'
            ]);
        }

        // Melakukan soft delete. (File fisik tidak dihapus secara permanen untuk menjaga history, 
        // namun bisa ditambahkan Storage::delete($data->path_file) jika ingin file fisik terhapus juga)
        $data->deleted_at = Carbon::now();
        $data->save();

        return response()->json([
            'status'  => 'success',
            'title'   => 'Proses Sukses',
            'message' => 'Data Template Dokumen Berhasil Dihapus.'
        ]);
    }
}