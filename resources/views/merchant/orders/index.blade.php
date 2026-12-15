@extends('layouts.app')
@section('title', 'Order Masuk')

@section('content')
<h1 class="mb-4 text-xl font-bold">Order Masuk</h1>
<div class="card overflow-x-auto">
    <table class="table">
        <thead>
            <tr><th>Invoice</th><th>Kantor</th><th>Menu</th><th>Porsi</th><th>Tgl Kirim</th><th>Total</th><th></th></tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td>{{ $order->invoice?->invoice_number }}</td>
                    <td>{{ $order->customer->company_name }}</td>
                    <td>{{ $order->menu->name }}</td>
                    <td>{{ $order->quantity }}</td>
                    <td>{{ $order->delivery_date->format('d-m-Y') }}</td>
                    <td>Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</td>
                    <td><a class="text-emerald-700" href="{{ route('merchant.orders.show', $order) }}">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="7">Belum ada pesanan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $orders->links('partials.pagination') }}
@endsection
