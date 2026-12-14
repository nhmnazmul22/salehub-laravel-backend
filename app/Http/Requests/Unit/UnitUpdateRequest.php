<?php

namespace App\Http\Requests\Unit;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UnitUpdateRequest extends FormRequest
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
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'key' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('units', 'key')->ignore($this->route('unit')),
            ],
            'value' => ['nullable', 'max:255'],
            'isActive' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * Custom validation messages
     */
    public function messages(): array
    {
        return [
            'key.string' => 'Unit key must be a valid string.',
            'key.max' => 'Unit key cannot exceed 255 characters.',
            'key.unique' => 'This unit key is already registered.',

            'value.max' => 'Unit value cannot exceed 255 characters.',

            'isActive.boolean' => 'Is Active must be true or false.',
        ];
    }

    /**
     * Friendly field names
     */
    public function attributes(): array
    {
        return [
            'key' => 'unit key',
            'value' => 'unit value',
        ];
    }
}
