<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['nullable', 'string', 'max:50'],
            'password' => ['nullable', 'string', 'min:4'],
            'expires_at' => ['required', 'in:1,3,6,12,24'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.max' => 'Название не может быть длиннее 50 символов',
            'password.min' => 'Минимальная длина пароля 4 символа',
            'expires_at.required' => 'Это обязательный параметр при создании комнаты',
            'expires_at.in' => 'Указанное время не входит в перечисленные варианты',
        ];
    }
}
