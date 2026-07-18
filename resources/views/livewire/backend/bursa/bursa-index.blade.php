<div>
    <div wire:poll.900s="fetchPrices" class="flex-1 overflow-y-auto custom-scrollbar pr-1 flex flex-col justify-between">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            @forelse ($source as $key => $item)
            <div class="glass p-8 rounded-[2.5rem] relative overflow-hidden group hover:border-[#d4af37]/30 transition-all duration-300">
                <div class="flex justify-between items-center mb-6">
                    <span class="text-md font-semibold t-muted">شاشه {{ $key }}</span>

                    <div class="flex items-center gap-2">
                        <span wire:loading class="text-xs bg-[#d4af37]/10 text-[#d4af37] px-2 py-1 rounded-full animate-pulse">تحديث...</span>

                        @if(($trends[$key] ?? 'stable') === 'up')
                        <span class="text-xs bg-green-500/10 text-green-400 px-3 py-1 rounded-full font-mono font-bold flex items-center gap-1 transition-all duration-300">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                            </svg>
                            صعود
                        </span>
                        @elseif(($trends[$key] ?? 'stable') === 'down')
                        <span class="text-xs  bg-red-500/10 text-red-400 px-3 py-1 rounded-full font-mono font-bold flex items-center gap-1 transition-all duration-300">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                            </svg>
                            هبوط
                        </span>
                        @else
                        <span class="text-xs bg-white/5 text-gray-400 px-3 py-1 rounded-full font-mono flex items-center transition-all duration-300">
                            مستقر
                        </span>
                        @endif
                    </div>
                </div>
                <div class="space-y-6">
                    <div>
                        <span class="text-xs t-muted block mb-1">سعر البيع الحالي</span>
                        <span wire:key="sale-{{ $key }}-{{ $item['sale_price'] }}" class="text-4xl lg:text-5xl font-bold tracking-tight t-heading font-mono transition-colors duration-500">
                            {{ number_format($item['sale_price'], 2) }}
                        </span>
                        <span class="text-xs text-[#d4af37] mr-1">{{ __('EGP') }}</span>
                    </div>
                    <div class="pt-4 border-t border-white/5 flex justify-between items-center">
                        <div>
                            <span class="text-xs t-primary block">سعر الشراء</span>
                            <span wire:key="purchase-{{ $key }}-{{ $item['purchase_price'] }}" class="text-xl font-bold t-muted font-mono transition-colors duration-500">
                                {{ number_format($item['purchase_price'], 2) }}
                            </span>
                        </div>
                        <div class="text-left">
                            <span class="text-xs t-primary block">السعر الأساسي</span>
                            <span wire:key="main-{{ $key }}-{{ $item['main_price'] }}" class="text-sm t-muted font-mono transition-colors duration-500">
                                {{ number_format($item['main_price'], 2) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>


            @empty
            <div class="col-span-3 text-center t-primary py-10">
                جاري تحميل الأسعار...
            </div>
            @endforelse


            <div class="glass p-8 rounded-[2.5rem] relative overflow-hidden group hover:border-[#d4af37]/30 transition-all duration-300">
                <div class="flex justify-between items-center mb-6">
                    <span class="text-md font-semibold t-muted"> {{ __('Gold Pound Price') }}</span>
                </div>
                <div class="space-y-6">
                    <div>
                        {{-- <span class="text-xs t-muted block mb-1">سعر البيع الحالي</span> --}}
                        <span wire:key="sale-{{ $one_pound }}" class="text-4xl lg:text-5xl font-bold tracking-tight t-heading font-mono transition-colors duration-500">
                            {{ number_format($one_pound, 2) }}
                        </span>
                        <span class="text-xs text-[#d4af37] mr-1">{{ __('EGP') }}</span>
                    </div>

                </div>
            </div>

        </div>
    </div>






    <div wire:target="fetchPrices" wire:loading.class="!bg-[#d4af37]/10 !border-[#d4af37]/30 shadow-[0_0_20px_rgba(212,175,55,0.15)]" class="glass p-6 rounded-[2rem] grid grid-cols-1 md:grid-cols-3 gap-6 items-center text-sm mb-4 transition-all duration-700 ease-in-out">

        <div class="flex items-center gap-3">
            <span class="text-gray-500">سعر الشاشه</span>
            <span class="font-mono font-bold t-primary text-base">{{ number_format($screen_now, 2) }} {{ __('EGP') }}</span>
        </div>

        <div class="flex items-center gap-3 md:justify-center">
            <span class="text-gray-500">سعر الدولار </span>
            <span class="font-mono font-bold text-[#d4af37] text-base">{{ number_format($usd_price, 2) }} {{ __('EGP') }}</span>
        </div>

        <div class="text-gray-400 font-mono text-left text-xs">
            {{ __('Last update') }}:
            <span wire:target="fetchPrices" wire:loading.class="animate-pulse text-[#d4af37]" class="text-green-500 font-bold transition-colors duration-300">
                {{ $updated_now }}
            </span>
        </div>

    </div>

</div>
