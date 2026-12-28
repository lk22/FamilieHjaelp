<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateNoteRequest extends FormRequest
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
            'note_content.required' => 'The note content field is required.',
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
            'note_content' => 'required|string',
            'family_member_ids' => ['sometimes', 'array'],
            'family_member_ids.*' => ['required', 'integer', 'distinct', Rule::exists('family_members', 'id')->where('family_id', $this->user()->family_id)->whereNull('deleted_at')],
            'family_child_ids' => ['sometimes', 'array'],
            'family_child_ids.*' => ['required', 'integer', 'distinct', Rule::exists('family_children', 'id')->where('family_id', $this->user()->family_id)->whereNull('deleted_at')],
        ];
    }
}
