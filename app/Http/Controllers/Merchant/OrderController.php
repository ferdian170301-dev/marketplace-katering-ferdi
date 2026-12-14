<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $merchant = $request->user()->merchant()->firstOrFail();
        $status = trim((string) $request->query('status', ''));

        $orders = $merchant->orders()
            ->with(['customer', 'invoice', 'items'])
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('merchant.orders.index', [
            'merchant' => $merchant,
            'orders' => $orders,
            'selectedStatus' => $status,
            'statuses' => Order::STATUS_META,
        ]);
    }

    public function show(Request $request, Order $order): View
    {
        $merchant = $request->user()->merchant()->firstOrFail();
        abort_unless($order->merchant_id === $merchant->id, 403, 'Anda tidak berhak melihat pesanan ini.');

        $order->load(['customer', 'items', 'invoice']);

        return view('merchant.orders.show', [
            'merchant' => $merchant,
            'order' => $order,
            'statuses' => Order::STATUS_META,
        ]);
    }

    public function updateStatus(Request $request, Order $order): JsonResponse|RedirectResponse
    {
        $merchant = $request->user()->merchant()->firstOrFail();
        abort_unless($order->merchant_id === $merchant->id, 403, 'Anda tidak berhak memperbarui pesanan ini.');

        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Order::STATUS_META))],
            'payment_status' => ['nullable', Rule::in(['unpaid', 'paid', 'cancelled'])],
        ]);

        try {
            DB::transaction(function () use ($order, $validated) {
                $order->update(['status' => $validated['status']]);

                if ($order->invoice) {
                    $paymentStatus = $validated['payment_status'] ?? $order->invoice->payment_status;

                    if ($validated['status'] === 'cancelled') {
                        $paymentStatus = 'cancelled';
                    }

                    $order->invoice->update([
                        'payment_status' => $paymentStatus,
                        'paid_at' => $paymentStatus === 'paid' ? ($order->invoice->paid_at ?? now()) : null,
                    ]);
                }
            });

            $order->refresh()->load('invoice');

            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => true,
                    'status' => $order->status,
                    'status_label' => $order->status_label,
                    'status_tone' => $order->status_tone,
                    'payment_status' => $order->invoice?->payment_status,
                    'payment_label' => $order->invoice?->payment_label,
                    'payment_tone' => $order->invoice?->payment_tone,
                    'message' => 'Status pesanan dan invoice berhasil diperbarui.',
                ]);
            }

            return redirect()->route('merchant.orders.show', $order)
                ->with('success', 'Status pesanan dan invoice berhasil diperbarui.');
        } catch (Throwable $e) {
            report($e);

            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Gagal memperbarui status pesanan.',
                ], 500);
            }

            return back()->with('error', 'Gagal memperbarui status pesanan.');
        }
    }
}
