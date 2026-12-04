<x-layouts.app title="View Debtor">

    <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Debtors Details</h1>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 mt-5">
        <div>
            <h2 class="text-xl font-semibold">Debtor Info</h2>
            <hr>
            <div class="grid-cols-1 gap-1 border-b border-gray-100 px-4 py-3 sm:grid-cols-3 sm:gap-4">
            <div class="text-sm font-medium text-gray-500"><b>Last Name:</b></div>
            <div class="text-sm font-semibold text-gray-900 sm:col-span-2">{{ $debtor->lname }}</div>
        </div>
         <div class="grid-cols-1 gap-1 border-b border-gray-100 px-4 py-3 sm:grid-cols-3 sm:gap-4">
            <div class="text-sm font-medium text-gray-500"><b>First Name:</b></div>
            <div class="text-sm font-semibold text-gray-900 sm:col-span-2">{{ $debtor->fname }}</div>
        </div>
         <div class="grid-cols-1 gap-1 border-b border-gray-100 px-4 py-3 sm:grid-cols-3 sm:gap-4">
            <div class="text-sm font-medium text-gray-500"><b>Address:</b></div>
            <div class="text-sm font-semibold text-gray-900 sm:col-span-2">{{ $debtor->barangay }}, {{ $debtor->town }}, {{ $debtor->province }}</div>
        </div>
         <div class="grid-cols-1 gap-1 border-b border-gray-100 px-4 py-3 sm:grid-cols-3 sm:gap-4">
            <div class="text-sm font-medium text-gray-500"><b>Phone Number:</b></div>
            <div class="text-sm font-semibold text-gray-900 sm:col-span-2">{{ $debtor->cell_no }}</div>
        </div>

        </div>
        <div>
            <h2 class="text-xl font-semibold">Loans</h2>
            <hr>

            <table class="w-full whitespace-nowrap text-left text-sm">
                <thead>
                    <tr>
                        <th>Loan ID</th>
                        <th>Principal</th>
                        <th>Type</th>
                        <th>Terms</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($debtor->loans as $loan)
                        <tr>
                            <td>{{ $loan->id }}</td>
                            <td>{{ $loan->principal }}</td>
                            <td>{{ $loan->type }}</td>
                            <td>{{ $loan->terms }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">No loans to display.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

</x-layouts.app>
