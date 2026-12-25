<?php

namespace App\Livewire\Customer;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::customer')]
#[Title('Kalender Customer')]
class Calendar extends Component
{
    public function render(): View
    {
        return view('livewire.customer.calendar');
    }
}
