<?php

namespace App\Http\Requests\Brand;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class BrandStoreRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255', 'unique:brands,name'],
            'shortName' => ['nullable', 'string', 'max:255', 'unique:brands,shortName'],
            'isActive' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * Custom validation messages
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Please provide the brand name.',
            'name.string' => 'Brand name must be a valid string.',
            'name.max' => 'Brand name cannot exceed 255 characters.',
            'name.unique' => 'This brand name is already registered.',

            'shortName.string' => 'Brand short name must be a valid string.',
            'shortName.max' => 'Brand short name cannot exceed 255 characters.',
            'shortName.unique' => 'This brand short name is already registered.',

            'isActive.boolean' => 'Is Active must be true or false.',
        ];
    }

    /**
     * Friendly field names
     */
    public function attributes(): array
    {
        return [
            'name' => 'brand name',
            'shortName' => 'brand short name',
        ];
    }
}
