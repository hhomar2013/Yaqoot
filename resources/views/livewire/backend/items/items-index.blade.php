<div>
    @if ($action == 'index')
        @include('livewire.backend.items.show-items')
    @endif
    @if ($action == 'create')
        @livewire('backend.items.code-new-item')
    @endif
</div>
