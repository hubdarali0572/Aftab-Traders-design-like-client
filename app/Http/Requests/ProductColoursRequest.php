<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class ProductColoursRequest extends FormRequest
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
            'colours' => ['nullable', 'array'],
            'colours.*.id' => ['nullable', 'integer'],
            'colours.*.colour' => ['required', 'string', 'max:255'],
            'colours.*.rate' => ['nullable', 'numeric', 'min:0'],
            'colours.*.is_active' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Normalize colour names before validation.
     */
    protected function prepareForValidation(): void
    {
        $colours = $this->input('colours');

        if (!is_array($colours)) {
            return;
        }

        $colours = array_map(function ($row) {
            if (is_array($row) && array_key_exists('colour', $row)) {
                $row['colour'] = trim((string) $row['colour']);
            }

            return $row;
        }, $colours);

        $this->merge(['colours' => $colours]);
    }

    /**
     * Ensure colour names are unique inside this product.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $colours = $this->input('colours', []);

            if (!is_array($colours)) {
                return;
            }

            $names = collect($colours)
                ->filter(fn ($row) => is_array($row) && filled($row['colour'] ?? null))
                ->map(fn ($row) => mb_strtolower(trim((string) $row['colour'])))
                ->values();

            if ($names->duplicates()->isNotEmpty()) {
                $validator->errors()->add('colours', 'Each colour name must be unique for this product.');
                return;
            }

            $product = $this->route('product');
            $productId = is_object($product) ? $product->id : $product;

            if (empty($productId)) {
                return;
            }

            foreach ($colours as $index => $row) {
                if (!is_array($row) || blank($row['colour'] ?? null)) {
                    continue;
                }

                $name = trim((string) $row['colour']);
                $query = \App\Models\ProductColour::query()
                    ->where('product_id', $productId)
                    ->whereRaw('LOWER(colour) = ?', [mb_strtolower($name)]);

                if (!empty($row['id'])) {
                    $query->where('id', '!=', $row['id']);
                }

                if ($query->exists()) {
                    $validator->errors()->add("colours.$index.colour", "The colour \"{$name}\" already exists for this product.");
                }
            }
        });
    }

    /**
     * Custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'colours.*.colour.required' => 'Please enter a colour name for every row.',
            'colours.*.colour.max' => 'Colour name cannot exceed 255 characters.',
            'colours.*.rate.numeric' => 'Colour rate must be a valid number.',
            'colours.*.rate.min' => 'Colour rate cannot be less than zero.',
        ];
    }
}
