<?php

namespace App\Livewire;

use Illuminate\Database\Eloquent\Model;
use Livewire\Component;

class Switcher extends Component
{
    public Model $model;

    public string $field;

    public bool $status;

    public ?string $dispatchName;

    public function mount()
    {
        $this->status = (bool) $this->model->getAttribute($this->field);
    }

    public function updatedStatus($value)
    {
        $this->model->setAttribute($this->field, $value)->save();

        $this->dispatch($this->dispatchName ?? 'userMenuUpdated');
        $this->dispatch('notify', message: __('Done Successfully modified'));
    }

    public function render()
    {
        return view('livewire.switcher');
    }
}
