<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends Controller
{
    // Регистрация нового пользователя
    public function registration(Request $request)
    {
        // Проверяем полученные данные
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
        ]);

        // Получаем роль читателя
        $role = Role::where('name', 'reader')
            ->firstOrFail();

        // Создаём нового пользователя
        $user = new User();

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        // Хэшируем пароль
        $user->password = Hash::make(
            $validated['password']
        );

        $user->role_id = $role->id;

        $user->save();

        // Возвращаем ответ в формате JSON
        return response()->json([
            'message' => 'Регистрация прошла успешно',
            'user' => $user,
        ], 201);
    }

    // Авторизация пользователя
    public function login(Request $request)
    {
        // Проверяем входные данные
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Ищем пользователя по электронной почте
        $user = User::where(
            'email',
            $validated['email']
        )->first();

        // Проверяем правильность пароля
        if (
            !$user ||
            !Hash::check(
                $validated['password'],
                $user->password
            )
        ) {

            return response()->json([
                'message' => 'Неверный email или пароль',
            ], 401);
        }

        // Создаём токен авторизации Sanctum
        $token = $user->createToken('api-token')
            ->plainTextToken;

        // Возвращаем информацию о пользователе и токен
        return response()->json([
            'message' => 'Авторизация прошла успешно',
            'user' => $user->load('role'),
            'token' => $token,
            'token_type' => 'Bearer',
        ], 200);
    }

    // Получаем данные текущего пользователя
    public function user(Request $request)
    {
        return response()->json([
            'user' => $request->user()->load('role'),
        ], 200);
    }

    // Выход из аккаунта
    public function logout(Request $request)
    {
        // Получаем текущий API-токен
        $token = $request->user()->currentAccessToken();

        if (!$token instanceof PersonalAccessToken) {

            return response()->json([
                'message' => 'Требуется API-токен',
            ], 401);
        }

        // Удаляем токен текущей авторизации
        $token->delete();

        return response()->json([
            'message' => 'Вы успешно вышли из аккаунта',
        ], 200);
    }
}