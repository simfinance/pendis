<?php

namespace App\\Http\\Controllers;

use Auth;
use App\\User;
use Illuminate\\Http\\Request;
use Illuminate\\Support\\Facades\\DB;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    private function ensureAdmin()
    {
        abort_unless((int) Auth::user()->role_id === 1, 403);
    }

    private function validateDivision(Request $request)
    {
        if ((int) $request->role_id !== 1 && !$request->filled('id_divisi')) {
            return response()->json([
                'status' => 'error',
                'message' => 'Divisi wajib dipilih untuk user selain Superadmin.',
                'title' => 'Validasi Gagal'
            ], 422);
        }

        return null;
    }

    private function syncUserMenuAccess($username, $roleId)
    {
        $menuAccess = DB::table('menu_akses')
            ->where('userid', $username)
            ->first();

        if ($menuAccess) {
            DB::table('menu_akses')
                ->where('userid', $username)
                ->update([
                    'menu_group_id' => $roleId,
                    'updated_at' => now()
                ]);

            return;
        }

        DB::table('menu_akses')->insert([
            'userid' => $username,
            'menu_group_id' => $roleId,
            'allowed_ip' => json_encode(['*']),
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }

    public function data()
    {
        $this->ensureAdmin();

        $users = User::query()
            ->leftJoin('menu_group', 'users.role_id', '=', 'menu_group.id')
            ->leftJoin('master_divisi', 'users.id_divisi', '=', 'master_divisi.id')
            ->select(
                'users.*',
                'menu_group.nama as role_name',
                'master_divisi.nama_divisi'
            )
            ->orderBy('users.user')
            ->get();

        foreach ($users as $user) {
            $user->button = '<div class="btn-group-vertical">
                <div class="btn-group">
                    <button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown" aria-expanded="false"></button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="editUserAccess(' . $user->id . ', ' . (int) $user->role_id . ', ' . (int) $user->id_divisi . ')">Atur Role/Divisi</a></li>
                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="suspendUser(\\'' . $user->user . '\\')">Suspend User</a></li>
                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="changePassword(\\'' . $user->user . '\\')">Reset Password</a></li>
                        <li class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="removeUser(\\'' . $user->user . '\\')">Hapus User</a></li>
                    </ul>
                </div>
            </div>';

            $user->tanggal_register = date("d/m/Y H:i", strtotime($user->created_at));
        }

        return $users;
    }

    public function changePassword(Request $request)
    {
        $this->ensureAdmin();

        $request->validate([
            'username' => 'required|string|exists:users,user',
            'password' => 'required|string'
        ]);

        try {
            $password = $request->password === "SUSPEND"
                ? "SUSPEND"
                : bcrypt($request->password);

            User::where('user', $request->username)->update([
                'password' => $password
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Update Password Berhasil',
                'title' => 'Proses Sukses'
            ]);
        } catch (\\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal memperbarui password user.',
                'title' => 'Oopps.. Gagal Memproses Data'
            ], 500);
        }
    }

    public function submit(Request $request)
    {
        $this->ensureAdmin();

        $request->validate([
            'username' => 'required|string|max:45|unique:users,user',
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
            'role_id' => 'required|integer|exists:menu_group,id',
            'id_divisi' => 'nullable|integer|exists:master_divisi,id',
        ]);

        $divisionError = $this->validateDivision($request);

        if ($divisionError) {
            return $divisionError;
        }

        $divisionId = (int) $request->role_id === 1
            ? null
            : $request->id_divisi;

        try {
            DB::transaction(function () use ($request, $divisionId) {
                User::create([
                    'user' => $request->username,
                    'nama' => $request->nama,
                    'email' => $request->email,
                    'password' => bcrypt($request->password),
                    'role_id' => $request->role_id,
                    'id_divisi' => $divisionId
                ]);

                $this->syncUserMenuAccess(
                    $request->username,
                    $request->role_id
                );
            });

            return response()->json([
                'status' => 'success',
                'message' => 'User Berhasil Ditambahkan',
                'title' => 'Proses Sukses'
            ]);
        } catch (\\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menambahkan user dan hak aksesnya.',
                'title' => 'Oopps.. Gagal Memproses Data'
            ], 500);
        }
    }

    public function updateAccess(Request $request)
    {
        $this->ensureAdmin();

        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'role_id' => 'required|integer|exists:menu_group,id',
            'id_divisi' => 'nullable|integer|exists:master_divisi,id',
        ]);

        $divisionError = $this->validateDivision($request);

        if ($divisionError) {
            return $divisionError;
        }

        try {
            DB::transaction(function () use ($request) {
                $user = User::where('id', $request->user_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    (int) $user->id === (int) Auth::id() &&
                    (int) $request->role_id !== 1
                ) {
                    abort(422, 'Role Superadmin pada akun yang sedang digunakan tidak dapat diubah.');
                }

                if (
                    (int) $user->role_id === 1 &&
                    (int) $request->role_id !== 1 &&
                    User::where('role_id', 1)->count() <= 1
                ) {
                    abort(422, 'Tidak dapat mengubah role Superadmin terakhir.');
                }

                $divisionId = (int) $request->role_id === 1
                    ? null
                    : $request->id_divisi;

                $user->update([
                    'role_id' => $request->role_id,
                    'id_divisi' => $divisionId
                ]);

                $this->syncUserMenuAccess(
                    $user->user,
                    $request->role_id
                );
            });

            return response()->json([
                'status' => 'success',
                'message' => 'Role dan divisi user berhasil diperbarui.',
                'title' => 'Proses Sukses'
            ]);
        } catch (\\Symfony\\Component\\HttpKernel\\Exception\\HttpException $th) {
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage(),
                'title' => 'Validasi Gagal'
            ], $th->getStatusCode());
        } catch (\\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal memperbarui role dan divisi user.',
                'title' => 'Oopps.. Gagal Memproses Data'
            ], 500);
        }
    }

    public function destroy(Request $request)
    {
        $this->ensureAdmin();

        $request->validate([
            'username' => 'required|string|exists:users,user'
        ]);

        try {
            DB::transaction(function () use ($request) {
                $user = User::where('user', $request->username)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ((int) $user->id === (int) Auth::id()) {
                    abort(422, 'Akun yang sedang digunakan tidak dapat dihapus.');
                }

                if (
                    (int) $user->role_id === 1 &&
                    User::where('role_id', 1)->count() <= 1
                ) {
                    abort(422, 'Superadmin terakhir tidak dapat dihapus.');
                }

                DB::table('menu_akses')
                    ->where('userid', $user->user)
                    ->delete();

                $user->delete();
            });

            return response()->json([
                'status' => 'success',
                'message' => 'User dan relasi aksesnya berhasil dihapus.',
                'title' => 'Proses Sukses'
            ]);
        } catch (\\Symfony\\Component\\HttpKernel\\Exception\\HttpException $th) {
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage(),
                'title' => 'Validasi Gagal'
            ], $th->getStatusCode());
        } catch (\\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menghapus user dan relasi aksesnya.',
                'title' => 'Oopps.. Gagal Memproses Data'
            ], 500);
        }
    }
}
