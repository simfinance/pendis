<?php

namespace App\Services;

use App\Models\Notification;

class NotificationService
{
    /**
     * Kirim notification ke 1 user
     */
    public function send(
        $userId,
        $title,
        $message,
        $url = null,
        $submissionId = null,
        $type = null
    ) {
        return Notification::create([
            'user_id'       => $userId,
            'submission_id' => $submissionId,
            'type'          => $type,
            'title'         => $title,
            'message'       => $message,
            'url'           => $url,
            'is_read'       => 0,
            'read_at'       => null,
        ]);
    }

    /**
     * Kirim notification ke beberapa user
     */
    public function sendToUsers(
        array $userIds,
        $title,
        $message,
        $url = null,
        $submissionId = null,
        $type = null
    ) {
        $notifications = [];

        foreach ($userIds as $userId) {

            if (empty($userId)) {
                continue;
            }

            $notifications[] = [
                'user_id'       => $userId,
                'submission_id' => $submissionId,
                'type'          => $type,
                'title'         => $title,
                'message'       => $message,
                'url'           => $url,
                'is_read'       => 0,
                'read_at'       => null,
                'created_at'    => now(),
                'updated_at'    => now(),
            ];
        }

        if (!empty($notifications)) {
            Notification::insert($notifications);
        }
    }
}