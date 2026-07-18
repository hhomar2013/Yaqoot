<div>

    <style>
        /* ستايل موحد مدعوم بمتغيرات الثيم الفاخر */
        .pos-input {
            background-color: var(--bg-dark) !important;
            color: var(--text-primary) !important;
            border: 1px solid var(--border-color) !important;
            transition: all 0.2s ease-in-out;
        }

        .pos-input:focus {
            outline: none !important;
            border-color: var(--accent) !important;
            box-shadow: 0 0 0 3px var(--focus-ring) !important;
        }

        /* تحسين مظهر شريط التمرير الداخلي للأقسام دون تشويه الواجهة */
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
            height: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: var(--border-color);
            border-radius: 10px;
        }
    </style>

    <header class=" mb-10">
        <div class="flex justify-between gap-4">
            <h1 class="text-2xl font-bold italic">
                <i class="fas fa-cash-register text-3xl"></i>
                {{ __('POS') }}
            </h1>

            <a href="{{ route('admin.dashboard') }}"
                class="w-10 h-10 glass rounded-full flex items-center justify-center hover:bg-white/10 transition">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 19l-7-7 7-7"></path>
                </svg>
            </a>


        </div>
    </header>


    <div
        class="flex flex-col lg:flex-row h-[calc(100vh-150px)]  overflow-y-auto lg:overflow-hidden gap-4 md:gap-6 p-4 md:p-6 bg-dark custom-scrollbar select-none">

        <div class="w-full lg:w-3/5 flex flex-col gap-4 md:gap-6 h-auto lg:h-full">

            <div class="glass p-4 md:p-5 rounded-2xl bg-card">
                <h3 class="t-heading text-sm md:text-base font-bold mb-3 md:mb-4 flex items-center gap-2">
                    <span class="w-1.5 h-3 bg-accent rounded-full"></span>
                    {{ __('Customer Information') }}
                </h3>
                <div class="flex flex-row gap-3">
                    <input type="text" placeholder="{{ __('Search by name or phone') }}"
                        class="pos-input p-3 rounded-xl w-full text-xs md:text-sm">
                    <select class="pos-input p-3 rounded-xl w-full text-xs md:text-sm font-bold">
                        <option selected>عميل نقدي عام</option>
                        <option>عميل مسجل بالنظام</option>
                    </select>
                </div>
            </div>

            <div
                class="glass p-4 md:p-5 rounded-2xl bg-card flex-1 flex flex-col overflow-hidden min-h-[380px] lg:min-h-0">


                <div class="flex flex-row flex-wrap gap-3 overflow-x-auto custom-scrollbar pr-1">
                    <div class="w-full">
                        <h3 class="t-heading text-sm md:text-base font-bold mb-3 flex items-center gap-2">
                            <span class="w-1.5 h-3 bg-accent rounded-full"></span>
                            {{ __('Search') }}
                        </h3>

                        <div class="flex gap-2 relative">
                            <input type="text" id="productSearchInput" placeholder="ابحث بكود المنتج أو الاسم..."
                                wire:model.live.debounce.500ms="search" wire:key="search"
                                class="pos-input p-3 rounded-xl flex-1 text-xs md:text-sm">

                            <button onclick="toggleScanner()"
                                class="p-3 rounded-xl border border-theme bg-accent/10 hover:bg-accent/20 t-accent transition flex items-center gap-2 text-xs font-bold">
                                📸 مسح QR
                            </button>
                        </div>

                        <div id="scannerContainer"
                            class="hidden mt-4 border border-theme rounded-2xl overflow-hidden bg-dark p-2 relative max-w-md mx-auto">
                            <div class="flex justify-between items-center p-2 border-b border-theme mb-2">
                                <span class="t-heading text-xs font-bold">جاري القراءة من الكاميرا...</span>
                                <button onclick="stopScanner()" class="text-red-400 text-xs hover:underline">إغلاق
                                    الكاميرا</button>
                            </div>
                            <div id="reader" class="w-full overflow-hidden rounded-xl bg-black"></div>
                        </div>
                    </div>
                </div>
                <br>
                @if ($item)
                    <div class="grid grid-cols-1 gap-3 overflow-y-auto custom-scrollbar">
                        @forelse ($item as $val)
                            @if ($val)
                                <div class="flex flex-col lg:flex-row gap-3">
                                    <div class="glass rounded-[2.5rem] overflow-hidden group relative  transition-all duration-500 border border-white/5"
                                        wire:key="item-{{ $val->id }}">
                                        <div
                                            class="h-[calc(20vh-50px)] w-[calc(20vw-50px)] lg:h-full w-48 overflow-hidden">
                                            <div
                                                class="absolute inset-0 bg-gradient-to-t from-[#050505] via-[#050505]/20 to-transparent z-10">
                                            </div>
                                            <img src="{{ $val->image ? asset('storage/' . $val->image) : 'https://images.unsplash.com/photo-1605100804763-247f67b3557e?auto=format&fit=crop&q=80&w=400' }}"
                                                class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                                            <div class="absolute bottom-6 right-6 z-20">
                                                <h3 class="text-xl font-bold text-white">{{ $val->name }}</h3>
                                                <p class="text-white/70 text-[11px] mt-0.5">{{ $val->weight ?? 0 }}
                                                    {{ __('Gram') }} / عيار
                                                    {{ $val->caliber->name ?? 0 }}</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="glass p-4 md:p-5 rounded-2xl bg-card ">
                                        <div class="flex lg:flex-col lg:justify-start lg:items-start lg:gap-3 gap-3 ">
                                            <div class="flex flex-col w-full">
                                                <label for="">{{ __('Weight') }} </label>
                                                <input type="number" placeholder="الوزن" disabled
                                                    value="{{ $val->weight }}"
                                                    class="pos-input p-3 rounded-xl w-full text-xs md:text-sm">
                                                <label for="">{{ __('Manufacturer') }} </label>
                                                <input type="number" placeholder="المصنعية" disabled
                                                    class="pos-input p-3 rounded-xl w-full text-xs md:text-sm"
                                                    value="{{ $val->caliber->value * $val->weight }}" />

                                                <label for="">{{ __('Gram Price') }} </label>
                                                <input type="number" placeholder="{{ __('Gram Price') }}"
                                                    class="pos-input p-3 rounded-xl w-full text-xs md:text-sm"
                                                    value="" min="0" />
                                            </div>

                                            <button wire:click="addToCart({{ $val->id }})" title="add to cart"
                                                class="btn-edit shadow_btn w-32 h-full rounded-full p-3 text-sm md:text-base">
                                                <i class="fa-brands fa-opencart"></i>
                                            </button>


                                        </div>
                                    </div>
                                </div>
                            @endif
                        @empty
                            <div
                                class="flex justify-center items-center p-3 rounded-xl bg-elevated border border-theme hover:border-accent/20 transition">
                                <p class="t-muted text-[11px] mt-0.5">لا يوجد منتجات</p>
                            </div>
                        @endforelse
                    </div>
                @endif
            </div>
        </div>

        <div
            class="w-full lg:w-2/5 glass rounded-2xl bg-card flex flex-col h-auto lg:h-full overflow-hidden relative border-theme border min-h-[460px] lg:min-h-0">
            <div class="h-1.5 w-full bg-accent"></div>

            <div class="p-4 md:p-5 border-b border-theme flex justify-between items-center bg-surface/20">
                <div>
                    <h3 class="t-heading font-bold text-sm md:text-base">تفاصيل الفاتورة الحالية</h3>
                    <span class="t-muted text-[11px] font-mono">INV-2026-09920</span>
                </div>
                <button
                    class="py-1 px-2.5 rounded-lg border border-red-500/20 bg-red-500/10 hover:bg-red-500/20 text-red-400 text-xs font-bold transition">
                    مسح السلة
                </button>
            </div>

            <div class="flex-1 overflow-y-auto custom-scrollbar p-4 md:p-5 space-y-3 min-h-[160px] lg:min-h-0">
                <div
                    class="flex justify-between items-center p-3 rounded-xl bg-elevated border border-theme hover:border-accent/20 transition">
                    <div>
                        <h4 class="t-heading text-xs md:text-sm font-bold">خاتم لازوردي كويتي</h4>
                        <p class="t-muted text-[11px] mt-0.5">5.200 جرام / عيار 21</p>
                    </div>
                    <div class="text-left">
                        <span class="t-heading block font-bold text-xs md:text-sm">17,940.00 ج.م</span>
                        <span class="text-red-400 text-[10px] block cursor-pointer hover:underline mt-0.5">إزالة</span>
                    </div>
                </div>
            </div>

            <div class="p-4 md:p-5 bg-elevated border-t border-theme space-y-4">
                <div class="space-y-2 text-xs md:text-sm">
                    <div class="flex justify-between t-soft">
                        <span>إجمالي الوزن الصافي المدرج:</span>
                        <span class="t-heading font-bold">5.200 جرام</span>
                    </div>
                    <div class="flex justify-between t-soft">
                        <span>إجمالي قيمة الذهب الخام:</span>
                        <span class="t-heading font-bold">17,940.00 ج.م</span>
                    </div>
                    <div class="flex justify-between t-soft">
                        <span>إجمالي المصنعية والدمغات والضريبة:</span>
                        <span class="t-heading font-bold">936.00 ج.م</span>
                    </div>
                    <div class="flex justify-between text-red-400">
                        <span>خصم وقيمة الذهب الكسر المستبدل:</span>
                        <span class="font-bold">- 0.00 ج.م</span>
                    </div>

                    <hr class="border-theme my-2 opacity-40">

                    <div class="flex justify-between items-center text-sm md:text-base font-bold pt-1">
                        <span class="t-heading">صافي المبلغ المطلوب سداده:</span>
                        <span class="t-accent text-base md:text-lg font-black tracking-tight">18,876.00 ج.م</span>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-2">
                    <button
                        class="p-2.5 text-xs rounded-xl border border-theme bg-accent text-black font-black shadow_btn text-center transition">كاش</button>
                    <button
                        class="p-2.5 text-xs rounded-xl border border-theme glass hover-bg text-center t-heading transition">شبكة
                        / فيزا</button>
                    <button
                        class="p-2.5 text-xs rounded-xl border border-theme glass hover-bg text-center t-heading transition">دفع
                        بالذهب</button>
                </div>

                <button
                    class="w-full gold-gradient text-black font-black p-3.5 rounded-xl shadow_btn text-xs md:text-sm transition transform active:scale-[0.98] text-center">
                    اعتماد وحفظ الفاتورة الحالية (F10)
                </button>
            </div>
        </div>

    </div>
</div>
