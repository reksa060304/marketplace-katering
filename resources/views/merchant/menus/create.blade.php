@extends('layouts.app')
@section('title', 'Tambah Menu')

@section('content')
<form method="POST" action="{{ route('merchant.menus.store') }}" enctype="multipart/form-data" class="card mx-auto max-w-lg space-y-4">
    <h1 class="text-xl font-bold">Tambah Menu</h1>
    @include('merchant.menus._form')
</form>
@endsection
