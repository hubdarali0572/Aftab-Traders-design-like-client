<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('products', 'name')->ignore($this->route('product')),
            ],
            'pcs' => ['nullable', 'integer', 'min:0'],
            'c' => ['nullable', 'string', 'max:50'],
            'b' => ['nullable', 'string', 'max:50'],
            'm' => ['nullable', 'string', 'max:50'],
            'kg' => ['nullable', 'string', 'max:50'],
            'rate' => ['nullable', 'numeric', 'min:0'],
            'detail_rate' => ['nullable', 'numeric', 'min:0'],
            'selected_colours' => ['nullable', 'array'],
            'selected_colours.*' => ['string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Normalize incoming values before validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->input('name')),
            'c' => $this->filled('c') ? trim((string) $this->input('c')) : null,
            'b' => $this->filled('b') ? trim((string) $this->input('b')) : null,
            'm' => $this->filled('m') ? trim((string) $this->input('m')) : null,
            'kg' => $this->filled('kg') ? trim((string) $this->input('kg')) : null,
        ]);
    }

    /**
     * Custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Product Name is required.',
            'name.unique' => 'This Product Name already exists.',
            'pcs.integer' => 'PCS must be a whole number.',
            'pcs.min' => 'PCS cannot be less than zero.',
            'rate.numeric' => 'Rate (KG) must be a valid number.',
            'rate.min' => 'Rate (KG) cannot be less than zero.',
            'detail_rate.numeric' => 'Rate must be a valid number.',
            'detail_rate.min' => 'Rate cannot be less than zero.',
        ];
    }
}
