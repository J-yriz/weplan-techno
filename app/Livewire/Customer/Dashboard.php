<?php


namespace App\Livewire\Customer;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::vendor-customer')]
#[Title('Customer Dashboard')]

class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.customer.dashboard');
    }
}
