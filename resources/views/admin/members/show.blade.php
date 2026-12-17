<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">{{ $member->name }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-2 rounded-lg bg-white p-6 text-sm shadow sm:grid-cols-2">
                <p><span class="font-medium">{{ __('ui.email') }}:</span> {{ $member->email }}</p>
                <p><span class="font-medium">{{ __('ui.phone') }}:</span> {{ $member->phone ?? '-' }}</p>
            </div>

            <div class="overflow-x-auto rounded-lg bg-white shadow">
                <h3 class="px-4 py-3 font-semibold">{{ __('ui.loan_history') }}</h3>
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left">
                        <tr>
                            <th class="px-4 py-3">{{ __('ui.title') }}</th>
                            <th class="px-4 py-3">{{ __('ui.borrowed_at') }}</th>
                            <th class="px-4 py-3">{{ __('ui.due_at') }}</th>
                            <th class="px-4 py-3">{{ __('ui.returned_at') }}</th>
                            <th class="px-4 py-3">{{ __('ui.fine') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($member->loans as $loan)
                            <tr>
                                <td class="px-4 py-3">{{ $loan->book->title }}</td>
                                <td class="px-4 py-3">{{ $loan->borrowed_at->translatedFormat('d M Y') }}</td>
                                <td class="px-4 py-3">{{ $loan->due_at->translatedFormat('d M Y') }}</td>
                                <td class="px-4 py-3">{{ $loan->returned_at?->translatedFormat('d M Y') ?? '-' }}</td>
                                <td class="px-4 py-3">{{ \App\Support\Rupiah::format($loan->fineAmount()) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-gray-500">{{ __('ui.no_data') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <a href="{{ route('admin.members.index') }}" class="text-sm text-gray-600">{{ __('ui.back') }}</a>
        </div>
    </div>
</x-app-layout>
