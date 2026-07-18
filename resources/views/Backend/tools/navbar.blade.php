<aside id="mainSidebar"
    class="fixed lg:static inset-y-0 right-0 w-72 lg:w-64 glass m-0 lg:m-4 rounded-none lg:rounded-[2.5rem] flex flex-col p-6 transition-all duration-300 z-50 sidebar-closed lg:transform-none">

    <!-- Header (ثابت) -->
    <div class="flex items-center justify-between mb-12 lg:px-2">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl gold-gradient flex items-center justify-center font-bold shadow-lg"
                style="color: var(--bg-dark)">
                <img src="{{ asset('assets/images/nour.png') }}" alt=""
                    style="width:100%;height:100%;border-radius:20%;">
            </div>
            <h1 class="text-xl font-bold tracking-tighter t-heading">
                <span style="color: var(--accent)">ياقوت</span>
            </h1>
        </div>
        <button onclick="toggleSidebar()" class="lg:hidden t-muted">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    </div>

    <!-- Nav Links (تعديل هنا: إضافة overflow-y-auto) -->
    <nav class="flex-1 w-full space-y-2 overflow-y-auto pr-1">
        <!-- Active Link -->
        <a href="{{ route('admin.dashboard') }}"
            class="nav-link {{ request()->routeIs('admin.dashboard') ? 'nav-link-active' : '' }}">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-width="2"
                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                </path>
            </svg>
            <span class="font-medium text-sm">{{ __('Home') }}</span>
        </a>

        <a href="{{ route('admin.bursa.price') }}"
            class="nav-link {{ request()->routeIs('admin.bursa.price') ? 'nav-link-active' : '' }}">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-width="2"
                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                </path>
            </svg>
            <span class="font-medium text-sm">{{ __('Bursa prices') }}</span>
        </a>

        <!-- Normal Links -->
        <a href="#" class="nav-link">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
            </svg>
            <span class="text-sm">{{ __('Sales') }}</span>
        </a>

        <hr class="t-muted my-4" />

        <a href="{{ route('admin.settings') }}"
            class="nav-link {{ request()->routeIs('admin.settings') ? 'nav-link-active' : '' }}">
            <svg viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M4.5 12a7.5 7.5 0 0 0 15 0m-15 0a7.5 7.5 0 1 1 15 0m-15 0H3m16.5 0H21m-1.5 0H12m-8.457 3.077 1.41-.513m14.095-5.13 1.41-.513M5.106 17.785l1.15-.964m11.49-9.642 1.149-.964M7.501 19.795l.75-1.3m7.5-12.99.75-1.3m-6.063 16.658.26-1.477m2.605-14.772.26-1.477m0 17.726-.26-1.477M10.698 4.614l-.26-1.477M16.5 19.794l-.75-1.299M7.5 4.205 12 12m6.894 5.785-1.149-.964M6.256 7.178l-1.15-.964m15.352 8.864-1.41-.513M4.954 9.435l-1.41-.514M12.002 12l-3.75 6.495" />
            </svg>
            <span class="text-sm">{{ __('Settings') }}</span>
        </a>

        <a href="{{ route('admin.categories') }}"
            class="nav-link {{ request()->routeIs('admin.categories') ? 'nav-link-active' : '' }}">
            <svg viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M13.5 16.875h3.375m0 0h3.375m-3.375 0V13.5m0 3.375v3.375M6 10.5h2.25a2.25 2.25 0 0 0 2.25-2.25V6a2.25 2.25 0 0 0-2.25-2.25H6A2.25 2.25 0 0 0 3.75 6v2.25A2.25 2.25 0 0 0 6 10.5Zm0 9.75h2.25A2.25 2.25 0 0 0 10.5 18v-2.25a2.25 2.25 0 0 0-2.25-2.25H6a2.25 2.25 0 0 0-2.25 2.25V18A2.25 2.25 0 0 0 6 20.25Zm9.75-9.75H18a2.25 2.25 0 0 0 2.25-2.25V6A2.25 2.25 0 0 0 18 3.75h-2.25A2.25 2.25 0 0 0 13.5 6v2.25a2.25 2.25 0 0 0 2.25 2.25Z" />
            </svg>
            <span class="text-sm">{{ __('Categories management') }}</span>
        </a>

        <a href="{{ route('admin.items') }}"
            class="nav-link {{ request()->routeIs('admin.items') ? 'nav-link-active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M6.429 9.75 2.25 12l4.179 2.25m0-4.5 5.571 3 5.571-3m-11.142 0L2.25 7.5 12 2.25l9.75 5.25-4.179 2.25m0 0L21.75 12l-4.179 2.25m0 0 4.179 2.25L12 21.75 2.25 16.5l4.179-2.25m11.142 0-5.571 3-5.571-3" />
            </svg>

            <span class="text-sm">{{ __('Items management') }}</span>
        </a>

        <a href="{{ route('admin.store') }}"
            class="nav-link {{ request()->routeIs('admin.store') ? 'nav-link-active' : '' }}">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
            </svg>
            <span class="text-sm">{{ __('Storage') }}</span>
        </a>

        <a href="{{ route('admin.accounts') }}"
            class="nav-link {{ request()->routeIs('admin.accounts') || request()->routeIs('admin.account.*') ? 'nav-link-active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
            </svg>
            <span class="text-sm">{{ __('Merchant accounts') }}</span>
        </a>
    </nav>

    <!-- Logout (ثابت) -->
    <div class="pt-6" style="border-top: 1px solid var(--border-color)">
        @livewire('backend.auth.logout')
    </div>
</aside>
