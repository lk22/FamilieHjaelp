<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateNoteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() ? true : false;
    }

    public function messages(): array
    {
        return [
            'title.required' => 'The title field is required.',
            'note_content.required' => 'The content field is required.',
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
            'title' => 'required|string',
            'note_content' => 'required|string',
            'type' => 'sometimes|required|string|max:255',
            'family_member_ids' => ['sometimes', 'array'],
            'family_member_ids.*' => ['required', 'integer', 'distinct', Rule::exists('family_members', 'id')->where('family_id', $this->user()->family_id)->whereNull('deleted_at')],
            'family_child_ids' => ['sometimes', 'array'],
            'family_child_ids.*' => ['required', 'integer', 'distinct', Rule::exists('family_children', 'id')->where('family_id', $this->user()->family_id)->whereNull('deleted_at')],
        ];
    }
}
