<x-layouts.app title="Daily Collection">
    <div class="flex flex-col gap-5">
        <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Daily Collection</h1>

        <form method="GET" action="{{ route('collections.index') }}" class="flex items-center gap-2">
            <input type="hidden" name="sort" value="{{ $direction }}">
            <input type="date" name="date" value="{{ $date }}"
                class="rounded-md border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-900">
            <button type="submit"
                class="rounded-md bg-teal-950 px-5 py-2 text-sm font-semibold text-white hover:bg-teal-900">
                Go
            </button>
        </form>

        <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-300">
                    <tr>
                        <th scope="col" class="px-5 py-3 font-semibold">
                            <a href="{{ route('collections.index', ['date' => $date, 'sort' => $direction === 'asc' ? 'desc' : 'asc']) }}">
                                {{ $direction === 'asc' ? '↑' : '↓' }} Time
                            </a>
                        </th>
                        <th scope="col" class="px-5 py-3 font-semibold">Loan ID</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Debtor</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">Amount</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Payment Allocation</th>
                    </tr>
                </thead>
                <tbody class="divide-y border-stone-200 dark:divide-stone-800">
                    @forelse ($payments as $payment)
                        @php $loan = $payment->paidPaymentSchedules->first()?->paymentSchedule?->loan; @endphp
                        <tr class="align-top hover:bg-stone-50 dark:hover:bg-stone-800/50">
                            <td class="px-5 py-4">{{ $payment->paid_at->format('H:i:s') }}</td>
                            <td class="px-5 py-4">{{ $loan?->id }}</td>
                            <td class="px-5 py-4">{{ $loan?->debtor->fname }} {{ $loan?->debtor->lname }}</td>
                            <td class="px-5 py-4 text-right tabular-nums">₱{{ number_format($payment->amount, 2) }}</td>
                            <td class="px-5 py-4">
                                @foreach ($payment->paidPaymentSchedules as $paid)
                                    <div>
                                        #{{ $paid->payment_schedule_id }}
                                        {{ \Carbon\Carbon::parse($paid->paymentSchedule->date)->format('F j, Y') }}
                                        ₱{{ number_format($paid->amount, 2) }}
                                        balance ₱{{ number_format($paid->paymentSchedule->balance, 2) }}
                                    </div>
                                @endforeach
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-stone-600 dark:text-stone-400">
                                No collections for this date.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>
