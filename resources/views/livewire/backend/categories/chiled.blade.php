<div class="space-y-4">
    <div class="flex items-center gap-2">
        <span class="w-2 h-2 rounded-full bg-blue-500"></span>
        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest">
            {{ __('Sub Categories') }}
        </h3>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6">
        @forelse($subCategories as $sub)
            <div class="glass rounded-[2.5rem] overflow-hidden group relative transition-all duration-500 border border-white/5"
                wire:key="sub-{{ $sub->id }}">
                <div class="h-64 overflow-hidden relative">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#050505] via-[#050505]/20 to-transparent z-10">
                    </div>
                    <img src="{{ $sub->image ? asset('storage/' . $sub->image) : 'https://images.unsplash.com/photo-1605100804763-247f67b3557e?auto=format&fit=crop&q=80&w=400' }}"
                        class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute bottom-6 right-6 z-20">
                        <h3 class="text-2xl font-bold text-white">{{ $sub->name }}</h3>
                    </div>
                    <div class="absolute top-4 right-4 z-20 flex gap-2">
                        <span
                            class="glass backdrop-blur-md t-heading text-[10px] px-3 py-1.5 rounded-full border border-[#d4af37]/30 font-bold">{{ $sub->parent->name }}</span>
                    </div>
                    @if ($sub->is_active)
                        <span
                            class="absolute top-4 left-4 z-20 glass backdrop-blur-md text-green-600 text-[10px] px-3 py-1.5 rounded-full border border-green-500/30 font-bold">نشط</span>
                    @else
                        <span
                            class="absolute top-4 left-4 z-20 glass  backdrop-blur-md text-red-600 text-[10px] px-3 py-1.5 rounded-full border border-red-500/30 font-bold">غير
                            نشط</span>
                    @endif
                </div>
                <div class="p-6 transition-all group-hover:bg-[#d4af37]/5">
                    <p class="text-gray-500 text-xs leading-relaxed mb-6 line-clamp-2">
                        {{ $sub->description ?? __('No description') }}</p>
                    <div class="flex gap-2">
                        @livewire('switcher', ['model' => $sub, 'field' => 'is_active', 'dispatchName' => 'categoriesIndexUpdated'], key('switch-' . $sub->id))
                        <button wire:click="editParent({{ $sub->id }} ,'chiled')"
                            class="flex-1 py-3 rounded-2xl text-[11px] font-bold transition-all border btn-edit">{{ __('Edit') }}</button>
                        <button onclick="confirmDelete({{ $sub->id }}, 'deleteParent')"
                            class="w-12 h-12 flex items-center justify-center rounded-2xl transition-all border btn-delete">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                </path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        @empty
        @endforelse
        @if ($selectedParent)
            <button wire:click="openModal('chiled',{{ $selectedParent }})"
                class="border-2 border-dashed border-white/5 rounded-[2.5rem] flex flex-col items-center justify-center min-h-[400px] group hover:border-[#d4af37]/30 hover:bg-[#d4af37]/5 transition-all">
                <div
                    class="w-16 h-16 rounded-full bg-white/5 flex items-center justify-center text-gray-500 group-hover:scale-110 group-hover:text-[#d4af37] transition-all">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                </div>
                <p class="mt-4 text-gray-500 font-bold group-hover:text-[#d4af37] transition-all">
                    {{ __('Add New Sub Category') }}
                </p>
                <p class="text-[10px] text-gray-600 mt-1 group-hover:text-[#d4af39] transition-all">
                    {{ __('Attach a new caliber or type to a main section') }}</p>
            </button>
        @endif

    </div>
</div>
