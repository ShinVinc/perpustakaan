<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-4 rounded-lg bg-white p-6 shadow">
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

    <div>
        <x-input-label for="price" :value="__('ui.price')" />
        <x-text-input id="price" name="price" type="number" min="0" class="mt-1 block w-full" :value="old('price', $book?->price ?? 0)" required />
        <p class="mt-1 text-xs text-gray-500">{{ __('ui.price_hint') }}</p>
        <x-input-error :messages="$errors->get('price')" class="mt-2" />
    </div>

    @php
        $coverPreview = old('cover_url', $book?->cover_url);
        $coverPreview = is_string($coverPreview) && filter_var($coverPreview, FILTER_VALIDATE_URL) ? $coverPreview : null;
    @endphp

    <div>
        <x-input-label for="cover_url" :value="__('ui.cover_url')" />
        <x-text-input id="cover_url" name="cover_url" type="url" class="mt-1 block w-full" :value="old('cover_url', $book?->cover_url)" placeholder="https://" />
        <x-input-error :messages="$errors->get('cover_url')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="cover" :value="__('ui.cover_file')" />
        <input id="cover" name="cover" type="file" accept="image/jpeg,image/png,image/gif,image/webp,image/avif,image/svg+xml,.jpg,.jpeg,.png,.gif,.webp,.avif,.svg" class="mt-1 block w-full text-sm text-gray-700 file:mr-4 file:rounded-md file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-indigo-700" />
        <p class="mt-1 text-xs text-gray-500">{{ __('ui.cover_hint') }}</p>
        <x-input-error :messages="$errors->get('cover')" class="mt-2" />
        <img id="cover-preview" @if ($coverPreview) src="{{ $coverPreview }}" @endif alt="{{ $book?->title }}" class="mt-3 rounded object-cover" style="width: 7rem; height: 10rem;{{ $coverPreview ? '' : ' display: none;' }}">
    </div>

    <div class="flex items-center gap-3">
        <x-primary-button>{{ __('ui.save') }}</x-primary-button>
        <a href="{{ route('admin.books.index') }}" class="text-sm text-gray-600">{{ __('ui.cancel') }}</a>
    </div>
</form>

<script>
    document.getElementById('cover')?.addEventListener('change', (event) => {
        const file = event.target.files?.[0];
        const preview = document.getElementById('cover-preview');
        if (!file || !preview) {
            return;
        }
        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';
    });
</script>
