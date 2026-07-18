   <div class="animate-in fade-in slide-in-from-bottom-4 duration-700 w-full">
       <!-- عنوان الصفحة وإحصائية سريعة -->
       <div class="flex items-center justify-between mb-6 px-2">
           <div>
               <h2 class="text-xl font-bold t-heading">دليل الحسابات المالية</h2>
               <p class="text-xs t-muted mt-0.5">استعراض ومتابعة أرصدة العملاء والموردين الحالية</p>
               {{-- <br />
                <span class="text-[11px] font-bold t-soft bg-card px-3 py-1 rounded-full border border-theme font-mono">
                    إجمالي المسجل: 68 حساباً
                </span> --}}
           </div>
           <div class="mb-4">
               <x-button-add method="createAccount" text="{{ __('Add new account') }}" />
           </div>
       </div>

       <!-- القسم العلوي: شريط البحث المتقدم والفلاتر الزجاجية السريعة -->
       <div class="glass rounded-[2rem] p-6 mb-8 border border-theme w-full">
           <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">

               <!-- حقل البحث الذكي -->
               <div class="relative flex-1 max-w-md">
                   <input wire:model.live.debounce.500s="search" type="text"
                       placeholder="{{ __('Search by account name, phone number, or code') }}"
                       class="w-full input-theme rounded-2xl pr-11 pl-5 py-3.5 transition-all text-sm">
                   <div class="absolute inset-y-0 right-0 flex items-center pr-4 t-muted">
                       <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                               d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                       </svg>
                   </div>
               </div>

               <!-- كبسولات تصفية الأرصدة السريعة -->
               <div class="flex items-center gap-3 overflow-x-auto pb-1 md:pb-0">
                   <button wire:click="selectAccountType('')"
                       class="py-2.5 px-4 text-xs font-bold rounded-xl transition-all {{ $account_type == null ? 'bg-[#d4af37]/10 border-[#d4af37]/30 text-[#d4af37]' : 'glass ' }}">
                       <i class="fa-solid fa-filter"></i>
                       {{ __('Show All') }}
                   </button>
                   @foreach ($accountTypes as $accountType)
                       <button wire:click="selectAccountType({{ $accountType->id }})"
                           class="py-2.5 px-4 text-xs font-bold rounded-xl transition-all {{ $account_type == $accountType->id ? 'bg-[#d4af37]/10 border-[#d4af37]/30 text-[#d4af37]' : 'glass ' }}">
                           {{ $accountType->name }}
                       </button>
                   @endforeach
               </div>

           </div>
       </div>




       <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 w-full">

           @foreach ($accounts as $account)
               <div
                   class="glass rounded-[2.5rem] border border-theme overflow-hidden flex flex-col justify-between p-5 transition-all duration-300 hover:border-[var(--border-hover)] relative group">
                   <div>

                       <div class="flex justify-between items-start mb-4">
                           <div class="flex flex-col gap-1">
                               <h4 class="text-base font-bold t-heading group-hover:t-accent transition-colors">
                                   {{ $account->name }}</h4>
                               <span class="text-[10px] font-mono t-muted"> {{ __('Account Code') }} :
                                   #{{ $account->code }}</span>
                           </div>
                           <!-- كبسولة اللون الذهبي للتصنيف -->
                           <span
                               class="px-3 py-1 bg-accent/10 t-accent rounded-full text-[11px] font-bold border border-[var(--accent)]/15 flex items-center gap-1.5">
                               <span class="w-1.5 h-1.5 rounded-full bg-[var(--accent)]"></span>
                               {{ $account->accountType->name }}
                           </span>
                       </div>

                       <!-- بيانات الاتصال السريعة -->
                       <div class="flex items-center gap-2 mb-4 text-xs t-soft">

                           <span class="font-mono">{{ $account->phone }}</span>
                           <span class="t-muted">|</span>
                           <span>{{ $account->address }}</span>
                       </div>

                       <div class="grid grid-cols-2 gap-3 bg-card/50 p-3 rounded-2xl border border-theme/40 my-4">
                           <div class="text-right">
                               <span class="text-[10px] t-muted block mb-0.5">{{ __('Gold balance') }}</span>
                               <span class="text-sm font-bold font-mono text-red-400">0.00 {{ __('Gram') }}</span>
                           </div>
                           <div class="text-right border-r border-theme/60 pr-3">
                               <span class="text-[10px] t-muted block mb-0.5">{{ __('Cash balance') }}</span>
                               <span class="text-sm font-bold font-mono text-green-400">0.00 {{ __('EGP') }}</span>
                           </div>
                       </div>
                   </div>

                   <!-- شريط التحكم والعمليات الفوري في أسفل الكارت -->
                   <div class="mt-2 pt-4 border-t border-theme/60 flex items-center justify-between gap-2">

                       <div class="flex items-center gap-2">
                           <!-- زر كشف الحساب الفاخر -->
                           <button
                               class="p-2.5 rounded-xl bg-card border border-theme t-muted hover:t-heading hover:scale-105 transition-all shadow_btn"
                               title="كشف حساب مطول">
                               <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                       d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                   </path>
                               </svg>
                           </button>
                           <!-- زر الإجراءات الرئيسي السريع -->
                           <button
                               class="px-4 py-2 text-xs font-bold rounded-xl gold-gradient t-light hover:scale-[1.02] transition-all text-center">
                               إجراء حركة
                           </button>
                       </div>
                   </div>
               </div>
           @endforeach

       </div>
   </div>
   <br>
