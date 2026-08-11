<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function __construct(private readonly NotificationService $notificationService)
    {
    }

    public function index(Request $request): View
    {
        $user = $this->user($request);

        return view('notifications.index', [
            'notifications' => $this->notificationService->paginatedFor($user),
            'hasUnreadNotifications' => $this->notificationService->hasUnreadFor($user),
        ]);
    }

    public function open(Request $request, Notification $notification): RedirectResponse
    {
        $notification = $this->notificationService->markAsReadFor($this->user($request), $notification);

        if ($notification->content !== null) {
            return to_route('contents.show', $notification->content);
        }

        return to_route('notifications.index');
    }

    public function markAsRead(Request $request, Notification $notification): RedirectResponse
    {
        $this->notificationService->markAsReadFor($this->user($request), $notification);

        return back();
    }

    public function markAllAsRead(Request $request): RedirectResponse
    {
        $this->notificationService->markAllAsReadFor($this->user($request));

        return back();
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }
}
