<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    // Отображаем страницу регистрации
    public function create()
    {
        return view('auth.signin');
    }

    // Получаем и обрабатываем данные формы
    public function registration(Request $request)
    {
        // Проверяем правильность введенных данных
        $data = $request->validate([
            'name' => 'required|string|min:2|max:100',
            'email' => 'required|email',
            'password' => 'required|string|min:8'
        ]);

        // Возвращаем ответ в формате JSON
        // Пароль не выводим в открытом виде
        return response()->json([
            'message' => 'Данные успешно прошли проверку',
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => '********'
        ]);
    }
}