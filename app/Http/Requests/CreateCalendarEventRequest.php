<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CreateCalendarEventRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function messages(): array
    {
        return [
            'title.required' => 'The title field is required.',
            'start_datetime.required' => 'The start date and time field is required.',
            'end_datetime.after' => 'The end date and time must be after the start date and time.'
        ];
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'start_datetime' => 'required|date_format:Y-m-d\TH:i',
            // 'end_datetime' => 'nullable|date_format:Y-m-d\TH:i|after:start_datetime',
            'end_datetime' => 'nullable|date_format:Y-m-d\TH:i',
            'is_all_day' => 'boolean',
            'category_id' => 'nullable|integer|exists:categories,id',
            'color_code' => 'nullable|regex:/^#[0-9A-Fa-f]{6}$/',
            'location' => 'nullable|string|max:255',
            'has_reminder' => 'boolean',
            'reminder_minutes_before' => 'required_if:has_reminder,true|nullable|in:15,30,60,1440',
            'is_recurring' => 'boolean',
            'recurrence_pattern' => 'nullable|in:DAILY,WEEKLY,MONTHLY,YEARLY',
            'assigned_note_id' => 'nullable|integer',
        ];
    }
}
