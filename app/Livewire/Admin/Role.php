<?php

namespace App\Livewire\Admin;

use Exception;
use Flux\Flux;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role as ModelsRole;

class Role extends Component
{
    use WithPagination;

    public string $search = '';
    public string $name = '';
    public $role;
    public $perPage = 10;

    protected $updatesQueryString = ['search', 'perPage', 'page'];

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedPerPage()
    {
        $this->resetPage();
    }

    public function create()
    {
        $this->validate([
            'name' => ['required', 'string', 'max:255'],
        ], [
            'name.required' => 'Role name is required.',
            'name.max' => 'Role name cannot exceed 255 characters.',
        ]);

        DB::beginTransaction();
        try {
            $role = new ModelsRole();
            $role->name = $this->name;
            $role->guard_name = 'web';
            $role->save();

            DB::commit();

            $this->reset(['name']);

            Flux::modal('create-role')->close();

            $this->dispatch('swal:success', message: 'Role created successfully!');
        } catch (Exception $e) {
            DB::rollBack();
            $this->dispatch('swal:error', message: 'Failed to create role. Please try again.');
        }
    }

    public function openEdit($id)
    {
        try {
            $this->role = ModelsRole::findOrFail($id);
            $this->name = $this->role->name;
            Flux::modal('edit-role')->show();
        } catch (Exception $e) {
            $this->dispatch('swal:error', message: 'Role not found.');
        }
    }

    public function update()
    {
        $this->validate([
            'name' => ['required', 'string', 'max:255'],
        ], [
            'name.required' => 'Role name is required.',
            'name.max' => 'Role name cannot exceed 255 characters.',
        ]);

        DB::beginTransaction();
        try {
            $this->role->name = $this->name;
            $this->role->save();

            DB::commit();

            $this->reset(['name', 'role']);

            Flux::modal('edit-role')->close();

            $this->dispatch('swal:success', message: 'Role updated successfully!');
        } catch (Exception $e) {
            DB::rollBack();
            $this->dispatch('swal:error', message: 'Failed to update role. Please try again.');
        }
    }

    public function deleteRole($id)
    {
        DB::beginTransaction();
        try {
            $role = ModelsRole::findOrFail($id);
            
            // Check if role has users assigned
            if ($role->users()->count() > 0) {
                $this->dispatch('swal:error', message: 'Cannot delete role with assigned users.');
                return;
            }
            
            $role->delete();
            DB::commit();
            
            $this->dispatch('swal:success', message: 'Role deleted successfully!');
        } catch (Exception $e) {
            DB::rollBack();
            $this->dispatch('swal:error', message: 'Failed to delete role. Please try again.');
        }
    }

    public function render()
    {
        $roles = ModelsRole::where('name', 'like', "%{$this->search}%")
            ->orderBy('name')
            ->paginate($this->perPage);

        return view('livewire.admin.role', [
            'roles' => $roles
        ]);
    }
}