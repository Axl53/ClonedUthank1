<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DailyCollectionReportController extends Controller
{
    public function __invoke(Request $request): View
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);
        $date = $validated['date'] ?? null;

        $payments = $date === null
            ? collect()
            : Payment::query()
                ->with([
                    'paidPaymentSchedules.paymentSchedule.loan.debtor',
                ])
                ->whereDate('paid_at', $date)
                ->orderBy('paid_at')
                ->get();

        return view('reports.daily-collection', [
            'date' => $date,
            'payments' => $payments,
        ]);
    }
}
