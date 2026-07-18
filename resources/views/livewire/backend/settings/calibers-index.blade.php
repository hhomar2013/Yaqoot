<div>

    {{-- <div class="glass rounded-[2rem] p-6 mb-8 border border-theme w-full">
        <div class="flex items-center gap-2 mb-4">
            <span class="w-2 h-2 rounded-full bg-[var(--accent)] animate-pulse"></span>
            <span class="text-xs font-bold tracking-widest t-muted">تصنيفات الحسابات الرئيسية</span>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <button
                class="py-3 px-4 gold-gradient t-light font-bold rounded-2xl shadow_btn text-center text-sm transition-all hover:scale-[1.01]">
                {{ __('Show All') }}
            </button>

            @foreach ($calibers->take(3) as $c)
                <div class="glass rounded-2xl p-3 px-4 flex items-center justify-between border border-theme bg-card/40">
                    <span class="text-xs font-bold t-heading truncate">{{ $c->name }}</span>
                    <div class="scale-75 origin-left">
                        @livewire('switcher', ['model' => $c, 'field' => 'isActive', 'dispatchName' => 'caliberIndexUpdate'], key('switch-top-' . $c->id))
                    </div>
                </div>
            @endforeach
        </div>
    </div> --}}

    <div class="flex justify-between items-center mb-6 px-2">
        <button wire:click="openModal"
            class="w-12 h-12 rounded-2xl gold-gradient flex items-center justify-center t-light shadow_btn font-bold text-2xl hover:scale-[1.05] active:scale-95 transition-all">
            +
        </button>
        <h3 class="text-sm font-bold t-muted tracking-wide">{{ __('All Registered Calibers') }}</h3>

    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 w-full custom-scrollbar overflow-y-auto pb-6">
        @forelse($calibers as $caliber)
            <div
                class="glass rounded-[2.5rem] border border-theme overflow-hidden flex flex-col justify-between p-5 relative transition-all duration-300 hover:border-[var(--border-hover)] group">

                <div>
                    <div class="flex justify-between items-center mb-6">
                        <span
                            class="px-4 py-1.5 bg-accent t-accent rounded-full text-xs font-mono font-bold border border-[var(--accent)]/10">
                            {{ $caliber->name }}
                        </span>

                        @if ($caliber->isActive)
                            <span
                                class="text-[10px] font-bold text-green-500 bg-green-500/10 px-2.5 py-1 rounded-full font-mono">{{ __('Active') }}</span>
                        @else
                            <span
                                class="text-[10px] font-bold text-[var(--danger)] bg-danger px-2.5 py-1 rounded-full font-mono">{{ __('Inactive') }}</span>
                        @endif
                    </div>

                    <div class="space-y-3 my-6">
                        <div class="text-center">
                            <span class="text-3xl font-black font-mono tracking-tight t-heading">
                                {{ $caliber->value }}
                            </span>
                            <span class="text-xs t-accent block mt-1 font-bold">{{ __('EGP') }} /
                                {{ __('Gram') }}</span>
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-4 border-t border-theme/60 space-y-4">
                    <div class="flex justify-between items-center text-[11px] t-muted px-1">
                        <span>{{ __('Last update') }}:</span>
                        <span class="font-mono text-left" dir="ltr">{{ $caliber->updated_at }}</span>
                    </div>

                    <div class="flex items-center gap-3 w-full">
                        <button onclick="confirmDelete({{ $caliber->id }}, 'deleteCaliber')"
                            class="p-3 rounded-2xl btn-delete flex items-center justify-center transition-all group-hover:opacity-100"
                            title="حذف">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                </path>
                            </svg>
                        </button>

                        <button wire:click="edit('{{ $caliber->id }}')"
                            class="flex-1 py-3 text-xs font-bold rounded-2xl bg-card border border-theme t-heading hover-bg-strong:hover transition-all text-center btn-edit">
                            {{ __('Edit') }}
                        </button>

                        <div class="scale-90 origin-left">
                            @livewire('switcher', ['model' => $caliber, 'field' => 'isActive', 'dispatchName' => 'caliberIndexUpdate'], key('switch-card-' . $caliber->id))
                        </div>
                    </div>
                </div>

            </div>
        @empty
            <div class="col-span-full py-16 text-center">
                <div
                    class="inline-block px-8 py-6 t-muted bg-card border border-theme rounded-[2rem] text-sm font-bold">
                    {{ __('No Calibers found') }}
                </div>
            </div>
        @endforelse
    </div>


    {{-- Category Modal --}}
    @if ($showModal)
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-4 overflow-y-auto">
            <div class="absolute inset-0 bg-black/85 backdrop-blur-md" wire:click="closeModal"></div>

            <div
                class="glass w-full max-w-lg rounded-[2.5rem] border border-theme relative z-10 shadow-2xl animate-in zoom-in duration-200 overflow-hidden">
                <form wire:submit.prevent="submit" class="p-8">

                    <div class="text-center mb-8">
                        <h3 class="text-2xl font-bold mb-3 t-heading">
                            {{ $isEdit ? __('Edit') : __('New Caliber') }}
                        </h3>
                        <div class="h-1.5 w-16 gold-gradient mx-auto rounded-full"></div>
                    </div>

                    <div class="space-y-6">
                        <div class="space-y-2">
                            <label class="text-xs t-muted px-1">{{ __('Arabic Name') }}</label>
                            <input wire:model="nameAr" type="text" placeholder="{{ __('Arabic Name') }}"
                                class="w-full input-theme rounded-2xl px-5 py-4 transition-all">
                            @error('nameAr')
                                <p class="text-[var(--danger)] text-[10px] mt-1 px-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs t-muted px-1">{{ __('English Name') }}</label>
                            <input wire:model="nameEn" type="text" placeholder="{{ __('English Name') }}"
                                dir="ltr"
                                class="w-full input-theme rounded-2xl px-5 py-4 transition-all text-left">
                            @error('nameEn')
                                <p class="text-[var(--danger)] text-[10px] mt-1 px-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs t-muted px-1">{{ __('Stamp Value per Gram (EGP)') }}</label>
                            <input wire:model="valuePound" type="text" placeholder="0.00" dir="ltr"
                                class="w-full input-theme rounded-2xl px-5 py-4 transition-all text-left font-mono">
                            @error('valuePound')
                                <p class="text-[var(--danger)] text-[10px] mt-1 px-2">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex gap-4 mt-10">
                        <button type="submit"
                            class="flex-[2] gold-gradient py-4 rounded-2xl text-sm font-bold t-light shadow_btn hover:scale-[1.02] active:scale-95 transition-all cursor-pointer">
                            {{ __('Save') }}
                        </button>
                        <button type="button" wire:click="closeModal"
                            class="flex-1 py-4 rounded-2xl text-sm font-bold glass t-muted hover-bg border border-theme transition-all cursor-pointer">
                            {{ __('Cancel') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
    {{-- End Category Modal --}}
    {{-- loader --}}
    @include('backend.tools.loader')
</div>
