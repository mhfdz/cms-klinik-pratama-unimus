<?php

namespace App\View\Components\Admin;

use App\Models\Notification;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;
use Illuminate\View\View;

class Navbar extends Component
{
    /**
     * @var Collection<int, Notification>
     */
    public Collection $notifications;

    public int $unreadCount;

    public function __construct(NotificationService $notificationService)
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            $this->notifications = new Collection();
            $this->unreadCount = 0;

            return;
        }

        $this->notifications = $notificationService->latestUnreadFor($user);
        $this->unreadCount = $notificationService->unreadCountFor($user);
    }

    public function render(): View
    {
        return view('components.admin.navbar');
    }
}
