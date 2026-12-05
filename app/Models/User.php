<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

#[Fillable(['name', 'email', 'password', 'type', 'staff_id', 'is_overtime'])]
#[Hidden(['password', 'remember_token', 'token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory;
    use Notifiable;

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
            'is_overtime' => 'boolean',
        ];
    }

    /**
     * Find a user by the plain-text API token the client holds.
     */
    public static function findByApiToken(string $plainToken): ?self
    {
        return static::query()
            ->where('token', hash('sha256', $plainToken))
            ->first();
    }

    /**
     * Issue a new API token. Only its SHA-256 hash is stored; the plain value is returned once.
     */
    public function issueApiToken(): string
    {
        $plainToken = Str::random(64);

        $this->forceFill(['token' => hash('sha256', $plainToken)])->save();

        return $plainToken;
    }

    /**
     * Revoke the current API token.
     */
    public function revokeApiToken(): void
    {
        $this->forceFill(['token' => null])->save();
    }

    /**
     * @return HasMany<TimeIn, $this>
     */
    public function timeIns(): HasMany
    {
        return $this->hasMany(TimeIn::class);
    }

    /**
     * The 50 most recent attendance records, newest first.
     *
     * @return HasMany<TimeIn, $this>
     */
    public function historyLimit(): HasMany
    {
        return $this->timeIns()
            ->with('images')
            ->latest('time_in')
            ->limit(50);
    }
}
