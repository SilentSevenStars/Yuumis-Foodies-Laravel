<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use Exception;
use Flux\Flux;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class CategoryManager extends Component
{
    use WithPagination;

    public string $search = '';
    public string $name = '';
    public ?Category $category = null;
    public int $perPage = 10;

    protected $updatesQueryString = ['search', 'perPage', 'page'];

    protected function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:categories,name' . ($this->category ? ',' . $this->category->id : '')],
        ];
    }

    protected function messages()
    {
        return [
            'name.required' => 'Category name is required.',
            'name.max' => 'Category name cannot exceed 255 characters.',
            'name.unique' => 'This category name already exists.',
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedPerPage()
    {
        $this->resetPage();
    }

    public function createCategory()
    {
        $this->validate();

        DB::beginTransaction();
        try {
            Category::create([
                'name' => $this->name,
            ]);

            DB::commit();

            $this->reset(['name']);

            Flux::modal('create-category')->close();

            $this->dispatch('swal:success', message: 'Category created successfully!');
        } catch (Exception $e) {
            DB::rollBack();
            $this->dispatch('swal:error', message: 'Failed to create category. Please try again.');
        }
    }

    public function openEdit($id)
    {
        try {
            $this->category = Category::findOrFail($id);
            $this->name = $this->category->name;
            Flux::modal('edit-category')->show();
        } catch (Exception $e) {
            $this->dispatch('swal:error', message: 'Category not found.');
        }
    }

    public function updateCategory()
    {
        $this->validate();

        DB::beginTransaction();
        try {
            $this->category->update([
                'name' => $this->name,
            ]);

            DB::commit();

            $this->reset(['name', 'category']);

            Flux::modal('edit-category')->close();

            $this->dispatch('swal:success', message: 'Category updated successfully!');
        } catch (Exception $e) {
            DB::rollBack();
            $this->dispatch('swal:error', message: 'Failed to update category. Please try again.');
        }
    }

    public function deleteCategory($id)
    {
        DB::beginTransaction();
        try {
            $category = Category::findOrFail($id);
            
            // Check if category has food items
            if ($category->food()->count() > 0) {
                $this->dispatch('swal:error', message: 'Cannot delete category with existing food items.');
                return;
            }
            
            $category->delete();
            
            DB::commit();
            
            $this->dispatch('swal:success', message: 'Category deleted successfully!');
        } catch (Exception $e) {
            DB::rollBack();
            $this->dispatch('swal:error', message: 'Failed to delete category. Please try again.');
        }
    }

    public function render()
    {
        $categories = Category::query()
            ->withCount('food')
            ->search($this->search)
            ->orderBy('name')
            ->paginate($this->perPage);

        return view('livewire.admin.category-manager', [
            'categories' => $categories
        ]);
    }
}