<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    public function show(Request $request, Invoice $invoice): View
    {
        $user = $request->user();
        $invoice->load(['order.customer', 'order.merchant', 'order.items']);

        $isOwnerMerchant = $user->isMerchant() && $invoice->order->merchant->user_id === $user->id;
        $isOwnerCustomer = $user->isCustomer() && $invoice->order->customer->user_id === $user->id;

        abort_unless($isOwnerMerchant || $isOwnerCustomer, 403, 'Anda tidak memiliki akses untuk melihat invoice ini.');

        return view('invoices.show', [
            'invoice' => $invoice,
            'order' => $invoice->order,
            'isMerchant' => $isOwnerMerchant,
        ]);
    }
}
