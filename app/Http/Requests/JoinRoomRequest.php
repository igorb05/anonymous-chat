<?php

namespace App\Http\Requests;

use App\Models\Room;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class JoinRoomRequest extends FormRequest
{
    private ?Room $room = null;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $code = $this->route('code');
        $this->room = Room::where('code', $code)->firstOrFail();

        return [
            'username' => [
                'required',
                'string',
                'max:50',
                Rule::unique('participants')->where('room_code', $code),
            ],
            'password' => $this->room->password
                ? ['required', 'string']
                : ['nullable'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($this->room?->password && !Hash::check($this->input('password'), $this->room->password)) {
                $validator->errors()->add('password', 'Неверный пароль');
            }
        });
    }

    public function messages(): array
    {
        return [
            'username.required' => 'Введите никнейм',
            'username.max' => 'Никнейм не может быть длиннее 50 символов',
            'username.unique' => 'Этот никнейм уже занят в данной комнате',
            'password.required' => 'Комната защищена паролем',
        ];
    }

    public function getRoom(): Room
    {
        return $this->room;
    }
}
