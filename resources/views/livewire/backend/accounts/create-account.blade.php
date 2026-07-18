<div>
    <!-- صفحة إضافة حساب جديد -->
    <div class="animate-in fade-in slide-in-from-bottom-4 duration-700">

        <!-- Header -->
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-3xl font-bold tracking-tight t-heading">{{ __('Create Account') }}</h2>
                <p class="t-muted mt-1">{{ __('Create new financial account in the system database') }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-3">

            <!-- Left Side: Form Fields -->
            <div class="lg:col-span-2 space-y-6">

                <!-- القسم الأول: المعلومات الأساسية -->
                <div class="glass p-8 rounded-[2.5rem] border border-theme relative overflow-hidden">
                    {{-- <div class="flex items-center gap-3 mb-8">
                            <div
                                class="w-10 h-10 rounded-xl gold-gradient flex items-center justify-center t-light shadow_btn font-bold">
                                1
                            </div>
                            <h3 class="text-xl font-bold t-heading">{{ __('Identification data') }}</h3>
                        </div> --}}

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-xs t-muted px-1">{{ __('Arabic Name') }}</label>
                            <input wire:model.live.debounce.500s="name_ar" type="text"
                                placeholder="{{ __('Arabic Name') }}"
                                class="w-full input-theme rounded-2xl px-5 py-3.5 transition-all">
                            @error('name_ar')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs t-muted px-1">{{ __('English Name') }}</label>
                            <input wire:model.live.debounce.500s="name_en" type="text"
                                placeholder="{{ __('English Name') }}" dir="ltr"
                                class="w-full input-theme rounded-2xl px-5 py-3.5 transition-all">
                            @error('name_en')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs t-muted px-1">{{ __('Account Type') }}</label>
                            <select wire:model.live="account_type"
                                class="w-full input-theme rounded-2xl px-5 py-3.5 appearance-none t-heading transition-all">
                                <option class="bg-elevated t-heading" value="-1">
                                    {{ __('Select Value from list') }}
                                </option>
                                @foreach ($accountTypes as $accountType)
                                    <option class="bg-elevated t-heading" value="{{ $accountType->id }}">
                                        {{ $accountType->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs t-muted px-1">{{ __('Phone Number') }}</label>
                            <input wire:model="phone" type="tel" placeholder="01XXXXXXXXX"
                                class="w-full input-theme rounded-2xl px-5 py-3.5 transition-all text-left">
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs t-muted px-1">{{ __('Address') }}</label>
                            <input wire:model="address" type="text"
                                class="w-full input-theme rounded-2xl px-5 py-3.5 transition-all">
                        </div>
                    </div>
                </div>

                <!-- القسم الثاني: الأرصدة الافتتاحية -->
                {{-- <div class="glass p-8 rounded-[2.5rem] border border-theme bg-accent">
                        <div class="flex items-center gap-3 mb-8">
                            <div
                                class="w-10 h-10 rounded-xl gold-gradient flex items-center justify-center t-light shadow_btn font-bold">
                                2
                            </div>
                            <h3 class="text-xl font-bold t-heading">الأرصدة الافتتاحية
                                <span
                                    class="text-[10px] t-accent bg-card px-2 py-1 rounded-lg mr-2 uppercase tracking-widest border border-theme">Initial
                                    Balance</span>
                            </h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="space-y-2">
                                <label class="text-xs t-muted px-1">رصيد ذهب (عيار 21)</label>
                                <div class="relative">
                                    <input type="number" step="0.001" placeholder="0.00"
                                        class="w-full input-theme rounded-2xl px-5 py-3.5 transition-all font-mono">
                                    <span class="absolute left-4 top-4 text-[10px] t-soft">جرام</span>
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label class="text-xs t-muted px-1">رصيد ذهب (عيار 18)</label>
                                <div class="relative">
                                    <input type="number" step="0.001" placeholder="0.00"
                                        class="w-full input-theme rounded-2xl px-5 py-3.5 transition-all font-mono">
                                    <span class="absolute left-4 top-4 text-[10px] t-soft">جرام</span>
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label class="text-xs t-muted px-1">الرصيد النقدي (Cash)</label>
                                <div class="relative">
                                    <input type="number" placeholder="0.00"
                                        class="w-full input-theme rounded-2xl px-5 py-3.5 transition-all font-mono">
                                    <span class="absolute left-4 top-4 text-[10px] t-soft">EGP</span>
                                </div>
                            </div>
                        </div>

                        <!-- مديونية / دائن -->
                        <div class="mt-8 p-4 rounded-2xl bg-card border border-theme flex items-center justify-between">
                            <span class="text-sm t-soft">حالة الرصيد الافتتاحي:</span>
                            <div class="flex gap-4">
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input type="radio" name="balance_type" class="hidden peer">
                                    <div
                                        class="w-4 h-4 rounded-full border-2 border-theme peer-checked:border-[var(--accent)] peer-checked:bg-[var(--accent)] transition-all">
                                    </div>
                                    <span class="text-sm peer-checked:t-primary t-muted">مدين (لنا عنده)</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input type="radio" name="balance_type" class="hidden peer">
                                    <div
                                        class="w-4 h-4 rounded-full border-2 border-theme peer-checked:border-[var(--accent)] peer-checked:bg-[var(--accent)] transition-all">
                                    </div>
                                    <span class="text-sm peer-checked:t-primary t-muted">دائن (له عندنا)</span>
                                </label>
                            </div>
                        </div>
                    </div> --}}

                <!-- Buttons -->
                <div class="flex items-center gap-4">
                    <button wire:click.prevent="submit"
                        class="flex-1 py-4 gold-gradient t-light font-bold rounded-[1.5rem] shadow_btn hover:scale-[1.01] transition-all active:scale-95">
                        {{ __('Save') }}
                    </button>
                    <button wire:click.prevent="cancel"
                        class="px-8 py-4 glass t-muted font-bold rounded-[1.5rem] hover-bg transition-all cursor-pointer">
                        {{ __('Cancel') }}
                    </button>
                </div>


            </div>

            <!-- Right Side: Info & Summary -->
            <div class="space-y-6">
                <div class="glass p-6 rounded-[2.5rem] border border-theme">
                    <h4 class="font-bold mb-6 flex items-center gap-2 text-sm uppercase tracking-widest t-accent">
                        {{ __('Account Card') }}
                    </h4>

                    <div class="space-y-6">
                        <div class="flex flex-col items-center py-6 border-b border-theme">
                            <div
                                class="w-20 h-20 rounded-[2rem] gold-gradient flex items-center justify-center text-3xl t-light font-bold mb-4 shadow_btn">
                                {{ strtoupper(substr($name_ar ?? '', 0, 2)) }}
                            </div>
                            <p class="t-heading font-bold" id="preview-name">{{ $name_ar }}</p>
                            <p class="text-[10px] t-muted mt-1 uppercase" id="preview-type">
                                {{ $accountTypes->find($account_type)?->name ?? 'لم يتم الاختيار' }}
                            </p>
                        </div>

                        <div class="space-y-3">
                            {{-- <div class="flex justify-between items-center text-xs">
                                <span class="t-muted">حد المديونية المسموح</span>
                                <span class="t-primary font-mono">غير محدود</span>
                            </div> --}}
                            <div class="flex justify-between items-center text-xs">
                                <span class="t-muted">تاريخ الإضافة</span>
                                <span class="t-primary">{{ date('Y-m-d') }}</span>
                            </div>
                            <div class="flex justify-between items-center text-xs">
                                <span class="t-muted">حالة النشاط</span>
                                <span class="flex items-center gap-1 t-accent">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[var(--accent)] animate-pulse"></span>
                                    نشط
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- 
                <div class="glass p-6 rounded-[2.5rem] border border-theme bg-accent">
                    <h4 class="t-accent font-bold text-sm mb-3 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                            </path>
                        </svg>
                        تنبيه هام
                    </h4>
                    <p class="text-[11px] t-soft leading-relaxed">
                        عند إدخال أرصدة افتتاحية بالذهب، سيتم اعتبارها مديونية قائمة من لحظة حفظ الحساب. تأكد من مطابقة
                        الأوزان مع الدفاتر اليدوية قبل التأكيد.
                    </p>
                </div> --}}
            </div>

        </div>
    </div>
    <br>


</div>
