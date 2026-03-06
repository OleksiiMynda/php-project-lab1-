<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash; // Для хешування паролю

class UserController extends Controller
{
    // Вивід всіх користувачів + пагінація (додаткове завдання)
    public function index()
    {
        $users = User::paginate(10); // Виводить по 10 записів на сторінку
        return view('users.index', compact('users'));
    }

    // Сторінка форми створення
    public function create()
    {
        return view('users.create');
    }

    // Збереження нового користувача + валідація і хешування (додаткове завдання)
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Хешуємо пароль
        ]);

        return redirect()->route('users.index')->with('success', 'Користувача створено!');
    }

    // Сторінка перегляду одного користувача
    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    // Сторінка форми редагування
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    // Оновлення користувача + 2 режими паролю (додаткове завдання)
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8', // Пароль необов'язковий при редагуванні
        ]);

        $data = $request->only('name', 'email');

        // Якщо ввели новий пароль - оновлюємо його
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'Дані оновлено!');
    }

    // Видалення
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')->with('success', 'Користувача видалено!');
    }
}
