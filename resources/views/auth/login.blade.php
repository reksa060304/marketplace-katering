@extends('layouts.app')
@section('title', 'Login')

@section('content')
<div class="flex min-h-[70vh] items-center justify-center">
    <form method="POST" action="{{ route('login') }}" class="card w-full max-w-md space-y-4">
        @csrf
        <div class="text-center">
            <h1 class="text-2xl font-bold">Selamat datang</h1>
            <p class="text-sm text-gray-500">Masuk untuk melanjutkan</p>
        </div>
        <div>
            <label class="label" for="email">Email</label>
            <input class="input" type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
        </div>
        <div>
            <label class="label" for="password">Password</label>
            <input class="input" type="password" id="password" name="password" required>
        </div>
        <button class="btn w-full py-3">Masuk</button>
        <p class="text-center text-sm">Belum punya akun? <a class="font-semibold text-emerald-700" href="{{ route('register') }}">Daftar</a></p>
    </form>
</div>
@endsection