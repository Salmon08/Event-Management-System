<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;


use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin(){
        return Inertia::render('Login');

    }

    public function showRegister(){
        return Inertia::render('Register');

    }

    public function register(Request $request)
{
    $data = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8|confirmed',
    ]);

    // ✅ Create user and hash password
    $user = User::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'password' => bcrypt($data['password']),
    ]);

    // ✅ Assign default role
    $user->assignRole('user');

    // ✅ Optionally login the user
    Auth::login($user);

    return redirect('/login');
}

    public function login(Request $request){

        $credentials = $request->only('email', 'password');

        if(Auth::attempt($credentials)){
            $request->session()->regenerate();
            return redirect('/events');
        }

        return back()->withError('Invalid credentials');
    }

    public function logout(){
        // Auth::logout();
        // $request->session()->invalidate();
        // $request->session()->regenerateToken();
        $user = Auth::user();
        Auth::logout();

        return redirect('/login');
    }
}
