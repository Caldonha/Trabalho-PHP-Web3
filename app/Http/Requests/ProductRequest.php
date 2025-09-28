<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')->where(function ($query) {
                    $query->where('user_id', auth()->id())
                          ->where('active', true);
                }),
            ],
            'description' => 'nullable|string|max:255',
            'price' => 'nullable|numeric|min:0',
            'active' => 'sometimes|boolean',
            'quantity' => 'required|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'O campo nome é obrigatório.',
            'name.string' => 'O campo nome deve ser uma string.',
            'name.max' => 'O campo nome não pode exceder 255 caracteres.',
            'category_id.required' => 'Selecione uma categoria.',
            'category_id.exists' => 'A categoria informada é inválida ou está inativa.',
            'description.max' => 'A descrição não pode exceder 255 caracteres.',
            'price.numeric' => 'O preço deve ser um número.',
            'price.min' => 'O preço deve ser maior ou igual a 0.',
            'active.boolean' => 'O campo ativo deve ser verdadeiro ou falso.',
            'quantity.required' => 'Informe a quantidade do produto.',
            'quantity.integer' => 'A quantidade deve ser um número inteiro.',
            'quantity.min' => 'A quantidade deve ser maior ou igual a 0.',
        ];
    }
}