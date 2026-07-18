<div>
    <div class="animate-in fade-in slide-in-from-bottom-4 duration-700 w-full">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start w-full">
            <div class="space-y-6">
                <div class="glass p-6 rounded-[2.5rem] border border-theme relative overflow-hidden">
                    <div class="flex items-center gap-3 mb-6">
                        <div
                            class="w-8 h-8 rounded-lg gold-gradient flex items-center justify-center t-light shadow_btn font-bold text-sm">
                            +
                        </div>
                        <h3 class="text-lg font-bold t-heading">{{ __('Add new brand') }}</h3>
                    </div>
                    <form wire:submit.prevent="submit">
                        <div class="space-y-4">
                            <div class="space-y-2">
                                <label class="text-xs t-muted px-1">{{ __('Arabic Name') }}</label>
                                <input type="text" wire:model='name_ar' placeholder=""
                                    class="w-full input-theme rounded-2xl px-5 py-3.5 transition-all">
                            </div>
                            @error('name_ar')
                                <span class="text-red-500">{{ $message }}</span>
                            @enderror
                            <div class="space-y-2">
                                <label class="text-xs t-muted px-1">{{ __('English Name') }}</label>
                                <input type="text" dir="ltr" wire:model='name_en'
                                    class="w-full input-theme rounded-2xl px-5 py-3.5 transition-all">
                            </div>
                            @error('name_en')
                                <span class="text-red-500">{{ $message }}</span>
                            @enderror


                            <div class="flex items-center gap-2">
                                <button
                                    class="w-full py-4 mt-2 gold-gradient t-light font-bold rounded-[1.5rem] shadow_btn hover:scale-[1.01] transition-all active:scale-95">
                                    {{ __('Save') }}
                                </button>
                                @if ($isEdit)
                                    <button wire:click.prevent="cancel()"
                                        class="w-full py-4 mt-2 btn-delete rounded-[1.5rem]">
                                        {{ __('Cancel') }}
                                    </button>
                                @endif
                            </div>
                        </div>
                    </form>

                </div>


            </div>

            <div class="lg:col-span-2 space-y-4">
                <div
                    class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 w-full custom-scrollbar overflow-y-auto pb-6">
                    @forelse($brands as $brand)
                        <div
                            class="glass rounded-[2.5rem] border border-theme overflow-hidden flex flex-col justify-between p-5 relative transition-all duration-300 hover:border-[var(--border-hover)] group">

                            <div>
                                <div class="flex justify-between items-center mb-6">
                                    @if ($brand->is_active)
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
                                            {{ $brand->name }}
                                        </span>

                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 pt-4 border-t border-theme/60 space-y-4">
                                <div class="flex justify-between items-center text-[11px] t-muted px-1">
                                    <span>{{ __('Last update') }}:</span>
                                    <span class="font-mono text-left" dir="ltr">{{ $brand->updated_at }}</span>
                                </div>

                                <div class="flex items-center gap-3 w-full">
                                    <button onclick="confirmDelete({{ $brand->id }}, 'deleteBrand')"
                                        class="p-3 rounded-2xl btn-delete flex items-center justify-center transition-all group-hover:opacity-100"
                                        title="حذف">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                            </path>
                                        </svg>
                                    </button>

                                    <button wire:click="edit('{{ $brand->id }}')"
                                        class="flex-1 py-3 text-xs font-bold rounded-2xl bg-card border border-theme t-heading hover-bg-strong:hover transition-all text-center btn-edit">
                                        {{ __('Edit') }}
                                    </button>

                                    <div class="scale-90 origin-left">
                                        @livewire('switcher', ['model' => $brand, 'field' => 'is_active', 'dispatchName' => 'brandIndex'], key('switch-card-' . $brand->id))
                                    </div>
                                </div>
                            </div>

                        </div>
                    @empty
                        <div class="col-span-full w-full py-16 text-center">
                            <div
                                class="inline-block px-8 py-6 t-muted bg-card border border-theme rounded-[2rem] text-sm font-bold">
                                {{ __('No Brands found') }}
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>


</div>
