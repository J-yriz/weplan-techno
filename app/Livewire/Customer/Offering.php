<?php

namespace App\Livewire\Customer;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::customer-layout')]
#[Title('Offering Customer')]
class Offering extends Component
{
    public string $search = '';

    public string $replyMessage = '';

    public bool $customerApproved = false;

    public bool $vendorApproved = false;

    public bool $isNotDeal = false;

    public ?string $actionFeedback = null;

    /**
     * @var array<int, array<string, mixed>>
     */
    public array $items = [
        [
            'id' => 1,
            'name' => 'Wedding Day Photo',
            'subtitle' => '10 jam coverage',
            'qty' => 1,
            'unitPrice' => 8000000,
        ],
        [
            'id' => 2,
            'name' => 'Wedding Video',
            'subtitle' => 'Highlight video',
            'qty' => 1,
            'unitPrice' => 5000000,
        ],
        [
            'id' => 3,
            'name' => 'Album Cetak',
            'subtitle' => 'Premium album',
            'qty' => 2,
            'unitPrice' => 750000,
        ],
    ];

    /**
     * @var array<int, array<string, mixed>>
     */
    public array $checkpoints = [
        [
            'id' => 1,
            'title' => 'DP 30%',
            'amount' => 4350000,
            'note' => 'Jatuh tempo setelah Deal · Pencatatan saja',
            'status' => 'Belum dibayar',
        ],
        [
            'id' => 2,
            'title' => 'Pelunasan',
            'amount' => 10150000,
            'note' => 'Jatuh tempo 5 Des 2026 · Pencatatan saja',
            'status' => 'Terjadwal',
        ],
    ];

    /**
     * @var array<int, array<string, mixed>>
     */
    public array $messages = [
        [
            'id' => 1,
            'initials' => 'DS',
            'sender' => 'Lumina Visual',
            'body' => 'Kami sudah siapkan draft paket dokumentasi.',
            'time' => '10.24',
            'role' => 'vendor',
        ],
        [
            'id' => 2,
            'initials' => 'SA',
            'sender' => 'Sarah Andini',
            'body' => 'Bisa ditambahkan satu album cetak lagi?',
            'time' => '10.29',
            'role' => 'customer',
        ],
        [
            'id' => 3,
            'initials' => 'DS',
            'sender' => 'Lumina Visual',
            'body' => 'Bisa. Jumlah album sudah kami ubah menjadi dua.',
            'time' => '10.32',
            'role' => 'vendor',
        ],
    ];

    /**
     * @var array<int, array<string, mixed>>
     */
    public array $history = [
        [
            'id' => 1,
            'actor' => 'Lumina Visual',
            'action' => 'Jumlah Album Cetak: 1 → 2',
            'detail' => '29 Nov 2026, 10.32 WIB · Total: Rp3.750.000 → Rp14.500.000',
        ],
    ];

    public function sendMessage(): void
    {
        $this->validate([
            'replyMessage' => ['required', 'string', 'min:2', 'max:300'],
        ], [
            'replyMessage.required' => 'Tulis pesan terlebih dahulu sebelum mengirim.',
            'replyMessage.min' => 'Pesan minimal 2 karakter.',
        ]);

        $nextId = empty($this->messages) ? 1 : max(array_column($this->messages, 'id')) + 1;

        $this->messages[] = [
            'id' => $nextId,
            'initials' => 'SA',
            'sender' => 'Sarah Andini',
            'body' => trim($this->replyMessage),
            'time' => now()->format('H.i'),
            'role' => 'customer',
        ];
        $this->replyMessage = '';
    }

    public function approveDeal(): void
    {
        if ($this->isNotDeal) {
            return;
        }

        if ($this->customerApproved) {
            $this->actionFeedback = 'Customer sudah menyetujui penawaran ini.';

            return;
        }

        $this->customerApproved = true;
        $this->prependHistory('Sarah Andini', 'Menyetujui Deal', 'Customer menyetujui Offering.');
        $this->actionFeedback = 'Persetujuan Customer dicatat. Menunggu persetujuan Vendor.';
    }

    public function markNotDeal(): void
    {
        if ($this->isNotDeal) {
            return;
        }

        $this->isNotDeal = true;
        $this->customerApproved = false;
        $this->vendorApproved = false;
        $this->prependHistory('Sarah Andini', 'Menandai Offering sebagai Not Deal', 'Riwayat chat dan perubahan tetap tersimpan privat.');
        $this->actionFeedback = 'Offering ditandai Not Deal. Riwayat tetap tersimpan secara privat.';
    }

    public function showEventDetail(): void
    {
        $this->actionFeedback = 'Detail Event Pernikahan Sarah & Andi dibuka.';
    }

    public function itemAction(string $action): void
    {
        $this->actionFeedback = $action.' tersedia pada Form Offering.';
    }

    public function totalAmount(): int
    {
        $total = 0;

        foreach ($this->items as $item) {
            $total += (int) $item['qty'] * (int) $item['unitPrice'];
        }

        return $total;
    }

    public function formatRupiah(int $amount): string
    {
        return 'Rp'.number_format($amount, 0, ',', '.');
    }

    private function prependHistory(string $actor, string $action, string $detail): void
    {
        $nextId = empty($this->history) ? 1 : max(array_column($this->history, 'id')) + 1;

        array_unshift($this->history, [
            'id' => $nextId,
            'actor' => $actor,
            'action' => $action,
            'detail' => $detail,
        ]);
    }

    public function render()
    {
        return view('livewire.customer.offering');
    }
}
