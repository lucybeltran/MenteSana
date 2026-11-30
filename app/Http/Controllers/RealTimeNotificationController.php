<?php

namespace App\Http\Controllers;

use App\Models\AdminNotification;
use App\Models\UserNotification;
use App\Support\RoleAuth;
use Illuminate\Http\Request;

class RealTimeNotificationController extends Controller
{
    public function poll(Request $request)
    {
        $guard = RoleAuth::detectGuard($request);
        $user  = RoleAuth::user($guard);

        if (!$user) {
            return response()->json([
                'authenticated' => false,
                'unread_count'  => 0,
                'latest_id'     => 0,
                'items'         => [],
            ]);
        }

        // Solo devolver notificaciones NO leídas: en cuanto se entra a una, desaparece
        if ($guard === 'admin' && $user->hasRole('admin')) {
            $unreadQuery = AdminNotification::where('is_read', false);
            $items = (clone $unreadQuery)->latest()->take(12)->get()->map(fn($n) => [
                'id'      => $n->id,
                'title'   => $n->title,
                'message' => $n->message,
                'is_read' => false,
                'time'    => $n->created_at->diffForHumans(),
                'link'    => route('admin.dashboard') . '?tab=' . ($n->action_tab ?: 'resumen'),
            ])->values();

            return response()->json([
                'authenticated' => true,
                'unread_count'  => (clone $unreadQuery)->count(),
                'latest_id'     => (int) ((clone $unreadQuery)->max('id') ?? 0),
                'items'         => $items,
            ]);
        }

        $unreadQuery = UserNotification::where('user_id', $user->id)->where('is_read', false);
        $items = (clone $unreadQuery)->latest()->take(12)->get()->map(fn($n) => [
            'id'      => $n->id,
            'title'   => $n->title,
            'message' => $n->message,
            'is_read' => false,
            'time'    => $n->created_at->diffForHumans(),
            'link'    => $n->link ?: ($guard === 'professional' ? route('profesional.panel') : route('dashboard')),
        ])->values();

        return response()->json([
            'authenticated' => true,
            'unread_count'  => (clone $unreadQuery)->count(),
            'latest_id'     => (int) ((clone $unreadQuery)->max('id') ?? 0),
            'items'         => $items,
        ]);
    }

    public function openOne(Request $request, int $id)
    {
        $guard = RoleAuth::detectGuard($request);
        $user  = RoleAuth::user($guard);

        if (!$user) {
            return response()->json(['ok' => false], 401);
        }

        if ($guard === 'admin' && $user->hasRole('admin')) {
            $notif = AdminNotification::find($id);
            if ($notif) {
                $notif->update(['is_read' => true]);
            }
        } else {
            UserNotification::where('id', $id)
                ->where('user_id', $user->id)
                ->update(['is_read' => true]);
        }

        return response()->json(['ok' => true]);
    }

    public function markRead(Request $request)
    {
        $guard = RoleAuth::detectGuard($request);
        $user  = RoleAuth::user($guard);

        if (!$user) {
            return response()->json(['ok' => false], 401);
        }

        if ($guard === 'admin' && $user->hasRole('admin')) {
            AdminNotification::where('is_read', false)->update(['is_read' => true]);
        } else {
            UserNotification::where('user_id', $user->id)->where('is_read', false)->update(['is_read' => true]);
        }

        return response()->json(['ok' => true, 'unread_count' => 0]);
    }
}
