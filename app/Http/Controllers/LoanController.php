<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function index(Request $request): View
    {
        $loans = Loan::query()
            ->with(['debtor', 'paymentSchedules'])
            ->when($request->query('type'), function ($query, string $type) {
                $query->where('type', $type);
            })
            ->orderBy('id')
            ->paginate(25)
            ->withQueryString();

        return view('loans.index', ['loans' => $loans]);
    }

    public function show(Loan $loan): View
    {
        $loan->load('debtor');

        $payments = Payment::query()
            ->whereHas('paidPaymentSchedules.paymentSchedule', function ($query) use ($loan) {
                $query->where('loan_id', $loan->id);
            })
            ->orderBy('paid_at')
            ->get();

        return view('loans.show', [
            'loan' => $loan,
            'payments' => $payments,
        ]);
    }
}
