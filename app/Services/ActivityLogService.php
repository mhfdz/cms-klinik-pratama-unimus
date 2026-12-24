<?php

namespace App\Services;

use App\Enums\ActivityType;
use App\Enums\ContentWorkflow;
use App\Models\ActivityLog;
use App\Models\Content;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class ActivityLogService
{
    /**
     * Create a log entry for newly created content.
     */
    public function logCreated(Content $content): void
    {
        $this->record(
            type: ActivityType::Content,
            action: 'Created Content',
            description: sprintf('created "%s"', $content->title),
            content: $content,
        );
    }

    /**
     * Record only changed fields and emit dedicated entries for workflow-related changes.
     *
     * @param  array<string, mixed>  $oldValues
     * @param  array<string, mixed>  $newValues
     */
    public function logUpdated(Content $content, array $oldValues, array $newValues): void
    {
        $specialFields = ['status', 'upload_status', 'design_status'];
        $contentOldValues = Arr::except($oldValues, $specialFields);
        $contentNewValues = Arr::except($newValues, $specialFields);

        if ($contentNewValues !== []) {
            $this->record(
                type: ActivityType::Content,
                action: 'Updated Content',
                description: sprintf('updated "%s"', $content->title),
                content: $content,
                oldValues: $contentOldValues,
                newValues: $contentNewValues,
            );
        }

        if (isset($newValues['status'])) {
            $oldWorkflow = ContentWorkflow::tryFrom((string) ($oldValues['status'] ?? ''));
            $newWorkflow = ContentWorkflow::tryFrom((string) ($newValues['status'] ?? ''));

            if ($oldWorkflow !== null && $newWorkflow !== null) {
                $this->logWorkflowChanged($content, $oldWorkflow, $newWorkflow);
            }
        }

        if (isset($newValues['upload_status'])) {
            $this->logUploadStatusChanged($content, $oldValues['upload_status'], $newValues['upload_status']);
        }

        if (isset($newValues['design_status'])) {
            $this->logDesignStatusChanged($content, $oldValues['design_status'], $newValues['design_status']);
        }
    }

    /**
     * Create a log entry for a deleted content record.
     */
    public function logDeleted(Content $content): void
    {
        $this->record(
            type: ActivityType::Content,
            action: 'Deleted Content',
            description: sprintf('deleted "%s"', $content->title),
            oldValues: [
                'title' => $content->title,
                'platform' => $content->platform,
                'status' => $content->status?->value,
                'user_id' => $content->user_id,
                'posting_date' => $content->posting_date?->toDateString(),
            ],
        );
    }

    public function logWorkflowChanged(Content $content, ContentWorkflow $oldStatus, ContentWorkflow $newStatus): void
    {
        $this->record(
            type: ActivityType::Workflow,
            action: 'Workflow Changed',
            description: sprintf('changed workflow of "%s" to %s', $content->title, $newStatus->value),
            content: $content,
            oldValues: ['status' => $oldStatus->value],
            newValues: ['status' => $newStatus->value],
        );
    }

    public function logUploadStatusChanged(Content $content, string $oldStatus, string $newStatus): void
    {
        $this->record(
            type: ActivityType::Upload,
            action: 'Upload Status Changed',
            description: sprintf('changed upload status of "%s" to %s', $content->title, $newStatus),
            content: $content,
            oldValues: ['upload_status' => $oldStatus],
            newValues: ['upload_status' => $newStatus],
        );
    }

    public function logDesignStatusChanged(Content $content, string $oldStatus, string $newStatus): void
    {
        $this->record(
            type: ActivityType::Design,
            action: 'Design Status Changed',
            description: sprintf('changed design status of "%s" to %s', $content->title, $newStatus),
            content: $content,
            oldValues: ['design_status' => $oldStatus],
            newValues: ['design_status' => $newStatus],
        );
    }

    /**
     * Get the most recent activities with all display relations preloaded.
     *
     * @return Collection<int, ActivityLog>
     */
    public function latest(int $limit = 10): Collection
    {
        return ActivityLog::query()
            ->with(['user:id,name', 'content:id,title'])
            ->latest('created_at')
            ->limit($limit)
            ->get();
    }

    /**
     * Get activity history for a content record with all display relations preloaded.
     *
     * @return Collection<int, ActivityLog>
     */
    public function forContent(Content $content): Collection
    {
        return ActivityLog::query()
            ->with(['user:id,name', 'content:id,title'])
            ->where('content_id', $content->id)
            ->latest('created_at')
            ->get();
    }

    /**
     * @param  array<string, mixed>|null  $oldValues
     * @param  array<string, mixed>|null  $newValues
     */
    private function record(
        ActivityType $type,
        string $action,
        string $description,
        ?Content $content = null,
        ?array $oldValues = null,
        ?array $newValues = null,
    ): void {
        $user = auth()->user();

        if ($user === null) {
            return;
        }

        $request = app()->bound('request') ? app(Request::class) : null;

        ActivityLog::query()->create([
            'user_id' => $user->id,
            'content_id' => $content?->id,
            'type' => $type,
            'action' => $action,
            'description' => $description,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
        ]);
    }
}
