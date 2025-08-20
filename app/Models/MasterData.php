<?php

namespace App\Models;

use App\Enums\MasterDataTypeEnum;
use Illuminate\Database\Eloquent\Model;

class MasterData extends Model
{
    protected $fillable = [
        'type',
        'key',
        'value',
    ];

    protected $casts = [
        'type' => MasterDataTypeEnum::class,
    ];

    public function categoryTasks()
    {
        return $this->hasMany(Task::class, 'category_id');
    }

    public function urgencyTasks()
    {
        return $this->hasMany(Task::class, 'urgency_id');
    }

    public function importanceTasks()
    {
        return $this->hasMany(Task::class, 'importance_id');
    }
}
