<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Merchant;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $customer = $request->user()->customer()->firstOrFail();

        $orders = $customer->orders()
            ->with(['merchant', 'invoice', 'items'])
            ->latest()
            ->paginate(10);

        return view('customer.orders.index', [
            'customer' => $customer,
            'orders' => $orders,
        ]);
    }

    public function create(Request $request, Merchant $merchant): View
    {
        abort_unless($merchant->is_active, 404);

        $customer = $request->user()->customer()->firstOrFail();
        $menus = $merchant->menus()
            ->where('is_available', true)
            ->orderBy('food_type')
            ->orderBy('name')
            ->get();

        $preselectedMenuId = $request->integer('menu_id');

        return view('customer.orders.create', [
            'customer' => $customer,
            'merchant' => $merchant,
            'menus' => $menus,
            'preselectedMenuId' => $preselectedMenuId,
        ]);
    }

    public function store(Request $request, Merchant $merchant): RedirectResponse
    {
        abort_unless($merchant->is_active, 404);

        $customer = $request->user()->customer()->firstOrFail();

        $validated = $request->validate([
            'delivery_date' => ['required', 'date', 'after_or_equal:today'],
            'delivery_time' => ['required', 'string', 'max:30'],
            'delivery_address' => ['required', 'string', 'max:500'],
            'notes' => ['nullable', 'string', 'max:800'],
            'quantities' => ['required', 'array'],
            'quantities.*' => ['nullable', 'integer', 'min:0', 'max:10000'],
        ], [
            'delivery_date.after_or_equal' => 'Tanggal pengiriman minimal hari ini atau setelahnya.',
        ]);

        $availableMenus = $merchant->menus()
            ->where('is_available', true)
            ->get()
            ->keyBy('id');

        $selectedItems = [];
        $totalPortions = 0;
        $totalAmount = 0;

        foreach ($validated['quantities'] as $menuId => $qty) {
            $quantity = (int) $qty;
            if ($quantity <= 0) {
                continue;
            }

            $menu = $availableMenus->get((int) $menuId);
            if (!$menu) {
                return back()->withInput()->with('error', 'Salah satu menu yang dipilih tidak tersedia.');
            }

            if ($quantity < $menu->min_portion) {
                return back()->withInput()->with(
                    'error',
                    "Jumlah porsi untuk \"{$menu->name}\" minimal {$menu->min_portion} porsi."
                );
            }

            $subtotal = $menu->price * $quantity;
            $selectedItems[] = [
                'menu' => $menu,
                'quantity' => $quantity,
                'subtotal' => $subtotal,
            ];
            $totalPortions += $quantity;
            $totalAmount += $subtotal;
        }

        if (empty($selectedItems)) {
            return back()->withInput()->with('error', 'Pilih minimal 1 menu dan tentukan jumlah porsinya.');
        }

        if ($totalPortions < $merchant->min_order_portions) {
            return back()->withInput()->with(
                'error',
                "Total pemesanan di {$merchant->company_name} minimal {$merchant->min_order_portions} porsi."
            );
        }

        try {
            $invoice = DB::transaction(function () use ($customer, $merchant, $validated, $selectedItems, $totalPortions, $totalAmount) {
                $dateStamp = now()->format('Ymd');
                $uniqueToken = strtoupper(Str::random(4));

                $order = Order::create([
                    'order_code' => "ORD-{$dateStamp}-{$uniqueToken}",
                    'customer_id' => $customer->id,
                    'merchant_id' => $merchant->id,
                    'delivery_date' => $validated['delivery_date'],
                    'delivery_time' => $validated['delivery_time'],
                    'delivery_address' => $validated['delivery_address'],
                    'notes' => $validated['notes'] ?? null,
                    'total_portions' => $totalPortions,
                    'total_amount' => $totalAmount,
                    'status' => 'pending',
                ]);

                foreach ($selectedItems as $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'menu_id' => $item['menu']->id,
                        'menu_name' => $item['menu']->name,
                        'unit_price' => $item['menu']->price,
                        'quantity' => $item['quantity'],
                        'subtotal' => $item['subtotal'],
                    ]);
                }

                return Invoice::create([
                    'invoice_number' => "INV-{$dateStamp}-{$uniqueToken}",
                    'order_id' => $order->id,
                    'issued_at' => now(),
                    'due_date' => $validated['delivery_date'],
                    'subtotal' => $totalAmount,
                    'service_fee' => 0,
                    'total_amount' => $totalAmount,
                    'payment_status' => 'unpaid',
                ]);
            });

            return redirect()->route('invoices.show', $invoice)
                ->with('success', 'Pesanan berhasil dibuat! Invoice resmi telah diterbitkan.');
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'Terjadi kendala saat memproses pesanan. Silakan coba lagi.');
        }
    }

    public function show(Request $request, Order $order): View
    {
        $customer = $request->user()->customer()->firstOrFail();
        abort_unless($order->customer_id === $customer->id, 403, 'Anda tidak berhak melihat pesanan ini.');

        $order->load(['merchant', 'items', 'invoice']);

        return view('customer.orders.show', [
            'customer' => $customer,
            'order' => $order,
        ]);
    }

    public function cancel(Request $request, Order $order): RedirectResponse
    {
        $customer = $request->user()->customer()->firstOrFail();
        abort_unless($order->customer_id === $customer->id, 403);

        if ($order->status !== 'pending') {
            return back()->with('error', 'Pesanan hanya dapat dibatalkan saat status masih Menunggu Konfirmasi.');
        }

        try {
            DB::transaction(function () use ($order) {
                $order->update(['status' => 'cancelled']);
                if ($order->invoice) {
                    $order->invoice->update(['payment_status' => 'cancelled']);
                }
            });

            return redirect()->route('customer.orders.show', $order)
                ->with('success', 'Pesanan berhasil dibatalkan.');
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Gagal membatalkan pesanan.');
        }
    }
}
