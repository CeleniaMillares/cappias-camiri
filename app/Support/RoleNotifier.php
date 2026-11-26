<?php

namespace App\Support;

use App\Models\Usuario;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Notification as NotificationFacade;

class RoleNotifier
{
    public static function notifyRole(string $role, Notification $notification): void
    {
        $users = Usuario::whereHas('roles', fn ($q) => $q->where('nombre', $role))
            ->where('activo', true)
            ->get();
        if ($users->isNotEmpty()) {
            NotificationFacade::send($users, $notification);
        }
    }

    public static function notifyRoleOnce(string $role, Notification $notification, array $matchData = []): void
    {
        $users = Usuario::whereHas('roles', fn ($q) => $q->where('nombre', $role))
            ->where('activo', true)
            ->get();
        foreach ($users as $user) {
            self::notifyUserOnce($user, $notification, $matchData);
        }
    }

    public static function notifyUserOnce(Usuario $user, Notification $notification, array $matchData = []): void
    {
        $query = $user->unreadNotifications()->where('type', $notification::class);
        $driver = $user->getConnection()->getDriverName();
        foreach ($matchData as $key => $value) {
            if ($driver === 'pgsql') {
                $query->whereRaw("(data::jsonb)->>? = ?", [$key, (string) $value]);
            } else {
                $query->where("data->{$key}", (string) $value);
            }
        }
        if (! $query->exists()) {
            $user->notify($notification);
        }
    }
}
