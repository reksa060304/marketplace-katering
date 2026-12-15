@extends('layouts.app')
@section('title', 'Edit Menu')

@section('content')
<form method="POST" action="{{ route('merchant.menus.update', $menu) }}" enctype="multipart/form-data" class="card mx-auto max-w-lg space-y-4">
    @method('PUT')
    <h1 class="text-xl font-bold">Edit Menu</h1>
    @include('merchant.menus._form')
</form>
@endsection
