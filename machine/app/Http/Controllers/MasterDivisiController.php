<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MasterDivisiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    private function ensureAdmin()
    {
        abort_unless((int) Auth::user()->role_id === 1, 403);
    }

    public function viewMaster()
    {
        $this->ensureAdmin();

        $title = "Master Divisi";

        return view('contents.master.divisi', compact('title'));
    }

    public function data()
    {
        $this->ensureAdmin();

        $data = DB::table('master_divisi')
            ->orderBy('id')
            ->get();

        foreach ($data as $value)
        {
            $id = (int) $value->id;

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
                                onclick="editDivisi(' . $id . ')"
                            >
                                <i class="fas fa-edit mr-2 text-success"></i>
                                Ubah Data
                            </a>
                        </li>

                        <li class="dropdown-divider"></li>

                        <li>
                            <a
                                class="dropdown-item"
                                href="javascript:void(0)"
                                onclick="removeDivisi(' . $id . ')"
                            >
                                <i class="fas fa-trash-alt mr-2 text-danger"></i>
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
            'nama_divisi' => trim((string) $request->nama_divisi)
        ]);

        $uniqueName = Rule::unique('master_divisi', 'nama_divisi');

        if ($request->filled('id'))
        {
            $uniqueName->ignore($request->id);
        }

        $validated = $request->validate([
            'id' => 'nullable|integer|exists:master_divisi,id',
            'nama_divisi' => [
                'required',
                'string',
                'max:100',
                $uniqueName
            ]
        ]);

        try
        {
            if (!empty($validated['id']))
            {
                DB::table('master_divisi')
                    ->where('id', $validated['id'])
                    ->update([
                        'nama_divisi' => trim($validated['nama_divisi']),
                        'updated_at' => now()
                    ]);

                $message = 'Nama divisi berhasil diperbarui.';
            }
            else
            {
                DB::transaction(function () use ($validated)
                {
                    $nextId = (int) DB::table('master_divisi')->max('id') + 1;

                    DB::table('master_divisi')->insert([
                        'id' => $nextId,
                        'nama_divisi' => trim($validated['nama_divisi']),
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                });

                $message = 'Divisi berhasil ditambahkan.';
            }

            return response()->json([
                'status' => 'success',
                'message' => $message,
                'title' => 'Proses Sukses'
            ]);
        }
        catch (\Throwable $th)
        {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menyimpan data divisi.',
                'title' => 'Oopps.. Gagal Memproses Data'
            ], 500);
        }
    }

    public function detail(Request $request)
    {
        $this->ensureAdmin();

        $request->validate([
            'id' => 'required|integer|exists:master_divisi,id'
        ]);

        return response()->json(
            DB::table('master_divisi')
                ->where('id', $request->id)
                ->first()
        );
    }

    public function destroy(Request $request)
    {
        $this->ensureAdmin();

        $request->validate([
            'id' => 'required|integer|exists:master_divisi,id'
        ]);

        try
        {
            $isUsedByUsers = DB::table('users')
                ->where('id_divisi', $request->id)
                ->exists();

            $isUsedByWorkflow = DB::table('workflow_configs')
                ->where('division_id', $request->id)
                ->exists();

            $isUsedBySubmissions = DB::table('submissions')
                ->where('divisi_pemohon_id', $request->id)
                ->exists();

            if ($isUsedByUsers || $isUsedByWorkflow || $isUsedBySubmissions)
            {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Divisi tidak dapat dihapus karena masih digunakan oleh pengguna, konfigurasi alur, atau pengajuan.',
                    'title' => 'Data Masih Digunakan'
                ], 422);
            }

            DB::table('master_divisi')
                ->where('id', $request->id)
                ->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Divisi berhasil dihapus.',
                'title' => 'Proses Sukses'
            ]);
        }
        catch (\Throwable $th)
        {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menghapus data divisi.',
                'title' => 'Oopps.. Gagal Memproses Data'
            ], 500);
        }
    }
}
