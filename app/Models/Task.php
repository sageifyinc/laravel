<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'description',
        'category_id',
        'duration',
        'urgency_id',
        'importance_id',
        'is_repeating',
        'date_due',
        'maximum_chunk_duration',
        'is_done',
    ];

    protected $casts = [
        'is_repeating' => 'boolean',
        'is_done' => 'boolean',
        'date_due' => 'date',
    ];

    public function category()
    {
        return $this->belongsTo(MasterData::class, 'category_id');
    }

    public function urgency()
    {
        return $this->belongsTo(MasterData::class, 'urgency_id');
    }

    public function importance()
    {
        return $this->belongsTo(MasterData::class, 'importance_id');
    }
}
