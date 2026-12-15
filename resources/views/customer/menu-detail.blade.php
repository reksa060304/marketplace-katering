@extends('layouts.app')
@section('title', $menu->name)

@section('content')
<a class="btn-outline mb-4" href="{{ route('customer.catalog') }}">&laquo; Kembali</a>

<div class="card grid gap-6 md:grid-cols-2">
    @if ($menu->photo)
        <img src="{{ asset('storage/'.$menu->photo) }}" alt="{{ $menu->name }}" class="h-72 w-full rounded-xl object-cover">
    @else
        <div class="flex h-72 items-center justify-center rounded-xl bg-gray-100 text-gray-400">Belum ada foto</div>
    @endif

    <div class="flex flex-col gap-3">
        <p class="text-sm text-emerald-700">{{ $menu->food_type }}</p>
        <h1 class="text-2xl font-bold">{{ $menu->name }}</h1>
        <p class="text-2xl font-bold text-emerald-700">Rp {{ number_format((float) $menu->price, 0, ',', '.') }} <span class="text-sm font-normal text-gray-500">/ porsi</span></p>
        <p>{{ $menu->description }}</p>
        <div class="border-t border-gray-100 pt-3 text-sm text-gray-500">
            <p class="font-semibold text-gray-700">{{ $menu->merchant->company_name }}</p>
            <p>{{ $menu->merchant->address }}</p>
            <p>{{ $menu->merchant->contact }}</p>
        </div>
        <a class="btn mt-auto py-3" href="{{ route('customer.checkout.create', $menu) }}">Pesan Sekarang</a>
    </div>
</div>
@endsection