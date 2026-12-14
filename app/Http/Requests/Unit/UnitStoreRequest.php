<?php

namespace App\Http\Requests\Unit;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UnitStoreRequest extends FormRequest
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
            'key' => ['required', 'string', 'max:255', 'unique:units,key'],
            'value' => ['required', 'max:255'],
            'isActive' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * Custom validation messages
     */
    public function messages(): array
    {
        return [
            'key.required' => 'Please provide the unit key.',
            'key.string' => 'Unit key must be a valid string.',
            'key.max' => 'Unit key cannot exceed 255 characters.',
            'key.unique' => 'This unit key is already registered.',

            'value.required' => 'Please provide the unit value.',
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
