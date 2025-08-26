<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Task extends Model
{
    protected $fillable = [
        'title',
        'description',
        'category_id',
        'duration',
        'urgency_id',
        'importance_id',
        'is_repeating',
        'date_due',
        'maximum_chunk_duration',
        'is_done',
        'is_chunkable',
        'scheduled_date',
        'scheduled_time',
        'status',
        'order'
    ];

    protected $casts = [
        'is_repeating' => 'boolean',
        'is_done' => 'boolean',
        'date_due' => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | helper layer
    |--------------------------------------------------------------------------
    | ///
    |
    */

    public function timeRemaining(): int
    {
        $used = $this->chunks()->sum('duration');
        return max(0, $this->duration - $used);
    }

    public function markDoneIfNeeded(): void
    {
        if ($this->is_repeating) {
            $this->is_done = false;
        } else {
            $this->is_done = $this->timeRemaining() <= 0;
        }
        $this->save();
    }

    public function scopeDone($query)
    {
        return $query->where('is_done', true);
    }

    public function scopeNotDone($query)
    {
        return $query->where('is_done', false);
    }

    /*
    |--------------------------------------------------------------------------
    | relationsift layer
    |--------------------------------------------------------------------------
    | ///
    |
    */

    public function category(): BelongsTo
    {
        return $this->belongsTo(MasterData::class, 'category_id');
    }

    public function urgency(): BelongsTo
    {
        return $this->belongsTo(MasterData::class, 'urgency_id');
    }

    public function importance(): BelongsTo
    {
        return $this->belongsTo(MasterData::class, 'importance_id');
    }

    public function chunks(): HasMany
    {
        return $this->hasMany(TaskChunk::class);
    }
}
