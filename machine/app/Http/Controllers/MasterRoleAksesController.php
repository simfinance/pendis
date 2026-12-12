<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MasterRoleAksesController extends Controller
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

        $title = 'Master Role Akses';

        return view('contents.system.role-akses', compact('title'));
    }

    public function data()
    {
        $this->ensureAdmin();

        $roles = DB::table('menu_group')
            ->orderBy('id')
            ->get();

        foreach ($roles as $role)
        {
            $roleId = (int) $role->id;

            $role->user_count = DB::table('users')
                ->where('role_id', $roleId)
                ->count();

            $role->menu_count = DB::table('menu_group_akses')
                ->where('group_id', (string) $roleId)
                ->distinct()
                ->count('menu_id');

            $role->is_protected = $roleId === 1;

            $role->button = '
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
                                onclick="manageRoleAccess(' . $roleId . ')"
                            >
                                <i class="fas fa-key mr-2 text-success"></i>
                                Atur Hak Akses Menu
                            </a>
                        </li>

                        <li>
                            <a
                                class="dropdown-item ' . ($roleId === 1 ? 'disabled text-muted' : '') . '"
                                href="javascript:void(0)"
                                onclick="' . ($roleId === 1 ? 'return false' : 'editRole(' . $roleId . ')') . '"
                            >
                                <i class="fas fa-edit mr-2 text-success"></i>
                                Ubah Nama Role
                            </a>
                        </li>

                        <li class="dropdown-divider"></li>

                        <li>
                            <a
                                class="dropdown-item text-danger ' . ($roleId === 1 ? 'disabled' : '') . '"
                                href="javascript:void(0)"
                                onclick="' . ($roleId === 1 ? 'return false' : 'removeRole(' . $roleId . ')') . '"
                            >
                                <i class="fas fa-trash-alt mr-2"></i>
                                Hapus Role
                            </a>
                        </li>
                    </ul>
                </div>
            ';
        }

        return response()->json($roles);
    }

    public function menus()
    {
        $this->ensureAdmin();

        $menus = DB::table('menu_master')
            ->select(
                'id',
                'id_header',
                'nama_menu',
                'type_menu',
                'icon',
                'route_name',
                'no_urut'
            )
            ->orderBy('no_urut')
            ->orderBy('id')
            ->get();

        return response()->json($menus);
    }

    public function detail(Request $request)
    {
        $this->ensureAdmin();

        $request->validate([
            'id' => 'required|integer|exists:menu_group,id'
        ]);

        $role = DB::table('menu_group')
            ->where('id', $request->id)
            ->first();

        $menuIds = DB::table('menu_group_akses')
            ->where('group_id', (string) $request->id)
            ->pluck('menu_id')
            ->map(function ($menuId)
            {
                return (int) $menuId;
            })
            ->values();

        return response()->json([
            'id' => (int) $role->id,
            'nama' => $role->nama,
            'menu_ids' => $menuIds
        ]);
    }

    public function submit(Request $request)
    {
        $this->ensureAdmin();

        $request->merge([
            'nama' => trim((string) $request->nama)
        ]);

        $uniqueName = Rule::unique('menu_group', 'nama');

        if ($request->filled('id'))
        {
            $request->validate([
                'id' => 'required|integer|exists:menu_group,id'
            ]);

            if ((int) $request->id === 1)
            {
                return $this->responseError(
                    'Nama role Superadmin tidak dapat diubah.',
                    422
                );
            }

            $uniqueName->ignore($request->id);
        }

        $validated = $request->validate([
            'id' => 'nullable|integer',
            'nama' => [
                'required',
                'string',
                'max:255',
                $uniqueName
            ]
        ]);

        try
        {
            if (!empty($validated['id']))
            {
                DB::table('menu_group')
                    ->where('id', $validated['id'])
                    ->update([
                        'nama' => $validated['nama'],
                        'updated_at' => now()
                    ]);

                $message = 'Nama role berhasil diperbarui.';
            }
            else
            {
                DB::table('menu_group')->insert([
                    'nama' => $validated['nama'],
                    'created_at' => now(),
                    'updated_at' => now()
                ]);

                $message = 'Role baru berhasil ditambahkan.';
            }

            return response()->json([
                'status' => 'success',
                'message' => $message,
                'title' => 'Proses Sukses'
            ]);
        }
        catch (\Throwable $th)
        {
            return $this->responseError('Gagal menyimpan data role.');
        }
    }

    public function saveAccess(Request $request)
    {
        $this->ensureAdmin();

        $request->validate([
            'role_id' => 'required|integer|exists:menu_group,id',
            'menu_ids' => 'nullable|array',
            'menu_ids.*' => 'integer|distinct|exists:menu_master,id'
        ]);

        $roleId = (int) $request->role_id;

        if ($roleId === 1)
        {
            return $this->responseError(
                'Hak akses Superadmin bersifat penuh dan tidak dapat diubah.',
                422
            );
        }

        try
        {
            $selectedIds = collect($request->input('menu_ids', []))
                ->map(function ($menuId)
                {
                    return (int) $menuId;
                })
                ->unique()
                ->values();

            $menuMap = DB::table('menu_master')
                ->select('id', 'id_header')
                ->get()
                ->keyBy('id');

            $resolvedIds = [];

            foreach ($selectedIds as $menuId)
            {
                $currentId = $menuId;
                $visited = [];

                while (
                    isset($menuMap[$currentId]) &&
                    !in_array($currentId, $visited, true)
                )
                {
                    $visited[] = $currentId;
                    $resolvedIds[$currentId] = $currentId;

                    $parentId = (int) $menuMap[$currentId]->id_header;

                    if ($parentId <= 0)
                    {
                        break;
                    }

                    $currentId = $parentId;
                }
            }

            DB::transaction(function () use ($roleId, $resolvedIds)
            {
                DB::table('menu_group')
                    ->where('id', $roleId)
                    ->lockForUpdate()
                    ->first();

                DB::table('menu_group_akses')
                    ->where('group_id', (string) $roleId)
                    ->delete();

                if (count($resolvedIds) > 0)
                {
                    $rows = [];

                    foreach (array_values($resolvedIds) as $menuId)
                    {
                        $rows[] = [
                            'group_id' => (string) $roleId,
                            'menu_id' => (string) $menuId,
                            'created_at' => now(),
                            'updated_at' => now()
                        ];
                    }

                    DB::table('menu_group_akses')->insert($rows);
                }
            });

            return response()->json([
                'status' => 'success',
                'message' => 'Hak akses menu role berhasil diperbarui.',
                'title' => 'Proses Sukses'
            ]);
        }
        catch (\Throwable $th)
        {
            return $this->responseError('Gagal menyimpan hak akses menu role.');
        }
    }

    public function destroy(Request $request)
    {
        $this->ensureAdmin();

        $request->validate([
            'id' => 'required|integer|exists:menu_group,id'
        ]);

        $roleId = (int) $request->id;

        if ($roleId === 1)
        {
            return $this->responseError(
                'Role Superadmin merupakan role sistem dan tidak dapat dihapus.',
                422
            );
        }

        try
        {
            DB::transaction(function () use ($roleId)
            {
                DB::table('menu_group')
                    ->where('id', $roleId)
                    ->lockForUpdate()
                    ->first();

                $isUsedByUsers = DB::table('users')
                    ->where('role_id', $roleId)
                    ->exists();

                $isUsedByMenuAccess = DB::table('menu_akses')
                    ->where('menu_group_id', $roleId)
                    ->exists();

                if ($isUsedByUsers || $isUsedByMenuAccess)
                {
                    abort(
                        422,
                        'Role tidak dapat dihapus karena masih digunakan oleh akun pengguna.'
                    );
                }

                DB::table('menu_group_akses')
                    ->where('group_id', (string) $roleId)
                    ->delete();

                DB::table('menu_group')
                    ->where('id', $roleId)
                    ->delete();
            });

            return response()->json([
                'status' => 'success',
                'message' => 'Role berhasil dihapus.',
                'title' => 'Proses Sukses'
            ]);
        }
        catch (\Symfony\Component\HttpKernel\Exception\HttpException $th)
        {
            return $this->responseError(
                $th->getMessage(),
                $th->getStatusCode()
            );
        }
        catch (\Throwable $th)
        {
            return $this->responseError('Gagal menghapus role.');
        }
    }
}
