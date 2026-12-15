@extends('layouts.app')
@section('title', 'Profil Katering')

@section('content')
<form method="POST" action="{{ route('merchant.profile.update') }}" class="card mx-auto max-w-lg space-y-4">
    @csrf
    @method('PUT')
    <h1 class="text-xl font-bold">Profil Katering</h1>
    <div>
        <label class="label" for="company_name">Nama perusahaan</label>
        <input class="input" id="company_name" name="company_name" value="{{ old('company_name', $merchant->company_name) }}" required>
    </div>
    <div>
        <label class="label" for="address">Alamat</label>
        <textarea class="input" id="address" name="address" required>{{ old('address', $merchant->address) }}</textarea>
    </div>
    <div>
        <label class="label" for="contact">Kontak</label>
        <input class="input" id="contact" name="contact" value="{{ old('contact', $merchant->contact) }}" required>
    </div>
    <div>
        <label class="label" for="description">Deskripsi</label>
        <textarea class="input" id="description" name="description" rows="4">{{ old('description', $merchant->description) }}</textarea>
    </div>
    <button class="btn">Simpan</button>
</form>
@endsection
