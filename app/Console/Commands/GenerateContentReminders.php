<?php

namespace App\Console\Commands;

use App\Services\NotificationService;
use Illuminate\Console\Command;

class GenerateContentReminders extends Command
{
    protected $signature = 'notifications:generate-content-reminders';

    protected $description = 'Generate internal reminders for upcoming, due, and overdue content.';

    public function handle(NotificationService $notificationService): int
    {
        $generated = $notificationService->generateContentReminders();

        $this->info(sprintf('%d notification reminder(s) generated.', $generated));

        return self::SUCCESS;
    }
}
