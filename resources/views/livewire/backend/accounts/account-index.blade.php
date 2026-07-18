<div>
    @if ($action == 'index')
        @include('livewire.backend.accounts.account-show')
    @elseif($action == 'create')
        @livewire('backend.accounts.create-account')
    @endif
</div>
