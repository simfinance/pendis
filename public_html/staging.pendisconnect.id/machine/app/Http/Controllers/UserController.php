<?php

namespace App\Http\Controllers;

use Hash;
use Auth;
use App\User;
use App\MenuAkses;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function data()
    {
        $i      = 0;
        $user   = new User;        
        $data   = $user->select('*', 'users.id as id', 'users.nama as nama', 'menu_group.nama as role', 'master_unit_kerja.nama as unit_kerja')
                    ->leftJoin('menu_group', 'users.role_id', 'menu_group.id')
                    ->leftJoin('master_unit_kerja', 'users.unit_id', 'master_unit_kerja.id')
                    ->orderBy('user')->get();

        foreach($data as $value)
        {
            $button = '<div class="btn-group-vertical">
            <div class="btn-group">
                <button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown" aria-expanded="false"></button>
                <ul class="dropdown-menu" style="">
                    <li><a class="dropdown-item" href="javascript:void(0)" onclick="ubahUser(\''.$value->user.'\')">Ubah Data</a></li>
                    <li><a class="dropdown-item" href="javascript:void(0)" onclick="suspendUser(\''.$value->user.'\')">Suspend User</a></li>
                    <li><a class="dropdown-item" href="javascript:void(0)" onclick="changePassword(\''.$value->user.'\')">Reset Password</a></li>
                    <li class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="javascript:void(0)" onclick="removeUser(\''.$value->user.'\')">Hapus User</a></li>
                </ul>
            </div>
        </div>
        ';

            $data[$i]->button           = $button;
            $data[$i]->tanggal_register = date("d/m/Y H:i", strtotime($value->created_at));

            $i++;
            
        }

        return $data;
    }

    public function detail(Request $request)
    {
        $data   = User::where('user', $request->user)->first();
        
        return $data;
    }

    public function changePassword(Request $request)
    {
        $user = new User;

        $data = $user->where('user', $request->username)->first();

        try
        {
            if($request->password == "SUSPEND")
            {
                $user->where('user', $request->username)->update([
                    'password' => "SUSPEND"
                ]);
            }
            else
            {
                $user->where('user', $request->username)->update([
                    'password' => bcrypt($request->password)
                ]);
            }

            return response()->json([
                'status'    => 'success',
                'message'   => 'Update Password Berhasil',
                'title'     => 'Proses Sukses'
            ]);
        }
        catch (\Throwable $th)
        {
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage(),
                'title' => 'Oopps.. Gagal Memproses Data'
            ]);    
        }
    }

    public function submit(Request $request)
    {
        $user = new User;

        try
        {
            $cek    = $user->where('user', $request->username)->count();

            if($cek == 0)
            {
                $user->create([
                    'user'      => $request->username,
                    'nama'      => $request->nama,
                    'email'     => $request->email,
                    'role_id'   => $request->role,
                    'unit_id'   => $request->unit_kerja,
                    'password'  => bcrypt($request->password)
                ]);   
            }
            else
            {
                if($request->filled('password'))
                {
                    $user->where('user', $request->username)->update([
                        'nama'      => $request->nama,
                        'email'     => $request->email,
                        'role_id'   => $request->role,
                        'unit_id'   => $request->unit_kerja,
                        'password'  => bcrypt($request->password)
                    ]);   
                }
                else
                {
                    $user->where('user', $request->username)->update([
                        'nama'      => $request->nama,
                        'email'     => $request->email,
                        'role_id'   => $request->role,
                        'unit_id'   => $request->unit_kerja
                    ]);   
                }
            }

            $cek_role   = MenuAkses::where('userid', $request->username)->count();
            
            if($cek_role == 0)
            {
                MenuAkses::create([
                    'userid'        => $request->username,
                    'menu_group_id' => $request->role,
                ]);
            }
            else
            {
                MenuAkses::where('userid', $request->username)->update([
                    'menu_group_id' => $request->role,
                ]);   
            }

            return response()->json([
                'status'    => 'success',
                'message'   => 'User Berhasil Diproses',
                'title'     => 'Proses Sukses'
            ]);
        }
        catch (\Throwable $th)
        {
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage(),
                'title' => 'Oopps.. Gagal Memproses Data'
            ]);    
        }
    }
    
    public function destroy(Request $request)
    {
        $user = new User;

        try
        {
            
            $user->where('user', $request->username)->delete();

            return response()->json([
                'status'    => 'success',
                'message'   => 'User Berhasil Dihapus',
                'title'     => 'Proses Sukses'
            ]);
        }
        catch (\Throwable $th)
        {
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage(),
                'title' => 'Oopps.. Gagal Memproses Data'
            ]);    
        }
    }
}
