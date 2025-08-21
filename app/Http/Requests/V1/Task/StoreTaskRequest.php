<?php

namespace App\Http\Requests\V1\Task;

use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title'                     => 'required|string|max:255',
            'description'               => 'nullable|string|max:255',
            'category_id'               => 'nullable|exists:master_data,id',
            'duration'                  => 'required|integer|min:1',
            'urgency_id'                => 'nullable|exists:master_data,id',
            'importance_id'             => 'nullable|exists:master_data,id',
            'is_repeating'              => 'boolean',
            'date_due'                  => 'nullable|date',
            'maximum_chunk_duration'    => 'nullable|integer|min:1',
            'is_done'                   => 'boolean',
            'is_chunkable'              => 'boolean',
            'scheduled_date'            => 'nullable|date',
            'scheduled_time'            => 'nullable|date_format:H:i', // contoh format 24 jam
            'status'                    => 'nullable|string|in:not_started,started,pending,deferred,completed',
        ];
    }
}
