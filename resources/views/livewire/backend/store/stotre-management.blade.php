<div>
    {{-- <main class="flex-1 flex flex-col overflow-y-auto custom-scrollbar"> --}}
    <header class="flex justify-between items-center  mb-8 flex-shrink-0">
        <div>
            <h1 class="text-2xl font-bold t-heading tracking-wide">المخزن والأدمون</h1>
            <p class="t-soft text-sm mt-1">جرد المشغولات، السبائك، وكسر الذهب الحالي.</p>
        </div>
        <div class="flex items-center gap-4">
            <button
                class="glass hover-bg px-5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 flex items-center justify-center gap-2 t-primary border border-theme/30 active:scale-95 whitespace-nowrap">
                <svg class="w-4 h-4 t-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z">
                    </path>
                </svg>
                <span class="hidden sm:inline">بدء جرد سريع</span>
            </button>

            <button
                class="gold-gradient text-black px-5 py-2.5 rounded-xl font-bold text-sm shadow-md shadow-black/30 hover:opacity-90 transition-all duration-200 flex items-center justify-center gap-1 active:scale-95 whitespace-nowrap">
                <span class="text-lg leading-none font-normal">+</span>
                <span class="hidden sm:inline">تكويد صنف جديد</span>
            </button>

        </div>

    </header>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="glass p-5 rounded-3xl hover-bg transition-colors">
            <span class="t-muted text-[10px] uppercase font-bold tracking-widest">إجمالي المشغولات (قائم)</span>
            <h3 class="text-xl font-bold mt-1 t-heading">4,250.80 <span class="text-xs t-soft font-normal">جرام</span>
            </h3>
        </div>
        <div class="glass p-5 rounded-3xl border-b-2 border-theme hover-bg transition-colors"
            style="border-bottom-color: var(--accent);">
            <span class="t-muted text-[10px] uppercase font-bold tracking-widest">سبائك وعملات</span>
            <h3 class="text-xl font-bold mt-1 t-accent">1,120.00 <span class="text-xs t-soft font-normal">جرام</span>
            </h3>
        </div>
        <div class="glass p-5 rounded-3xl hover-bg transition-colors">
            <span class="t-muted text-[10px] uppercase font-bold tracking-widest">ذهب كسر (مستعمل)</span>
            <h3 class="text-xl font-bold mt-1 t-heading">840.15 <span class="text-xs t-soft font-normal">جرام</span>
            </h3>
        </div>
        <div class="glass p-5 rounded-3xl border-b-2 border-green-500 hover-bg transition-colors">
            <span class="t-muted text-[10px] uppercase font-bold tracking-widest">القيمة التقديرية</span>
            <h3 class="text-xl font-bold mt-1 text-green-500">18,450,000 <span
                    class="text-[10px] t-soft font-normal">ج.م</span></h3>
        </div>
    </div>

    <div class="flex flex-col md:flex-row gap-4 mb-6">
        <div class="relative flex-1">
            <input type="text" placeholder="ابحث بكود القطعة، النوع، أو الموديل..."
                class="w-full input-theme rounded-2xl px-12 py-3">
            <svg class="w-5 h-5 absolute right-4 top-3.5 t-muted" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
        </div>
        <select class="input-theme px-6 py-3 rounded-2xl text-sm">
            <option value="" class="bg-elevated t-primary">كل العيارات</option>
            <option value="18" class="bg-elevated t-primary">عيار 18</option>
            <option value="21" class="bg-elevated t-primary">عيار 21</option>
            <option value="24" class="bg-elevated t-primary">عيار 24</option>
        </select>
        <select class="input-theme px-6 py-3 rounded-2xl text-sm">
            <option value="" class="bg-elevated t-primary">التصنيف: الكل</option>
            <option value="rings" class="bg-elevated t-primary">خواتم</option>
            <option value="chains" class="bg-elevated t-primary">سلاسل</option>
            <option value="bracelets" class="bg-elevated t-primary">غوايش</option>
            <option value="bars" class="bg-elevated t-primary">سبائك</option>
        </select>
    </div>

    <div class="glass rounded-[2.5rem] overflow-hidden border-theme">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-right border-collapse whitespace-nowrap">
                <thead>
                    <tr class="t-muted text-[11px] uppercase tracking-widest border-b border-theme bg-card">
                        <th class="p-6 font-semibold">كود القطعة</th>
                        <th class="p-6 font-semibold">الوصف / النوع</th>
                        <th class="p-6 font-semibold text-center">العيار</th>
                        <th class="p-6 font-semibold">الوزن القائم</th>
                        <th class="p-6 font-semibold">المصنعية</th>
                        <th class="p-6 font-semibold">الورشة / المصنع</th>
                        <th class="p-6 font-semibold text-left">الإجراءات</th>
                    </tr>
                </thead>
                <tbody class="text-sm t-primary">

                    <tr class="border-b border-theme hover-bg transition-colors group">
                        <td class="p-6 font-mono t-accent font-bold">#GD-1002</td>
                        <td class="p-6">
                            <span class="block font-bold t-heading">كوليه لازوردي فرفشة</span>
                            <span class="text-[10px] t-soft">موديل 2026 - وردة صفراء</span>
                        </td>
                        <td class="p-6 text-center"><span
                                class="px-3 py-1 bg-elevated border border-theme rounded-full text-xs font-mono">18</span>
                        </td>
                        <td class="p-6 font-bold">12.450 ج</td>
                        <td class="p-6 t-soft">240 ج/ج</td>
                        <td class="p-6 t-muted">لازوردي (Lazurde)</td>
                        <td class="p-6 text-left">
                            <div class="flex items-center justify-end gap-2">
                                <button class="btn-edit p-2 rounded-lg transition-all" title="تعديل">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                        </path>
                                    </svg>
                                </button>
                                <button class="btn-delete p-2 rounded-lg transition-all" title="حذف">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                        </path>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <tr class="border-b border-theme hover-bg transition-colors group">
                        <td class="p-6 font-mono t-accent font-bold">#GD-8821</td>
                        <td class="p-6">
                            <span class="block font-bold t-heading">سبيكة BTC 10g</span>
                            <span class="text-[10px] t-soft">مغلفة - عيار 24</span>
                        </td>
                        <td class="p-6 text-center"><span
                                class="px-3 py-1 bg-accent t-accent rounded-full text-xs font-mono font-bold">24</span>
                        </td>
                        <td class="p-6 font-bold">10.000 ج</td>
                        <td class="p-6 t-soft">75 ج/ج</td>
                        <td class="p-6 t-muted">BTC Egypt</td>
                        <td class="p-6 text-left">
                            <div class="flex items-center justify-end gap-2">
                                <button class="btn-edit p-2 rounded-lg transition-all" title="تعديل">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                        </path>
                                    </svg>
                                </button>
                                <button class="btn-delete p-2 rounded-lg transition-all" title="حذف">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                        </path>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>

        <div class="p-6 flex flex-col sm:flex-row justify-between items-center gap-4 bg-card border-t border-theme">
            <span class="text-xs t-soft">عرض 1 إلى 2 من أصل 450 قطعة</span>
            <div class="flex gap-2">
                <button
                    class="px-4 py-2 bg-elevated border border-theme rounded-xl text-xs hover-bg t-primary transition-colors disabled:opacity-50"
                    disabled>السابق</button>
                <button
                    class="px-4 py-2 bg-elevated border border-theme rounded-xl text-xs hover-accent transition-colors">التالي</button>
            </div>
        </div>
    </div>




    {{-- </main> --}}
</div>
