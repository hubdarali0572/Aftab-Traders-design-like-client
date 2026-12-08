<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PurchaseProductRequest extends FormRequest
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
            'product' => ['required', 'string', 'max:255'],
            'ctns' => ['nullable', 'integer', 'min:0'],
            'pcs' => ['nullable', 'integer', 'min:0'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'total' => ['nullable', 'numeric', 'min:0'],
            'colour' => ['nullable', 'string', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Normalize incoming values before validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'product' => trim((string) $this->input('product')),
            'colour' => $this->filled('colour') ? trim((string) $this->input('colour')) : null,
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
            'product.required' => 'Product is required.',
            'ctns.integer' => 'CTNs must be a whole number.',
            'ctns.min' => 'CTNs cannot be less than zero.',
            'pcs.integer' => 'Pieces must be a whole number.',
            'pcs.min' => 'Pieces cannot be less than zero.',
            'price.numeric' => 'Price must be a valid number.',
            'price.min' => 'Price cannot be less than zero.',
            'total.numeric' => 'Total must be a valid number.',
            'total.min' => 'Total cannot be less than zero.',
        ];
    }
}
