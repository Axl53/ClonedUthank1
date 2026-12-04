<x-layouts.app title="Loans">
    <div class="flex flex-col gap-5">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Loans</h1>
                <p class="mt-2 text-sm text-stone-600 dark:text-stone-400">
                    {{ number_format($loans->total()) }} {{ Str::plural('loan', $loans->total()) }}
                </p>
            </div>

            <form method="GET" action="{{ route('loans.index') }}" class="flex items-center gap-2">
                <label for="type" class="font-semibold text-stone-700 dark:text-stone-300">Filter Type:</label>
                <select id="type" name="type" onchange="this.form.submit()"
                    class="rounded-md border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-900">
                    <option value="">All</option>
                    <option value="daily" @selected(request('type') === 'daily')>Daily</option>
                    <option value="weekly" @selected(request('type') === 'weekly')>Weekly</option>
                    <option value="monthly" @selected(request('type') === 'monthly')>Monthly</option>
                </select>
            </form>
        </div>

        <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
            <table class="w-full whitespace-nowrap text-left text-sm">
                <caption class="sr-only">Loan directory</caption>
                <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-300">
                    <tr>
                        <th scope="col" class="px-5 py-3 font-semibold">ID</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Debtor Name</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Type</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Terms</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">Principal</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">Balance</th>
                        <th scope="col" class="px-5 py-3 text-center font-semibold">#</th>
                    </tr>
                </thead>
                <tbody class="divide-y border-stone-200 dark:divide-stone-800">
                    @forelse ($loans as $loan)
                        <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/50">
                            <th scope="row" class="px-5 py-4 font-semibold">{{ $loan->id }}</th>
                            <td class="px-5 py-4">{{ $loan->debtor->lname }}, {{ $loan->debtor->fname }}</td>
                            <td class="px-5 py-4">{{ $loan->type }}</td>
                            <td class="px-5 py-4">{{ $loan->terms }}</td>
                            <td class="px-5 py-4 text-right tabular-nums">₱{{ number_format($loan->principal, 2) }}</td>
                            <td class="px-5 py-4 text-right tabular-nums">₱{{ number_format($loan->balance, 2) }}</td>
                            <td class="px-5 py-4 text-center">
                                <a href="{{ route('loans.show', $loan) }}"
                                    aria-label="View loan {{ $loan->id }}"
                                    class="inline-flex h-8 w-8 items-center justify-center rounded-md bg-teal-50 font-semibold text-teal-800 hover:bg-teal-100 dark:bg-teal-950 dark:text-teal-200 dark:hover:bg-teal-900">
                                    #
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-stone-600 dark:text-stone-400">No loans to display.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $loans->links() }}
    </div>
</x-layouts.app>
