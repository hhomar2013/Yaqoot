<div>
    <main class="flex-1 flex flex-col overflow-hidden">

        <header class="flex justify-between items-center mb-8 flex-shrink-0 p-2 ">
            <div>
                <h2 class="text-2xl font-bold tracking-tight">{{ __('Categories management') }}</h2>
                <p class="text-gray-500 text-sm">{{ __('Control of the main classifications and their sub-calibers') }}
                </p>
            </div>

            <button wire:click="openModal"
                class=" gold-gradient shadow_btn px-4 py-3 rounded-2xl font-bold flex items-center gap-2 hover:scale-105 transition-all cursor-pointer">
                <svg class="w-5 h-5 t-light" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="3" d="M12 4v16m8-8H4"></path>
                </svg>
            </button>
        </header>

        <div class="flex-1 overflow-y-auto custom-scrollbar pl-2 pb-12 space-y-8" dir="rtl">

            @include('livewire.backend.categories.parents')
            @include('livewire.backend.categories.chiled')

        </div>

        {{-- Category Modal --}}
        @if ($showModal)
            @include('livewire.backend.categories.addModal')
        @endif
        {{-- End Category Modal --}}




    </main>
</div>
