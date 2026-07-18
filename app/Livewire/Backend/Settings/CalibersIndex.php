<?php
namespace App\Livewire\Backend\Settings;

use App\Helpers\WithPreviewHelper;
use App\Models\Calibers;
use Livewire\Component;
use Livewire\WithFileUploads;

class CalibersIndex extends Component
{
    use WithPreviewHelper, WithFileUploads;

    protected $listeners = ['caliberIndexUpdate' => '$refresh', 'deleteCaliber' => 'delete'];
    public $showModal = false;
    public string $nameAr = '';
    public string $nameEn = '';
    public bool $isEdit = false;
    public float $valuePound = 0.0;
    public int $caliberId;
    public function openModal()
    {
        $this->showModal = !$this->showModal;
    }
    public function closeModal()
    {
        $this->reset('nameAr', 'nameEn', 'isEdit', 'valuePound');
        $this->openModal();
    }

    public $rules = [
        'nameAr' => 'required',
        'nameEn' => 'required',
        'valuePound' => 'numeric',
    ];

    public function saveCaliber()
    {
        $this->validate();
        try {
            Calibers::query()->create([
                'name' => [
                    'ar' => $this->nameAr,
                    'en' => $this->nameEn,
                ],
                'value' => $this->valuePound ?? 0.0,
            ]);

            $this->dispatch('success', message: __('Done saved successfully'));
            $this->closeModal();
        } catch (\Throwable $th) {
            $this->dispatch('error', message: __('Error in your action!!') . ' ' . $th->__toString());
        }
    }

    public function edit($id = '')
    {
        $caliber = Calibers::query()->findOrFail($id);
        $this->caliberId = $caliber->id;
        $this->nameAr = $caliber->getTranslation('name', 'ar');
        $this->nameEn = $caliber->getTranslation('name', 'en');
        $this->valuePound = $caliber->value;
        $this->isEdit = true;
        $this->openModal();
    }

    public function updateCaliber()
    {
        if ($this->caliberId) {
            try {
                $this->validate();
                Calibers::query()
                    ->find($this->caliberId)
                    ->update([
                        'name' => [
                            'ar' => $this->nameAr,
                            'en' => $this->nameEn,
                        ],
                        'value' => $this->valuePound ?? 0.0,
                    ]);

                $this->dispatch('success', message: __('Done Updated successfully'));
                $this->closeModal();
            } catch (\Throwable $th) {
                $this->dispatch('error', message: __('Error in your action!!') . ' ' . $th->__toString());
            }
        }
    }

    public function delete($id)
    {
        try {
            $caliber = Calibers::query()->find($id);
            if ($caliber) {
                $caliber->delete();
                $this->dispatch('success', message: __('Done Deleted successfully'));
            }
        } catch (\Throwable $th) {
            $this->dispatch('error', message: __('Error in your action!!') . ' ' . $th->__toString());
        }
    }

    public function submit()
    {
        $this->isEdit ? $this->updateCaliber() : $this->saveCaliber();
    }
    public function render()
    {
        $calibers = Calibers::query()->get();

        return view('livewire.backend.settings.calibers-index', ['calibers' => $calibers]);
    }
}
