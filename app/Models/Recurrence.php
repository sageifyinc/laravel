<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Recurrence extends Model
{
    protected $fillable = [
        'activity_id',
        'type',
        'interval',
        'days_of_week',
        'day_of_month',
        'month_of_year',
        'end_date',
        'occurrences',
    ];

    protected $casts = [
        'days_of_week' => 'array',
        'end_date' => 'date',
    ];

    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }
}
