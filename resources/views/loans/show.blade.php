<x-layouts.app title="View Loan">
    <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Loan Details</h1>

    <div class="mt-5 grid grid-cols-1 gap-6 md:grid-cols-2">
        <div>
            <h2 class="text-xl font-semibold">Loan Information</h2>
            <hr>
            <p><b>Loan ID:</b> {{ $loan->id }}</p>
            <p><b>Debtor:</b> {{ $loan->debtor->lname }}, {{ $loan->debtor->fname }}</p>
            <p><b>Type:</b> {{ $loan->type }}</p>
            <p><b>Terms:</b> {{ $loan->terms }}</p>
            <p><b>Principal:</b> ₱{{ number_format($loan->principal, 2) }}</p>
            <p><b>Interest Rate:</b> {{ $loan->interest_rate }}%</p>
            <p><b>Status:</b> {{ $loan->status }}</p>
        </div>

        <div>
            <h2 class="text-xl font-semibold">Payments</h2>
            <hr>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>OR No</th>
                            <th>Payee</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($payments as $payment)
                            <tr>
                                <td>{{ $payment->paid_at->format('Y-m-d') }}</td>
                                <td>{{ $payment->receipt_no }}</td>
                                <td>{{ $payment->payor }}</td>
                                <td>₱{{ number_format($payment->amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">No payments to display.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.app>
