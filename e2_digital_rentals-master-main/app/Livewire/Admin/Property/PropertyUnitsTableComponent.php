<?php

namespace App\Livewire\Admin\Property;

use App\Models\House;
use Illuminate\Contracts\View\Factory;
use Illuminate\Foundation\Application;
use Illuminate\View\View;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class PropertyUnitsTableComponent extends Component
{
    use WithPagination;


    public $propertyId;

    public function render(): Application|Factory|\Illuminate\Contracts\View\View|View
    {

        $units = House::where('property_id', $this->propertyId)
            ->with('lease.tenant')
            ->paginate(10);
        return view('livewire.admin.property.property-units-table-component', ['units' => $units]);
    }
}
