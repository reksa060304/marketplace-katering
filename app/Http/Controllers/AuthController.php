<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Throwable;

class AuthController extends Controller
{
    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $data = $request->validated();

        try {
            // User dan profil merchant harus tersimpan dua-duanya atau tidak sama sekali
            $user = DB::transaction(function () use ($data) {
                $user = User::create([...$data, 'password' => Hash::make($data['password'])]);

                if ($user->isMerchant()) {
                    $user->merchant()->create([
                        'company_name' => $data['company_name'],
                        'address' => $data['address'],
                        'contact' => $data['phone'],
                    ]);
                }

                return $user;
            });
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'Registrasi gagal. Silakan coba lagi.');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route($user->homeRoute())->with('success', 'Registrasi berhasil.');
    }

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        if (! Auth::attempt($request->validated())) {
            // Pesan sengaja umum agar tidak membocorkan email mana yang terdaftar
            return back()->withInput($request->only('email'))->with('error', 'Email atau password salah.');
        }

        // Ganti ID session untuk mencegah session fixation
        $request->session()->regenerate();

        return redirect()->route(Auth::user()->homeRoute());
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
