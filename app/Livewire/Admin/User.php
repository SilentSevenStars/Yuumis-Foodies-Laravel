<?php

namespace App\Livewire\Admin;

use App\Models\User as ModelsUser;
use App\Models\Employee;
use Exception;
use Flux\Flux;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Spatie\Permission\Models\Role;

class User extends Component
{
    use WithPagination, WithFileUploads;

    public string $search = '';
    public string $first_name = '';
    public string $middle_name = '';
    public string $last_name = '';
    public string $email = '';
    public string $password = '';
    public string $confirm_password = '';
    public string $contact_number = '';
    public string $address = '';
    public $image;
    public $imagePreview;

    public $selectedRole = '';
    public $allRoles = [];
    public $user;
    public $employee;
    public $perPage = 10;
    public $roleFilter = '';

    protected $updatesQueryString = ['search', 'perPage', 'page', 'roleFilter'];

    protected function rules()
    {
        $userId = $this->user?->id;

        return [
            'first_name' => ['required', 'string', 'max:255'],
            'middle_name' => ['nullable', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,' . $userId],
            'password' => $userId ? ['nullable', 'min:6'] : ['required', 'min:6'],
            'confirm_password' => $userId ? ['nullable', 'same:password'] : ['required', 'same:password'],
            'contact_number' => ['required', 'regex:/^9\d{2} \d{3} \d{4}$/'],
            'address' => ['required', 'string', 'max:255'],
            'selectedRole' => ['required', 'in:Super Admin,Admin,Employee'],
            'image' => ['nullable', 'image', 'max:2048'],
        ];
    }

    protected $messages = [
        'contact_number.regex' => 'Contact number must be in format: 9XX XXX XXXX',
        'selectedRole.required' => 'Please select a role',
        'selectedRole.in' => 'Invalid role selected',
    ];

    public function mount()
    {
        $this->allRoles = Role::whereIn('name', ['Super Admin', 'Admin', 'Employee'])->get();
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedPerPage()
    {
        $this->resetPage();
    }

    public function updatedRoleFilter()
    {
        $this->resetPage();
    }

    public function updatedContactNumber($value)
    {
        // Remove any non-digit characters
        $cleaned = preg_replace('/\D/', '', $value);

        // Format: 9XX XXX XXXX
        if (strlen($cleaned) >= 1) {
            $formatted = substr($cleaned, 0, 3);
            if (strlen($cleaned) >= 4) {
                $formatted .= ' ' . substr($cleaned, 3, 3);
            }
            if (strlen($cleaned) >= 7) {
                $formatted .= ' ' . substr($cleaned, 6, 4);
            }
            $this->contact_number = $formatted;
        }
    }

    public function updatedImage()
    {
        $this->validate([
            'image' => 'image|max:2048',
        ]);

        $this->imagePreview = $this->image->temporaryUrl();
    }

    private function generateFullName(): string
    {
        if ($this->middle_name) {
            $middleInitial = strtoupper(substr($this->middle_name, 0, 1)) . '.';
            return "{$this->first_name} {$middleInitial} {$this->last_name}";
        }
        return "{$this->first_name} {$this->last_name}";
    }

    public function create()
    {
        $this->validate();

        DB::beginTransaction();
        try {
            // Create user using ORM
            $user = ModelsUser::create([
                'name' => $this->generateFullName(),
                'email' => $this->email,
                'password' => $this->password,
            ]);

            // Assign role using Spatie ORM
            $user->assignRole($this->selectedRole);

            // Handle image upload
            $imagePath = $this->image
                ? $this->image->store('employee', 'public')
                : 'default-avatar.png';

            // Create employee record using ORM relationship
            $user->employee()->create([
                'first_name' => $this->first_name,
                'middle_name' => $this->middle_name,
                'last_name' => $this->last_name,
                'contact_number' => str_replace(' ', '', $this->contact_number),
                'address' => $this->address,
                'image' => $imagePath,
            ]);

            DB::commit();

            $this->resetForm();
            Flux::modal('create-user')->close();
            $this->dispatch('swal:success', message: 'User created successfully!');
        } catch (Exception $e) {
            DB::rollBack();
            $this->dispatch('swal:error', message: 'Failed to create user: ' . $e->getMessage());
        }
    }

    public function openEdit($id)
    {
        // Load user with employee relationship using ORM
        $this->user = ModelsUser::with('employee')->findOrFail($id);
        $this->employee = $this->user->employee;

        if ($this->employee) {
            $this->first_name = $this->employee->first_name;
            $this->middle_name = $this->employee->middle_name ?? '';
            $this->last_name = $this->employee->last_name;
            $this->contact_number = $this->employee->formatted_contact_number;
            $this->address = $this->employee->address;
            $this->imagePreview = $this->employee->image_url;
        }

        $this->email = $this->user->email;
        $this->selectedRole = $this->user->primary_role ?? '';

        Flux::modal('edit-user')->show();
    }

    public function update()
    {
        $this->validate();

        DB::beginTransaction();
        try {
            // Update user using ORM
            $this->user->update([
                'name' => $this->generateFullName(),
                'email' => $this->email,
            ]);

            // Update password if provided
            if ($this->password) {
                $this->user->update(['password' => $this->password]);
            }

            // Sync role using Spatie ORM
            $this->user->syncRoles([$this->selectedRole]);

            // Handle image upload
            if ($this->image) {
                // Delete old image using model method
                $this->employee->deleteImage();
                $imagePath = $this->image->store('employee', 'public');
            } else {
                $imagePath = $this->employee->image;
            }

            // Update employee record using ORM
            $this->employee->update([
                'first_name' => $this->first_name,
                'middle_name' => $this->middle_name,
                'last_name' => $this->last_name,
                'contact_number' => str_replace(' ', '', $this->contact_number),
                'address' => $this->address,
                'image' => $imagePath,
            ]);

            DB::commit();

            $this->resetForm();
            Flux::modal('edit-user')->close();
            $this->dispatch('swal:success', message: 'User updated successfully!');
        } catch (Exception $e) {
            DB::rollBack();
            $this->dispatch('swal:error', message: 'Failed to update user: ' . $e->getMessage());
        }
    }

    public function delete($id)
    {
        DB::beginTransaction();
        try {
            // Find user with employee relationship using ORM
            $user = ModelsUser::with('employee')->findOrFail($id);

            // Delete user (cascade will handle employee deletion via model event)
            $user->delete();

            DB::commit();

            $this->dispatch('swal:success', message: 'User deleted successfully!');
        } catch (Exception $e) {
            DB::rollBack();
            $this->dispatch('swal:error', message: 'Failed to delete user: ' . $e->getMessage());
        }
    }

    private function resetForm()
    {
        $this->reset([
            'first_name',
            'middle_name',
            'last_name',
            'email',
            'password',
            'confirm_password',
            'contact_number',
            'address',
            'selectedRole',
            'image',
            'imagePreview',
            'user',
            'employee'
        ]);
    }

    public function render()
    {
        $users = ModelsUser::whereHas('roles', function ($q) {
            $q->whereIn('name', ['Super Admin', 'Admin', 'Employee']);
        })
            ->search($this->search)
            ->with(['roles', 'employee'])
            ->when($this->roleFilter, function ($query) {
                $query->whereHas('roles', function ($q) {
                    $q->where('name', $this->roleFilter);
                });
            })
            ->paginate($this->perPage);

        return view('livewire.admin.user', [
            'users' => $users,
            'allRoles' => $this->allRoles,
        ]);
    }
}
