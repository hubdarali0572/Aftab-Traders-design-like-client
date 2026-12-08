<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PurchaseProductsBulkRequest extends FormRequest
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
            'items' => ['required', 'array', 'min:1'],
            'items.*.product' => ['required', 'string', 'max:255'],
            'items.*.ctns' => ['nullable', 'integer', 'min:0'],
            'items.*.pcs' => ['nullable', 'integer', 'min:0'],
            'items.*.price' => ['nullable', 'numeric', 'min:0'],
            'items.*.total' => ['nullable', 'numeric', 'min:0'],
            'items.*.colour' => ['nullable', 'string', 'max:100'],
        ];
    }

    /**
     * Normalize incoming values before validation.
     */
    protected function prepareForValidation(): void
    {
        $items = $this->input('items', []);

        if (is_array($items)) {
            $items = array_map(function ($item) {
                if (! is_array($item)) {
                    return $item;
                }

                $item['product'] = trim((string) ($item['product'] ?? ''));
                $item['colour'] = isset($item['colour']) && trim((string) $item['colour']) !== ''
                    ? trim((string) $item['colour'])
                    : null;

                return $item;
            }, $items);
        }

        $this->merge(['items' => $items]);
    }

    /**
     * Custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'items.required' => 'Please add at least one product row.',
            'items.min' => 'Please add at least one product row.',
            'items.*.product.required' => 'Product is required for every row.',
            'items.*.ctns.integer' => 'Cartons must be a whole number.',
            'items.*.ctns.min' => 'Cartons cannot be less than zero.',
            'items.*.pcs.integer' => 'Pieces must be a whole number.',
            'items.*.pcs.min' => 'Pieces cannot be less than zero.',
            'items.*.price.numeric' => 'Price must be a valid number.',
            'items.*.price.min' => 'Price cannot be less than zero.',
            'items.*.total.numeric' => 'Total must be a valid number.',
            'items.*.total.min' => 'Total cannot be less than zero.',
        ];
    }
}
