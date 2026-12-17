<nav class="bg-white border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-3 py-3">
            <a href="{{ route('dashboard') }}" class="text-lg font-bold text-indigo-600">Perpustakaan</a>

            <div class="flex flex-wrap items-center gap-4 text-sm">
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('dashboard') }}" class="hover:text-indigo-600">{{ __('ui.dashboard') }}</a>
                    <a href="{{ route('admin.books.index') }}" class="hover:text-indigo-600">{{ __('ui.nav_books') }}</a>
                    <a href="{{ route('admin.categories.index') }}" class="hover:text-indigo-600">{{ __('ui.nav_categories') }}</a>
                    <a href="{{ route('admin.publishers.index') }}" class="hover:text-indigo-600">{{ __('ui.nav_publishers') }}</a>
                    <a href="{{ route('admin.members.index') }}" class="hover:text-indigo-600">{{ __('ui.nav_members') }}</a>
                    <a href="{{ route('admin.loans.index') }}" class="hover:text-indigo-600">{{ __('ui.nav_loans') }}</a>
                @else
                    <a href="{{ route('catalog.index') }}" class="hover:text-indigo-600">{{ __('ui.nav_catalog') }}</a>
                    <a href="{{ route('loans.mine') }}" class="hover:text-indigo-600">{{ __('ui.nav_my_loans') }}</a>
                @endif
            </div>

            <div class="flex items-center gap-3 text-sm">
                <a href="{{ route('lang.switch', 'id') }}" class="{{ app()->getLocale() === 'id' ? 'font-bold text-indigo-600' : 'text-gray-500' }}">ID</a>
                <span class="text-gray-300">|</span>
                <a href="{{ route('lang.switch', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'font-bold text-indigo-600' : 'text-gray-500' }}">EN</a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-red-600 hover:underline">{{ __('ui.nav_logout') }}</button>
                </form>
            </div>
        </div>
    </div>
</nav>
