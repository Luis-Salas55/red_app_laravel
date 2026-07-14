<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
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
            'name' => ['sometimes', 'string', 'max:255'],
            'description' => ['sometimes', 'string'],
            'price' => ['sometimes', 'numeric', 'min:0'],
            'stock' => ['sometimes', 'integer', 'min:0'],
            'image' => ['sometimes', 'url', 'max:2048'],
        ];
    }

    /**
     * Get the custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'El nombre del producto no puede estar vacío.',
            'name.string' => 'El nombre del producto debe ser texto.',
            'name.max' => 'El nombre del producto no puede exceder 255 caracteres.',

            'description.required' => 'La descripción no puede estar vacía.',
            'description.string' => 'La descripción debe ser texto.',

            'price.required' => 'El precio no puede estar vacío.',
            'price.numeric' => 'El precio debe ser numérico.',
            'price.min' => 'El precio no puede ser menor a 0.',

            'stock.required' => 'El stock no puede estar vacío.',
            'stock.integer' => 'El stock debe ser un número entero.',
            'stock.min' => 'El stock no puede ser menor a 0.',

            'image.required' => 'La URL de la imagen no puede estar vacía.',
            'image.url' => 'La imagen debe ser una URL válida.',
            'image.max' => 'La URL de la imagen es demasiado larga.',
        ];
    }
}
