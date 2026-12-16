<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    // Открываем форму регистрации.
    public function create()
    {
        return view('auth.signin');
    }

    // Проверяем данные формы и возвращаем JSON.
    public function registration(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'max:72'],
        ], [
            'name.required' => 'Введите имя.',
            'email.required' => 'Введите email.',
            'email.email' => 'Введите корректный email.',
            'password.required' => 'Введите пароль.',
            'password.min' => 'Пароль должен содержать не менее 8 символов.',
            'password.max' => 'Пароль должен содержать не более 72 символов.',
            'max' => 'Превышена допустимая длина поля.',
            'string' => 'Поле должно содержать текст.',
        ]);

        // Не возвращаем введённый пароль в открытом виде.
        $data['password'] = '********';

        return response()->json($data);
    }
}
