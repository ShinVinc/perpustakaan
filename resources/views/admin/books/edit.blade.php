<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">{{ __('ui.edit') }} {{ __('ui.nav_books') }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            @include('admin.books._form', [
                'book' => $book,
                'action' => route('admin.books.update', $book),
                'method' => 'PUT',
            ])
        </div>
    </div>
</x-app-layout>
