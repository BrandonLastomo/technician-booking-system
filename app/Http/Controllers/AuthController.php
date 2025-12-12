<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Category;

class AuthController extends Controller
{
    // ======= SHOW LOGIN FORM =======
    public function showLogin()
    {
        return view('auth.login');
    }

    // ======= PROCESS LOGIN =======
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        if (!Auth::attempt($credentials)) {
            return back()->withErrors(['email' => 'Invalid login credentials']);
        }

        if (Auth::role() == 'user') {
            return redirect()->intended('/');
        } else {
            return redirect()->intended('/technician/dashboard');
        }
    }

    // ======= SHOW REGISTER FORM =======
    public function showRegister()
    {
        $categories = Category::all();
        return view('auth.register', compact('categories'));
    }

    // ======= PROCESS REGISTER =======
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string',
            'email'    => 'required|email|unique:users',
            'password' => 'required|confirmed',
            'role'     => 'required|in:user,technician',
            'category_id' => 'nullable|exists:categories,id'
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => bcrypt($request->password),
            'role'     => $request->role,
            'category_id' => $request->role === 'technician' ? $request->category_id : null
        ]);

        Auth::login($user);
        return redirect('/');
    }

    // ======= LOGOUT =======
    public function logout(Request $request)
    {
        Auth::logout();
        return redirect('/login');
    }
}
