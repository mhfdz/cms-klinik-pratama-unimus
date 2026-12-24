<?php

namespace App\View\Components\Admin\ActivityLog;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Enumerable;
use Illuminate\Support\Str;
use Illuminate\View\Component;

class Timeline extends Component
{
    /**
     * @var array<int, array<string, string>>
     */
    public array $items;

    public bool $hasItems;

    public function __construct(Enumerable $activities, public string $emptyMessage = 'Belum ada aktivitas untuk ditampilkan.')
    {
        $this->items = $activities
            ->map(function ($activity): array {
                $userName = $activity->user?->name ?? 'User tidak ditemukan';

                return [
                    'userName' => $userName,
                    'userInitial' => Str::upper(Str::substr($userName, 0, 1)),
                    'action' => $activity->action,
                    'description' => $activity->description,
                    'relativeTime' => $activity->created_at->diffForHumans(),
                    'dateTime' => $activity->created_at->toIso8601String(),
                    'iconPath' => $activity->type->iconPath(),
                    'iconClasses' => $activity->type->iconClasses(),
                ];
            })
            ->all();
        $this->hasItems = $this->items !== [];
    }

    public function render(): View|Closure|string
    {
        return view('components.admin.activity-log.timeline');
    }
}
