<div>
    <div class="flex flex-col gap-8 pb-10">

        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-accent flex items-center justify-center t-accent">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="2"
                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                    </path>
                    <path stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
            </div>
            <div>
                <h2 class="text-2xl font-bold t-heading">{{ __('Settings') }} &nbsp;

                    @switch($currentPage)
                        @case('general')
                            <span class="text-sm t-muted">/ {{ __('General') }}</span>
                        @break

                        @case('calibers')
                            <span class="text-sm t-muted">/ {{ __('Calibers') }}</span>
                        @break

                        @case('types_of_accounts')
                            <span class="text-sm t-muted">/ {{ __('Types of accounts') }}</span>
                        @break

                        @default
                    @endswitch
                </h2>
                <p class="text-sm t-muted">{{ __('Manage system details and general preferences') }}</p>
            </div>
        </div>

        <div class="flex gap-2 p-1 glass w-fit rounded-2xl border border-theme">
            <button wire:click="changeCurrentPage('general')"
                class="px-6 py-2 rounded-xl  {{ $currentPage == 'general' ? 'shadow_btn gold-gradient t-light' : 't-soft hover:text-white hover-bg' }} font-bold text-sm transition-all">{{ __('General') }}</button>
            <button wire:click="changeCurrentPage('calibers')"
                class="px-6 py-2  rounded-xl  t {{ $currentPage == 'calibers' ? 'shadow_btn gold-gradient t-light' : 't-soft hover:text-white hover-bg' }} font-bold transition-all text-sm">{{ __('Calibers') }}</button>
            <button wire:click="changeCurrentPage('types_of_accounts')"
                class="px-6 py-2  rounded-xl  t {{ $currentPage == 'types_of_accounts' ? 'shadow_btn gold-gradient t-light' : 't-soft hover:text-white hover-bg' }} font-bold transition-all text-sm">{{ __('Types of accounts') }}</button>
            <button wire:click="changeCurrentPage('brands')"
                class="px-6 py-2  rounded-xl  t {{ $currentPage == 'brands' ? 'shadow_btn gold-gradient t-light' : 't-soft hover:text-white hover-bg' }} font-bold transition-all text-sm">{{ __('Brands') }}</button>

        </div>

        @switch($currentPage)
            @case('general')
                <livewire:backend.settings.general />
            @break

            @case('calibers')
                <livewire:backend.settings.calibers-index />
            @break

            @case('types_of_accounts')
                <livewire:backend.accounts.account-types />
            @break

            @case('brands')
                <livewire:backend.settings.brand-index />

                @default
            @endswitch
        </div>

        {{-- loader --}}
        @include('backend.tools.loader')
    </div>
