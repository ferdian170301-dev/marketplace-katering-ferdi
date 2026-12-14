<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Merchant;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $customer = $request->user()->customer()->firstOrFail();

        $activeOrdersCount = $customer->orders()
            ->whereIn('status', ['pending', 'confirmed', 'preparing', 'delivered'])
            ->count();

        $completedOrdersCount = $customer->orders()
            ->where('status', 'completed')
            ->count();

        $totalSpent = $customer->orders()
            ->where('status', '!=', 'cancelled')
            ->sum('total_amount');

        $recentOrders = $customer->orders()
            ->with(['merchant', 'invoice', 'items'])
            ->latest()
            ->take(5)
            ->get();

        $cities = Merchant::query()
            ->where('is_active', true)
            ->distinct()
            ->orderBy('city')
            ->pluck('city');

        $recommendedMenus = Menu::query()
            ->where('is_available', true)
            ->whereHas('merchant', fn ($q) => $q->where('is_active', true))
            ->with('merchant')
            ->latest()
            ->take(3)
            ->get();

        return view('customer.dashboard', [
            'customer' => $customer,
            'stats' => [
                'active_orders' => $activeOrdersCount,
                'completed_orders' => $completedOrdersCount,
                'total_spent' => $totalSpent,
            ],
            'recentOrders' => $recentOrders,
            'cities' => $cities,
            'foodTypes' => Menu::FOOD_TYPES,
            'recommendedMenus' => $recommendedMenus,
        ]);
    }
}
