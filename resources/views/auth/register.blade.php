@extends('layouts.app')
@section('title', 'Daftar')

@section('content')
<form method="POST" action="{{ route('register') }}" class="card mx-auto max-w-lg space-y-4">
    @csrf
    <h1 class="text-xl font-bold">Daftar Akun</h1>
    <div>
        <label class="label" for="role">Daftar sebagai</label>
        <select class="input" id="role" name="role" required>
            <option value="customer" @selected(old('role') === 'customer')>Kantor (Customer)</option>
            <option value="merchant" @selected(old('role') === 'merchant')>Katering (Merchant)</option>
        </select>
    </div>
    <div>
        <label class="label" for="name">Nama penanggung jawab</label>
        <input class="input" id="name" name="name" value="{{ old('name') }}" required>
    </div>
    <div>
        <label class="label" for="company_name">Nama perusahaan / kantor</label>
        <input class="input" id="company_name" name="company_name" value="{{ old('company_name') }}" required>
    </div>
    <div>
        <label class="label" for="address">Alamat (sertakan kota)</label>
        <textarea class="input" id="address" name="address" required>{{ old('address') }}</textarea>
    </div>
    <div>
        <label class="label" for="phone">Telepon</label>
        <input class="input" id="phone" name="phone" value="{{ old('phone') }}" required>
    </div>
    <div>
        <label class="label" for="email">Email</label>
        <input class="input" type="email" id="email" name="email" value="{{ old('email') }}" required>
    </div>
    <div>
        <label class="label" for="password">Password (minimal 8 karakter)</label>
        <input class="input" type="password" id="password" name="password" required>
    </div>
    <div>
        <label class="label" for="password_confirmation">Ulangi password</label>
        <input class="input" type="password" id="password_confirmation" name="password_confirmation" required>
    </div>
    <button class="btn w-full">Daftar</button>
</form>
@endsection
