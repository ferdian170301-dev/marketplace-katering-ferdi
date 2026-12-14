<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $merchant = $request->user()->merchant()->firstOrFail();

        $totalMenus = $merchant->menus()->count();
        $availableMenus = $merchant->menus()->where('is_available', true)->count();
        $pendingOrders = $merchant->orders()->whereIn('status', ['pending', 'confirmed', 'preparing'])->count();
        $totalRevenue = $merchant->orders()->where('status', '!=', 'cancelled')->sum('total_amount');

        $recentOrders = $merchant->orders()
            ->with(['customer', 'invoice', 'items'])
            ->latest()
            ->take(5)
            ->get();

        return view('merchant.dashboard', [
            'merchant' => $merchant,
            'stats' => [
                'total_menus' => $totalMenus,
                'available_menus' => $availableMenus,
                'pending_orders' => $pendingOrders,
                'total_revenue' => $totalRevenue,
            ],
            'recentOrders' => $recentOrders,
        ]);
    }
}
