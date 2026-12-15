<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Models\Invoice;
use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class OrderController extends Controller
{
    public function create(Menu $menu): View
    {
        $menu->load('merchant');

        return view('customer.checkout', compact('menu'));
    }

    public function store(CheckoutRequest $request, Menu $menu): RedirectResponse
    {
        $data = $request->validated();

        try {
            // Order dan invoice bersifat atomik: gagal satu, keduanya di-rollback
            $order = DB::transaction(function () use ($request, $menu, $data) {
                // Harga dan merchant diambil dari database, bukan dari form
                $total = (float) $menu->price * (int) $data['quantity'];

                $order = $request->user()->orders()->create([
                    'merchant_id' => $menu->merchant_id,
                    'menu_id' => $menu->id,
                    'quantity' => $data['quantity'],
                    'delivery_date' => $data['delivery_date'],
                    'total_price' => $total,
                    'status' => Order::STATUS_PENDING,
                    'notes' => $data['notes'] ?? null,
                ]);

                $order->invoice()->create([
                    // Berbasis ID order, jadi unik walaupun ada transaksi bersamaan
                    'invoice_number' => sprintf('INV-%s-%04d', now()->format('Ymd'), $order->id),
                    'total_amount' => $total,
                    'status' => Invoice::STATUS_UNPAID,
                    'issued_at' => now(),
                ]);

                return $order;
            });
        } catch (Throwable $e) {
            report($e); // detail teknis masuk storage/logs, bukan ke layar user

            return back()->withInput()->with('error', 'Pesanan gagal diproses. Tidak ada data yang tersimpan, silakan coba lagi.');
        }

        return redirect()->route('customer.orders.show', $order)->with('success', 'Pesanan berhasil dibuat.');
    }

    public function index(Request $request): View
    {
        $orders = $request->user()->orders()
            ->with(['merchant', 'menu', 'invoice'])
            ->latest()
            ->paginate(10);

        return view('customer.orders.index', compact('orders'));
    }

    public function show(Request $request, Order $order): View
    {
        abort_unless((int) $order->customer_id === $request->user()->id, 403);

        $order->load(['invoice.order.customer', 'invoice.order.merchant', 'invoice.order.menu']);

        return view('customer.orders.show', compact('order'));
    }
}
