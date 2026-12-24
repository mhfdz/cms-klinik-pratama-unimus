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
            $oldWorkflow = ContentWorkflow::tryFrom((string) ($oldValues['status'] ?? ''));
            $newWorkflow = ContentWorkflow::tryFrom((string) ($newValues['status'] ?? ''));

            if ($oldWorkflow !== null && $newWorkflow !== null) {
                $this->notificationService->notifyWorkflowChanged(
                    $content,
                    $oldWorkflow,
                    $newWorkflow,
                );
            }
        }
    }

    public function deleted(Content $content): void
    {
        $this->activityLogService->logDeleted($content);
    }
}
