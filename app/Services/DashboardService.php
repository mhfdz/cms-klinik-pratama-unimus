<?php

namespace App\Services;

use App\Enums\ContentWorkflow;
use App\Models\Content;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Collection;

class DashboardService
{
    public function __construct(private readonly ActivityLogService $activityLogService)
    {
    }

    /**
     * Get all data required by the administrative dashboard.
     *
     * @return array<string, mixed>
     */
    public function overview(): array
    {
        $now = CarbonImmutable::now('Asia/Jakarta');
        $today = $now->toDateString();
        $monthStart = $now->startOfMonth()->toDateString();
        $monthEnd = $now->endOfMonth()->toDateString();

        return [
            'statistics' => [
                'totalContents' => Content::query()->count(),
                'publishedContents' => Content::query()->where('status', ContentWorkflow::Published->value)->count(),
                'contentsInRevision' => Content::query()->where('status', ContentWorkflow::Revision->value)->count(),
                'readyUploadContents' => Content::query()->where('status', ContentWorkflow::ReadyUpload->value)->count(),
                'todaysScheduledPosts' => Content::query()
                    ->where('status', ContentWorkflow::Scheduled->value)
                    ->whereDate('posting_date', $today)
                    ->count(),
                'thisMonthsContents' => Content::query()
                    ->whereBetween('posting_date', [$monthStart, $monthEnd])
                    ->count(),
            ],
            'recentContents' => $this->recentContents(),
            'upcomingPosts' => $this->upcomingPosts($today),
            'todaysReminders' => $this->todaysReminders($today),
            'today' => $today,
            'scheduledWorkflow' => ContentWorkflow::Scheduled->value,
            'mostUsedPlatform' => $this->mostUsedPlatform(),
            'mostCommonContentType' => $this->mostCommonContentType(),
            'latestActivities' => $this->activityLogService->latest(),
        ];
    }

    /**
     * Get the five most relevant recent contents by posting schedule.
     *
     * @return Collection<int, Content>
     */
    private function recentContents(): Collection
    {
        return Content::query()
            ->orderByDesc('posting_date')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();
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
     * Get content requiring attention today.
     *
     * @return Collection<int, Content>
     */
    private function todaysReminders(string $today): Collection
    {
        return Content::query()
            ->select('contents.*')
            ->selectRaw('DATE(posting_date) = ? as has_posting_today', [$today])
            ->selectRaw('DATE(design_deadline) = ? as has_design_deadline_today', [$today])
            ->where(function ($query) use ($today): void {
                $query->whereDate('posting_date', $today)
                    ->orWhereDate('design_deadline', $today);
            })
            ->orderBy('posting_date')
            ->orderBy('posting_time')
            ->get();
    }

    private function mostUsedPlatform(): ?object
    {
        return Content::query()
            ->selectRaw('platform, COUNT(*) as total')
            ->groupBy('platform')
            ->orderByDesc('total')
            ->orderBy('platform')
            ->first();
    }

    private function mostCommonContentType(): ?object
    {
        return Content::query()
            ->selectRaw('content_type, COUNT(*) as total')
            ->groupBy('content_type')
            ->orderByDesc('total')
            ->orderBy('content_type')
            ->first();
    }
}
