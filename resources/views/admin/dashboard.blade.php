<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">{{ __('ui.dashboard') }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-5xl space-y-4 px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="rounded-lg bg-white p-4 shadow">
                    <p class="text-sm text-gray-500">{{ __('ui.books_count') }}</p>
                    <p class="mt-1 text-2xl font-semibold text-gray-900">{{ $bookCount }}</p>
                </div>
                <div class="rounded-lg bg-white p-4 shadow">
                    <p class="text-sm text-gray-500">{{ __('ui.active_loans') }}</p>
                    <p class="mt-1 text-2xl font-semibold text-gray-900">{{ $activeLoans }}</p>
                </div>
                <div class="rounded-lg bg-white p-4 shadow">
                    <p class="text-sm text-gray-500">{{ __('ui.overdue_loans') }}</p>
                    <p class="mt-1 text-2xl font-semibold text-red-600">{{ $overdueLoans }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.settings.fine') }}" class="space-y-4 rounded-lg bg-white p-6 shadow">
                @csrf
                @method('PUT')

                <div>
                    <x-input-label for="fine_per_day" :value="__('ui.fine_per_day')" />
                    <x-text-input id="fine_per_day" name="fine_per_day" type="number" min="0" class="mt-1 block w-full" :value="old('fine_per_day', $setting->fine_per_day)" required />
                    <p class="mt-1 text-xs text-gray-500">{{ __('ui.fine_hint') }}</p>
                    <x-input-error :messages="$errors->get('fine_per_day')" class="mt-2" />
                </div>

                <x-primary-button>{{ __('ui.save') }}</x-primary-button>
            </form>
        </div>
    </div>
</x-app-layout>
