<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">{{ $publisher->name }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-4xl space-y-4 px-4 sm:px-6 lg:px-8">
            <p class="text-sm text-gray-600">{{ $publisher->address ?? '-' }}</p>

            <div class="overflow-x-auto rounded-lg bg-white shadow">
                <h3 class="px-4 py-3 font-semibold">{{ __('ui.books_from_publisher') }}</h3>
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left">
                        <tr>
                            <th class="px-4 py-3">{{ __('ui.title') }}</th>
                            <th class="px-4 py-3">{{ __('ui.category') }}</th>
                            <th class="px-4 py-3">{{ __('ui.stock') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($publisher->books as $book)
                            <tr>
                                <td class="px-4 py-3">{{ $book->title }}</td>
                                <td class="px-4 py-3">{{ $book->category->name }}</td>
                                <td class="px-4 py-3">{{ $book->stock }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-6 text-center text-gray-500">{{ __('ui.no_data') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <a href="{{ route('admin.publishers.index') }}" class="text-sm text-gray-600">{{ __('ui.back') }}</a>
        </div>
    </div>
</x-app-layout>
