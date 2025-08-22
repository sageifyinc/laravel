<?php

namespace App\Http\Requests\V1\Activity;

use Illuminate\Foundation\Http\FormRequest;

class StoreActivityRequest extends FormRequest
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
            'name'        => ['required', 'string', 'max:255'],
            'duration'    => ['required', 'integer', 'min:1'],
            'color'       => ['nullable', 'string', 'max:20'],
            'is_fixed'    => ['boolean'],
            'start_time'  => ['nullable', 'date_format:H:i'],
            'end_time'    => ['nullable', 'date_format:H:i'],
            'date'        => ['nullable', 'date'],
            'days_of_week'=> ['nullable', 'array'],
            'description' => ['nullable', 'string'],
            'type'        => ['required', 'in:event,preset'],

            // nested recurrence
            'recurrence.type'        => ['nullable', 'in:daily,weekly,monthly,yearly'],
            'recurrence.interval'    => ['nullable', 'integer', 'min:1'],
            'recurrence.days_of_week'=> ['nullable', 'array'],
            'recurrence.day_of_month'=> ['nullable', 'integer', 'between:1,31'],
            'recurrence.month_of_year'=> ['nullable', 'integer', 'between:1,12'],
            'recurrence.end_date'    => ['nullable', 'date'],
            'recurrence.occurrences' => ['nullable', 'integer', 'min:1'],
        ];
    }
}
