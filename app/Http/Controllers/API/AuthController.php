<?php

// лаба 15: namespace исправлен — контроллер лежит в папке API
namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

// лаба 15: копия AuthController для API — вместо view и redirect возвращаем response (JSON)
class AuthController extends Controller
{
    // регистрация (POST /api/signin)
    public function registration(Request $request)
    {
        // 1 валид входных данных
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        // 2 сохранение нового пользователя в БД (пароль хешируется)
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            // лаба 7: новый пользователь получает роль "читатель"
            'role_id' => Role::where('code', 'reader')->value('id'),
        ]);

        // 3 вместо redirect — ответ с сообщением и новым пользователем (201 — создано)
        return response()->json([
            'message' => 'Регистрация прошла успешно! Теперь войдите.',
            'user' => $user,
        ], 201);
    }

    // вход (POST /api/login)
    public function authenticate(Request $request)
    {
        // 1 валид входных данных
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // 2 проверка email и пароля (в API нет сессии, поэтому проверяем пароль сами)
        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            // неверный email или пароль — 401
            return response()->json([
                'message' => 'Неверный email или пароль.',
            ], 401);
        }

        // 3 присвоение токена аутентификации пользователю (Sanctum)
        $token = $user->createToken('MyAppToken')->plainTextToken;

        // 4 вместо redirect — ответ с токеном (его передают в заголовке Authorization: Bearer ТОКЕН)
        return response()->json([
            'message' => 'Вы вошли.',
            'token' => $token,
            'user' => $user,
        ]);
    }

    // выход (POST /api/logout)
    public function logout(Request $request)
    {
        // 1 удаление токенов аутентификации пользователя
        $request->user()->tokens()->delete();

        // 2 вместо redirect — ответ с сообщением
        return response()->json([
            'message' => 'Вы вышли.',
        ]);
    }
}
