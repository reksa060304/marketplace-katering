@props(['invoice'])

@php($order = $invoice->order)

<div class="card mx-auto max-w-2xl">
    <div class="mb-4 flex flex-wrap justify-between gap-2 border-b border-gray-200 pb-4">
        <div>
            <h2 class="text-lg font-bold">INVOICE</h2>
            <p>{{ $invoice->invoice_number }}</p>
        </div>
        <div class="text-sm">
            <p>Terbit: {{ $invoice->issued_at->format('d-m-Y H:i') }}</p>
            <p>Status: <strong>{{ $invoice->status === 'unpaid' ? 'Belum dibayar' : $invoice->status }}</strong></p>
        </div>
    </div>

    <div class="mb-4 grid gap-4 text-sm sm:grid-cols-2">
        <div>
            <p class="font-semibold">Dari (Katering)</p>
            <p>{{ $order->merchant->company_name }}</p>
            <p>{{ $order->merchant->address }}</p>
            <p>{{ $order->merchant->contact }}</p>
        </div>
        <div>
            <p class="font-semibold">Untuk (Kantor)</p>
            <p>{{ $order->customer->company_name }}</p>
            <p>{{ $order->customer->address }}</p>
            <p>{{ $order->customer->phone }}</p>
        </div>
    </div>

    <dl class="space-y-1 border-t border-gray-200 pt-4 text-sm">
        <div class="flex justify-between"><dt>Menu</dt><dd>{{ $order->menu->name }}</dd></div>
        <div class="flex justify-between"><dt>Harga per porsi</dt><dd>Rp {{ number_format((float) $order->total_price / $order->quantity, 0, ',', '.') }}</dd></div>
        <div class="flex justify-between"><dt>Jumlah porsi</dt><dd>{{ $order->quantity }}</dd></div>
        <div class="flex justify-between"><dt>Tanggal kirim</dt><dd>{{ $order->delivery_date->format('d-m-Y') }}</dd></div>
        <div class="flex justify-between text-base font-bold"><dt>Total</dt><dd>Rp {{ number_format((float) $invoice->total_amount, 0, ',', '.') }}</dd></div>
    </dl>

    @if ($order->notes)
    <div class="mt-4 rounded-xl bg-amber-50 p-3 text-sm">
        <p class="font-semibold">Catatan</p>
        <p class="break-words">{{ $order->notes }}</p>
    </div>
    @endif

    <button type="button" onclick="window.print()" class="btn mt-4 print:hidden">Cetak</button>
</div>
