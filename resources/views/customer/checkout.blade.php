@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
<form method="POST" action="{{ route('customer.checkout.store', $menu) }}" class="card mx-auto max-w-lg space-y-4">
    @csrf
    <h1 class="text-xl font-bold">{{ $menu->name }}</h1>
    <p class="text-sm text-gray-500">{{ $menu->merchant->company_name }} &middot; Rp {{ number_format((float) $menu->price, 0, ',', '.') }} / porsi</p>
    <div>
        <label class="label" for="quantity">Jumlah porsi</label>
        <input class="input" type="number" id="quantity" name="quantity" min="1" value="{{ old('quantity', 1) }}" required>
    </div>
    <div>
        <label class="label" for="delivery_date">Tanggal kirim</label>
        <input class="input" type="date" id="delivery_date" name="delivery_date" min="{{ now()->toDateString() }}" value="{{ old('delivery_date') }}" required>
    </div>
    <div>
    <label class="label" for="notes">Catatan (opsional)</label>
    <textarea class="input" id="notes" name="notes" rows="3" maxlength="500" placeholder="Contoh: tanpa sambal, kirim sebelum jam 11">{{ old('notes') }}</textarea>
    </div>
    <button class="btn">Buat Pesanan</button>
</form>
@endsection
