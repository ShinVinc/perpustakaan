<form method="POST" action="{{ $action }}" class="space-y-4 rounded-lg bg-white p-6 shadow">
    @csrf
    @method($method)

    <div>
        <x-input-label for="isbn" :value="__('ui.isbn')" />
        <x-text-input id="isbn" name="isbn" type="text" class="mt-1 block w-full" :value="old('isbn', $book?->isbn)" required />
        <x-input-error :messages="$errors->get('isbn')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="title" :value="__('ui.title')" />
        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $book?->title)" required />
        <x-input-error :messages="$errors->get('title')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="author" :value="__('ui.author')" />
        <x-text-input id="author" name="author" type="text" class="mt-1 block w-full" :value="old('author', $book?->author)" required />
        <x-input-error :messages="$errors->get('author')" class="mt-2" />
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <x-input-label for="category_id" :value="__('ui.category')" />
            <select id="category_id" name="category_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                <option value="">{{ __('ui.select') }}</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $book?->category_id) == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="publisher_id" :value="__('ui.publisher')" />
            <select id="publisher_id" name="publisher_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                <option value="">{{ __('ui.select') }}</option>
                @foreach ($publishers as $publisher)
                    <option value="{{ $publisher->id }}" @selected(old('publisher_id', $book?->publisher_id) == $publisher->id)>{{ $publisher->name }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('publisher_id')" class="mt-2" />
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <x-input-label for="year" :value="__('ui.year')" />
            <x-text-input id="year" name="year" type="number" class="mt-1 block w-full" :value="old('year', $book?->year)" required />
            <x-input-error :messages="$errors->get('year')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="stock" :value="__('ui.stock')" />
            <x-text-input id="stock" name="stock" type="number" min="0" class="mt-1 block w-full" :value="old('stock', $book?->stock ?? 1)" required />
            <x-input-error :messages="$errors->get('stock')" class="mt-2" />
        </div>
    </div>

    <div class="flex items-center gap-3">
        <x-primary-button>{{ __('ui.save') }}</x-primary-button>
        <a href="{{ route('admin.books.index') }}" class="text-sm text-gray-600">{{ __('ui.cancel') }}</a>
    </div>
</form>
