<?php

namespace App\Livewire\Customer;

use Livewire\Component;

class About extends Component
{
    public function render()
    {
        return view('livewire.customer.about')
            ->layout('components.layouts.app.customer-app');
    }
}
