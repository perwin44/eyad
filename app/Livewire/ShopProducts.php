<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\VariationTypeOption;
use Livewire\WithPagination;

class ShopProducts extends Component
{
    use WithPagination;

    public $color;
    public $price = 0;
    public $keyword = '';

    protected $queryString = ['color', 'keyword', 'price'];

    public function updatedKeyword()
    {
        $this->resetPage();
    }

    public function render()
    {
        // Get all colors used in products
        $colors = VariationTypeOption::whereHas('variationType', function ($q) {
            $q->where('name', 'Color');
        })->get();

        $query = Product::with([
            'category',
            'variationTypes.options',
            'variations',
            'media',
        ])->when($this->keyword, function ($q) {
            $q->where('title', 'LIKE', "%{$this->keyword}%")
              ->orWhere('description', 'LIKE', "%{$this->keyword}%");
        })->when($this->color, function ($q) {
            $q->whereHas('variations', function ($v) {
                $v->whereJsonContains('variation_type_option_ids', (int) $this->color);
            });
        });

        $products = $query->latest()->paginate(12);

        return view('livewire.shop-products', compact('products','colors'));
    }
}