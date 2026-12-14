<?php

declare(strict_types=1);

namespace App\Http\Requests\Item;

use Illuminate\Foundation\Http\FormRequest;

class DeliverItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'delivered_to' => ['required', 'string', 'max:255'],
            'receiver_doc' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'delivered_to.required' => 'O nome do destinatário é obrigatório.',
            'receiver_doc.required' => 'O documento do destinatário é obrigatório.',
        ];
    }
}
