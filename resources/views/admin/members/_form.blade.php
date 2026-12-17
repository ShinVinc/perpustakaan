<form method="POST" action="{{ $action }}" class="space-y-4 rounded-lg bg-white p-6 shadow">
    @csrf
    @method($method)

    <div>
        <x-input-label for="name" :value="__('ui.name')" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $member?->name)" required />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="email" :value="__('ui.email')" />
        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $member?->email)" required />
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="phone" :value="__('ui.phone')" />
        <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $member?->phone)" />
        <x-input-error :messages="$errors->get('phone')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="password" :value="__('ui.password')" />
        <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" :required="! $member" />
        @if ($member)
            <p class="mt-1 text-xs text-gray-500">{{ __('ui.password_hint') }}</p>
        @endif
        <x-input-error :messages="$errors->get('password')" class="mt-2" />
    </div>

    <div class="flex items-center gap-3">
        <x-primary-button>{{ __('ui.save') }}</x-primary-button>
        <a href="{{ route('admin.members.index') }}" class="text-sm text-gray-600">{{ __('ui.cancel') }}</a>
    </div>
</form>
