<?php

namespace App\Models;

use App\Enums\ContentWorkflow;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Content extends Model
{
    use HasFactory;

    public const PLATFORMS = [
        'Instagram',
        'TikTok',
        'Facebook',
        'YouTube',
        'Website',
        'Lainnya',
    ];

    public const CONTENT_TYPES = [
        'Poster',
        'Feed',
        'Carousel',
        'Story',
        'Reels',
        'Video',
    ];

    public const DESIGN_STATUSES = [
        'Belum Dikerjakan',
        'Sedang Desain',
        'Revisi',
        'Final',
    ];

    public const UPLOAD_STATUSES = [
        'Belum Upload',
        'Terjadwal',
        'Sudah Upload',
    ];

    protected $fillable = [
        'title',
        'description',
        'platform',
        'content_type',
        'user_id',
        'status',
        'design_status',
        'design_deadline',
        'upload_status',
        'posting_date',
        'posting_time',
        'post_url',
        'thumbnail',
        'notes'
    ];

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<ActivityLog, $this>
     */
    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => ContentWorkflow::class,
            'design_deadline' => 'date',
            'posting_date' => 'date',
        ];
    }
}
