<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Role;

class AuthController extends Controller
{
    // Отображаем форму регистрации
    public function create()
    {
        return view('auth.signin');
    }

    // Регистрация нового пользователя
    public function registration(Request $request)
    {
        // Проверяем данные формы
        $data = $request->validate([
            'name' => 'required|string|min:2|max:100',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|max:72'
        ]);

        // При обычной регистрации назначаем роль читателя
        $role = Role::where('name', 'reader')->firstOrFail();

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role_id' => $role->id
        ]);

        return redirect()->route('login')
            ->with('success', 'Регистрация прошла успешно');
    }

    public function login()
    {
        return view('auth.login');
    }

    // Проверяем логин и пароль пользователя
    public function authenticate(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        // Проверяем данные пользователя в базе
        if (Auth::guard('web')->attempt($data)) {

            $request->session()->regenerate();

            $user = Auth::guard('web')->user();


            $token = $user->createToken('web-token');

            $request->session()->put(
                'token_id',
                $token->accessToken->id
            );

            return redirect()->route('home')
                ->with('success', 'Вы успешно вошли в аккаунт');
        }

        // Если данные неверны, возвращаем ошибку
        return back()->withErrors([
            'email' => 'Неверный email или пароль'
        ])->onlyInput('email');
    }

    // Выход из аккаунта
    public function logout(Request $request)
    {
        $user = Auth::guard('web')->user();

        $user->tokens()
            ->where('id', $request->session()->get('token_id'))
            ->delete();

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}