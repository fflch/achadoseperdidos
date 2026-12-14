<?php

declare(strict_types=1);

namespace App\Http\Requests\Item;

use Illuminate\Foundation\Http\FormRequest;

class UpdateItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'image' => ['nullable', 'string', 'max:7000000'],
            'found_at' => ['nullable', 'date', 'before_or_equal:today'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'O nome do item é obrigatório.',
            'name.max' => 'O nome não pode ter mais de 255 caracteres.',
            'description.required' => 'A descrição é obrigatória.',
            'found_at.before_or_equal' => 'A data de encontro não pode ser futura.',
        ];
    }
}
