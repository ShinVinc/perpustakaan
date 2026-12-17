<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">{{ __('ui.edit') }} {{ __('ui.nav_categories') }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-xl px-4 sm:px-6 lg:px-8">
            @include('admin.categories._form', [
                'category' => $category,
                'action' => route('admin.categories.update', $category),
                'method' => 'PUT',
            ])
        </div>
    </div>
</x-app-layout>
