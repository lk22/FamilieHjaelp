<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFamilyAssignmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->family_id !== null;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $familyId = $this->user()->family_id;

        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'locale' => ['required', 'string', 'max:10'],
            'calendar_event_id' => [
                'required',
                'integer',
                Rule::exists('calendar_events', 'id')->where('family_id', $familyId),
            ],
            'assigned_member_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where('family_id', $familyId),
            ],
            'is_important' => ['required', 'boolean'],
        ];
    }
}
