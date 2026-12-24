<?php

namespace App\Livewire\Vendor;

use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::vendor')]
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
        $this->offerings = [
            [
                'id' => 1,
                'initials' => 'SA',
                'customer' => 'Sarah Andini',
                'event' => 'Pernikahan Sarah & Andi',
                'category' => 'Catering',
                'valueLabel' => 'Deal · Rp45.000.000',
                'valueFormatted' => 'Rp45.000.000',
                'status' => 'applied',
                'statusLabel' => 'Applied',
                'metaRight' => 'Applied · 2 pihak setuju',
                'eventDate' => '12 Desember 2026',
                'location' => 'Semarang',
                'pax' => '300 porsi prasmanan',
                'approval' => '2 / 2 pihak setuju',
                'items' => [
                    ['name' => 'Paket Prasmanan Nusantara', 'qty' => '300 porsi', 'subtotal' => 'Rp39.000.000'],
                    ['name' => 'Pondokan Soto & Es Dawet', 'qty' => '2 stall', 'subtotal' => 'Rp6.000.000'],
                ],
                'note' => 'Jadwal test food sudah disepakati.',
            ],
            [
                'id' => 2,
                'initials' => 'NP',
                'customer' => 'Nadia Putri',
                'event' => 'Wedding Nadia & Raka',
                'category' => 'Catering',
                'valueLabel' => 'Penawaran Rp59.000.000',
                'valueFormatted' => 'Rp59.000.000',
                'status' => 'offering',
                'statusLabel' => 'Offering',
                'metaRight' => '1 jam lalu',
                'eventDate' => '24 Januari 2027',
                'location' => 'Yogyakarta',
                'pax' => '400 porsi prasmanan',
                'approval' => '1 / 2 · Menunggu persetujuan Customer',
                'items' => [
                    ['name' => 'Paket Grand Buffet', 'qty' => '400 porsi', 'subtotal' => 'Rp52.000.000'],
                    ['name' => 'Coffee & Dessert Corner', 'qty' => '1 paket', 'subtotal' => 'Rp7.000.000'],
                ],
                'note' => 'Menunggu konfirmasi pilihan menu pembuka.',
            ],
            [
                'id' => 3,
                'initials' => 'ML',
                'customer' => 'Maya Laras',
                'event' => 'Wedding Maya & Fajar',
                'category' => 'Catering',
                'valueLabel' => 'Estimasi Rp28.000.000',
                'valueFormatted' => 'Rp28.000.000',
                'status' => 'offering',
                'statusLabel' => 'Offering',
                'metaRight' => 'Kemarin',
                'eventDate' => '8 Februari 2027',
                'location' => 'Solo',
                'pax' => '200 porsi prasmanan',
                'approval' => '0 / 2 · Perlu ditinjau Vendor',
                'items' => [
                    ['name' => 'Paket Intimate Buffet', 'qty' => '200 porsi', 'subtotal' => 'Rp25.000.000'],
                    ['name' => 'Snack Box Akad', 'qty' => '100 box', 'subtotal' => 'Rp3.000.000'],
                ],
                'note' => 'Permintaan estimasi awal untuk resepsi siang.',
            ],
            [
                'id' => 4,
                'initials' => 'RA',
                'customer' => 'Rina & Adi',
                'event' => 'Resepsi Rina & Adi',
                'category' => 'Catering',
                'valueLabel' => 'Penawaran Rp36.500.000',
                'valueFormatted' => 'Rp36.500.000',
                'status' => 'offering',
                'statusLabel' => 'Offering',
                'metaRight' => '2 hari lalu',
                'eventDate' => '19 Februari 2027',
                'location' => 'Semarang',
                'pax' => '250 porsi prasmanan',
                'approval' => '1 / 2 · Diskusi aktif',
                'items' => [
                    ['name' => 'Paket Nusantara Gold', 'qty' => '250 porsi', 'subtotal' => 'Rp32.500.000'],
                    ['name' => 'Meja VIP Keluarga', 'qty' => '4 meja', 'subtotal' => 'Rp4.000.000'],
                ],
                'note' => 'Customer menanyakan opsi menu bebas kacang.',
            ],
            [
                'id' => 5,
                'initials' => 'DK',
                'customer' => 'Dian Kusuma',
                'event' => 'Lamaran Dian & Bima',
                'category' => 'Catering',
                'valueLabel' => 'Tidak lanjut · Rp22.000.000',
                'valueFormatted' => 'Rp22.000.000',
                'status' => 'not_deal',
                'statusLabel' => 'Not Deal',
                'metaRight' => '3 hari lalu',
                'eventDate' => '2 Maret 2027',
                'location' => 'Salatiga',
                'pax' => '150 porsi prasmanan',
                'approval' => 'Not Deal · Riwayat privat tersimpan',
                'items' => [
                    ['name' => 'Paket Lamaran Hangat', 'qty' => '150 porsi', 'subtotal' => 'Rp22.000.000'],
                ],
                'note' => 'Tanggal bentrok dengan jadwal katering lain.',
            ],
            [
                'id' => 6,
                'initials' => 'TP',
                'customer' => 'Tari & Putra',
                'event' => 'Akad Tari & Putra',
                'category' => 'Catering',
                'valueLabel' => 'Deal · Rp31.000.000',
                'valueFormatted' => 'Rp31.000.000',
                'status' => 'applied',
                'statusLabel' => 'Applied',
                'metaRight' => 'Applied · 2 pihak setuju',
                'eventDate' => '15 Maret 2027',
                'location' => 'Magelang',
                'pax' => '220 porsi prasmanan',
                'approval' => '2 / 2 pihak setuju',
                'items' => [
                    ['name' => 'Paket Akad & Syukuran', 'qty' => '220 porsi', 'subtotal' => 'Rp31.000.000'],
                ],
                'note' => 'DP tahap 1 dijadwalkan minggu depan.',
            ],
        ];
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
