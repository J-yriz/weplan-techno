<?php

namespace App\Livewire\Customer;

use App\Support\CustomerDummyData;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::customer')]
#[Title('Offering Customer')]
class OfferIndex extends Component
{
    public string $search = '';

    /**
     * @var array<int, array<string, mixed>>
     */
    public array $offers = [];

    public function mount(): void
    {
        $this->offers = CustomerDummyData::offers();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getFilteredOffersProperty(): array
    {
        $needle = mb_strtolower(trim($this->search));

        if ($needle === '') {
            return $this->offers;
        }

        return array_values(array_filter($this->offers, function (array $offer) use ($needle): bool {
            $haystack = mb_strtolower($offer['eventTitle'].' '.$offer['category'].' '.$offer['vendor'].' '.$offer['statusLabel']);

            return str_contains($haystack, $needle);
        }));
    }

    public function render(): View
    {
        return view('livewire.customer.offer-index');
    }
}
