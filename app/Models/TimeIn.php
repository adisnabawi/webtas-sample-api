<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'time_in',
    'time_out',
    'date',
    'longitude_in',
    'longitude_out',
    'latitude_in',
    'latitude_out',
    'place_in',
    'place_out',
    'remark',
    'remark_out',
    'type',
])]
class TimeIn extends Model
{
    protected $table = 'time_ins';

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<TimeInImage, $this>
     */
    public function images(): HasMany
    {
        return $this->hasMany(TimeInImage::class, 'time_in_id');
    }

    /**
     * Records still waiting for a time out.
     *
     * @param  Builder<TimeIn>  $query
     */
    public function scopeOpen(Builder $query): void
    {
        $query->whereNull('time_out');
    }
}
