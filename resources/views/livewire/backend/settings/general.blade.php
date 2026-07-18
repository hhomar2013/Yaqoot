<div>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <div class="lg:col-span-2 space-y-6">
            <div class="glass p-8 rounded-[2.5rem] border border-theme">
                <h3 class="text-lg font-bold mb-6 flex items-center gap-2 t-heading">
                    <span class="w-1.5 h-6 bg-accent rounded-full"></span>
                    بيانات المؤسسة
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="text-xs t-muted mr-2">اسم النشاط التجاري</label>
                        <input type="text" value="VEXAR GOLD"
                            class="w-full input-theme rounded-2xl px-5 py-3.5 focus:outline-none transition-all">
                    </div>
                    <div class="space-y-2">
                        <label class="text-xs t-muted mr-2">الرقم الضريبي (إن وجد)</label>
                        <input type="text" placeholder="000-000-000"
                            class="w-full input-theme rounded-2xl px-5 py-3.5 focus:outline-none transition-all">
                    </div>
                    <div class="space-y-2">
                        <label class="text-xs t-muted mr-2">العملة الافتراضية</label>
                        <div class="relative">
                            <select
                                class="w-full input-theme rounded-2xl px-5 py-3.5 focus:outline-none appearance-none transition-all">
                                <option class="bg-elevated">الجنيه المصري (EGP)</option>
                                <option class="bg-elevated">الدولار الأمريكي (USD)</option>
                                <option class="bg-elevated">الدرهم الإماراتي (AED)</option>
                            </select>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label class="text-xs t-muted mr-2">لغة النظام</label>
                        <div class="relative">
                            <select
                                class="w-full input-theme rounded-2xl px-5 py-3.5 focus:outline-none appearance-none transition-all">
                                <option class="bg-elevated">العربية</option>
                                <option class="bg-elevated">English</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="glass p-8 rounded-[2.5rem] border border-theme">
                <h3 class="text-lg font-bold mb-6 flex items-center gap-2 t-heading">
                    <span class="w-1.5 h-6 bg-accent rounded-full"></span>
                    إعدادات الفواتير والمخزن
                </h3>

                <div class="space-y-6">
                    <div class="flex items-center justify-between p-4 hover-bg rounded-2xl border border-theme">
                        <div>
                            <p class="text-sm font-bold t-primary">تفعيل ضريبة القيمة المضافة (VAT)</p>
                            <p class="text-[10px] t-muted">سيتم إضافة الضريبة تلقائياً في فاتورة المبيعات</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" checked class="sr-only peer">
                            <div class="w-11 h-6 bg-theme-muted rounded-full peer peer-checked:after:translate-x-[-1.25rem] peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:right-[2px] after:bg-gray-400 after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-accent border border-theme after:border-none"
                                style="--tw-bg-opacity: 1; background-color: rgba(255,255,255,0.05);">
                            </div>
                        </label>
                    </div>

                    <div class="flex items-center justify-between p-4 hover-bg rounded-2xl border border-theme">
                        <div>
                            <p class="text-sm font-bold t-primary">تنبيه نقص المخزون</p>
                            <p class="text-[10px] t-muted">إشعار عند وصول وزن العيار لأقل من الحد المسموح</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only peer">
                            <div class="w-11 h-6 rounded-full peer peer-checked:after:translate-x-[-1.25rem] peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:right-[2px] after:bg-gray-400 after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-accent border border-theme after:border-none"
                                style="background-color: rgba(255,255,255,0.05);">
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <div class="flex gap-4">
                <button
                    class="px-10 py-4 gold-gradient text-black font-bold rounded-2xl shadow-lg hover:scale-[1.02] transition-all"
                    style="box-shadow: 0 10px 15px -3px var(--focus-ring);">
                    حفظ التغييرات
                </button>
                <button
                    class="px-10 py-4 glass t-soft font-bold rounded-2xl hover-bg-strong transition-all">إلغاء</button>
            </div>
        </div>

        <div class="space-y-6">
            <div class="glass p-6 rounded-[2.5rem] border style-tip-border bg-accent"
                style="border-color: rgba(var(--accent), 0.2);">
                <h4 class="font-bold t-accent mb-2 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    نصيحة تقنية
                </h4>
                <p class="text-xs t-soft leading-relaxed">
                    تأكد من دقة "العملة الافتراضية" حيث سيتم استخدامها في كافة التقارير المالية وحسابات الأرباح
                    والخسائر.
                </p>
            </div>

            <div class="glass p-6 rounded-[2.5rem] border border-theme">
                <h4 class="font-bold mb-4 text-sm t-heading">حالة النظام</h4>
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-xs t-muted">إصدار البرنامج</span>
                        <span class="text-xs font-mono t-accent">v2.4.0-system</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-xs t-muted">آخر مزامنة</span>
                        <span class="text-xs t-primary">منذ دقيقتين</span>
                    </div>
                    <div class="h-1 w-full hover-bg-strong rounded-full overflow-hidden">
                        <div class="h-full bg-green-500 w-[98%]"></div>
                    </div>
                    <p class="text-[10px] text-center text-green-500/70">جميع الخدمات تعمل بشكل مستقر</p>
                </div>
            </div>
        </div>
    </div>
    {{-- loader --}}
    @include('backend.tools.loader')
</div>
