<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // метод для отображения страницы с формой (GET /signin)
    public function create()
    {
        return view('auth.signin');
    }

    // метод для обработки формы (POST /signin)
    public function registration(Request $request)
    {
        // 1 валид входных данных
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        // 2 сохранение нового пользователя в БД (пароль хешируется)
        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            // лаба 7: новый пользователь получает роль "читатель"
            'role_id' => Role::where('code', 'reader')->value('id'),
        ]);

        // 3 redirect на форму авторизации
        return redirect()->route('login')->with('success', 'Регистрация прошла успешно! Теперь войдите.');
    }

    // лаба 6: отображение формы авторизации (GET /login)
    public function login()
    {
        return view('auth.login');
    }

    // лаба 6: аутентификация пользователя (POST /login)
    public function authenticate(Request $request)
    {
        // 1 валид входных данных
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // 2 проверка email и пароля
        if (Auth::attempt($credentials)) {
            // новая сессия (защита от подмены сессии)
            $request->session()->regenerate();

            // 3 присвоение токена аутентификации пользователю (Sanctum)
            $request->user()->createToken('MyAppToken');

            // 4 redirect на главную страницу
            return redirect()->route('home');
        }

        // неверный email или пароль — возвращаем на форму с ошибкой
        return back()->withErrors([
            'email' => 'Неверный email или пароль.',
        ])->onlyInput('email');
    }

    // лаба 6: выход пользователя (POST /logout)
    public function logout(Request $request)
    {
        // 1 удаление токенов аутентификации пользователя
        $request->user()->tokens()->delete();

        // 2 выход и аннулирование сессии
        Auth::guard('web')->logout();
        $request->session()->invalidate();

        // 3 обновление csrf-токена
        $request->session()->regenerateToken();

        // 4 redirect на главную страницу
        return redirect()->route('home');
    }
}
