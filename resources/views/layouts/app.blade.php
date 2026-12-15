<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Marketplace Katering</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style type="text/tailwindcss">
        @layer components {
            .input { @apply w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-100; }
            .label { @apply mb-1 block text-sm font-medium text-gray-600; }
            .btn { @apply inline-block cursor-pointer rounded-full bg-emerald-600 px-5 py-2 text-center text-sm font-semibold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-emerald-700 hover:shadow-md; }
            .btn-outline { @apply inline-block rounded-full border border-emerald-600 px-5 py-2 text-sm font-semibold text-emerald-700 transition hover:bg-emerald-50; }
            .card { @apply rounded-2xl border border-gray-100 bg-white p-6 shadow-lg shadow-gray-200/60; }
            .table { @apply w-full text-left text-sm [&_td]:border-t [&_td]:border-gray-100 [&_td]:p-3 [&_th]:p-3 [&_th]:text-gray-500 [&_tbody_tr:hover]:bg-emerald-50/50; }
        }
    </style>
</head>
<body class="flex min-h-screen flex-col bg-gradient-to-br from-emerald-50 via-white to-amber-50 text-gray-800">
   <nav class="sticky top-0 z-10 border-b border-gray-100 bg-white/90 backdrop-blur print:hidden">
    <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-3 px-4 py-3">
        <a href="{{ url('/') }}" class="text-lg font-bold text-emerald-700">Marketplace Katering</a>
        <div class="flex flex-wrap items-center gap-2 text-sm">
            @auth
                @if (auth()->user()->isMerchant())
                    <a class="{{ request()->routeIs('merchant.orders.*') ? 'btn' : 'btn-outline' }}" href="{{ route('merchant.orders.index') }}">Order Masuk</a>
                    <a class="{{ request()->routeIs('merchant.menus.*') ? 'btn' : 'btn-outline' }}" href="{{ route('merchant.menus.index') }}">Menu</a>
                @else
                    <a class="{{ request()->routeIs('customer.catalog', 'customer.menus.*') ? 'btn' : 'btn-outline' }}" href="{{ route('customer.catalog') }}">Cari Katering</a>
                    <a class="{{ request()->routeIs('customer.orders.*') ? 'btn' : 'btn-outline' }}" href="{{ route('customer.orders.index') }}">Riwayat</a>
                @endif

                <details class="relative">
                    <summary class="btn-outline cursor-pointer list-none">Pengaturan ▾</summary>
                    <div class="absolute right-0 mt-2 w-48 rounded-xl border border-gray-100 bg-white p-2 shadow-lg">
                        <p class="px-3 py-1 text-xs text-gray-400">{{ auth()->user()->name }}</p>
                        <a class="block rounded-lg px-3 py-2 hover:bg-emerald-50" href="{{ route('account.edit') }}">Edit Profil</a>
                        @if (auth()->user()->isMerchant())
                            <a class="block rounded-lg px-3 py-2 hover:bg-emerald-50" href="{{ route('merchant.profile.edit') }}">Profil Katering</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="w-full cursor-pointer rounded-lg px-3 py-2 text-left text-red-600 hover:bg-red-50">Logout</button>
                        </form>
                    </div>
                </details>
            @else
                <a class="btn-outline" href="{{ route('login') }}">Login</a>
                <a class="btn" href="{{ route('register') }}">Daftar</a>
            @endauth
        </div>
    </div>
</nav>

    <main class="mx-auto w-full max-w-5xl flex-1 p-4 py-6">
        @if (session('success'))
            <div class="mb-4 rounded-xl bg-emerald-100 p-3 text-emerald-800 print:hidden">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 rounded-xl bg-red-100 p-3 text-red-800">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <ul class="mb-4 list-inside list-disc rounded-xl bg-red-100 p-3 text-red-800">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        @yield('content')
    </main>
</body>
</html>