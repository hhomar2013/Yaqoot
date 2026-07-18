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
                        <h3 class="text-lg font-bold t-heading">{{ __('Add a new rating') }}</h3>
                    </div>
                    <form wire:submit.prevent="submit">
                        <div class="space-y-4">
                            <div class="space-y-2">
                                <label class="text-xs t-muted px-1">{{ __('Arabic Name') }}</label>
                                <input type="text" wire:model='name_ar'
                                    placeholder="مثلاً: تجار جملة، عملاء مميزين..."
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


                            {{-- <div class="space-y-2">
                                <label class="text-xs t-muted px-1">{{ __('Color') }}</label>
                                <div class="relative">
                                    <select wire:model.live="color"
                                        class="w-full input-theme rounded-2xl px-5 py-3.5 appearance-none transition-all cursor-pointer bg-card text-sm t-heading focus:border-[var(--accent)] font-medium">
                                        <option value="t-accent" class="bg-[#0f0f0f] text-[var(--text-primary)]">●
                                            الذهبي
                                            الإفتراضي
                                        </option>
                                        <option value="bg-[#0f0f0f] text-blue-400" class="bg-[#0f0f0f] text-blue-400">●
                                            الأزرق اللامع</option>
                                        <option value="bg-[#0f0f0f] text-green-400" class="bg-[#0f0f0f] text-green-400">
                                            ●
                                            الأخضر الزمردي
                                        </option>
                                        <option value="bg-[#0f0f0f] text-purple-400"
                                            class="bg-[#0f0f0f] text-purple-400">●
                                            الأرجواني الملكي
                                        </option>
                                        <option value="bg-[#0f0f0f] text-red-400" class="bg-[#0f0f0f] text-red-400">●
                                            الأحمر التحذيري</option>
                                    </select>
                                    <div
                                        class="pointer-events-none absolute inset-y-0 left-0 flex items-center px-4 t-muted">
                                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 20 20">
                                            <path
                                                d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z" />
                                        </svg>
                                    </div>
                                </div>
                            </div> --}}
                            <div class="flex items-center gap-2">
                                <button
                                    class="w-full py-4 mt-2 gold-gradient t-light font-bold rounded-[1.5rem] shadow_btn hover:scale-[1.01] transition-all active:scale-95">
                                    {{ __('Save') }}
                                </button>
                                @if ($atId)
                                    <button wire:click.prevent="cancel()"
                                        class="w-full py-4 mt-2 btn-delete rounded-[1.5rem]">
                                        {{ __('Cancel') }}
                                    </button>
                                @endif
                            </div>
                        </div>
                    </form>

                </div>

                <div class="glass p-6 rounded-[2.5rem] border border-theme bg-accent/40">
                    <h4 class="font-bold mb-4 text-xs uppercase tracking-widest t-accent">إحصائيات سريعة</h4>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center text-xs">
                            <span class="t-muted">إجمالي التصنيفات النشطة</span>
                            <span class="t-primary font-mono font-bold">4 تصنيفات</span>
                        </div>
                        <div class="flex justify-between items-center text-xs">
                            <span class="t-muted">أكثر التصنيفات استخداماً</span>
                            <span class="t-accent font-bold">تاجر جملة (مسواق)</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-4">
                {{-- <div class="flex items-center justify-between mb-2 px-2">
                    <h3 class="text-sm font-bold t-muted tracking-wide">التصنيفات الحالية في النظام</h3>
                    <span class="text-[11px] font-bold t-soft bg-card px-3 py-1 rounded-full border border-theme">تحديث
                        فوري</span>
                </div> --}}

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 w-full custom-scrollbar">
                    @forelse ($account_types as $at)
                        <div
                            class="glass rounded-[2.5rem] border border-theme overflow-hidden flex flex-col justify-between p-5 relative transition-all duration-300 hover:border-[var(--border-hover)] group">
                            <div>
                                <div class="flex justify-between items-center mb-4">
                                    <span
                                        class="px-4 py-1.5 bg-accent t-accent rounded-full text-xs font-bold border border-[var(--accent)]/10 flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-[var(--accent)] animate-pulse"></span>
                                        {{ $at->name }}
                                    </span>

                                    @if ($at->is_active)
                                        <span
                                            class="text-[10px] font-bold text-green-500 bg-green-500/10 px-2.5 py-1 rounded-full font-mono">{{ __('Active') }}</span>
                                    @else
                                        <span
                                            class="text-[10px] font-bold text-[var(--danger)] bg-danger px-2.5 py-1 rounded-full font-mono">{{ __('Inactive') }}</span>
                                    @endif
                                </div>

                                {{-- <div class="my-5 min-h-[50px]">
                                    <p class="text-xs t-soft leading-relaxed">
                                        كبار التجار والموزعين للذهب الخام والمصنع في الصاغة.
                                    </p>
                                </div> --}}
                            </div>

                            <div class="mt-4 pt-4 border-t border-theme/60 space-y-4">
                                <div class="flex justify-between items-center text-[11px] t-muted px-1">
                                    <span>{{ __('Registered accounts') }}</span>
                                    <span class="font-mono font-bold t-heading text-xs">{{ $at->accounts_count }}
                                    </span>
                                </div>

                                <div class="flex items-center gap-3 w-full">
                                    <button onclick="confirmDelete('{{ $at->id }}', 'deleteAccountType')"
                                        class="p-3 rounded-2xl btn-delete flex items-center justify-center transition-all"
                                        title="حذف">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                            </path>
                                        </svg>
                                    </button>

                                    <button wire:click="edit({{ $at->id }})"
                                        class="flex-1 py-3 text-xs font-bold rounded-2xl bg-card btn-edit border border-theme t-heading hover:bg-strong transition-all text-center">
                                        {{ __('Edit') }}
                                    </button>

                                    <div class="scale-90 origin-left flex items-center">
                                        @livewire('switcher', ['model' => $at, 'field' => 'is_active', 'dispatchName' => 'accountTypeIndexUpdate'], key('switch-card-' . $at->id))

                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                    @endforelse


                </div>
            </div>

        </div>
    </div>

    {{-- loader --}}
    @include('backend.tools.loader')
</div>
