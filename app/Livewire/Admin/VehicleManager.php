<?php

namespace App\Livewire\Admin;

use App\Models\Vehicle;
use Flux\Flux;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Hash;
use Exception;
use Illuminate\Support\Facades\DB;

class VehicleManager extends Component
{
    use WithPagination;

    public $search = '';

    // Create form
    public $type = '';
    public $name = '';
    public $registration_number = '';
    public $availability_status = 'active';

    // Edit form
    public $editingVehicleId = null;
    public $editType = '';
    public $editName = '';
    public $editRegistrationNumber = '';
    public $editAvailabilityStatus = '';

    protected $queryString = ['search'];

    protected function rules()
    {
        return [
            'type' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'registration_number' => 'required|string|max:255|unique:vehicles,registration_number',
            'availability_status' => 'required|in:active,inactive',
        ];
    }

    protected function editRules()
    {
        return [
            'editType' => 'required|string|max:255',
            'editName' => 'required|string|max:255',
            'editRegistrationNumber' => 'nullable|string|max:255|unique:vehicles,registration_number,' . $this->editingVehicleId,
            'editAvailabilityStatus' => 'required|in:active,inactive',
        ];
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $vehicles = Vehicle::query()
            ->when($this->search, function ($query) {
                $query->search($this->search);
            })
            ->withCount('deliveryPersonnels')
            ->latest()
            ->paginate(10);

        return view('livewire.admin.vehicle-manager', [
            'vehicles' => $vehicles,
        ]);
    }

    public function create()
    {
        $this->validate();

        DB::beginTransaction();
        try {
            Vehicle::create([
                'type' => $this->type,
                'name' => $this->name,
                'registration_number' => encrypt($this->registration_number), 
                'availability_status' => $this->availability_status,
            ]);

            DB::commit();

            $this->reset(['type', 'name', 'registration_number']);
            $this->availability_status = 'active';

            Flux::modal('create-vehicle')->close();
            
            $this->dispatch('swal:success', message: 'Vehicle created successfully!');
        } catch (Exception $e) {
            DB::rollBack();
            $this->dispatch('swal:error', message: 'Failed to create vehicle. Please try again.');
        }
    }

    public function editVehicle($vehicleId)
    {
        try {
            $vehicle = Vehicle::findOrFail($vehicleId);

            $this->editingVehicleId = $vehicle->id;
            $this->editType = $vehicle->type;
            $this->editName = $vehicle->name;
            $this->editRegistrationNumber = ''; // Don't show encrypted value
            $this->editAvailabilityStatus = $vehicle->availability_status;
            
            Flux::modal('edit-vehicle')->show();
        } catch (Exception $e) {
            $this->dispatch('swal:error', message: 'Vehicle not found.');
        }
    }

    public function update()
    {
        $this->validate($this->editRules());

        DB::beginTransaction();
        try {
            $vehicle = Vehicle::findOrFail($this->editingVehicleId);

            $data = [
                'type' => $this->editType,
                'name' => $this->editName,
                'availability_status' => $this->editAvailabilityStatus,
            ];

            // Only update registration number if provided
            if (!empty($this->editRegistrationNumber)) {
                $data['registration_number'] = encrypt($this->editRegistrationNumber);
            }

            $vehicle->update($data);

            DB::commit();

            $this->reset(['editingVehicleId', 'editType', 'editName', 'editRegistrationNumber', 'editAvailabilityStatus']);
            
            Flux::modal('edit-vehicle')->close();
            
            $this->dispatch('swal:success', message: 'Vehicle updated successfully!');
        } catch (Exception $e) {
            DB::rollBack();
            $this->dispatch('swal:error', message: 'Failed to update vehicle. Please try again.');
        }
    }

    public function delete($id)
    {
        DB::beginTransaction();
        try {
            $vehicle = Vehicle::findOrFail($id);

            if ($vehicle->isAssigned()) {
                $this->dispatch('swal:error', message: 'Cannot delete vehicle that is assigned to delivery personnel.');
                return;
            }

            $vehicle->delete();

            DB::commit();

            $this->dispatch('swal:success', message: 'Vehicle deleted successfully!');
        } catch (Exception $e) {
            DB::rollBack();
            $this->dispatch('swal:error', message: 'Failed to delete vehicle. Please try again.');
        }
    }
}