<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MasterTipePengajuanController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    private function ensureAdmin()
    {
        abort_unless((int) Auth::user()->role_id === 1, 403);
    }

    private function responseError($message, $status = 500)
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
            'title' => $status === 422 ? 'Validasi Gagal' : 'Oopps.. Gagal Memproses Data'
        ], $status);
    }

    public function viewMaster()
    {
        $this->ensureAdmin();

        $title = 'Master Tipe Pengajuan';

        return view('contents.master.tipe-pengajuan', compact('title'));
    }

    public function data()
    {
        $this->ensureAdmin();

        $data = DB::table('master_jenis_pengajuan')
            ->where('is_deleted', 0)
            ->orderBy('id')
            ->get();

        foreach ($data as $value)
        {
            $id = (int) $value->id;

            $value->submission_count = DB::table('submissions')
                ->where('tipe_pengajuan', (string) $id)
                ->count();

            $value->button = '
                <div class="btn-group">
                    <button
                        type="button"
                        class="btn btn-sm btn-success dropdown-toggle"
                        data-toggle="dropdown"
                        aria-expanded="false"
                    ></button>

                    <ul class="dropdown-menu dropdown-menu-right">
                        <li>
                            <a
                                class="dropdown-item"
                                href="javascript:void(0)"
                                onclick="editTipePengajuan(' . $id . ')"
                            >
                                <i class="fas fa-edit mr-2 text-success"></i>
                                Ubah Data
                            </a>
                        </li>

                        <li class="dropdown-divider"></li>

                        <li>
                            <a
                                class="dropdown-item text-danger"
                                href="javascript:void(0)"
                                onclick="removeTipePengajuan(' . $id . ')"
                            >
                                <i class="fas fa-trash-alt mr-2"></i>
                                Hapus Data
                            </a>
                        </li>
                    </ul>
                </div>
            ';
        }

        return response()->json($data);
    }

    public function submit(Request $request)
    {
        $this->ensureAdmin();

        $request->merge([
            'nama_pengajuan' => trim((string) $request->nama_pengajuan),
            'catatan' => trim((string) $request->catatan)
        ]);

        $uniqueName = Rule::unique('master_jenis_pengajuan', 'nama_pengajuan')
            ->where(function ($query)
            {
                $query->where('is_deleted', 0);
            });

        if ($request->filled('id'))
        {
            $request->validate([
                'id' => 'required|integer|exists:master_jenis_pengajuan,id'
            ]);

            $uniqueName->ignore($request->id);
        }

        $validated = $request->validate([
            'id' => 'nullable|integer',
            'nama_pengajuan' => [
                'required',
                'string',
                'max:255',
                $uniqueName
            ],
            'catatan' => 'nullable|string'
        ]);

        try
        {
            if (!empty($validated['id']))
            {
                $isActive = DB::table('master_jenis_pengajuan')
                    ->where('id', $validated['id'])
                    ->where('is_deleted', 0)
                    ->exists();

                if (!$isActive)
                {
                    return $this->responseError('Data tipe pengajuan tidak ditemukan atau sudah dihapus.', 404);
                }

                DB::table('master_jenis_pengajuan')
                    ->where('id', $validated['id'])
                    ->where('is_deleted', 0)
                    ->update([
                        'nama_pengajuan' => $validated['nama_pengajuan'],
                        'catatan' => !empty($validated['catatan']) ? $validated['catatan'] : null,
                        'updated_at' => now()
                    ]);

                $message = 'Tipe pengajuan berhasil diperbarui.';
            }
            else
            {
                DB::table('master_jenis_pengajuan')->insert([
                    'nama_pengajuan' => $validated['nama_pengajuan'],
                    'catatan' => !empty($validated['catatan']) ? $validated['catatan'] : null,
                    'is_deleted' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);

                $message = 'Tipe pengajuan berhasil ditambahkan.';
            }

            return response()->json([
                'status' => 'success',
                'message' => $message,
                'title' => 'Proses Sukses'
            ]);
        }
        catch (\Throwable $th)
        {
            report($th);

            return $this->responseError('Gagal menyimpan data tipe pengajuan.');
        }
    }

    public function detail(Request $request)
    {
        $this->ensureAdmin();

        $request->validate([
            'id' => 'required|integer|exists:master_jenis_pengajuan,id'
        ]);

        $data = DB::table('master_jenis_pengajuan')
            ->where('id', $request->id)
            ->where('is_deleted', 0)
            ->first();

        if (!$data)
        {
            return $this->responseError('Data tipe pengajuan tidak ditemukan.', 404);
        }

        return response()->json($data);
    }

    public function destroy(Request $request)
    {
        $this->ensureAdmin();

        $request->validate([
            'id' => 'required|integer|exists:master_jenis_pengajuan,id'
        ]);

        try
        {
            $updated = DB::table('master_jenis_pengajuan')
                ->where('id', $request->id)
                ->where('is_deleted', 0)
                ->update([
                    'is_deleted' => 1,
                    'updated_at' => now()
                ]);

            if (!$updated)
            {
                return $this->responseError('Data tipe pengajuan tidak ditemukan atau sudah dihapus.', 404);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Tipe pengajuan berhasil dihapus.',
                'title' => 'Proses Sukses'
            ]);
        }
        catch (\Throwable $th)
        {
            report($th);

            return $this->responseError('Gagal menghapus data tipe pengajuan.');
        }
    }
}