<?php

namespace Tests\Feature;

use App\Enums\ContentWorkflow;
use App\Enums\ActivityType;
use App\Models\ActivityLog;
use App\Models\Content;
use App\Models\Notification;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardExperienceTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_displays_command_center_data_and_calendar_cta(): void
    {
        $today = CarbonImmutable::now('Asia/Jakarta')->startOfDay();
        $user = User::factory()->create(['name' => 'Rani Humas']);

        $this->contentFor($user, 'Konten Draft');
        $reviewContent = $this->contentFor($user, 'Konten Review', ['status' => ContentWorkflow::Review->value]);
        $this->contentFor($user, 'Konten Terjadwal', ['status' => ContentWorkflow::Scheduled->value, 'posting_date' => $today->addDay()->toDateString()]);
        $this->contentFor($user, 'Deadline Desain Hari Ini', ['design_deadline' => $today->toDateString()]);
        $this->contentFor($user, 'Konten Terlambat', ['posting_date' => $today->subDay()->toDateString()]);
        Notification::query()->create(['user_id' => $user->id, 'type' => 'workflow', 'title' => 'Workflow diperbarui', 'message' => 'Konten membutuhkan perhatian.']);
        ActivityLog::query()->create([
            'user_id' => $user->id,
            'content_id' => $reviewContent->id,
            'type' => ActivityType::Content,
            'action' => 'Updated Content',
            'description' => 'Activity dashboard test',
        ]);

        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Selamat datang, Rani')
            ->assertSee('Total Konten')
            ->assertSee('Draft')
            ->assertSee('Review')
            ->assertSee('Scheduled')
            ->assertSee('Perlu perhatian')
            ->assertSee('Konten Review')
            ->assertSee('Deadline Desain Hari Ini')
            ->assertSee('Konten Terlambat')
            ->assertSee('1 notifikasi belum dibaca')
            ->assertSee('Activity dashboard test')
            ->assertSee(route('calendar.index'), false);
    }

    public function test_dashboard_displays_empty_states_when_no_content_needs_attention(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Tidak ada konten yang membutuhkan perhatian saat ini.')
            ->assertSee('Belum ada publikasi terjadwal mendatang.');
    }

    /** @param array<string, mixed> $overrides */
    private function contentFor(User $user, string $title, array $overrides = []): Content
    {
        return Content::query()->create(array_merge([
            'title' => $title,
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
