<?php

namespace App\Services;

use App\Enums\ContentWorkflow;
use App\Models\Content;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Collection;

class DashboardService
{
    public function __construct(
        private readonly ActivityLogService $activityLogService,
        private readonly NotificationService $notificationService,
    ) {}

    /**
     * Get all data required by the administrative dashboard.
     *
     * @return array<string, mixed>
     */
    public function overview(User $user): array
    {
        $now = CarbonImmutable::now('Asia/Jakarta');
        $today = $now->toDateString();

        return [
            'statistics' => [
                'totalContents' => Content::query()->count(),
                'draftContents' => Content::query()->where('status', ContentWorkflow::Draft->value)->count(),
                'reviewContents' => Content::query()->where('status', ContentWorkflow::Review->value)->count(),
                'scheduledContents' => Content::query()->where('status', ContentWorkflow::Scheduled->value)->count(),
            ],
            'upcomingPosts' => $this->upcomingPosts($today),
            'reviewQueue' => $this->reviewQueue(),
            'designDeadlines' => $this->designDeadlines($today),
            'overdueContents' => $this->overdueContents($today),
            'unreadNotificationCount' => $this->notificationService->unreadCountFor($user),
            'today' => $today,
            'latestActivities' => $this->activityLogService->latest(),
        ];
    }

    /**
     * Get the next five scheduled posts.
     *
     * @return Collection<int, Content>
     */
    private function upcomingPosts(string $today): Collection
    {
        return Content::query()
            ->where('status', ContentWorkflow::Scheduled->value)
            ->whereDate('posting_date', '>=', $today)
            ->orderBy('posting_date')
            ->orderBy('posting_time')
            ->limit(5)
            ->get();
    }

    /**
     * Get the first review items that need a workflow decision.
     *
     * @return Collection<int, Content>
     */
    private function reviewQueue(): Collection
    {
        return Content::query()
            ->where('status', ContentWorkflow::Review->value)
            ->orderBy('posting_date')
            ->orderBy('posting_time')
            ->limit(5)
            ->get();
    }

    /**
     * Get design work with a deadline in the current Asia/Jakarta day.
     *
     * @return Collection<int, Content>
     */
    private function designDeadlines(string $today): Collection
    {
        return Content::query()
            ->whereDate('design_deadline', $today)
            ->where('status', '!=', ContentWorkflow::Published->value)
            ->orderBy('posting_date')
            ->orderBy('posting_time')
            ->limit(5)
            ->get();
    }

    /**
     * Get content whose posting schedule has passed without being published.
     *
     * @return Collection<int, Content>
     */
    private function overdueContents(string $today): Collection
    {
        return Content::query()
            ->whereDate('posting_date', '<', $today)
            ->where('status', '!=', ContentWorkflow::Published->value)
            ->orderBy('posting_date')
            ->orderBy('posting_time')
            ->limit(5)
            ->get();
    }
}
