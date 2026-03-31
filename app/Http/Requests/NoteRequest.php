<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class NoteRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'min:3', 'max:200'],
            'text' => ['required', 'min:3', 'max:3000']
        ];

    }

    public function messages(): array
    {
        return [
            'title.required' => 'O título é obrigatório',
            'title.min' => 'O título deve ter no mínimo :min caracteres',
            'title.max' => 'O título deve ter no máximo :max caracteres',

            'text.required' => 'A nota é obrigatória',
            'text.min' => 'A nota deve ter no mínimo :min caracteres',
            'text.max' => 'A nota deve ter no máximo :max caracteres',
        ];
    }
}
