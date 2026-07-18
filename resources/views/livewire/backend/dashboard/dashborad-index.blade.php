<div>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="flex items-center justify-center h-full">
            <a href="{{ route('admin.pos') }}"
                class="glass border-black bg-yellow-400 w-full py-8 px-6 rounded-[2rem] flex flex-col items-center justify-center">
                <i class="fas fa-cash-register text-3xl"></i>
                <br>
                <span class="font-bold text-2xl">{{ __('POS') }}</span>
            </a>

        </div>
        <div class="md:col-span-2 glass p-6 rounded-[2rem] relative overflow-hidden">
            <div class="relative z-10">
                <div class="flex justify-between items-start">
                    <div>
                        <span class="text-gray-400 text-sm">سعر الذهب العالمي (الأونصة)</span>
                        <h3 class="text-3xl font-bold mt-1">$2,345.80</h3>
                        <span class="text-green-400 text-xs flex items-center gap-1 mt-2">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-8.707l-3-3a1 1 0 00-1.414 0l-3 3a1 1 0 001.414 1.414L9 9.414V13a1 1 0 102 0V9.414l1.293 1.293a1 1 0 001.414-1.414z">
                                </path>
                            </svg>
                            +1.2% منذ الصباح
                        </span>
                    </div>
                    <div class="text-left">
                        <span class="text-xs bg-white/5 px-3 py-1 rounded-full border border-white/10">تحديث
                            لحظي</span>
                    </div>
                </div>
                <div class="mt-8 h-24 flex items-end gap-1">
                    <div class="flex-1 bg-white/5 h-12 rounded-t-lg"></div>
                    <div class="flex-1 bg-white/5 h-16 rounded-t-lg"></div>
                    <div class="flex-1 bg-[#d4af37]/20 h-20 rounded-t-lg border-t-2 border-[#d4af37]"></div>
                    <div class="flex-1 bg-[#d4af37]/40 h-24 rounded-t-lg border-t-2 border-[#d4af37]"></div>
                    <div class="flex-1 bg-[#d4af37]/20 h-14 rounded-t-lg border-t-2 border-[#d4af37]"></div>
                </div>
            </div>
        </div>

        <div class="glass p-6 rounded-[2rem] card-hover flex flex-col justify-between">
            <div>
                <span class="text-gray-400 text-sm">رصيد عيار 21 (الخزنة)</span>
                <h3 class="text-2xl font-bold mt-2">1,240.55 <span class="text-xs font-normal">جرام</span>
                </h3>
            </div>
            <div class="mt-4 flex -space-x-2">
                <div class="w-8 h-8 rounded-full border-2 border-black bg-yellow-600"></div>
                <div class="w-8 h-8 rounded-full border-2 border-black bg-gray-600"></div>
                <div
                    class="w-8 h-8 rounded-full border-2 border-black bg-white/10 flex items-center justify-center text-[10px]">
                    +3</div>
            </div>
        </div>

        <div class="glass p-6 rounded-[2rem] card-hover flex flex-col justify-between">
            <div>
                <span class="text-gray-400 text-sm">إجمالي السيولة (Cash)</span>
                <h3 class="text-2xl font-bold mt-2 text-green-500">4,120,000 <span
                        class="text-xs font-normal">ج.م</span></h3>
            </div>
            <button class="mt-4 text-xs text-[#d4af37] flex items-center gap-1 hover:underline">
                تفاصيل مطابقة الدرج ->
            </button>
        </div>

        <div class="md:col-span-3 glass p-8 rounded-[2.5rem]">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-bold">آخر الحركات (دفتر اليومية)</h3>
                <button class="text-xs bg-white/5 px-4 py-2 rounded-xl border border-white/10 hover:bg-white/10">تصدير
                    PDF</button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-right">
                    <thead>
                        <tr class="text-gray-500 text-xs border-b border-white/5">
                            <th class="pb-4 font-normal">العملية</th>
                            <th class="pb-4 font-normal">التاجر / العميل</th>
                            <th class="pb-4 font-normal text-left">الوزن (21)</th>
                            <th class="pb-4 font-normal text-left">النقدية</th>
                            <th class="pb-4 font-normal">الحالة</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <tr class="border-b border-white/5">
                            <td class="py-4 font-medium">بيع مشغولات (فاتورة #12)</td>
                            <td class="py-4 text-gray-400">عميل نقدي</td>
                            <td class="py-4 text-left font-bold text-yellow-500">- 22.40ج</td>
                            <td class="py-4 text-left font-bold text-green-500">+ 82,500</td>
                            <td class="py-4"><span
                                    class="px-2 py-1 bg-green-500/10 text-green-500 rounded-lg text-[10px]">مكتمل</span>
                            </td>
                        </tr>
                        <tr class="border-b border-white/5">
                            <td class="py-4 font-medium">سداد مسواق (انجرارة)</td>
                            <td class="py-4 text-gray-400">محمد علي (مسواق)</td>
                            <td class="py-4 text-left font-bold text-blue-400">+ 150.00ج</td>
                            <td class="py-4 text-left font-bold text-gray-500">0.00</td>
                            <td class="py-4"><span
                                    class="px-2 py-1 bg-blue-500/10 text-blue-500 rounded-lg text-[10px]">تحويل
                                    ذهب</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="glass p-6 rounded-[2.5rem] bg-[#d4af37]">

            <h3 class="font-bold text-lg mb-2">تنبيه المربعات!</h3>
            <p class="text-xs opacity-80 leading-relaxed">عندك 3 تجار تجاوزوا حد المديونية المسموح به
                (الزمامات).</p>
            <div class="mt-6 space-y-3">
                <div class="bg-black/10 p-3 rounded-2xl flex justify-between items-center">
                    <span class="text-xs font-bold">شركة القدس</span>
                    <span class="text-xs">450ج</span>
                </div>
                <button
                    class="w-full bg-black text-white text-xs py-3 rounded-2xl mt-2 font-bold hover:bg-gray-900">مراجعة
                    الحسابات</button>
            </div>

        </div>

    </div>
</div>
