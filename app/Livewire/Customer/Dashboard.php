<?php

namespace App\Livewire\Customer;

use App\Support\CustomerDummyData;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::customer')]
#[Title('Dashboard Customer')]
class Dashboard extends Component
{
    public string $search = '';

    /**
     * @var array<int, array<string, mixed>>
     */
    public array $events = [];

    public int $selectedEventId = 1;

    public function mount(): void
    {
        $this->events = CustomerDummyData::events();
        $this->selectedEventId = $this->events[0]['id'];
    }

    public function selectEvent(int $eventId): void
    {
        $this->selectedEventId = $eventId;
    }

    /**
     * @return array<string, mixed>
     */
    public function getActiveEventProperty(): array
    {
        foreach ($this->events as $event) {
            if ($event['id'] === $this->selectedEventId) {
                return $event;
            }
        }

        return $this->events[0];
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getNextEventProperty(): ?array
    {
        foreach ($this->events as $event) {
            if ($event['id'] !== $this->selectedEventId) {
                return $event;
            }
        }

        return $this->events[1] ?? null;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getFilteredRequirementsProperty(): array
    {
        /** @var array<int, array<string, mixed>> $requirements */
        $requirements = $this->getActiveEventProperty()['requirements'];
        $needle = mb_strtolower(trim($this->search));

        if ($needle === '') {
            return $requirements;
        }

        return array_values(array_filter($requirements, function (array $item) use ($needle): bool {
            $haystack = mb_strtolower($item['category'].' '.$item['vendor'].' '.$item['statusLabel']);

            return str_contains($haystack, $needle);
        }));
    }

    public function getConnectedVendorCountProperty(): int
    {
        $count = 0;

        foreach ($this->events as $event) {
            foreach ($event['requirements'] as $req) {
                if (in_array($req['status'], ['applied', 'offering'], true)) {
                    $count++;
                }
            }
        }

        return $count;
    }

    public function getActiveOfferingCountProperty(): int
    {
        $count = 0;

        foreach ($this->events as $event) {
            foreach ($event['requirements'] as $req) {
                if ($req['status'] === 'offering') {
                    $count++;
                }
            }
        }

        return $count;
    }

    public function render(): View
    {
        return view('livewire.customer.dashboard');
    }
}
