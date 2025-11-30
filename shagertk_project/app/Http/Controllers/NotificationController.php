<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class NotificationController extends Controller
{
    /**
     * Send notification to users
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function sendNotification(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id',
            'title' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'البيانات المدخلة غير صحيحة',
                'errors' => $validator->errors()
            ], 422);
        }

        $userIds = $request->user_ids;
        $title = $request->title;
        $message = $request->message;
        $now = Carbon::now();

        $notifications = [];
        foreach ($userIds as $userId) {
            $notifications[] = [
                'user_id' => $userId,
                'title' => $title,
                'message' => $message,
                'date' => $now->format('Y-m-d'),
                'time' => $now->format('H:i:s'),
                'icon' => 'default',
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        UserNotification::insert($notifications);

        return response()->json([
            'message' => 'تم إرسال الإشعارات بنجاح',
            'count' => count($notifications)
        ], 200);
    }

    /**
     * Send notification to all users
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function sendToAll(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'message' => 'required|string|max:1000',
            'icon' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'البيانات المدخلة غير صحيحة',
                'errors' => $validator->errors()
            ], 422);
        }

        $users = User::where('role', '!=', 'admin')->pluck('id');
        $message = $request->message;
        $icon = $request->icon ?? 'default';
        $now = Carbon::now();

        $notifications = [];
        foreach ($users as $userId) {
            $notifications[] = [
                'user_id' => $userId,
                'message' => $message,
                'date' => $now->format('Y-m-d'),
                'time' => $now->format('H:i:s'),
                'icon' => $icon,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        // Insert in chunks to avoid memory issues
        $chunks = array_chunk($notifications, 500);
        foreach ($chunks as $chunk) {
            UserNotification::insert($chunk);
        }

        return response()->json([
            'message' => 'تم إرسال الإشعارات لجميع المستخدمين بنجاح',
            'count' => count($notifications)
        ], 200);
    }

    /**
     * Get all users for notification selection
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getUsers()
    {
        $users = User::where('role', '!=', 'admin')
            ->select('id', 'name', 'email')
            ->orderBy('name')
            ->get();

        return response()->json($users, 200);
    }

    /**
     * Get admin actions/notifications for dashboard
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAdminActions(Request $request)
    {
        $limit = $request->get('limit', 10);
        $actions = [];

        // Get recent user notifications sent by admin
        $recentNotifications = UserNotification::with('user:id,name,email')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();

        foreach ($recentNotifications as $notification) {
            $actions[] = [
                'id' => 'notification_' . $notification->id,
                'type' => 'notification_sent',
                'title' => 'إرسال إشعار',
                'message' => $notification->message,
                'icon' => $notification->icon ?? 'bell',
                'user' => $notification->user ? [
                    'name' => $notification->user->name,
                    'email' => $notification->user->email
                ] : null,
                'date' => $notification->date,
                'time' => $notification->time,
                'created_at' => $notification->created_at->format('Y-m-d H:i:s'),
                'timestamp' => $notification->created_at->timestamp,
            ];
        }

        // Get recent user management actions (we'll track these in UserController)
        // For now, we'll get recent users created/updated
        $recentUsers = User::whereNotNull('created_at')
            ->orderBy('updated_at', 'desc')
            ->limit(5)
            ->get();

        foreach ($recentUsers as $user) {
            $actions[] = [
                'id' => 'user_' . $user->id,
                'type' => 'user_created',
                'title' => 'مستخدم جديد',
                'message' => "تم إنشاء مستخدم جديد: {$user->name}",
                'icon' => 'user-plus',
                'user' => [
                    'name' => $user->name,
                    'email' => $user->email
                ],
                'date' => $user->created_at->format('Y-m-d'),
                'time' => $user->created_at->format('H:i:s'),
                'created_at' => $user->created_at->format('Y-m-d H:i:s'),
                'timestamp' => $user->created_at->timestamp,
            ];
        }

        // Sort by timestamp (most recent first)
        usort($actions, function($a, $b) {
            return $b['timestamp'] - $a['timestamp'];
        });

        // Limit to requested number
        $actions = array_slice($actions, 0, $limit);

        return response()->json([
            'actions' => $actions,
            'count' => count($actions)
        ], 200);
    }
}

