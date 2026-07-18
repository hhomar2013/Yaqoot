<?php

namespace App\Livewire\Backend\Accounts;

use App\Core\Contracts\ComponentInterface;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\Attributes\Computed;
use App\Models\AccountTypes as AccountTypesTable;

class AccountTypes extends Component implements ComponentInterface
{

    #[Layout('backend.layouts.cp')]
    protected $listeners = [
        'accountTypeIndexUpdate' => '$refresh',
        'deleteAccountType' => 'delete',
    ];
    public $name_ar, $name_en, $color, $atId;
    public $is_active = false;

    #[Computed]
    public function accountTypes()
    {
        return AccountTypesTable::latest()->get();
    } // get accountTypes Method 


    public function submit(): void
    {
        if ($this->atId) {
            $this->update();
        } else {
            $this->save();
        }
    } //submit Method

    public function save(): void
    {
        $this->validate([
            'name_ar' => 'required|string',
            'name_en' => 'required|string',
        ]);
        AccountTypesTable::query()->create(
            [
                'name' => [
                    'ar' => $this->name_ar,
                    'en' => $this->name_en,
                ],
            ]
        );
        $this->dispatch('success', message: __('Done Saved successfully'));
        $this->reset();

    } //save Method

    public function edit($id): void
    {
        $account_type = AccountTypesTable::query()->find($id);
        $this->atId = $account_type->id;
        $this->name_ar = $account_type->getTranslation('name', 'ar');
        $this->name_en = $account_type->getTranslation('name', 'en');

    } //edit Method

    public function update(): void
    {
        $this->validate([
            'name_ar' => 'required|string',
            'name_en' => 'required|string',
        ]);
        $account_type = AccountTypesTable::query()->find($this->atId);
        $account_type->update(
            [
                'name' => [
                    'ar' => $this->name_ar,
                    'en' => $this->name_en,
                ],
            ]
        );
        $this->dispatch('success', message: __('Done Updated successfully'));
        $this->cancel();
    } //update Method

    public function delete($id): void
    {
        $type = AccountTypesTable::query()->find($id);
        if ($type) {
            $type->delete();
            $this->dispatch('success', __('Done deleted successfully'));
        }
        $this->cancel();
    } //delete Method


    public function cancel(): void
    {
        $this->reset('name_ar', 'name_en', 'atId');
        $this->resetValidation();
    } // Cancel Method

    public function render()
    {
        $account_types = $this->accountTypes();
        return view('livewire.backend.accounts.account-types', compact('account_types'));
    } //render Method
}
