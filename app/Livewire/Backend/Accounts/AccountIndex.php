<?php

namespace App\Livewire\Backend\Accounts;

use App\Core\Repositories\backend\AccountRepository;
use App\Models\Accounts;
use App\Models\AccountTypes;

use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;

class AccountIndex extends Component
{
    #[Layout('backend.layouts.cp')]

    #[Url(history: true)]
    public $action = 'index';
    public $account_type = '';
    public $search = '';
    public function createAccount()
    {
        $this->action = 'create';
    }

    public function selectAccountType($value)
    {

        $this->account_type = $value;

    }

    #[On('close-account-create')]
    public function cancel($action)
    {
        $this->action = $action;
    }

    #[On('account-refreshed')]
    public function render(AccountRepository $AccountRepository)
    {
        $accountTypes = AccountTypes::query()->get();
        $accounts = $AccountRepository->searchAndGet($this->search, $this->account_type);
        return view('livewire.backend.accounts.account-index', [
            'accounts' => $accounts,
            'accountTypes' => $accountTypes
        ])->title(__('Merchant accounts'));
    }
}
