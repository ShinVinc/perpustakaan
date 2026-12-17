<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">{{ __('ui.catalog_title') }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-6xl space-y-4 px-4 sm:px-6 lg:px-8">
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

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($books as $book)
                    <div class="flex flex-col justify-between overflow-hidden rounded-lg bg-white shadow">
                        <img src="{{ $book->cover_display_url }}" alt="{{ $book->title }}" class="h-56 w-full bg-gray-100 object-cover">
                        <div class="flex flex-1 flex-col justify-between p-4">
                            <div>
                                <h3 class="font-semibold text-gray-900">{{ $book->title }}</h3>
                                <p class="text-sm text-gray-600">{{ $book->author }}</p>
                                <p class="mt-2 text-xs text-gray-500">
                                    {{ $book->category->name }} · {{ $book->publisher->name }} · {{ $book->year }}
                                </p>
                                <p class="mt-2 text-sm">{{ __('ui.price') }}: {{ \App\Support\Rupiah::format($book->price) }}</p>
                                <p class="mt-1 text-sm">{{ __('ui.stock') }}: {{ $book->stock }}</p>
                            </div>

                            <div class="mt-4">
                                @if (in_array($book->id, $borrowedBookIds))
                                    <span class="text-sm text-gray-500">{{ __('ui.already_borrowed_label') }}</span>
                                @elseif ($book->stock < 1)
                                    <span class="text-sm text-red-600">{{ __('ui.out_of_stock_label') }}</span>
                                @else
                                    <form method="POST" action="{{ route('loans.store', $book) }}">
                                        @csrf
                                        <x-primary-button>{{ __('ui.borrow') }}</x-primary-button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="col-span-full text-center text-gray-500">{{ __('ui.no_data') }}</p>
                @endforelse
            </div>

            {{ $books->links() }}
        </div>
    </div>
</x-app-layout>
