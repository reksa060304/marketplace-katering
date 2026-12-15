<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'location' => ['nullable', 'string', 'max:100'],
            'food_type' => ['nullable', 'string', 'max:100'],
            'keyword' => ['nullable', 'string', 'max:100'],
        ]);

        $menus = Menu::with('merchant')
            ->filter($filters)
            ->latest()
            ->paginate(10)
            ->withQueryString(); // filter tetap terbawa saat pindah halaman

        $foodTypes = Menu::query()->distinct()->orderBy('food_type')->pluck('food_type');

        return view('customer.catalog', compact('menus', 'foodTypes', 'filters'));
    }

    public function show(Menu $menu): View
    {
    $menu->load('merchant');

    return view('customer.menu-detail', compact('menu'));
    }
}
