<?php

namespace App\Livewire\Customer;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::vendor-customer')]
#[Title('Cari Vendor')]
class Search extends Component
{
    public string $search = '';
    public function render()
    {
        return view('livewire.customer.search');
    }
}
