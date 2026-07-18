@props(['method', 'icon' => '+', 'text' => null])

<button wire:click="{{ $method }}"
    class="gold-gradient shadow_btn px-4 py-3 rounded-2xl font-bold flex items-center justify-center gap-2 hover:scale-[1.03] active:scale-95 transition-all duration-300 cursor-pointer text-sm t-light">

    @if ($icon === '+')
        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path>
        </svg>
    @elseif ($icon)
        {!! $icon !!}
    @endif

    @if ($text)
        <span>{{ $text }}</span>
    @endif
</button>
