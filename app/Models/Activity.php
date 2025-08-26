<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Activity extends Model
{
    protected $fillable = [
        'name',
        'duration',
        'color',
        'is_fixed',
        'start_time',
        'end_time',
        'date',
        'days_of_week',
        'description',
        'type',
        'order'
    ];

    protected $casts = [
        'is_fixed' => 'boolean',
        'days_of_week' => 'array',
    ];

    public function recurrence(): HasOne
    {
        return $this->hasOne(Recurrence::class);
    }
}
