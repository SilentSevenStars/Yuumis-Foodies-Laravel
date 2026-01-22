<?php

namespace App\Livewire\Customer;

use App\Models\Cart;
use App\Models\CartList;
use App\Models\Category;
use App\Models\Food;
use App\Models\FoodInteraction;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class Menu extends Component
{
    use WithPagination;

    public $search = '';
    public $selectedCategory = null;
    public $selectedFood = null;
    public $quantity = 1;
    public $sortBy = 'recommended'; // recommended, popular, price_asc, price_desc, newest

    protected $queryString = ['search', 'selectedCategory', 'sortBy'];

    public function updatingSearch()
    {
        $this->resetPage();
        
        // Log search for AI recommendations
        if (Auth::check() && strlen($this->search) >= 3) {
            $this->logSearch($this->search);
        }
    }

    public function updatingSelectedCategory()
    {
        $this->resetPage();
        
        // Log category selection
        if (Auth::check() && $this->selectedCategory) {
            $this->logCategoryView($this->selectedCategory);
        }
    }

    public function selectCategory($categoryId)
    {
        $this->selectedCategory = $categoryId;
        $this->resetPage();
    }

    public function setSortBy($sort)
    {
        $this->sortBy = $sort;
        $this->resetPage();
    }

    public function showFood($id)
    {
        $this->quantity = 1;
        $this->selectedFood = Food::with('category')->find($id);
        
        // Log food view for AI
        if (Auth::check()) {
            $this->logFoodView($id);
        }
        
        Flux::modal('foodModal')->show();
    }

    public function quantityPlus()
    {
        $this->quantity++;
    }

    public function quantityMinus()
    {
        if ($this->quantity > 1) {
            $this->quantity--;
        }
    }

    public function clearFilters()
    {
        $this->search = '';
        $this->selectedCategory = null;
        $this->sortBy = 'recommended';
        $this->resetPage();
    }

    public function addToCart()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        if (!$user->hasRole('Customer')) {
            $this->dispatch('swal:error', message: 'Only customers can add to cart.');
            return;
        }

        $this->validate([
            'selectedFood.id' => 'required|exists:food,id',
            'quantity'        => 'required|integer|min:1|max:20',
        ]);

        $customer = $user->customer;

        if (!$customer) {
            $this->dispatch('swal:error', message: 'Customer profile missing.');
            return;
        }

        $cart = Cart::firstOrCreate([
            'customer_id' => $customer->id
        ]);

        $existingItem = CartList::where('cart_id', $cart->id)
            ->where('food_id', $this->selectedFood->id)
            ->first();

        if ($existingItem) {
            $existingItem->update([
                'quantity' => $this->quantity
            ]);
        } else {
            CartList::create([
                'cart_id'  => $cart->id,
                'food_id'  => $this->selectedFood->id,
                'quantity' => $this->quantity,
            ]);
        }

        // Log add to cart for AI
        $this->logAddToCart($this->selectedFood->id);

        $this->dispatch('swal:success', message: 'Cart updated!');
        $this->dispatch('cart-updated');
        Flux::modal('foodModal')->close();
    }

    protected function logSearch($searchTerm)
    {
        try {
            FoodInteraction::create([
                'user_id' => Auth::id(),
                'search_term' => strtolower($searchTerm),
                'action_type' => 'search',
            ]);
        } catch (\Exception $e) {
            // Silently fail if table doesn't exist
        }
    }

    protected function logCategoryView($categoryId)
    {
        try {
            FoodInteraction::create([
                'user_id' => Auth::id(),
                'category_id' => $categoryId,
                'action_type' => 'category_view',
            ]);
        } catch (\Exception $e) {
            // Silently fail
        }
    }

    protected function logFoodView($foodId)
    {
        try {
            FoodInteraction::create([
                'user_id' => Auth::id(),
                'food_id' => $foodId,
                'action_type' => 'view',
            ]);
        } catch (\Exception $e) {
            // Silently fail
        }
    }

    protected function logAddToCart($foodId)
    {
        try {
            FoodInteraction::create([
                'user_id' => Auth::id(),
                'food_id' => $foodId,
                'action_type' => 'add_to_cart',
            ]);
        } catch (\Exception $e) {
            // Silently fail
        }
    }

    protected function getRecommendedFoods($query)
    {
        $userId = Auth::id();

        // Get user's interaction history
        $userCategories = FoodInteraction::where('user_id', $userId)
            ->whereNotNull('category_id')
            ->select('category_id', DB::raw('count(*) as count'))
            ->groupBy('category_id')
            ->orderByDesc('count')
            ->limit(3)
            ->pluck('category_id')
            ->toArray();

        $userFoodInteractions = FoodInteraction::where('user_id', $userId)
            ->whereNotNull('food_id')
            ->whereIn('action_type', ['view', 'add_to_cart'])
            ->select('food_id')
            ->groupBy('food_id')
            ->pluck('food_id')
            ->toArray();

        // Get similar users' preferences
        $similarUsersFoods = [];
        if (!empty($userFoodInteractions)) {
            $similarUsers = FoodInteraction::whereIn('food_id', $userFoodInteractions)
                ->where('user_id', '!=', $userId)
                ->select('user_id', DB::raw('count(*) as common_interactions'))
                ->groupBy('user_id')
                ->orderByDesc('common_interactions')
                ->limit(10)
                ->pluck('user_id')
                ->toArray();

            if (!empty($similarUsers)) {
                $similarUsersFoods = FoodInteraction::whereIn('user_id', $similarUsers)
                    ->whereNotIn('food_id', $userFoodInteractions)
                    ->whereIn('action_type', ['add_to_cart', 'view'])
                    ->select('food_id', DB::raw('count(*) as popularity'))
                    ->groupBy('food_id')
                    ->orderByDesc('popularity')
                    ->limit(20)
                    ->pluck('food_id')
                    ->toArray();
            }
        }

        // Apply AI-based sorting
        return $query->orderByRaw(
            'CASE 
                WHEN category_id IN (' . implode(',', $userCategories ?: [0]) . ') THEN 1
                WHEN id IN (' . implode(',', $similarUsersFoods ?: [0]) . ') THEN 2
                ELSE 3
            END'
        )
        ->orderByDesc('discount')
        ->orderByDesc('created_at');
    }

    public function render()
    {
        $foods = Food::query()
            ->when(
                $this->search,
                fn($q) =>
                $q->where('name', 'like', "%{$this->search}%")
                    ->orWhere('details', 'like', "%{$this->search}%")
            )
            ->when(
                $this->selectedCategory,
                fn($q) =>
                $q->where('category_id', $this->selectedCategory)
            );

        // Apply sorting
        switch ($this->sortBy) {
            case 'recommended':
                if (Auth::check()) {
                    $foods = $this->getRecommendedFoods($foods);
                } else {
                    $foods = $foods->orderByDesc('discount')->orderByDesc('created_at');
                }
                break;
            case 'popular':
                $foods = $foods->withCount('orderItems')
                    ->orderByDesc('order_items_count');
                break;
            case 'price_asc':
                $foods = $foods->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $foods = $foods->orderBy('price', 'desc');
                break;
            case 'newest':
                $foods = $foods->orderByDesc('created_at');
                break;
        }

        $foods = $foods->paginate(8);

        // Get popular categories
        $popularCategories = Category::withCount(['foods as interaction_count' => function ($query) {
            $query->join('food_interactions', 'food.id', '=', 'food_interactions.food_id')
                ->where('food_interactions.created_at', '>=', now()->subDays(30));
        }])
        ->orderByDesc('interaction_count')
        ->get();

        return view('livewire.customer.menu', [
            'categories' => $popularCategories->isEmpty() ? Category::all() : $popularCategories,
            'foods' => $foods,
        ]);
    }
}