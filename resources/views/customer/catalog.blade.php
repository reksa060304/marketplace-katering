@extends('layouts.app')
@section('title', 'Cari Katering')

@section('content')
<form method="GET" action="{{ route('customer.catalog') }}" class="card mb-4 grid gap-3 md:grid-cols-4">
    <input class="input" name="keyword" placeholder="Nama menu / katering" value="{{ $filters['keyword'] ?? '' }}">
    <input class="input" name="location" placeholder="Lokasi, contoh: Bandung" value="{{ $filters['location'] ?? '' }}">
    <select class="input" name="food_type">
        <option value="">Semua jenis</option>
        @foreach ($foodTypes as $type)
            <option value="{{ $type }}" @selected(($filters['food_type'] ?? '') === $type)>{{ $type }}</option>
        @endforeach
    </select>
    <button class="btn">Cari</button>
</form>

<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    @forelse ($menus as $menu)
        <div class="card flex flex-col">
            <a href="{{ route('customer.menus.show', $menu) }}" class="block">
    @if ($menu->photo)
        <img src="{{ asset('storage/'.$menu->photo) }}" alt="{{ $menu->name }}" class="mb-3 h-40 w-full rounded-xl object-cover">
    @else
        <div class="mb-3 flex h-40 items-center justify-center rounded-xl bg-gray-100 text-gray-400">Belum ada foto</div>
    @endif
            <h2 class="font-bold hover:text-emerald-700">{{ $menu->name }}</h2>
            </a>
            <p class="text-sm text-gray-500">{{ $menu->food_type }} &middot; {{ $menu->merchant->company_name }}</p>
            <p class="text-sm text-gray-500">{{ $menu->merchant->address }}</p>
            <p class="my-2 flex-1 text-sm">{{ $menu->description }}</p>
            <p class="mb-2 font-semibold">Rp {{ number_format((float) $menu->price, 0, ',', '.') }} / porsi</p>
            <a class="btn text-center" href="{{ route('customer.checkout.create', $menu) }}">Pesan</a>
        </div>
    @empty
        <p>Menu tidak ditemukan.</p>
    @endforelse
</div>
{{ $menus->links('partials.pagination') }}
@endsection
