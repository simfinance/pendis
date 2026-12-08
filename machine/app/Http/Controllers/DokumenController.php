<?php

namespace App\Http\Controllers;

use App\JenisDokumen;
use App\MasterLayanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DokumenController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function viewMaster()
    {
        $title = "Master Jenis Dokumen";

        $layanan = MasterLayanan::where('is_deleted', 0)
            ->orderBy('nama_layanan', 'asc')
            ->get();

        return view('contents.master.jenis-dokumen', compact('title', 'layanan'));
    }

    public function data()
    {
        $i = 0;

        $data = JenisDokumen::select(
                'master_jenis_dokumen.*',
                'master_layanan.nama_layanan'
            )
            ->leftJoin(
                'master_layanan',
                'master_jenis_dokumen.id_master_layanan',
                '=',
                'master_layanan.id'
            )
            ->where('master_jenis_dokumen.is_deleted', 0)
            ->orderBy('master_jenis_dokumen.id', 'desc')
            ->get();

        foreach ($data as $value)
        {
            $button = '<div class="btn-group-vertical">
                <div class="btn-group">
                    <button type="button"
                            class="btn btn-success dropdown-toggle"
                            data-toggle="dropdown"
                            aria-expanded="false">
                    </button>

                    <ul class="dropdown-menu">

                        <li>
                            <a class="dropdown-item"
                               href="javascript:void(0)"
                               onclick="changeJenisDokumen(\''.$value->id.'\')">
                                <i class="fas fa-edit mr-2 text-success"></i>
                                Ubah Data
                            </a>
                        </li>

                        <li class="dropdown-divider"></li>

                        <li>
                            <a class="dropdown-item"
                               href="javascript:void(0)"
                               onclick="removeJenisDokumen(\''.$value->id.'\')">
                                <i class="fas fa-trash-alt mr-2 text-danger"></i>
                                Hapus Data
                            </a>
                        </li>

                    </ul>
                </div>
            </div>';

            $data[$i]->button = $button;

            /*
             * URL untuk contoh dokumen
             */
            if (!empty($value->contoh_dokumen))
            {
                $data[$i]->contoh_dokumen_url = route(
                    'master-jenis-dokumen.file',
                    ['id' => $value->id]
                );

                $data[$i]->contoh_dokumen_nama = basename(
                    $value->contoh_dokumen
                );
            }
            else
            {
                $data[$i]->contoh_dokumen_url = null;
                $data[$i]->contoh_dokumen_nama = null;
            }

            $i++;
        }

        return $data;
    }

    public function submit(Request $request)
    {
        try
        {
            /*
             * Validasi
             */
            $request->validate([
                'id_master_layanan' => 'required',
                'nama_dokumen'      => 'required',
                'keterangan'        => 'nullable',
                'contoh_dokumen'    => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx|max:10240'
            ]);


            /*
             * Cek data
             */
            $cek = JenisDokumen::where('id', $request->id)->count();


            /*
             * ==========================================
             * TAMBAH DATA
             * ==========================================
             */
            if ($cek == 0)
            {
                $pathFile = null;


                /*
                 * Upload file
                 */
                if ($request->hasFile('contoh_dokumen'))
                {
                    $file = $request->file('contoh_dokumen');

                    $namaFile = time()
                        . '_'
                        . uniqid()
                        . '_'
                        . $file->getClientOriginalName();

                    $pathFile = $file->storeAs(
                        'public/master-jenis-dokumen',
                        $namaFile
                    );
                }


                JenisDokumen::create([
                    'id_master_layanan' => $request->id_master_layanan,
                    'nama_dokumen'      => $request->nama_dokumen,
                    'keterangan'        => $request->keterangan,
                    'contoh_dokumen'    => $pathFile,
                    'is_deleted'        => 0
                ]);


                return response()->json([
                    'status'  => 'success',
                    'message' => 'Jenis Dokumen Berhasil Ditambahkan',
                    'title'   => 'Proses Sukses'
                ]);
            }


            /*
             * ==========================================
             * UBAH DATA
             * ==========================================
             */

            $jenisDokumen = JenisDokumen::where('id', $request->id)
                ->first();


            $dataUpdate = [
                'id_master_layanan' => $request->id_master_layanan,
                'nama_dokumen'      => $request->nama_dokumen,
                'keterangan'        => $request->keterangan
            ];


            /*
             * Jika upload file baru
             */
            if ($request->hasFile('contoh_dokumen'))
            {
                /*
                 * Hapus file lama
                 */
                if (
                    !empty($jenisDokumen->contoh_dokumen)
                    &&
                    Storage::exists($jenisDokumen->contoh_dokumen)
                )
                {
                    Storage::delete(
                        $jenisDokumen->contoh_dokumen
                    );
                }


                /*
                 * Upload file baru
                 */
                $file = $request->file('contoh_dokumen');

                $namaFile = time()
                    . '_'
                    . uniqid()
                    . '_'
                    . $file->getClientOriginalName();


                $pathFile = $file->storeAs(
                    'public/master-jenis-dokumen',
                    $namaFile
                );


                $dataUpdate['contoh_dokumen'] = $pathFile;
            }


            JenisDokumen::where('id', $request->id)
                ->update($dataUpdate);


            return response()->json([
                'status'  => 'success',
                'message' => 'Jenis Dokumen Berhasil Diubah',
                'title'   => 'Proses Sukses'
            ]);
        }
        catch (\Throwable $th)
        {
            return response()->json([
                'status'  => 'error',
                'message' => $th->getMessage(),
                'title'   => 'Oopps.. Gagal Memproses Data'
            ]);
        }
    }


    public function detail(Request $request)
    {
        $data = JenisDokumen::where('id', $request->id)
            ->where('is_deleted', 0)
            ->first();

        if ($data)
        {
            if (!empty($data->contoh_dokumen))
            {
                $data->contoh_dokumen_url = route(
                    'master-jenis-dokumen.file',
                    ['id' => $data->id]
                );

                $data->contoh_dokumen_nama = basename(
                    $data->contoh_dokumen
                );
            }
            else
            {
                $data->contoh_dokumen_url = null;
                $data->contoh_dokumen_nama = null;
            }
        }

        return $data;
    }


    public function destroy(Request $request)
    {
        try
        {
            /*
             * Soft delete
             */
            JenisDokumen::where('id', $request->id)
                ->update([
                    'is_deleted' => 1
                ]);


            return response()->json([
                'status'  => 'success',
                'message' => 'Data Jenis Dokumen Berhasil Dihapus',
                'title'   => 'Proses Sukses'
            ]);
        }
        catch (\Throwable $th)
        {
            return response()->json([
                'status'  => 'error',
                'message' => $th->getMessage(),
                'title'   => 'Oopps.. Gagal Memproses Data'
            ]);
        }
    }


    /*
     * =========================================================
     * LIHAT / DOWNLOAD CONTOH DOKUMEN
     * =========================================================
     */
    public function file(Request $request)
    {
        $data = JenisDokumen::where('id', $request->id)
            ->where('is_deleted', 0)
            ->firstOrFail();


        if (
            empty($data->contoh_dokumen)
            ||
            !Storage::exists($data->contoh_dokumen)
        )
        {
            abort(404, 'Contoh dokumen tidak ditemukan.');
        }


        return response()->file(
            Storage::path($data->contoh_dokumen)
        );
    }
}