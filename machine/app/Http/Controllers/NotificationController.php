<?php

namespace App\Http\Controllers;

use App\Notification;
use App\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Data notifikasi untuk dropdown navbar
     */
    public function data()
    {
        $data = Notification::where('user_id', Auth::user()->id)
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        return response()->json($data);
    }

    /**
     * Jumlah notifikasi yang belum dibaca
     */
    public function unread()
    {
        $count = Notification::where('user_id', Auth::user()->id)
            ->where('is_read', 0)
            ->count();

        return response()->json([
            'count' => $count
        ]);
    }

    /**
     * Halaman detail notifikasi
     *
     * Klik notifikasi:
     * 1. Pastikan notifikasi milik user yang login
     * 2. Tandai sebagai sudah dibaca
     * 3. Ambil data submission jika ada
     * 4. Tampilkan halaman detail notifikasi
     */
    public function detail($id)
    {
        $notification = Notification::where('id', $id)
            ->where('user_id', Auth::user()->id)
            ->firstOrFail();

        // Otomatis tandai sudah dibaca ketika halaman detail dibuka
        if ((int) $notification->is_read === 0)
        {
            $notification->is_read = 1;
            $notification->read_at = now();
            $notification->save();
        }

        $submission = null;

        if (!empty($notification->submission_id))
        {
            $submission = Submission::select(
                    'submissions.*',
                    DB::raw("master_divisi.nama_divisi AS nama_divisi_pemohon"),
                    'workflow_config_steps.nama_tahapan'
                )
                ->leftJoin(
                    'workflow_config_steps',
                    'submissions.current_workflow_step_id',
                    '=',
                    'workflow_config_steps.id'
                )
                ->leftJoin(
                    'master_divisi',
                    'submissions.divisi_pemohon_id',
                    '=',
                    'master_divisi.id'
                )
                ->where('submissions.id', $notification->submission_id)
                ->first();

            if ($submission)
            {
                $user = Auth::user();

                abort_unless(
                    (int) $user->role_id === 1 ||
                    (int) $user->id === (int) $submission->created_by ||
                    (int) $user->id_divisi === (int) $submission->divisi_pemohon_id,
                    403
                );
            }
        }

        return view(
            'contents.notifications.detail',
            compact(
                'notification',
                'submission'
            )
        );
    }

    /**
     * Endpoint untuk menandai satu notifikasi sudah dibaca.
     *
     * Tetap dipertahankan jika ada kebutuhan AJAX dari tempat lain.
     */
    public function read($id)
    {
        $notification = Notification::where('id', $id)
            ->where('user_id', Auth::user()->id)
            ->firstOrFail();

        if ((int) $notification->is_read === 0)
        {
            $notification->is_read = 1;
            $notification->read_at = now();
            $notification->save();
        }

        return response()->json([
            'status' => 'success'
        ]);
    }

    /**
     * Tandai seluruh notifikasi user sebagai sudah dibaca
     */
    public function readAll()
    {
        Notification::where('user_id', Auth::user()->id)
            ->where('is_read', 0)
            ->update([
                'is_read' => 1,
                'read_at' => now()
            ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Semua notifikasi telah ditandai sudah dibaca'
        ]);
    }
}