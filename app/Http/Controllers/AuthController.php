<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function create()
    {
        return view('auth.signin');
    }

    // Валидация и сохранение нового пользователя.
    public function registration(Request $request)
    {
        $this->registerUser($request);

        return redirect()->route('login')->with('success', 'Регистрация завершена. Войдите в аккаунт.');
    }

    public function login()
    {
        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::guard('web')->attempt($credentials)) {
            return back()->withErrors(['email' => 'Неверный email или пароль.'])->onlyInput('email');
        }

        // Обновляем ID сессии, создаём токен Sanctum.
        $request->session()->regenerate();
        $token = Auth::guard('web')->user()->createToken('web');
        $request->session()->put('auth_token_id', $token->accessToken->id);

        return redirect()->route('home');
    }

    public function logout(Request $request)
    {
        // Удаляем токен текущей сессии, не затрагивая другие устройства.
        $request->user()->tokens()->whereKey($request->session()->get('auth_token_id'))->delete();

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    protected function registerUser(Request $request): User
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'max:72'],
        ], [
            'name.required' => 'Введите имя.',
            'email.required' => 'Введите email.',
            'email.email' => 'Введите корректный email.',
            'email.unique' => 'Такой email уже зарегистрирован.',
            'password.required' => 'Введите пароль.',
            'password.min' => 'Пароль должен содержать не менее 8 символов.',
            'password.max' => 'Пароль должен содержать не более 72 символов.',
            'max' => 'Превышена допустимая длина поля.',
            'string' => 'Поле должно содержать текст.',
        ]);

        $data['password'] = Hash::make($data['password']);
        return User::create($data);

    }
}
