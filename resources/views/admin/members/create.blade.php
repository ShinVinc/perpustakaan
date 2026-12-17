<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">{{ __('ui.add') }} {{ __('ui.nav_members') }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-xl px-4 sm:px-6 lg:px-8">
            @include('admin.members._form', [
                'member' => null,
                'action' => route('admin.members.store'),
                'method' => 'POST',
            ])
        </div>
    </div>
</x-app-layout>
