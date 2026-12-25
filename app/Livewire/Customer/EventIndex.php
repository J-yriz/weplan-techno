<?php

namespace App\Livewire\Customer;

use App\Support\CustomerDummyData;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::customer')]
#[Title('Event Saya')]
class EventIndex extends Component
{
    public string $search = '';

    /**
     * @var array<int, array<string, mixed>>
     */
    public array $events = [];

    public function mount(): void
    {
        $this->events = CustomerDummyData::events();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getFilteredEventsProperty(): array
    {
        $needle = mb_strtolower(trim($this->search));

        if ($needle === '') {
            return $this->events;
        }

        return array_values(array_filter($this->events, function (array $event) use ($needle): bool {
            $haystack = mb_strtolower($event['title'].' '.$event['city'].' '.$event['status']);

            return str_contains($haystack, $needle);
        }));
    }

    public function render(): View
    {
        return view('livewire.customer.event-index');
    }
}
