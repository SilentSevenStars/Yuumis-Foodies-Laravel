<?php

namespace App\Livewire\Admin;

use App\Models\DeliveryPersonnel;
use App\Models\Vehicle;
use App\Models\User;
use Flux\Flux;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DeliveryPersonnelManager extends Component
{
    use WithPagination, WithFileUploads;

    public $search = '';
    public $statusFilter = '';

    // Create form fields
    public $first_name = '';
    public $middle_name = '';
    public $last_name = '';
    public $contact_number = '';
    public $address = '';
    public $image;
    public $availability_status = 'active';
    public $vehicle_id = '';
    public $email = '';
    public $password = '';
    public $password_confirmation = '';

    // Edit form fields
    public $editingPersonnelId = null;
    public $editFirstName = '';
    public $editMiddleName = '';
    public $editLastName = '';
    public $editContactNumber = '';
    public $editAddress = '';
    public $editImage;
    public $editExistingImage = '';
    public $editAvailabilityStatus = '';
    public $editVehicleId = '';

    protected $queryString = ['search', 'statusFilter'];

    protected function rules()
    {
        return [
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'contact_number' => 'required|string|max:11',
            'address' => 'required|string|max:255',
            'availability_status' => 'required|in:active,inactive,archieve',
            'vehicle_id' => 'required|exists:vehicles,id',
            'image' => 'nullable|image|max:2048', // Changed to nullable, will validate separately
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'password_confirmation' => 'required',
        ];
    }

    protected function editRules()
    {
        return [
            'editFirstName' => 'required|string|max:255',
            'editMiddleName' => 'nullable|string|max:255',
            'editLastName' => 'required|string|max:255',
            'editContactNumber' => 'required|string|max:11',
            'editAddress' => 'required|string|max:255',
            'editAvailabilityStatus' => 'required|in:active,inactive,archieve',
            'editVehicleId' => 'required|exists:vehicles,id',
            'editImage' => 'nullable|image|max:2048',
        ];
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function render()
    {
        $personnels = DeliveryPersonnel::query()
            ->with(['user', 'vehicle'])
            ->when($this->search, function ($query) {
                $query->search($this->search);
            })
            ->when($this->statusFilter, function ($query) {
                $query->where('availability_status', $this->statusFilter);
            })
            ->withCount('orders')
            ->latest()
            ->paginate(10);

        $vehicles = Vehicle::where('availability_status', 'active')->get();

        return view('livewire.admin.delivery-personnel-manager', [
            'personnels' => $personnels,
            'vehicles' => $vehicles,
        ]);
    }

    public function create()
    {
        // First validate everything except the image
        $this->validate([
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'contact_number' => 'required|string|max:11',
            'address' => 'required|string|max:255',
            'availability_status' => 'required|in:active,inactive,archieve',
            'vehicle_id' => 'required|exists:vehicles,id',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'password_confirmation' => 'required',
        ]);

        // Then validate the image separately with a more specific check
        $this->validate([
            'image' => 'required|image|max:2048',
        ]);

        // Generate name from first, middle initial, and last name
        $name = $this->first_name;
        if ($this->middle_name) {
            $name .= ' ' . substr($this->middle_name, 0, 1) . '.';
        }
        $name .= ' ' . $this->last_name;

        // Create user first
        $user = User::create([
            'name' => $name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
        ]);

        // Assign Delivery Personnel role
        $user->assignRole('Delivery Personnel');

        // Upload image
        $imagePath = $this->image->store('delivery-personnel', 'public');

        // Create delivery personnel
        DeliveryPersonnel::create([
            'first_name' => $this->first_name,
            'middle_name' => $this->middle_name,
            'last_name' => $this->last_name,
            'contact_number' => $this->contact_number,
            'address' => $this->address,
            'image' => $imagePath,
            'availability_status' => $this->availability_status,
            'vehicle_id' => $this->vehicle_id,
            'user_id' => $user->id,
        ]);

        Flux::modal('create-personnel')->close();
        $this->resetCreateForm();
        session()->flash('success', 'Delivery personnel created successfully.');
    }

    public function editPersonnel($personnelId)
    {
        $personnel = DeliveryPersonnel::findOrFail($personnelId);

        $this->editingPersonnelId = $personnel->id;
        $this->editFirstName = $personnel->first_name;
        $this->editMiddleName = $personnel->middle_name;
        $this->editLastName = $personnel->last_name;
        $this->editContactNumber = $personnel->contact_number;
        $this->editAddress = $personnel->address;
        $this->editExistingImage = $personnel->image;
        $this->editAvailabilityStatus = $personnel->availability_status;
        $this->editVehicleId = $personnel->vehicle_id;
    }

    public function update()
    {
        $this->validate($this->editRules());

        $personnel = DeliveryPersonnel::findOrFail($this->editingPersonnelId);

        $data = [
            'first_name' => $this->editFirstName,
            'middle_name' => $this->editMiddleName,
            'last_name' => $this->editLastName,
            'contact_number' => $this->editContactNumber,
            'address' => $this->editAddress,
            'availability_status' => $this->editAvailabilityStatus,
            'vehicle_id' => $this->editVehicleId,
        ];

        // Handle image upload
        if ($this->editImage) {
            if ($personnel->image) {
                Storage::disk('public')->delete($personnel->image);
            }
            $data['image'] = $this->editImage->store('delivery-personnel', 'public');
        }

        $personnel->update($data);

        // Update user name
        $name = $this->editFirstName;
        if ($this->editMiddleName) {
            $name .= ' ' . substr($this->editMiddleName, 0, 1) . '.';
        }
        $name .= ' ' . $this->editLastName;

        $personnel->user->update(['name' => $name]);

        Flux::modal('edit-personnel-' . $this->editingPersonnelId)->close();
        $this->resetEditForm();
        session()->flash('success', 'Delivery personnel updated successfully.');
    }

    public function delete($id)
    {
        $personnel = DeliveryPersonnel::findOrFail($id);

        // Delete image
        if ($personnel->image) {
            Storage::disk('public')->delete($personnel->image);
        }

        // Delete associated user
        $personnel->user->delete();

        $personnel->delete();

        session()->flash('success', 'Delivery personnel deleted successfully.');
    }

    private function resetCreateForm()
    {
        $this->first_name = '';
        $this->middle_name = '';
        $this->last_name = '';
        $this->contact_number = '';
        $this->address = '';
        $this->image = null;
        $this->availability_status = 'active';
        $this->vehicle_id = '';
        $this->email = '';
        $this->password = '';
        $this->password_confirmation = '';
        $this->resetValidation();
    }

    private function resetEditForm()
    {
        $this->editingPersonnelId = null;
        $this->editFirstName = '';
        $this->editMiddleName = '';
        $this->editLastName = '';
        $this->editContactNumber = '';
        $this->editAddress = '';
        $this->editImage = null;
        $this->editExistingImage = '';
        $this->editAvailabilityStatus = '';
        $this->editVehicleId = '';
        $this->resetValidation();
    }
}
