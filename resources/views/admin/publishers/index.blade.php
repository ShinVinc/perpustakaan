<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-xl font-semibold text-gray-800">{{ __('ui.publishers_title') }}</h2>
            <a href="{{ route('admin.publishers.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm text-white">{{ __('ui.add') }}</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-5xl space-y-4 px-4 sm:px-6 lg:px-8">
            <div class="overflow-x-auto rounded-lg bg-white shadow">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left">
                        <tr>
                            <th class="px-4 py-3">{{ __('ui.name') }}</th>
                            <th class="px-4 py-3">{{ __('ui.address') }}</th>
                            <th class="px-4 py-3">{{ __('ui.books_count') }}</th>
                            <th class="px-4 py-3">{{ __('ui.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($publishers as $publisher)
                            <tr>
                                <td class="px-4 py-3">
                                    <a href="{{ route('admin.publishers.show', $publisher) }}" class="font-medium text-indigo-600">{{ $publisher->name }}</a>
                                </td>
                                <td class="px-4 py-3">{{ $publisher->address ?? '-' }}</td>
                                <td class="px-4 py-3">{{ $publisher->books_count }}</td>
                                <td class="whitespace-nowrap px-4 py-3">
                                    <a href="{{ route('admin.publishers.edit', $publisher) }}" class="text-indigo-600">{{ __('ui.edit') }}</a>
                                    <form method="POST" action="{{ route('admin.publishers.destroy', $publisher) }}" class="inline"
                                          onsubmit="return confirm('{{ __('ui.confirm_delete') }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ml-3 text-red-600">{{ __('ui.delete') }}</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-gray-500">{{ __('ui.no_data') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $publishers->links() }}
        </div>
    </div>
</x-app-layout>
