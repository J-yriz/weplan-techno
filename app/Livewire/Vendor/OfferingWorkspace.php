<?php

namespace App\Livewire\Vendor;

use App\Support\VendorDummyData;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::vendor-layout')]
#[Title('Offering Vendor')]
class OfferingWorkspace extends Component
{
    public int $offeringId = 2;

    public string $search = '';

    public string $activeTab = 'menu';

    public bool $formLocked = false;

    public bool $vendorApproved = false;

    public bool $customerApproved = false;

    public bool $isNotDeal = false;

    public bool $showCustomerPreview = false;

    public string $customer = '';

    public string $event = '';

    public string $category = '';

    public string $packageTitle = '';

    /**
     * @var array<int, array<string, mixed>>
     */
    public array $items = [];

    /**
     * @var array<int, array<string, mixed>>
     */
    public array $checkpoints = [];

    /**
     * @var array<int, array<string, mixed>>
     */
    public array $messages = [];

    /**
     * @var array<int, array<string, mixed>>
     */
    public array $history = [];

    public string $replyMessage = '';

    public ?string $actionFeedback = null;

    // Item editor state
    public bool $showAddItemForm = false;

    public string $newItemName = '';

    public int $newItemQty = 1;

    public string $newItemUnit = 'unit';

    public int $newItemUnitPrice = 0;

    public ?int $editingItemId = null;

    public string $editItemName = '';

    public int $editItemQty = 1;

    public string $editItemUnit = 'unit';

    public int $editItemUnitPrice = 0;

    // Checkpoint editor state
    public bool $showAddCheckpointForm = false;

    public string $newCheckpointTitle = '';

    public int $newCheckpointAmount = 0;

    public string $newCheckpointNote = '';

    public function mount(?int $offering = null): void
    {
        $data = VendorDummyData::findOffering($offering ?? 2);

        $this->offeringId = $data['id'];
        $this->customer = $data['customer'];
        $this->event = $data['event'];
        $this->category = $data['category'];
        $this->packageTitle = $data['packageTitle'];
        $this->formLocked = (bool) $data['formLocked'];
        $this->vendorApproved = (bool) $data['vendorApproved'];
        $this->customerApproved = (bool) $data['customerApproved'];
        $this->isNotDeal = $data['status'] === 'not_deal';
        $this->items = $data['items'];
        $this->checkpoints = $data['checkpoints'];
        $this->messages = $data['messages'];
        $this->history = $data['history'];
    }

    public function setTab(string $tab): void
    {
        if (in_array($tab, ['menu', 'checkpoints', 'history'], true)) {
            $this->activeTab = $tab;
        }
    }

    public function toggleLock(): void
    {
        if ($this->isNotDeal) {
            return;
        }

        $previous = $this->formLocked ? 'Locked' : 'Open';
        $this->formLocked = ! $this->formLocked;
        $next = $this->formLocked ? 'Locked' : 'Open';

        $this->showAddItemForm = false;
        $this->editingItemId = null;
        $this->showAddCheckpointForm = false;

        $this->prependHistory(
            'DS',
            'Dapur Sari',
            'Form: '.$previous.' → '.$next,
            $this->formLocked ? 'Form terkunci untuk peninjauan' : 'Form dibuka kembali untuk penyesuaian',
        );

        $this->actionFeedback = $this->formLocked
            ? 'Form Offering dikunci. Chat tetap aktif untuk berdiskusi.'
            : 'Form Offering dibuka kembali untuk diedit.';
    }

    public function approveDeal(): void
    {
        if ($this->isNotDeal) {
            return;
        }

        if ($this->vendorApproved) {
            $this->actionFeedback = 'Vendor sudah menyetujui penawaran ini.';

            return;
        }

        $this->vendorApproved = true;
        $this->formLocked = true;
        $this->showAddItemForm = false;
        $this->editingItemId = null;
        $this->showAddCheckpointForm = false;

        $this->prependHistory(
            'DS',
            'Dapur Sari Catering',
            'Menyetujui Deal dan mengunci form',
            'Form: Open → Locked',
        );

        $this->actionFeedback = 'Persetujuan Vendor dicatat. Menunggu persetujuan Customer.';
    }

    public function markNotDeal(): void
    {
        if ($this->isNotDeal) {
            return;
        }

        $this->isNotDeal = true;
        $this->formLocked = true;
        $this->vendorApproved = false;
        $this->customerApproved = false;
        $this->showAddItemForm = false;
        $this->editingItemId = null;

        $this->prependHistory(
            'DS',
            'Dapur Sari Catering',
            'Menandai Offering sebagai Not Deal',
            'Riwayat dan chat tetap tersimpan privat',
        );

        $this->actionFeedback = 'Status diubah menjadi Not Deal. Riwayat tetap tersimpan secara privat.';
    }

    public function saveChanges(): void
    {
        $this->actionFeedback = 'Perubahan Offering contoh tersimpan ('.$this->formattedTotal().').';
    }

