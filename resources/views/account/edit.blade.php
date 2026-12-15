@extends('layouts.app')
@section('title', 'Edit Profil')

@section('content')
<form method="POST" action="{{ route('account.update') }}" class="card mx-auto max-w-lg space-y-4">
    @csrf
    @method('PUT')
    <h1 class="text-xl font-bold">Edit Profil</h1>
    <div>
        <label class="label" for="name">Nama</label>
        <input class="input" id="name" name="name" value="{{ old('name', $user->name) }}" required>
    </div>
    <div>
        <label class="label" for="email">Email</label>
        <input class="input" type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
    </div>
    @if ($user->isCustomer())
        <div>
            <label class="label" for="company_name">Nama kantor</label>
            <input class="input" id="company_name" name="company_name" value="{{ old('company_name', $user->company_name) }}" required>
        </div>
        <div>
            <label class="label" for="address">Alamat</label>
            <textarea class="input" id="address" name="address" required>{{ old('address', $user->address) }}</textarea>
        </div>
        <div>
            <label class="label" for="phone">Telepon</label>
            <input class="input" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" required>
        </div>
    @endif
    <p class="border-t border-gray-100 pt-4 text-sm text-gray-500">Kosongkan jika password tidak diganti.</p>
    <div>
        <label class="label" for="current_password">Password lama</label>
        <input class="input" type="password" id="current_password" name="current_password">
    </div>
    <div>
        <label class="label" for="password">Password baru</label>
        <input class="input" type="password" id="password" name="password">
    </div>
    <div>
        <label class="label" for="password_confirmation">Ulangi password baru</label>
        <input class="input" type="password" id="password_confirmation" name="password_confirmation">
    </div>
    <button class="btn">Simpan</button>
</form>
@endsection