<?php

namespace Tests\Feature;

use App\Enums\ContentWorkflow;
use App\Models\Content;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_only_own_notifications(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $ownNotification = $this->notificationFor($user);
        $otherNotification = $this->notificationFor($otherUser);

        $this->actingAs($user)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee($ownNotification->title)
            ->assertDontSee($otherNotification->title);
    }

    public function test_user_can_mark_own_notification_as_read(): void
    {
        $user = User::factory()->create();
        $notification = $this->notificationFor($user);

        $this->actingAs($user)
            ->patch(route('notifications.read', $notification))
            ->assertRedirect();

        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_user_cannot_mark_another_users_notification_as_read(): void
    {
        $user = User::factory()->create();
        $otherNotification = $this->notificationFor(User::factory()->create());

        $this->actingAs($user)
            ->patch(route('notifications.read', $otherNotification))
            ->assertNotFound();

        $this->assertNull($otherNotification->fresh()->read_at);
    }

    public function test_user_can_mark_all_notifications_as_read(): void
    {
        $user = User::factory()->create();
        $first = $this->notificationFor($user);
        $second = $this->notificationFor($user);

        $this->actingAs($user)
            ->patch(route('notifications.read-all'))
            ->assertRedirect();

        $this->assertNotNull($first->fresh()->read_at);
        $this->assertNotNull($second->fresh()->read_at);
    }

    public function test_workflow_change_creates_a_notification_for_the_content_pic(): void
    {
        $user = User::factory()->create();
        $content = Content::query()->create([
            'title' => 'Poster Pemeriksaan Kesehatan',
            'platform' => 'Instagram',
            'content_type' => 'Poster',
            'user_id' => $user->id,
            'status' => ContentWorkflow::Draft->value,
            'design_status' => 'Belum Dikerjakan',
            'upload_status' => 'Belum Upload',
            'posting_date' => now()->addWeek()->toDateString(),
        ]);

        $content->update(['status' => ContentWorkflow::Review->value]);

        $this->assertDatabaseHas('notifications', [
            'user_id' => $user->id,
            'content_id' => $content->id,
            'type' => 'workflow',
        ]);
    }

    private function notificationFor(User $user): Notification
    {
        return Notification::query()->create([
            'user_id' => $user->id,
            'type' => 'workflow',
            'title' => fake()->unique()->sentence(3),
            'message' => fake()->sentence(),
        ]);
    }
}
