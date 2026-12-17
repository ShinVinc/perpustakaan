<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-xl font-semibold text-gray-800">{{ __('ui.members_title') }}</h2>
            <a href="{{ route('admin.members.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm text-white">{{ __('ui.add') }}</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-5xl space-y-4 px-4 sm:px-6 lg:px-8">
            <form method="GET" class="grid grid-cols-1 gap-3 rounded-lg bg-white p-4 shadow sm:grid-cols-3">
                <x-text-input name="q" :value="request('q')" placeholder="{{ __('ui.search') }}" class="block w-full sm:col-span-2" />
                <x-primary-button>{{ __('ui.search') }}</x-primary-button>
            </form>

            <div class="overflow-x-auto rounded-lg bg-white shadow">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left">
                        <tr>
                            <th class="px-4 py-3">{{ __('ui.name') }}</th>
                            <th class="px-4 py-3">{{ __('ui.email') }}</th>
                            <th class="px-4 py-3">{{ __('ui.phone') }}</th>
                            <th class="px-4 py-3">{{ __('ui.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($members as $member)
                            <tr>
                                <td class="px-4 py-3">
                                    <a href="{{ route('admin.members.show', $member) }}" class="font-medium text-indigo-600">{{ $member->name }}</a>
                                </td>
                                <td class="px-4 py-3">{{ $member->email }}</td>
                                <td class="px-4 py-3">{{ $member->phone ?? '-' }}</td>
                                <td class="whitespace-nowrap px-4 py-3">
                                    <a href="{{ route('admin.members.edit', $member) }}" class="text-indigo-600">{{ __('ui.edit') }}</a>
                                    <form method="POST" action="{{ route('admin.members.destroy', $member) }}" class="inline"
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

            {{ $members->links() }}
        </div>
    </div>
</x-app-layout>
