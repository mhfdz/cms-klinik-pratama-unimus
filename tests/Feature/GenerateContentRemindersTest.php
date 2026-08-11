<?php

namespace Tests\Feature;

use App\Enums\ContentWorkflow;
use App\Models\Content;
use App\Models\Notification;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GenerateContentRemindersTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_generates_reminders_once_per_user_content_type_and_period(): void
    {
        $today = CarbonImmutable::now('Asia/Jakarta')->startOfDay();
        $user = User::factory()->create();

        $this->contentFor($user, [
            'status' => ContentWorkflow::Scheduled,
            'posting_date' => $today->addDay()->toDateString(),
        ]);
        $this->contentFor($user, [
            'design_deadline' => $today->toDateString(),
        ]);
        $this->contentFor($user, [
            'posting_date' => $today->subDay()->toDateString(),
        ]);

        $this->artisan('notifications:generate-content-reminders')
            ->expectsOutput('3 notification reminder(s) generated.')
            ->assertSuccessful();

        $this->artisan('notifications:generate-content-reminders')
            ->expectsOutput('0 notification reminder(s) generated.')
            ->assertSuccessful();

        $this->assertSame(3, Notification::query()->count());
        $this->assertSame(3, Notification::query()->distinct('deduplication_key')->count('deduplication_key'));
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function contentFor(User $user, array $overrides = []): Content
    {
        return Content::query()->create(array_merge([
            'title' => fake()->unique()->sentence(3),
            'platform' => 'Instagram',
            'content_type' => 'Poster',
            'user_id' => $user->id,
            'status' => ContentWorkflow::Draft->value,
            'design_status' => 'Belum Dikerjakan',
            'upload_status' => 'Belum Upload',
            'posting_date' => CarbonImmutable::now('Asia/Jakarta')->addWeek()->toDateString(),
        ], $overrides));
    }
}
