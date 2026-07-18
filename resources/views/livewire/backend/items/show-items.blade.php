<div class="flex flex-col gap-6 animate-in fade-in duration-700">

    <!-- Header & Actions -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-3xl font-bold">{{ __('Items list') }}</h2>
            <p class="text-gray-500 text-sm">{{ __('Manage and track jewelry and parts inventory') }}</p>
        </div>
        <div class="flex gap-3">
            {{-- <button
                class="px-6 py-3 glass t-primary hover:bg-primary hover:text-white rounded-2xl flex items-center gap-2 transition-all">
                <i class="fa-solid fa-file-excel"></i>
                {{ __('Export Excel') }}
            </button> --}}
            <x-button-add method="goto('create')" text="{{ __('Add new item') }}" />
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="glass p-4 rounded-[2rem] border border-white/5 flex flex-wrap gap-4 items-center">
        <div class="flex-1 min-w-[250px] relative">
            <span class="absolute right-4 top-3.5 text-gray-500">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </span>
            <input type="text" placeholder="{{ __('Search') }}" wire:model.live.debounce.300ms="search"
                class="w-full bg-white/5 border border-white/10 rounded-xl py-3 pr-12 pl-4 focus:outline-none focus:border-[#d4af37]/50 transition-all text-sm">
        </div>


        <select wire:model.live.debounce.300ms="brand_id"
            class="glass bg-[#0a0a0a] border border-white/10 rounded-xl px-6 py-3 text-sm focus:outline-none focus:border-[#d4af37]/50">
            <option value="null">{{ __('All Brands') }}</option>
            @foreach ($brands as $brand)
                <option value="{{ $brand->id }}">{{ $brand->name }}</option>
            @endforeach
        </select>
        <select wire:model.live.debounce.300ms="caliber_id"
            class="glass bg-[#0a0a0a] border border-white/10 rounded-xl px-6 py-3 text-sm focus:outline-none focus:border-[#d4af37]/50">
            <option value="null">{{ __('All Calibers') }}</option>
            @foreach ($calibers as $caliber)
                <option value="{{ $caliber->id }}">{{ $caliber->name }}</option>
            @endforeach
        </select>

        <select wire:model.live.debounce.300ms="category_id"
            class="glass bg-[#0a0a0a] border border-white/10 rounded-xl px-6 py-3 text-sm focus:outline-none focus:border-[#d4af37]/50">
            <option value="null">{{ __('All Categories') }}</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    <!-- Items Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

        <!-- Item Card 1 -->
        @forelse($items as $item)
            <div
                class="glass rounded-[2.5rem] border border-white/5 overflow-hidden group hover:border-[#d4af37]/30 transition-all duration-500">
                <div class="relative h-64 bg-white/2 overflow-hidden">
                    <img src="{{ $item->image ? asset('storage/' . $item->image) : 'https://images.unsplash.com/photo-1605100804763-247f67b3557e?auto=format&fit=crop&q=80&w=400' }}"
                        class="w-full h-full object-fill transform group-hover:scale-110 transition-transform duration-700">
                    <div
                        class="absolute top-4 right-4 bg-black/60 backdrop-blur-md px-3 py-1 rounded-full text-[10px] text-[#d4af37] border border-[#d4af37]/30 font-bold">
                        {{ $item->caliber->name }}
                    </div>
                    <div
                        class="absolute top-4 left-4 bg-black/60 backdrop-blur-md px-3 py-1 rounded-full text-[10px] text-[#d4af37] border border-[#d4af37]/30 font-bold">
                        #-{{ $item->sku }}
                    </div>
                </div>

                <div class="p-6 space-y-4">
                    <div class="flex justify-between items-start">
                        <div>
                            <h4 class="font-bold text-lg group-hover:text-[#d4af37] transition-colors">
                                {{ $item->name }}
                            </h4>
                            <p class="text-xs text-gray-500"> {{ $item->category->name }}
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="bg-white/2 p-3 rounded-2xl border border-white/5 text-center">
                            <p class="text-[10px] text-gray-500 mb-1">{{ __('Weight') }}</p>
                            <p class="text-sm font-mono font-bold ">{{ $item->weight }} <span
                                    class="text-[10px] text-gray-500">{{ __('Gram') }}</span></p>
                        </div>
                        <div class="bg-white/2 p-3 rounded-2xl border border-white/5 text-center">
                            <p class="text-[10px] text-gray-500 mb-1">{{ __('Brand') }}</p>
                            <p class="text-sm font-mono font-bold text-[#d4af37]">{{ $item->brand->name }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-2">
                        <div class="flex flex-col">
                            <span class="text-[10px] text-gray-500">{{ __('Store quantity') }}</span>
                            <span class="text-xs font-bold text-green-500">{{ $item->quantity }}</span>
                        </div>
                        <div class="flex items-center gap-2">

                            @livewire('switcher', ['model' => $item, 'field' => 'is_active', 'dispatchName' => '$refresh'], key('switch-' . $item->id))


                            <button wire:click.prevent="edit({{ $item->id }})" type="button"
                                class="w-10 h-10 rounded-xl btn-edit cursor-pointer bg-white/5 flex items-center justify-center hover:bg-[#d4af37] hover:text-black transition-all">
                                <i class="fas fa-pencil w-5 h-5"></i>
                            </button>

                            <button onclick="confirmDelete({{ $item->id }} ,'delete-item')"
                                class="w-10 h-10 rounded-xl bg-white/5 btn-delete cursor-pointer flex items-center justify-center  transition-all">
                                <i class="fas fa-trash w-5 h-5"></i>
                            </button>
                        </div>

                    </div>
                </div>
            </div>
        @empty
            <div wire:click.prevent="goto('create')"
                class="border-2 border-dashed border-white/10 rounded-[2.5rem] flex flex-col items-center justify-center p-8 hover:border-[#d4af37]/50 hover:bg-[#d4af37]/5 transition-all group cursor-pointer">
                <div
                    class="w-16 h-16 rounded-full bg-white/5 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <svg class="w-8 h-8 text-gray-600 group-hover:text-[#d4af37]" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                </div>
                <p class="text-gray-500 font-bold group-hover:text-[#d4af37]">{{ __('Add new item') }}</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    {{-- <div class="flex items-center justify-end gap-2 mt-8">
        {{ $items->links() }}
    </div> --}}
</div>
