<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isSuperAdmin(): bool
    {
        return $this->id === 1;
    }

    public function isBackupAdmin(): bool
    {
        return ! $this->isSuperAdmin() && in_array($this->id, self::backupAdminIds(), true);
    }

    public function isAdmin(): bool
    {
        return $this->isSuperAdmin() || $this->isBackupAdmin();
    }

    /**
     * @return list<int>
     */
    public static function backupAdminIds(): array
    {
        $path = storage_path('app/admin_backups.json');

        if (! is_file($path)) {
            return [];
        }

        $decoded = json_decode((string) file_get_contents($path), true);

        if (! is_array($decoded)) {
            return [];
        }

        return array_values(array_unique(array_filter(
            array_map('intval', $decoded),
            fn (int $id): bool => $id > 1
        )));
    }

    /**
     * @param  array<int, int>  $ids
     */
    public static function saveBackupAdminIds(array $ids): void
    {
        $path = storage_path('app/admin_backups.json');
        $directory = dirname($path);

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $normalized = array_values(array_unique(array_filter(
            array_map('intval', $ids),
            fn (int $id): bool => $id > 1
        )));

        file_put_contents($path, json_encode($normalized, JSON_PRETTY_PRINT));
    }
}
