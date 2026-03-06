<?php

namespace App\Livewire\Admin\Property;

use App\Models\Property;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Attributes\On;
use Livewire\Component;

class SetUnitsCommissionComponent extends Component
{
    use LivewireAlert;

    public $property;

    public $commission;

    public function render(): \Illuminate\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\View\View
    {
        return view('livewire.admin.property.set-units-commission-component');
    }

    #[On('bulk-set-commission')]
    public function bulkSetCommission($id): void
    {
        $this->property = Property::with('houses')->findOrFail($id);

        $this->dispatch('openModal');
    }

    public function submit()
    {
        $this->validate([
            'commission' => 'required|numeric|min:0|max:99.99',
        ]);

        $this->property->houses->each(function ($house) {
            $house->commission = $this->commission;
            $house->save();
        });

        $this->dispatch('closeModal');

        $this->alert('success', 'Commission has been set successfully.');

    }
}
