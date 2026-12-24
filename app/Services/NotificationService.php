<?php

namespace App\Services;

use App\Enums\ContentWorkflow;
use App\Models\Content;
use App\Models\Notification;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\QueryException;

class NotificationService
{
    private const TIMEZONE = 'Asia/Jakarta';

    public function paginatedFor(User $user, int $perPage = 15): LengthAwarePaginator
    {
        return Notification::query()
            ->with('content:id,title')
            ->where('user_id', $user->id)
            ->latest('created_at')
            ->paginate($perPage);
    }

    /**
     * @return Collection<int, Notification>
     */
    public function latestUnreadFor(User $user, int $limit = 5): Collection
    {
        return Notification::query()
            ->with('content:id,title')
            ->where('user_id', $user->id)
            ->unread()
            ->latest('created_at')
            ->limit($limit)
            ->get();
    }

    public function unreadCountFor(User $user): int
    {
        return Notification::query()
            ->where('user_id', $user->id)
            ->unread()
            ->count();
    }

    public function hasUnreadFor(User $user): bool
    {
        return Notification::query()
            ->where('user_id', $user->id)
            ->unread()
            ->exists();
    }

    public function markAsReadFor(User $user, Notification $notification): Notification
    {
        $notification = Notification::query()
            ->whereKey($notification->id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        if ($notification->read_at === null) {
            $notification->forceFill([
                'read_at' => CarbonImmutable::now(self::TIMEZONE),
            ])->save();
        }

        return $notification;
    }

    public function markAllAsReadFor(User $user): void
    {
        Notification::query()
            ->where('user_id', $user->id)
            ->unread()
            ->update([
                'read_at' => CarbonImmutable::now(self::TIMEZONE),
            ]);
    }

    public function notifyWorkflowChanged(
        Content $content,
        ContentWorkflow $oldWorkflow,
        ContentWorkflow $newWorkflow,
    ): void {
        if ($content->user === null) {
            return;
        }

        $this->createForUser(
            user: $content->user,
            content: $content,
            type: 'workflow',
            title: 'Workflow konten diperbarui',
            message: sprintf(
                'Workflow untuk "%s" berubah dari %s menjadi %s.',
                $content->title,
                $oldWorkflow->value,
                $newWorkflow->value,
            ),
        );
    }

    /**
     * Generate idempotent reminders for the current Asia/Jakarta period.
     */
    public function generateContentReminders(): int
    {
        $today = CarbonImmutable::now(self::TIMEZONE)->startOfDay();
        $tomorrow = $today->addDay();
        $generated = 0;

        Content::query()
            ->with('user:id,name')
            ->where('status', ContentWorkflow::Scheduled->value)
            ->whereDate('posting_date', $tomorrow)
            ->orderBy('id')
            ->each(function (Content $content) use ($tomorrow, &$generated): void {
                if ($content->user === null) {
                    return;
                }

                $generated += (int) $this->createReminder(
                    user: $content->user,
                    content: $content,
                    type: 'posting_reminder',
                    period: $tomorrow->toDateString(),
                    title: 'Jadwal posting besok',
                    message: sprintf(
                        'Konten "%s" dijadwalkan untuk diposting pada %s%s.',
                        $content->title,
                        $tomorrow->translatedFormat('d F Y'),
                        $content->posting_time === null ? '' : sprintf(' pukul %s WIB', substr($content->posting_time, 0, 5)),
                    ),
                );
            });

        Content::query()
            ->with('user:id,name')
            ->whereDate('design_deadline', $today)
            ->where('status', '!=', ContentWorkflow::Published->value)
            ->orderBy('id')
            ->each(function (Content $content) use ($today, &$generated): void {
                if ($content->user === null) {
                    return;
                }

                $generated += (int) $this->createReminder(
                    user: $content->user,
                    content: $content,
                    type: 'design_deadline',
                    period: $today->toDateString(),
                    title: 'Deadline desain hari ini',
                    message: sprintf('Deadline desain untuk konten "%s" adalah hari ini.', $content->title),
                );
            });

        Content::query()
            ->with('user:id,name')
            ->whereDate('posting_date', '<', $today)
            ->where('status', '!=', ContentWorkflow::Published->value)
            ->orderBy('id')
            ->each(function (Content $content) use ($today, &$generated): void {
                if ($content->user === null) {
                    return;
                }

                $generated += (int) $this->createReminder(
                    user: $content->user,
                    content: $content,
                    type: 'overdue',
                    period: $today->toDateString(),
                    title: 'Konten melewati jadwal posting',
                    message: sprintf(
                        'Konten "%s" melewati jadwal posting pada %s.',
                        $content->title,
                        $content->posting_date->setTimezone(self::TIMEZONE)->translatedFormat('d F Y'),
                    ),
                );
            });

        return $generated;
    }

    private function createForUser(
        User $user,
        Content $content,
        string $type,
        string $title,
        string $message,
    ): Notification {
        return Notification::query()->create([
            'user_id' => $user->id,
            'content_id' => $content->id,
            'type' => $type,
            'title' => $title,
            'message' => $message,
        ]);
    }

    private function createReminder(
        User $user,
        Content $content,
        string $type,
        string $period,
        string $title,
        string $message,
    ): bool {
        $key = $this->reminderKey($user, $content, $type, $period);

        try {
            $notification = Notification::query()->firstOrCreate(
                ['deduplication_key' => $key],
                [
                    'user_id' => $user->id,
                    'content_id' => $content->id,
                    'type' => $type,
                    'title' => $title,
                    'message' => $message,
                ],
            );
        } catch (QueryException) {
            $notification = Notification::query()
                ->where('deduplication_key', $key)
                ->firstOrFail();
        }

        return $notification->wasRecentlyCreated;
    }

    private function reminderKey(User $user, Content $content, string $type, string $period): string
    {
        return sprintf('user:%d:content:%d:type:%s:period:%s', $user->id, $content->id, $type, $period);
    }
}