    public function openAddItem(): void
    {
        if ($this->formLocked) {
            return;
        }

        $this->editingItemId = null;
        $this->showAddItemForm = ! $this->showAddItemForm;
        $this->resetValidation();
    }

    public function addItem(): void
    {
        if ($this->formLocked) {
            return;
        }

        $this->validate([
            'newItemName' => ['required', 'string', 'min:2', 'max:80'],
            'newItemQty' => ['required', 'integer', 'min:1', 'max:10000'],
            'newItemUnit' => ['required', 'string', 'min:1', 'max:20'],
            'newItemUnitPrice' => ['required', 'integer', 'min:1000'],
        ], [
            'newItemName.required' => 'Nama item wajib diisi.',
            'newItemQty.min' => 'Jumlah minimal 1.',
            'newItemUnitPrice.min' => 'Harga satuan minimal Rp1.000.',
        ]);

        $nextId = empty($this->items) ? 1 : (max(array_column($this->items, 'id')) + 1);
        $qty = (int) $this->newItemQty;
        $unit = trim($this->newItemUnit);
        $price = (int) $this->newItemUnitPrice;

        $this->items[] = [
            'id' => $nextId,
            'name' => trim($this->newItemName),
            'subtitle' => 'Menu / layanan',
            'qty' => $qty,
            'unit' => $unit,
            'unitPrice' => $price,
        ];

        $this->prependHistory(
            'DS',
            'Dapur Sari Catering',
            'Menambahkan '.trim($this->newItemName),
            '0 → '.$qty.' '.$unit,
        );

        $this->newItemName = '';
        $this->newItemQty = 1;
        $this->newItemUnit = 'unit';
        $this->newItemUnitPrice = 0;
        $this->showAddItemForm = false;
        $this->actionFeedback = 'Item baru ditambahkan ke Form Offering.';
    }

    public function startEditItem(?int $itemId = null): void
    {
        if ($this->formLocked || empty($this->items)) {
            return;
        }

        $target = null;
        if ($itemId === null) {
            $target = $this->items[0];
        } else {
            foreach ($this->items as $item) {
                if ($item['id'] === $itemId) {
                    $target = $item;
                    break;
                }
            }
        }

        if ($target === null) {
            return;
        }

        $this->showAddItemForm = false;
        $this->editingItemId = $target['id'];
        $this->editItemName = $target['name'];
        $this->editItemQty = (int) $target['qty'];
        $this->editItemUnit = $target['unit'];
        $this->editItemUnitPrice = (int) $target['unitPrice'];
        $this->resetValidation();
    }

    public function updateItem(): void
    {
        if ($this->formLocked || $this->editingItemId === null) {
            return;
        }

        $this->validate([
            'editItemName' => ['required', 'string', 'min:2', 'max:80'],
            'editItemQty' => ['required', 'integer', 'min:1', 'max:10000'],
            'editItemUnit' => ['required', 'string', 'min:1', 'max:20'],
            'editItemUnitPrice' => ['required', 'integer', 'min:1000'],
        ], [
            'editItemName.required' => 'Nama item wajib diisi.',
            'editItemQty.min' => 'Jumlah minimal 1.',
            'editItemUnitPrice.min' => 'Harga satuan minimal Rp1.000.',
        ]);

        foreach ($this->items as $index => $item) {
            if ($item['id'] === $this->editingItemId) {
                $oldQty = $item['qty'];
                $oldUnit = $item['unit'];
                $newQty = (int) $this->editItemQty;
                $newUnit = trim($this->editItemUnit);
                $newPrice = (int) $this->editItemUnitPrice;

                $this->items[$index]['name'] = trim($this->editItemName);
                $this->items[$index]['qty'] = $newQty;
                $this->items[$index]['unit'] = $newUnit;
                $this->items[$index]['unitPrice'] = $newPrice;

                $this->prependHistory(
                    'DS',
                    'Dapur Sari Catering',
                    'Mengubah '.trim($this->editItemName),
                    $oldQty.' '.$oldUnit.' → '.$newQty.' '.$newUnit,
                );
                break;
            }
        }

        $this->editingItemId = null;
        $this->actionFeedback = 'Item berhasil diperbarui.';
    }

    public function removeItem(?int $itemId = null): void
    {
        if ($this->formLocked || count($this->items) <= 1) {
            $this->actionFeedback = count($this->items) <= 1
                ? 'Minimal 1 item harus ada di Form Offering.'
                : null;

            return;
        }

        $targetId = $itemId ?? $this->items[array_key_last($this->items)]['id'];

        foreach ($this->items as $index => $item) {
            if ($item['id'] === $targetId) {
                $removedName = $item['name'];
                unset($this->items[$index]);
                $this->items = array_values($this->items);

                $this->prependHistory(
                    'DS',
                    'Dapur Sari Catering',
                    'Menghapus '.$removedName,
                    'Item dihapus dari penawaran',
                );
                break;
            }
        }

        if ($this->editingItemId === $targetId) {
            $this->editingItemId = null;
        }

        $this->actionFeedback = 'Item dihapus dari Form Offering.';
    }

