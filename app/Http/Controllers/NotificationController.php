<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;

class NotificationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $notifications = $user->notifications()->latest('id')->limit(20)->get();

        return response()->json([
            'data' => $notifications->map(fn (DatabaseNotification $notification) => [
                'id' => $notification->id,
                'type' => $notification->type,
                'message' => $notification->data['message'],
                'url' => $notification->data['url'],
                'read_at' => $notification->read_at?->toISOString(),
                'created_at' => $notification->created_at->toISOString(),
            ]),
            'unread_count' => $user->unreadNotifications()->count(),
        ]);
    }

    public function read(Request $request, string $id): JsonResponse
    {
        $user = $request->user();
        $notification = $user->notifications()->findOrFail($id);
        $user->unreadNotifications()->whereKey($id)->update(['read_at' => now()]);
        $notification->refresh();

        return response()->json([
            'data' => [
                'id' => $notification->id,
                'read_at' => $notification->read_at->toISOString(),
            ],
            'unread_count' => $user->unreadNotifications()->count(),
        ]);
    }
}
