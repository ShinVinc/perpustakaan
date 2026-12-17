<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-xl font-semibold text-gray-800">{{ __('ui.books_title') }}</h2>
            <a href="{{ route('admin.books.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm text-white">{{ __('ui.add') }}</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <form method="GET" class="grid grid-cols-1 gap-3 rounded-lg bg-white p-4 shadow sm:grid-cols-3">
                <x-text-input name="q" :value="request('q')" placeholder="{{ __('ui.search') }}" class="block w-full" />
                <select name="category_id" class="rounded-md border-gray-300 shadow-sm">
                    <option value="">{{ __('ui.all') }} {{ __('ui.category') }}</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <x-primary-button>{{ __('ui.search') }}</x-primary-button>
            </form>

            <div class="overflow-x-auto rounded-lg bg-white shadow">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left">
                        <tr>
                            <th class="px-4 py-3">{{ __('ui.cover') }}</th>
                            <th class="px-4 py-3">{{ __('ui.title') }}</th>
                            <th class="px-4 py-3">{{ __('ui.author') }}</th>
                            <th class="px-4 py-3">{{ __('ui.category') }}</th>          
                            <th class="px-4 py-3">{{ __('ui.publisher') }}</th>
                            <th class="px-4 py-3">{{ __('ui.price') }}</th>
                            <th class="px-4 py-3">{{ __('ui.stock') }}</th>
                            <th class="px-4 py-3">{{ __('ui.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($books as $book)
                            <tr>
                                <td class="px-4 py-3">
                                    <img src="{{ $book->cover_display_url }}" alt="{{ $book->title }}" class="h-32 w-24 object-cover">
                                </td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('admin.books.show', $book) }}" class="font-medium text-indigo-600">{{ $book->title }}</a>
                                    <div class="text-xs text-gray-500">{{ __('ui.isbn') }}: {{ $book->isbn }}</div>
                                </td>
                                <td class="px-4 py-3">{{ $book->author }}</td>
                                <td class="px-4 py-3">{{ $book->category->name }}</td>
                                <td class="px-4 py-3">{{ $book->publisher->name }}</td>
                                <td class="px-4 py-3">{{ \App\Support\Rupiah::format($book->price) }}</td>
                                <td class="px-4 py-3">{{ $book->stock }}</td>
                                <td class="whitespace-nowrap px-4 py-3">
                                    <a href="{{ route('admin.books.edit', $book) }}" class="text-indigo-600">{{ __('ui.edit') }}</a>
                                    <form method="POST" action="{{ route('admin.books.destroy', $book) }}" class="inline"
                                          onsubmit="return confirm('{{ __('ui.confirm_delete') }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ml-3 text-red-600">{{ __('ui.delete') }}</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-6 text-center text-gray-500">{{ __('ui.no_data') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $books->links() }}
        </div>
    </div>
</x-app-layout>
