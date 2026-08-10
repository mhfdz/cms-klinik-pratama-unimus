<?php

namespace App\Services;

use App\Enums\ContentWorkflow;
use App\Models\Content;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class CalendarService
{
    /**
     * Get data necessary to render the calendar page.
     *
     * @return array<string, mixed>
     */
    public function pageData(): array
    {
        return [
            'platforms' => Content::PLATFORMS,
            'workflowStatuses' => ContentWorkflow::cases(),
            'users' => User::query()->orderBy('name')->get(['id', 'name']),
            'calendarSummary' => $this->summary(),
        ];
    }

    /**
     * Transform content records into FullCalendar-compatible events.
     *
     * @param  array<string, mixed>  $filters
     * @return array<int, array<string, mixed>>
     */
    public function events(array $filters): array
    {
        $start = CarbonImmutable::parse($filters['start'])->setTimezone('Asia/Jakarta')->toDateString();
        $end = CarbonImmutable::parse($filters['end'])->setTimezone('Asia/Jakarta')->toDateString();

        return $this->applyFilters(
            Content::query()
                ->whereDate('posting_date', '>=', $start)
                ->whereDate('posting_date', '<', $end),
            $filters
        )
            ->orderBy('posting_date')
            ->orderBy('posting_time')
            ->get()
            ->map(fn (Content $content): array => $this->eventData($content))
            ->all();
    }

    /**
     * @return array<string, Collection<int, Content>>
     */
    private function summary(): array
    {
        $today = CarbonImmutable::now('Asia/Jakarta')->startOfDay();
        $weekEnd = $today->endOfWeek();

        return [
            'todayPosts' => Content::query()
                ->whereDate('posting_date', $today)
                ->orderBy('posting_time')
                ->limit(5)
                ->get(),
            'upcomingThisWeek' => Content::query()
                ->whereDate('posting_date', '>', $today)
                ->whereDate('posting_date', '<=', $weekEnd)
                ->orderBy('posting_date')
                ->orderBy('posting_time')
                ->limit(5)
                ->get(),
            'overdueContents' => Content::query()
                ->whereDate('posting_date', '<', $today)
                ->where('status', '!=', ContentWorkflow::Published->value)
                ->orderBy('posting_date')
                ->limit(5)
                ->get(),
        ];
    }

    /**
     * @param  Builder<Content>  $query
     * @param  array<string, mixed>  $filters
     * @return Builder<Content>
     */
    private function applyFilters(Builder $query, array $filters): Builder
    {
        return $query
            ->when(
                $filters['platform'] ?? null,
                fn (Builder $builder, string $platform): Builder => $builder->where('platform', $platform)
            )
            ->when(
                isset($filters['status']) ? ContentWorkflow::tryFrom($filters['status']) : null,
                fn (Builder $builder, ContentWorkflow $workflow): Builder => $builder->where('status', $workflow->value)
            )
            ->when(
                $filters['user_id'] ?? null,
                fn (Builder $builder, int $userId): Builder => $builder->where('user_id', $userId)
            );
    }

    /**
     * @return array<string, bool|int|string>
     */
    private function eventData(Content $content): array
    {
        $workflow = $content->status;
        $event = [
            'id' => (string) $content->id,
            'title' => $content->title,
            'url' => route('contents.show', $content),
            'backgroundColor' => $this->workflowColor($workflow),
            'borderColor' => $this->workflowColor($workflow),
            'extendedProps' => [
                'workflow' => $workflow->value,
                'platform' => $content->platform,
            ],
        ];

        if ($content->posting_time === null) {
            return $event + [
                'start' => $content->posting_date->toDateString(),
                'allDay' => true,
            ];
        }

        return $event + [
            'start' => CarbonImmutable::parse(
                sprintf('%s %s', $content->posting_date->toDateString(), $content->posting_time),
                'Asia/Jakarta'
            )->toIso8601String(),
            'allDay' => false,
        ];
    }

    private function workflowColor(ContentWorkflow $workflow): string
    {
        return match ($workflow) {
            ContentWorkflow::Idea => '#64748b',
            ContentWorkflow::Draft => '#2563eb',
            ContentWorkflow::Design => '#4f46e5',
            ContentWorkflow::Review => '#d97706',
            ContentWorkflow::Revision => '#e11d48',
            ContentWorkflow::ReadyUpload => '#0f766e',
            ContentWorkflow::Scheduled => '#7c3aed',
            ContentWorkflow::Published => '#15803d',
        };
    }
}
