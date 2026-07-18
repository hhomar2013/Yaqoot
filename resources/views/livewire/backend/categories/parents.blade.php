<div class="w-full bg-white/[0.02] border border-white/5 rounded-[2.5rem] p-6">
    <div class="flex items-center gap-2 mb-4">
        <span class="w-2 h-2 rounded-full bg-[#d4af37]"></span>
        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest">
            {{ __('Main Categories') }}
        </h3>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-2 lg:grid-cols-4 xl:grid-cols-4 2xl:grid-cols-8 gap-2.5">
        <button wire:click="selectParent(null)"
            class="w-full text-center py-2.5 rounded-xl font-bold text-xs transition-all duration-300 cursor-pointer border whitespace-nowrap truncate
                        {{ is_null($selectedParent) ? 'bg-[#d4af37] border-[#d4af37]/30 text-white' : 'glass' }}">
            {{ __('Show All') }}
        </button>

        @foreach ($parents as $parent)
            <div class="group/item flex items-center justify-between p-1.5 rounded-xl border  transition-all duration-300 relative
                            {{ $selectedParent == $parent->id ? 'bg-[#d4af37]/10 border-[#d4af37]/30 text-[#d4af37]' : 'glass ' }}"
                wire:key="parent-grid-{{ $parent->id }}">
                @livewire('switcher', ['model' => $parent, 'field' => 'is_active', 'dispatchName' => 'categoriesIndexUpdated'], key('switch-' . $parent->id))

                <button wire:click="selectParent({{ $parent->id }})"
                    class="w-full text-center py-1.5 px-0.5 font-bold text-xs truncate cursor-pointer pl-6  ">
                    {{ $parent->name }}
                </button>

                <div
                    class="absolute left-1.5 flex items-center gap-0.5 opacity-0 group-hover/item:opacity-100 transition-opacity bg-black/90 rounded-lg p-0.5 backdrop-blur-sm z-10">
                    <button wire:click="editParent({{ $parent->id }})"
                        class="p-1 rounded hover:bg-white/10 text-gray-400 hover:text-[#d4af37]" title="تعديل">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                            </path>
                        </svg>
                    </button>
                    @if ($parent->children->count() < 1)
                        <button onclick="confirmDelete({{ $parent->id }}, 'deleteParent')"
                            class="p-1 rounded hover:bg-red-500/10 text-gray-500 hover:text-red-400" title="حذف">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                </path>
                            </svg>
                        </button>
                    @endif

                </div>
            </div>
        @endforeach
    </div>
</div>
