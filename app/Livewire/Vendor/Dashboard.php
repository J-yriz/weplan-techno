<?php

namespace App\Livewire\Vendor;

use App\Support\VendorDummyData;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::vendor-layout')]
#[Title('Dashboard Vendor')]
class Dashboard extends Component
{
    public string $search = '';

    public string $statusFilter = 'all';

    public bool $showAll = false;

    public ?int $selectedOfferingId = null;

    public bool $showPackageModal = false;

    public bool $showHelpModal = false;

    public string $offeringNote = '';

    public ?string $noteFeedback = null;

    /**
     * @var array<int, array<string, mixed>>
     */
    public array $offerings = [];

    public function mount(): void
    {
        $this->offerings = VendorDummyData::offerings();
    }

    public function setStatusFilter(string $status): void
    {
        $this->statusFilter = $this->statusFilter === $status ? 'all' : $status;
    }

    public function resetFilters(): void
    {
        $this->search = '';
        $this->statusFilter = 'all';
        $this->showAll = false;
    }

    public function toggleShowAll(): void
    {
        $this->showAll = ! $this->showAll;
    }

    public function openOffering(int $offeringId): void
    {
        $this->selectedOfferingId = $offeringId;
        $this->offeringNote = '';
        $this->noteFeedback = null;
        $this->resetValidation();
    }

    public function closeOffering(): void
    {
        $this->selectedOfferingId = null;
        $this->offeringNote = '';
        $this->noteFeedback = null;
        $this->resetValidation();
    }

    public function saveOfferingNote(): void
    {
        $this->validate([
            'offeringNote' => ['required', 'string', 'min:3', 'max:200'],
        ], [
            'offeringNote.required' => 'Tulis catatan singkat sebelum menyimpan.',
            'offeringNote.min' => 'Catatan minimal 3 karakter.',
            'offeringNote.max' => 'Catatan maksimal 200 karakter.',
        ]);

        foreach ($this->offerings as $index => $offering) {
            if ($offering['id'] === $this->selectedOfferingId) {
                $this->offerings[$index]['note'] = trim($this->offeringNote);
                break;
            }
        }

        $this->offeringNote = '';
        $this->noteFeedback = 'Catatan contoh tersimpan untuk sesi ini.';
    }

    #[On('open-package-modal')]
    public function openPackageModal(): void
    {
        $this->showHelpModal = false;
        $this->selectedOfferingId = null;
        $this->showPackageModal = true;
    }

    #[On('open-help-modal')]
    public function openHelpModal(): void
    {
        $this->showPackageModal = false;
        $this->selectedOfferingId = null;
        $this->showHelpModal = true;
    }

    public function closeModals(): void
    {
        $this->showPackageModal = false;
        $this->showHelpModal = false;
        $this->closeOffering();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getFilteredOfferingsProperty(): array
    {
        $needle = mb_strtolower(trim($this->search));

        $items = array_values(array_filter($this->offerings, function (array $item) use ($needle): bool {
            if ($this->statusFilter !== 'all' && $item['status'] !== $this->statusFilter) {
                return false;
            }

            if ($needle === '') {
                return true;
            }

            $haystack = mb_strtolower($item['customer'].' '.$item['event'].' '.$item['category'].' '.$item['valueLabel']);

            return str_contains($haystack, $needle);
        }));

        if (! $this->showAll && $this->statusFilter === 'all' && $needle === '') {
            return array_slice($items, 0, 3);
        }

        return $items;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getSelectedOfferingProperty(): ?array
    {
        if ($this->selectedOfferingId === null) {
            return null;
        }

        foreach ($this->offerings as $offering) {
            if ($offering['id'] === $this->selectedOfferingId) {
                return $offering;
            }
        }

        return null;
    }

    public function render()
    {
        return view('livewire.vendor.dashboard');
    }
}
