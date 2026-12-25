<?php

namespace App\Livewire\Customer;

use App\Support\CustomerDummyData;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::customer')]
#[Title('Detail Event')]
class EventShow extends Component
{
    public string $eventId = '';

    /**
     * @var array<string, mixed>
     */
    public array $event = [];

    public function mount(string $eventId): void
    {
        $this->eventId = $eventId;
        $found = CustomerDummyData::findEvent($eventId);

        abort_if($found === null, 404);

        $this->event = $found;
    }

    public function render(): View
    {
        return view('livewire.customer.event-show');
    }
}
