<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class OrderController extends Controller
{
    public function __construct(private readonly OrderService $orders) {}

    public function store(StoreOrderRequest $request): RedirectResponse
    {
        $this->orders->checkout($request->user(), $request->integer('item_id'));

        return redirect()->route('dashboard.buyer')
            ->with('success', 'Barang berhasil dipesan. Selesaikan pembayaran dalam '.config('gacha.pending_order_hours').' jam.');
    }

    public function pay(Order $order): RedirectResponse
    {
        Gate::authorize('pay', $order);
        $this->orders->pay($order);

        return back()->with('success', 'Pembayaran diterima. Penjual akan segera mengirim barangmu.');
    }

    public function ship(Order $order): RedirectResponse
    {
        Gate::authorize('ship', $order);
        $this->orders->ship($order);

        return back()->with('success', 'Pesanan ditandai sedang dikirim.');
    }

    public function complete(Order $order): RedirectResponse
    {
        Gate::authorize('complete', $order);
        $this->orders->complete($order);

        return back()->with('success', 'Transaksi selesai. Terima kasih sudah berbelanja, poin gacha dikirim bila memenuhi syarat.');
    }

    public function cancel(Request $request, Order $order): RedirectResponse
    {
        Gate::authorize('cancel', $order);
        $this->orders->cancel($order, $request->user());

        return back()->with('success', 'Pesanan dibatalkan dan barang kembali tersedia.');
    }
}
