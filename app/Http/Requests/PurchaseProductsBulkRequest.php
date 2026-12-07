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
            'items.*.quantity' => ['nullable', 'numeric', 'min:0'],
            'items.*.product' => ['required', 'string', 'max:255'],
            'items.*.ctns' => ['nullable', 'integer', 'min:0'],
            'items.*.pcs' => ['nullable', 'integer', 'min:0'],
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
            'items.*.quantity.numeric' => 'Quantity must be a valid number.',
            'items.*.quantity.min' => 'Quantity cannot be less than zero.',
            'items.*.ctns.integer' => 'Cartons must be a whole number.',
            'items.*.ctns.min' => 'Cartons cannot be less than zero.',
            'items.*.pcs.integer' => 'Pics must be a whole number.',
            'items.*.pcs.min' => 'Pics cannot be less than zero.',
        ];
    }
}
