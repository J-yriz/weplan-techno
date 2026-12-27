<?php

namespace App\Livewire\Vendor;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::vendor-layout')]
#[Title('Langganan Vendor')]
class Subscription extends Component
{
    public string $search = '';

    public bool $showPackagesModal = false;

    public bool $showContactModal = false;

    public string $adminMessage = '';

    public ?string $adminFeedback = null;

    public int $trialRemainingDays = 24;

    public int $trialTotalDays = 30;

    public function openPackagesModal(): void
    {
        $this->showContactModal = false;
        $this->showPackagesModal = true;
    }

    public function openContactModal(): void
    {
        $this->showPackagesModal = false;
        $this->adminFeedback = null;
        $this->resetValidation();
        $this->showContactModal = true;
    }

    public function closeModals(): void
    {
        $this->showPackagesModal = false;
        $this->showContactModal = false;
        $this->resetValidation();
    }

    public function sendAdminRequest(): void
    {
        $this->validate([
            'adminMessage' => ['required', 'string', 'min:5', 'max:300'],
        ], [
            'adminMessage.required' => 'Tulis pesan atau kebutuhan paket untuk Admin.',
            'adminMessage.min' => 'Pesan minimal 5 karakter.',
        ]);

        $this->adminMessage = '';
        $this->adminFeedback = 'Permintaan aktivasi contoh dicatat untuk ditinjau Platform Admin.';
    }

    public function render()
    {
        return view('livewire.vendor.subscription');
    }
}
