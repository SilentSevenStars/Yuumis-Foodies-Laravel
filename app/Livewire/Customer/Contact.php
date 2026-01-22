<?php

namespace App\Livewire\Customer;

use Livewire\Component;

class Contact extends Component
{
    public function render()
    {
        return view('livewire.customer.contact')
            ->layout('components.layouts.app.customer-app');
    }
}
