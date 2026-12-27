<?php

namespace App\Livewire\Customer;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::customer-layout')]
#[Title('Profil Vendor dan Pilih Event')]
class Search extends Component
{
    public string $search = '';

    public int $selectedEventId = 1;

    public string $newEventName = '';

    public ?string $actionFeedback = null;

    /**
     * @var array<int, array<string, mixed>>
     */
    public array $events = [
        [
            'id' => 1,
            'name' => 'Pernikahan Sarah & Andi',
            'date' => '12 Desember 2026',
            'location' => 'Semarang',
            'hasNotDealVendor' => true,
        ],
        [
            'id' => 2,
            'name' => 'Engagement Dinner',
            'date' => '20 Januari 2027',
            'location' => 'Semarang',
            'hasNotDealVendor' => false,
        ],
    ];

    public function selectEvent(int $eventId): void
    {
        foreach ($this->events as $event) {
            if ($event['id'] === $eventId) {
                $this->selectedEventId = $eventId;

                return;
            }
        }
    }

    public function startOffering(): void
    {
        $event = $this->selectedEvent();

        if ($event === null) {
            return;
        }

        $this->actionFeedback = 'Offering akan dimulai untuk '.$event['name'].'.';
    }

    public function createEventAndStartOffering(): void
    {
        $this->validate([
            'newEventName' => ['required', 'string', 'min:3', 'max:80'],
        ], [
            'newEventName.required' => 'Nama Event wajib diisi.',
            'newEventName.min' => 'Nama Event minimal 3 karakter.',
        ]);

        $eventName = trim($this->newEventName);
        $nextId = empty($this->events) ? 1 : max(array_column($this->events, 'id')) + 1;

        $this->events[] = [
            'id' => $nextId,
            'name' => $eventName,
            'date' => 'Tanggal belum ditentukan',
            'location' => 'Lokasi belum ditentukan',
            'hasNotDealVendor' => false,
        ];
        $this->selectedEventId = $nextId;
        $this->newEventName = '';
        $this->actionFeedback = 'Event baru dibuat. Offering akan dimulai untuk '.$eventName.'.';
    }

    /**
     * @return array<string, mixed>|null
     */
    private function selectedEvent(): ?array
    {
        foreach ($this->events as $event) {
            if ($event['id'] === $this->selectedEventId) {
                return $event;
            }
        }

        return null;
    }

    public function render()
    {
        return view('livewire.customer.search');
    }
}
