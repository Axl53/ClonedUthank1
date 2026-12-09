<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CollectionController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate(['date' => ['nullable', 'date']]);

        $date = $request->query('date', now()->toDateString());
        $direction = $request->query('sort') === 'desc' ? 'desc' : 'asc';

        $payments = Payment::query()
            ->with('paidPaymentSchedules.paymentSchedule.loan.debtor')
            ->whereDate('paid_at', $date)
            ->orderBy('paid_at', $direction)
            ->get();

        return view('collections.index', [
            'payments' => $payments,
            'date' => $date,
            'direction' => $direction,
        ]);
    }
}
