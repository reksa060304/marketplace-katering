@extends('layouts.app')
@section('title', 'Menu Saya')

@section('content')
<div class="mb-4 flex items-center justify-between">
    <h1 class="text-xl font-bold">Menu Saya</h1>
    <a class="btn" href="{{ route('merchant.menus.create') }}">+ Tambah Menu</a>
</div>

<div class="card overflow-x-auto">
    <table class="table">
        <thead>
            <tr><th>Foto</th><th>Nama</th><th>Jenis</th><th>Harga</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @forelse ($menus as $menu)
                <tr>
                    <td>
                        @if ($menu->photo)
                            <img src="{{ asset('storage/'.$menu->photo) }}" alt="{{ $menu->name }}" class="h-14 w-14 rounded object-cover">
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $menu->name }}</td>
                    <td>{{ $menu->food_type }}</td>
                    <td>Rp {{ number_format((float) $menu->price, 0, ',', '.') }}</td>
                    <td class="space-x-2 whitespace-nowrap">
                        <a class="text-emerald-700" href="{{ route('merchant.menus.edit', $menu) }}">Edit</a>
                        <form class="inline" method="POST" action="{{ route('merchant.menus.destroy', $menu) }}" onsubmit="return confirm('Hapus menu ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="cursor-pointer text-red-600">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada menu.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $menus->links('partials.pagination') }}
@endsection
