<?php

namespace App\Observers;

use App\Models\Content;
use App\Services\ActivityLogService;
use Illuminate\Support\Arr;

class ContentObserver
{
    public function __construct(private readonly ActivityLogService $activityLogService)
    {
    }

    public function created(Content $content): void
    {
        $this->activityLogService->logCreated($content);
    }

    public function updated(Content $content): void
    {
        $newValues = Arr::except($content->getChanges(), ['updated_at']);

        if ($newValues === []) {
            return;
        }

        $oldValues = Arr::only($content->getRawOriginal(), array_keys($newValues));

        $this->activityLogService->logUpdated($content, $oldValues, $newValues);
    }

    public function deleted(Content $content): void
    {
        $this->activityLogService->logDeleted($content);
    }
}
