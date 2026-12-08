<?php

namespace App\Http\Controllers;

use App\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * ============================================================
     * UNREAD COUNT
     * ============================================================
     *
     * Mengambil jumlah notification yang belum dibaca
     * khusus untuk user yang sedang login.
     */
    public function unread()
    {
        $count = Notification::query()
            ->where('user_id', Auth::id())
            ->where('is_read', 0)
            ->count();

        return response()->json([
            'count' => $count
        ]);
    }


    /**
     * ============================================================
     * DATA NOTIFICATION
     * ============================================================
     *
     * Mengambil daftar notification milik user login.
     *
     * Tidak mengambil notification user lain.
     */
    public function data()
    {
        $notifications = Notification::query()
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get([
                'id',
                'submission_id',
                'type',
                'title',
                'message',
                'is_read',
                'read_at',
                'created_at'
            ]);

        return response()->json($notifications);
    }


    /**
     * ============================================================
     * DETAIL NOTIFICATION
     * ============================================================
     *
     * User hanya boleh membuka notification miliknya sendiri.
     *
     * Saat notification dibuka:
     * - is_read = 1
     * - read_at diisi
     * - notification dikirim ke halaman detail
     */
    public function detail($id)
    {
        $notification = Notification::query()
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        /**
         * Tandai sudah dibaca.
         */
        if (!$notification->is_read)
        {
            $notification->is_read = 1;
            $notification->read_at = now();
            $notification->save();
        }

        return view('notifications.detail', [
            'notification' => $notification
        ]);
    }


    /**
     * ============================================================
     * MARK ALL AS READ
     * ============================================================
     *
     * Hanya notification milik user login yang diubah.
     */
    public function readAll()
    {
        Notification::query()
            ->where('user_id', Auth::id())
            ->where('is_read', 0)
            ->update([
                'is_read' => 1,
                'read_at' => now(),
                'updated_at' => now(),
            ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Semua notifikasi telah dibaca.'
        ]);
    }
}