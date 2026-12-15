@extends('layouts.app')
@section('title', 'Detail Pesanan')

@section('content')
<a class="mb-4 inline-block text-emerald-700 print:hidden" href="{{ route('merchant.orders.index') }}">&laquo; Kembali</a>
<x-invoice-detail :invoice="$order->invoice" />
@endsection
