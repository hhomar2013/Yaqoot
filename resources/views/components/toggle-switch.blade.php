@props(['id', 'status' => false, 'model' => null, 'action' => 'toggleStatus'])

<div {{ $attributes->merge(['class' => 'relative inline-flex items-center cursor-pointer group']) }}>
    <!-- Input التفاعل -->
    <input type="checkbox"
        @if ($model) wire:model.live="{{ $model }}" @else wire:click="{{ $action }}({{ $id }})" @endif
        {{ $status ? 'checked' : '' }} class="sr-only peer">

    <!-- شكل السويتش المصمم -->
    <div
        class="w-11 h-6 bg-white/10 peer-focus:outline-none rounded-full peer 
                peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full 
                peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] 
                after:start-[2px] after:bg-gray-500 peer-checked:after:bg-black 
                after:rounded-full after:h-5 after:w-5 after:transition-all 
                peer-checked:bg-[#d4af37] border border-white/5 peer-checked:border-[#d4af37]/50 
                backdrop-blur-md shadow-lg transition-all duration-300">
    </div>

    <!-- نص الحالة التفاعلي -->
    <span
        class="mr-3 text-[10px] font-bold transition-all duration-300 opacity-0 group-hover:opacity-100 {{ $status ? 'text-[#d4af37]' : 'text-gray-500' }}">
        {{ $status ? __('Active') : __('Inactive') }}
    </span>
</div>
