<?php

namespace App\Observers;

use App\Enums\ContentWorkflow;
use App\Models\Content;
use App\Services\ActivityLogService;
use App\Services\NotificationService;
use Illuminate\Support\Arr;

class ContentObserver
{
    public function __construct(
        private readonly ActivityLogService $activityLogService,
        private readonly NotificationService $notificationService,
    ) {}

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

        if (isset($newValues['status'])) {
            $this->notificationService->notifyWorkflowChanged(
                $content,
                ContentWorkflow::from($oldValues['status']),
                ContentWorkflow::from($newValues['status']),
            );
        }
    }

    public function deleted(Content $content): void
    {
        $this->activityLogService->logDeleted($content);
    }
}
