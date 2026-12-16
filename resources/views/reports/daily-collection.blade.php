<x-layouts.app title="Daily Collection Report">
    <div class="flex flex-col gap-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Daily Collection Report</h1>
                <p class="mt-2 text-sm text-stone-600 dark:text-stone-400">
                    View payments received on a selected date.
                </p>
            </div>
            <button type="button" onclick="window.history.back()"
                class="inline-flex items-center rounded-lg border border-stone-300 bg-white px-4 py-2 text-sm font-semibold text-stone-700 hover:bg-stone-50 dark:border-stone-700 dark:bg-stone-900 dark:text-stone-200 dark:hover:bg-stone-800">
                Back
            </button>
        </div>

        <form method="GET" action="{{ route('reports.daily-collection') }}"
            class="flex flex-wrap items-end gap-3">
            <div class="flex flex-col gap-2">
                <label for="date" class="text-sm font-semibold text-stone-700 dark:text-stone-300">
                    Select date
                </label>
                <input id="date" name="date" type="date" value="{{ old('date', $date) }}" required
                    class="rounded-md border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-900">
                @error('date')
                    <p class="text-sm text-red-700 dark:text-red-300">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit"
                class="rounded-lg bg-teal-800 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-700">
                Generate Report
            </button>
        </form>

        <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
            <table class="w-full text-left text-sm">
                <caption class="sr-only">Daily collection report</caption>
                <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-300">
                    <tr>
                        <th scope="col" class="px-5 py-3 font-semibold">TIME</th>
                        <th scope="col" class="px-5 py-3 font-semibold">DEBTOR NAME</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">AMOUNT</th>
                        <th scope="col" class="px-5 py-3 font-semibold">PAYMENT ALLOCATION</th>
                    </tr>
                </thead>
                <tbody class="divide-y border-stone-200 dark:divide-stone-800">
                    @forelse ($payments as $payment)
                        @php
                            $allocations = $payment->paidPaymentSchedules->sortBy(
                                fn ($allocation) => $allocation->paymentSchedule->date->format('Y-m-d'),
                            );
                            $debtor = $allocations->first()?->paymentSchedule?->loan?->debtor;
                        @endphp
                        <tr class="align-top hover:bg-stone-50 dark:hover:bg-stone-800/50">
                            <td class="whitespace-nowrap px-5 py-4">{{ $payment->paid_at->format('g:i A') }}</td>
                            <td class="whitespace-nowrap px-5 py-4">
                                {{ $debtor ? $debtor->fname.' '.$debtor->lname : 'Not linked' }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-right tabular-nums">
                                {{ number_format((float) $payment->amount, 2) }}
                            </td>
                            <td class="px-5 py-4">
                                @forelse ($allocations as $allocation)
                                    <div class="whitespace-nowrap">
                                        {{ $allocation->paymentSchedule->date->format('M Y') }}
                                        - {{ number_format((float) $allocation->amount, 2) }}
                                        - Bal:
                                        {{ $allocation->paymentSchedule->balance === null
                                            ? 'N/A'
                                            : number_format((float) $allocation->paymentSchedule->balance, 2) }}
                                    </div>
                                @empty
                                    <span class="text-stone-600 dark:text-stone-400">No allocation recorded.</span>
                                @endforelse
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-10 text-center text-stone-600 dark:text-stone-400">
                                {{ $date ? 'No payments received on this date.' : 'Select a date to generate the report.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>
