<?php

namespace App\Libraries;

class ActivityLogger
{
    public static function log(string $action, string $description, ?string $entityType = null, ?int $entityId = null, ?int $userId = null): void
    {
        $resolvedUserId = $userId ?? (session()->get('user_id') ? (int) session()->get('user_id') : null);
        $ipAddress      = service('request')->getIPAddress() ?: '127.0.0.1';

        db_connect()->table('activity_logs')->insert([
            'user_id'     => $resolvedUserId,
            'action'      => $action,
            'entity_type' => $entityType,
            'entity_id'   => $entityId,
            'description' => mb_substr($description, 0, 255),
            'ip_address'  => $ipAddress,
            'created_at'  => date('Y-m-d H:i:s'),
        ]);
    }
}
