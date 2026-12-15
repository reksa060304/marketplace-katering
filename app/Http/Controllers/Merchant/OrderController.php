<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        // with() = eager loading, mencegah query N+1
        $orders = Order::with(['customer', 'menu', 'invoice'])
            ->where('merchant_id', $request->user()->merchant->id)
            ->latest()
            ->paginate(10);

        return view('merchant.orders.index', compact('orders'));
    }

    public function show(Request $request, Order $order): View
    {
        abort_unless((int) $order->merchant_id === $request->user()->merchant->id, 403);

        $order->load(['invoice.order.customer', 'invoice.order.merchant', 'invoice.order.menu']);

        return view('merchant.orders.show', compact('order'));
    }
}
