<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function login()
    {
        return view('auth.login');
    }

    // Memproses data login (email untuk admin/customer, atau nama untuk customer)
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'login'    => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $loginInput = trim($credentials['login']);
        $password = $credentials['password'];

        if (filter_var($loginInput, FILTER_VALIDATE_EMAIL)) {
            if (Auth::attempt(['email' => $loginInput, 'password' => $password])) {
                $request->session()->regenerate();

                if (Auth::user()->isAdmin()) {
                    return redirect()->route('hubs.index');
                }

                return redirect()->route('customer.dashboard');
            }
        } else {
            $customers = User::where('role', 'customer')
                ->whereRaw('LOWER(name) = ?', [mb_strtolower($loginInput)])
                ->get();

            foreach ($customers as $customer) {
                if (Hash::check($password, $customer->password)) {
                    Auth::login($customer);
                    $request->session()->regenerate();

                    return redirect()->route('customer.dashboard');
                }
            }
        }

        return back()->withErrors([
            'login' => 'Email/nama atau password salah.',
        ])->onlyInput('login');
    }

    // Menampilkan halaman register (khusus customer)
    public function registerForm()
    {
        return view('auth.register');
    }

    // Memproses registrasi customer baru
    public function register(Request $request)
    {
        $request->validate([
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|email|unique:users,email',
            'password'              => 'required|min:8|confirmed',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'customer',
        ]);

        Auth::login($user);

        return redirect()->route('customer.dashboard');
    }

    // Memproses logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}