<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use App\Models\Food;
use Exception;
use Flux\Flux;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class FoodManager extends Component
{
    use WithFileUploads, WithPagination;

    public string $search = '';
    public $filterCategory = '';
    public int $perPage = 10;

    public ?Food $food = null;
    public string $name = '';
    public string $details = '';
    public $price = '';
    public $discount = 0;
    public $image;
    public $category_id = '';
    public $previewImage;

    protected $updatesQueryString = ['search', 'filterCategory', 'perPage', 'page'];

    protected function rules()
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'details' => ['required', 'string', 'max:1000'],
            'price' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'discount' => ['nullable', 'integer', 'min:0', 'max:100'],
            'category_id' => ['required', 'exists:categories,id'],
        ];

        if (!$this->food) {
            $rules['image'] = ['required', 'image', 'max:2048', 'mimes:jpeg,jpg,png,webp'];
        } else {
            $rules['image'] = ['nullable', 'image', 'max:2048', 'mimes:jpeg,jpg,png,webp'];
        }

        return $rules;
    }

    protected function messages()
    {
        return [
            'name.required' => 'Food name is required.',
            'name.max' => 'Food name cannot exceed 255 characters.',
            'details.required' => 'Food details are required.',
            'details.max' => 'Details cannot exceed 1000 characters.',
            'price.required' => 'Price is required.',
            'price.numeric' => 'Price must be a valid number.',
            'price.min' => 'Price cannot be negative.',
            'price.max' => 'Price is too large.',
            'discount.integer' => 'Discount must be a whole number.',
            'discount.min' => 'Discount cannot be negative.',
            'discount.max' => 'Discount cannot exceed 100%.',
            'category_id.required' => 'Please select a category.',
            'category_id.exists' => 'Selected category is invalid.',
            'image.required' => 'Food image is required.',
            'image.image' => 'File must be an image.',
            'image.max' => 'Image size cannot exceed 2MB.',
            'image.mimes' => 'Image must be jpeg, jpg, png, or webp format.',
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedFilterCategory()
    {
        $this->resetPage();
    }

    public function updatedPerPage()
    {
        $this->resetPage();
    }

    public function updatedImage($value)
    {
        if (!$value) return;

        $file = is_array($value) ? $value[0] : $value;

        if (method_exists($file, 'temporaryUrl')) {
            try {
                $this->previewImage = $file->temporaryUrl();
            } catch (Exception $e) {
                $this->previewImage = null;
            }
        }
    }

    public function store()
    {
        $this->validate();

        DB::beginTransaction();
        try {
            $imagePath = $this->image->store('foods', 'public');

            Food::create([
                'name' => $this->name,
                'details' => $this->details,
                'price' => $this->price,
                'discount' => $this->discount ?: 0,
                'category_id' => $this->category_id,
                'image' => $imagePath,
            ]);

            DB::commit();

            $this->reset(['name', 'details', 'price', 'discount', 'image', 'category_id', 'previewImage']);

            Flux::modal('create-modal')->close();

            $this->dispatch('swal:success', message: 'Food item created successfully!');
        } catch (Exception $e) {
            DB::rollBack();
            $this->dispatch('swal:error', message: 'Failed to create food item. Please try again.');
        }
    }

    public function edit($id)
    {
        try {
            $this->food = Food::findOrFail($id);

            $this->name = $this->food->name;
            $this->details = $this->food->details;
            $this->price = $this->food->price;
            $this->discount = $this->food->discount;
            $this->category_id = $this->food->category_id;

            $this->previewImage = $this->food->image ? asset('storage/' . $this->food->image) : null;

            Flux::modal('edit-modal')->show();
        } catch (Exception $e) {
            $this->dispatch('swal:error', message: 'Food item not found.');
        }
    }

    public function update()
    {
        $this->validate();

        DB::beginTransaction();
        try {
            $data = [
                'name' => $this->name,
                'details' => $this->details,
                'price' => $this->price,
                'discount' => $this->discount ?: 0,
                'category_id' => $this->category_id,
            ];

            if ($this->image && !is_string($this->image)) {
                // Delete old image
                if ($this->food->image && Storage::disk('public')->exists($this->food->image)) {
                    Storage::disk('public')->delete($this->food->image);
                }

                // Store new image
                $data['image'] = $this->image->store('foods', 'public');
            }

            $this->food->update($data);

            DB::commit();

            $this->reset(['name', 'details', 'price', 'discount', 'image', 'category_id', 'food', 'previewImage']);

            Flux::modal('edit-modal')->close();

            $this->dispatch('swal:success', message: 'Food item updated successfully!');
        } catch (Exception $e) {
            DB::rollBack();
            $this->dispatch('swal:error', message: 'Failed to update food item. Please try again.');
        }
    }

    public function deleteFood($id)
    {
        DB::beginTransaction();
        try {
            $food = Food::findOrFail($id);

            // Delete image from storage
            if ($food->image && Storage::disk('public')->exists($food->image)) {
                Storage::disk('public')->delete($food->image);
            }

            $food->delete();

            DB::commit();

            $this->dispatch('swal:success', message: 'Food item deleted successfully!');
        } catch (Exception $e) {
            DB::rollBack();
            $this->dispatch('swal:error', message: 'Failed to delete food item. Please try again.');
        }
    }

    public function resetFilters()
    {
        $this->reset(['search', 'filterCategory']);
        $this->resetPage();
    }

    public function render()
    {
        $foods = Food::query()
            ->with('category')
            ->when($this->search, function ($query) {
                $query->search($this->search);
            })
            ->when($this->filterCategory, function ($query) {
                $query->inCategory($this->filterCategory);
            })
            ->orderBy('name')
            ->paginate($this->perPage);

        $categories = Category::orderBy('name')->get();

        return view('livewire.admin.food-manager', [
            'foods' => $foods,
            'categories' => $categories,
        ]);
    }
}