    public function cycleCheckpointStatus(int $checkpointId): void
    {
        if ($this->formLocked) {
            return;
        }

        $cycle = ['Pending' => 'Scheduled', 'Scheduled' => 'Lunas', 'Lunas' => 'Pending'];

        foreach ($this->checkpoints as $index => $checkpoint) {
            if ($checkpoint['id'] === $checkpointId) {
                $current = $checkpoint['status'];
                $next = $cycle[$current] ?? 'Pending';
                $this->checkpoints[$index]['status'] = $next;

                $this->prependHistory(
                    'DS',
                    'Dapur Sari Catering',
                    'Memperbarui '.$checkpoint['title'],
                    $current.' → '.$next,
                );
                $this->actionFeedback = 'Status '.$checkpoint['title'].' diperbarui menjadi '.$next.'.';
                break;
            }
        }
    }

    public function toggleAddCheckpoint(): void
    {
        if ($this->formLocked) {
            return;
        }

        $this->showAddCheckpointForm = ! $this->showAddCheckpointForm;
        $this->resetValidation();
    }

    public function addCheckpoint(): void
    {
        if ($this->formLocked) {
            return;
        }

        $this->validate([
            'newCheckpointTitle' => ['required', 'string', 'min:2', 'max:40'],
            'newCheckpointAmount' => ['required', 'integer', 'min:10000'],
            'newCheckpointNote' => ['required', 'string', 'min:3', 'max:80'],
        ], [
            'newCheckpointTitle.required' => 'Nama tahap pembayaran wajib diisi.',
            'newCheckpointAmount.min' => 'Nominal tahap minimal Rp10.000.',
            'newCheckpointNote.required' => 'Keterangan jatuh tempo wajib diisi.',
        ]);

        $nextId = empty($this->checkpoints) ? 1 : (max(array_column($this->checkpoints, 'id')) + 1);
        $this->checkpoints[] = [
            'id' => $nextId,
            'title' => trim($this->newCheckpointTitle),
            'amount' => (int) $this->newCheckpointAmount,
            'note' => trim($this->newCheckpointNote).' · Pencatatan saja',
            'status' => 'Scheduled',
        ];

        $this->prependHistory(
            'DS',
            'Dapur Sari Catering',
            'Menambahkan checkpoint '.trim($this->newCheckpointTitle),
            VendorDummyData::formatRupiah((int) $this->newCheckpointAmount),
        );

        $this->newCheckpointTitle = '';
        $this->newCheckpointAmount = 0;
        $this->newCheckpointNote = '';
        $this->showAddCheckpointForm = false;
        $this->actionFeedback = 'Tahap pembayaran baru ditambahkan.';
    }

    public function sendMessage(): void
    {
        $this->validate([
            'replyMessage' => ['required', 'string', 'min:2', 'max:300'],
        ], [
            'replyMessage.required' => 'Tulis pesan terlebih dahulu sebelum mengirim.',
            'replyMessage.min' => 'Pesan minimal 2 karakter.',
        ]);

        $nextId = empty($this->messages) ? 1 : (max(array_column($this->messages, 'id')) + 1);

        $this->messages[] = [
            'id' => $nextId,
            'initials' => 'DS',
            'sender' => 'Dapur Sari',
            'role' => 'vendor',
            'body' => trim($this->replyMessage),
            'time' => now()->format('H.i'),
        ];

        $this->replyMessage = '';
    }

    public function toggleCustomerPreview(): void
    {
        $this->showCustomerPreview = ! $this->showCustomerPreview;
    }

    public function getTotalAmountProperty(): int
    {
        $sum = 0;
        foreach ($this->items as $item) {
            $sum += ((int) $item['qty']) * ((int) $item['unitPrice']);
        }

        return $sum;
    }

    public function formattedTotal(): string
    {
        return VendorDummyData::formatRupiah($this->totalAmount);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getFilteredItemsProperty(): array
    {
        $needle = mb_strtolower(trim($this->search));
        if ($needle === '') {
            return $this->items;
        }

        return array_values(array_filter($this->items, function (array $item) use ($needle): bool {
            return str_contains(mb_strtolower($item['name'].' '.$item['subtitle']), $needle);
        }));
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getFilteredHistoryProperty(): array
    {
        $needle = mb_strtolower(trim($this->search));
        if ($needle === '') {
            return $this->history;
        }

        return array_values(array_filter($this->history, function (array $entry) use ($needle): bool {
            return str_contains(mb_strtolower($entry['actor'].' '.$entry['action'].' '.$entry['detail']), $needle);
        }));
    }

    private function prependHistory(string $initials, string $actor, string $action, string $detail): void
    {
        $nextId = empty($this->history) ? 1 : (max(array_column($this->history, 'id')) + 1);

        array_unshift($this->history, [
            'id' => $nextId,
            'initials' => $initials,
            'actor' => $actor,
            'action' => $action,
            'detail' => $detail,
            'time' => 'Baru saja',
        ]);
    }

    public function render()
    {
        return view('livewire.vendor.offering-workspace');
    }
}
