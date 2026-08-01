<?php

namespace App\Livewire;

use Livewire\Component;

class PriceSlider extends Component
{
    public $price = 0;
    public $maxLimit;

    public function mount($maxPrice)
    {
        $this->maxLimit = (int) ceil($maxPrice);
        // null means no filter yet (all products), 0 means slider at zero
        $this->price = request()->has('price') 
            ? (int) request('price') 
            : null;
    }

    public function applyFilter()
    {
        $price = $this->price;
        $this->dispatch('redirect-to-price', price: $price);
    }

    public function render()
    {
        return view('livewire.price-slider');
    }
}