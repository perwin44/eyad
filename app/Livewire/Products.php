<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use Livewire\Component;

class Products extends Component
{
    public $current_category_id = 0;

    public function setCategory(int $id): void
    {
        $this->current_category_id = $id;
    }   
    
    public function render()
    {
        $products = Product::with([
                'category:id,name',
                'media'
            ])
            ->withAvg(['reviews as average_rating' => function ($q) {
                $q->where('status', 1);
            }], 'rating')
            ->when($this->current_category_id > 0, function ($q) {
                $q->where('category_id', $this->current_category_id);
            })
            ->paginate(10);

        return view('livewire.products', [
            'categories' => cache()->remember('categories', 3600, function () {
                return Category::where('active', 1)->get();
            }),
            'products' => $products,
        ]);
    }
    
}
