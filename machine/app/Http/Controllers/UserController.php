<?php

namespace App\Http\Controllers;

use Hash;
use Auth;
use App\User;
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
        $data   = $user->orderBy('user')->get();

        foreach($data as $value)
        {
            $button = '<div class="btn-group-vertical">
            <div class="btn-group">
                <button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown" aria-expanded="false"></button>
                <ul class="dropdown-menu" style="">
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
            
            $user->create([
                'user'      => $request->username,
                'nama'      => $request->nama,
                'email'     => $request->email,
                'password'  => bcrypt($request->password)
            ]);

            return response()->json([
                'status'    => 'success',
                'message'   => 'User Berhasil Ditambahkan',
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
