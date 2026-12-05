<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['time_in_id', 'name', 'url'])]
class TimeInImage extends Model
{
    protected $table = 'timein_images';

    /**
     * @return BelongsTo<TimeIn, $this>
     */
    public function timeIn(): BelongsTo
    {
        return $this->belongsTo(TimeIn::class, 'time_in_id');
    }
}
