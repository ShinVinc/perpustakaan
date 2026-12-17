<form method="POST" action="{{ $action }}" class="space-y-4 rounded-lg bg-white p-6 shadow">
    @csrf
    @method($method)

    <div>
        <x-input-label for="name" :value="__('ui.name')" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $category?->name)" required />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div class="flex items-center gap-3">
        <x-primary-button>{{ __('ui.save') }}</x-primary-button>
        <a href="{{ route('admin.categories.index') }}" class="text-sm text-gray-600">{{ __('ui.cancel') }}</a>
    </div>
</form>
