<header class="flex justify-between items-center gap-4 mb-2 h-16 w-full flex-shrink-0">
    <button onclick="toggleSidebar()" class="lg:hidden glass p-3 rounded-xl">
        <svg class="w-6 h-6" style="color: var(--accent)" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path>
        </svg>
    </button>

    <div class="relative group hidden md:block">
        {{-- <input type="text" placeholder="بحث عن قطعة، فاتورة، أو تاجر..."
            class="glass bg-black/20 w-64 lg:w-96 rounded-2xl px-12 py-3 focus:outline-none focus:border-[#d4af37]/50 transition-all">
        <svg class="w-5 h-5 absolute right-4 top-3.5 text-gray-500" fill="none" stroke="currentColor"
            viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
        </svg> --}}
    </div>

    <div class="flex items-center gap-2 flex-shrink-0">
        <div class="relative group" id="languageSwitcher">
            <button onclick="toggleLanguageDropdown(event)" class="flex items-center gap-2 px-3 py-2 rounded-xl glass border border-white/5 hover:border-white/10 transition-all duration-200 cursor-pointer group" title="{{ LaravelLocalization::getCurrentLocale() == 'ar' ? 'تغيير اللغة' : 'Change Language' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 transition-colors" style="color: var(--accent)" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.905 0-5.64-.78-8.006-2.141m15.85 0A7.5 7.5 0 0112 16.5c-2.23 0-4.227-.927-5.683-2.418m11.366 0A9.093 9.093 0 0112 15.75c-2.23 0-4.227-.927-5.683-2.418" />
                </svg>
                <span class="text-xs font-bold uppercase" style="color: var(--text-primary)">
                    {{ LaravelLocalization::getCurrentLocale() }}
                </span>
                <svg id="languageChevron" xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 transition-transform duration-200" style="color: var(--text-muted)" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                </svg>
            </button>

            <div id="languageDropdownMenu" class="invisible opacity-0 absolute top-full mt-2 end-0 w-36 rounded-2xl glass border shadow-2xl z-50 p-2 transition-all duration-200 origin-top-end scale-95" style="border-color: var(--border-color); background: var(--bg-elevated); box-shadow: 0 20px 60px rgba(0,0,0,0.3)">

                @foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                <a href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}" class="theme-option {{ LaravelLocalization::getCurrentLocale() == $localeCode ? 'active' : '' }}">
                    <span class="uppercase font-bold" style="{{ LaravelLocalization::getCurrentLocale() == $localeCode ? 'color: var(--accent)' : 'color: var(--text-primary)' }}">
                        {{ $localeCode }}
                    </span>
                    <span style="color: var(--text-muted)">- {{ $properties['native'] }}</span>
                    @if (LaravelLocalization::getCurrentLocale() == $localeCode)
                    <svg class="w-3.5 h-3.5 ms-auto" style="color: var(--accent)" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                    @endif
                </a>
                @endforeach
            </div>
        </div>

        <div class="relative">
            <button onclick="handleThemeToggle()" class="flex items-center justify-center p-2.5 rounded-xl glass border border-white/5 hover:border-white/10 transition-all duration-200 cursor-pointer" title="تبديل المظهر (فاتح / داكن)">

                <svg id="theme-icon-moon" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 transition-colors" style="color: var(--accent)" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                </svg>

                <svg id="theme-icon-sun" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 transition-colors hidden" style="color: var(--accent)" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin F="round" d="M12 3v2.25m0 13.5V21M4.22 4.22l1.58 1.58m12.42 12.42l1.58 1.58M3 12h2.25m13.5 0H21M4.22 19.78l1.58-1.58M17.62 6.38l1.58-1.58M12 7.5a4.5 4.5 0 110 9 4.5 4.5 0 010-9z" />
                </svg>
            </button>
        </div>

        <div class="relative group" id="userDropdown">
            <button onclick="toggleDropdown(event)" class="glass flex items-center gap-3 px-3 py-2 rounded-[1.5rem] hover:bg-white/5 transition-all cursor-pointer outline-none">
                <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold gold-gradient brand-avatar">
                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                </div>
                <div class="text-right hidden sm:block px-1">
                    <p class="text-xs font-bold uppercase tracking-wider whitespace-nowrap truncate max-w-[120px]">
                        {{ Auth::user()->name }}
                    </p>
                </div>
                <svg id="userChevron" class="w-4 h-4 text-gray-500 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>

            <div id="dropdownMenu" class="absolute left-0 mt-2 w-56 glass rounded-2xl p-2 opacity-0 invisible transition-all duration-300 z-50 shadow-2xl" style="background: var(--bg-elevated); border-color: var(--border-color);">
                <a href="#" class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/5 transition-colors text-sm text-primary">الملف
                    الشخصي</a>
                <a href="#" class="flex items-center gap-3 p-3 rounded-xl hover:bg-red-500/10 text-red-500 transition-colors text-sm font-bold">خروج</a>
            </div>
        </div>

    </div>
</header>
