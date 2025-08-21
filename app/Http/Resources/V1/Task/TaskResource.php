<?php

namespace App\Http\Resources\V1\Task;

use App\Http\Resources\BaseResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => (string) $this->id,
            'title' => $this->title,
            'estimatedDuration' => $this->duration,
            'completed' => (bool) $this->is_done,
            'scheduledTime' => $this->scheduled_time,
            'scheduledDate' => $this->scheduled_date,
            'description' => $this->description,
            'chunkable' => (bool) $this->is_chunkable,
            'urgency' => $this->whenLoaded('urgency'),
            'importance' => $this->whenLoaded('importance'),
            'recurring' => (bool) $this->is_repeating,
            'category' => $this->whenLoaded('category'),
            'durationHours' => intdiv($this->duration, 60),
            'durationMinutes' => $this->duration % 60,
            'dueDate' => $this->date_due,
            'status' => $this->status,
        ];
    }
}
