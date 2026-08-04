<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreJarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'         => ['required', 'string', 'max:255'],
            'receiver_name' => ['required', 'string', 'max:255'],
            'theme'         => ['nullable', 'string', 'max:50'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'         => 'اسم البرطمان مطلوب',
            'receiver_name.required' => 'اسم الشخص المستلم مطلوب',
        ];
    }
}
