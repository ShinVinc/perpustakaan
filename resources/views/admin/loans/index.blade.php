<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">{{ __('ui.loans_title') }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-6xl space-y-4 px-4 sm:px-6 lg:px-8">
            <p class="text-sm text-gray-600">{{ __('ui.fine_rate_note', ['amount' => \App\Support\Rupiah::format($finePerDay)]) }}</p>

            <div class="flex flex-wrap gap-2 text-sm">
                @foreach (['all', 'active', 'overdue', 'returned'] as $filter)
                    <a href="{{ route('admin.loans.index', ['status' => $filter]) }}"
                       class="rounded-full px-3 py-1 {{ $status === $filter ? 'bg-indigo-600 text-white' : 'bg-white text-gray-700 shadow' }}">
                        {{ $filter === 'all' ? __('ui.all') : __('ui.status_' . $filter) }}
                    </a>
                @endforeach
            </div>

            <div class="overflow-x-auto rounded-lg bg-white shadow">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left">
                        <tr>
                            <th class="px-4 py-3">{{ __('ui.name') }}</th>
                            <th class="px-4 py-3">{{ __('ui.title') }}</th>
                            <th class="px-4 py-3">{{ __('ui.borrowed_at') }}</th>
                            <th class="px-4 py-3">{{ __('ui.due_at') }}</th>
                            <th class="px-4 py-3">{{ __('ui.status') }}</th>
                            <th class="px-4 py-3">{{ __('ui.fine') }}</th>
                            <th class="px-4 py-3">{{ __('ui.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($loans as $loan)
                            <tr>
                                <td class="px-4 py-3">{{ $loan->user->name }}</td>
                                <td class="px-4 py-3">{{ $loan->book->title }}</td>
                                <td class="px-4 py-3">{{ $loan->borrowed_at->translatedFormat('d M Y') }}</td>
                                <td class="px-4 py-3">{{ $loan->due_at->translatedFormat('d M Y') }}</td>
                                <td class="px-4 py-3">
                                    @if ($loan->isReturned())
                                        <span class="rounded bg-green-100 px-2 py-1 text-xs text-green-800">{{ __('ui.status_returned') }}</span>
                                    @elseif ($loan->isOverdue())
                                        <span class="rounded bg-red-100 px-2 py-1 text-xs text-red-800">{{ __('ui.status_overdue') }}</span>
                                    @else
                                        <span class="rounded bg-yellow-100 px-2 py-1 text-xs text-yellow-800">{{ __('ui.status_active') }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    {{ \App\Support\Rupiah::format($loan->fineAmount()) }}
                                    @if ($loan->lateDays() > 0)
                                        <div class="text-xs text-red-600">{{ __('ui.late_days', ['count' => $loan->lateDays()]) }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @unless ($loan->isReturned())
                                        <form method="POST" action="{{ route('admin.loans.return', $loan) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-indigo-600">{{ __('ui.return') }}</button>
                                        </form>
                                    @endunless
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center text-gray-500">{{ __('ui.no_data') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $loans->links() }}
        </div>
    </div>
</x-app-layout>
