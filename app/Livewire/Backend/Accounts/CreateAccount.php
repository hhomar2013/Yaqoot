<?php

namespace App\Livewire\Backend\Accounts;

use App\Core\Contracts\ComponentInterface;
use App\Core\DTOs\backend\createAcoountDTO;
use App\Core\Services\backend\accountService;
use App\Models\Accounts;
use App\Models\AccountTypes;
use Livewire\Attributes\Layout;
use Livewire\Component;

class CreateAccount extends Component implements ComponentInterface
{

    // #[Layout('backend.layouts.cp')]


    public $account_type = -1;
    public $selected_account_type;
    public string $name_ar;
    public string $name_en;
    public string $phone;
    public string $address;
    public int $atId;
    public $isEdit = false;
    public AccountIndex $accountIndex;

    // public function mount(AccountIndex $accountIndex)
    // {
    //     $this->accountIndex = $accountIndex;
    // }

    public function submit(): void
    {
        $this->isEdit ? $this->update() : $this->save();
    }


    public function save(): void
    {
        $this->validate([
            'name_ar' => 'required',
            'name_en' => 'required',
            'account_type' => 'required',
        ]);
        $accountService = new accountService();
        $dto = $this->toDTO();
        $account = $accountService->createAccount($dto);
        $this->dispatch('success', message: __('Done saved successfully'));
        $this->dispatch('account-refreshed');
        $this->cancel();


    }
    public function edit($id): void
    {
        $account = Accounts::query()->find($id);

        if ($account) {
            $this->isEdit = true;
            $this->atId = $account->id;
            $this->name_ar = $account->getTranslation('name', 'ar');
            $this->name_en = $account->getTranslation('name', 'en');
            $this->phone = $account->phone;
            $this->address = $account->address;
            $this->account_type = $account->account_type_id;
        }
    }
    public function update(): void
    {
    }

    #[On('delete-account')]
    public function delete($id): void
    {
    }
    public function cancel(): void
    {
        $this->dispatch('close-account-create', action: 'index');
    }

    public function toDTO(): createAcoountDTO
    {
        $code = 'ACC-' . rand(1111, 9999);
        return new createAcoountDTO(
            name_ar: $this->name_ar,
            name_en: $this->name_en,
            code: $code,
            phone: $this->phone,
            address: $this->address,
            account_type: $this->account_type
        );
    }

    public function render()
    {
        $accountTypes = AccountTypes::all();
        return view('livewire.backend.accounts.create-account', [
            'accountTypes' => $accountTypes,
        ])->title(__('Create Account'));
    }
}
