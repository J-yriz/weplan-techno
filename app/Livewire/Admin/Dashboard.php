<?php

namespace App\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::admin-layout')]
#[Title('Platform Admin')]
class Dashboard extends Component
{
    public string $search = '';

    public string $packageName = '';

    public string $packagePrice = 'Belum ditetapkan';

    public string $packageFeatureLimit = 'Belum ditetapkan';

    public string $trialStatus = 'Trial';

    public ?string $actionFeedback = null;

    /**
     * @var array<int, array<string, string>>
     */
    public array $accounts = [
        [
            'name' => 'Dapur Sari Catering',
            'role' => 'Vendor',
            'subscriptionStatus' => 'Trial',
            'trialRemaining' => '24 / 30 hari',
            'secondaryAction' => 'Trial / paket',
        ],
        [
            'name' => 'Lumina Visual Studio',
            'role' => 'Vendor',
            'subscriptionStatus' => 'Aktif',
            'trialRemaining' => 'Selesai',
            'secondaryAction' => 'Trial / paket',
        ],
        [
            'name' => 'Sarah Andini',
            'role' => 'Customer',
            'subscriptionStatus' => 'Tanpa langganan',
            'trialRemaining' => 'Tidak berlaku',
            'secondaryAction' => 'Akses',
        ],
    ];

    /**
     * @var array<int, string>
     */
    public array $categories = [
        'Catering',
        'Foto & Gudang (FG)',
        'MUA',
        'Dekorasi · Venue · Entertainment',
    ];

    public function savePackage(): void
    {
        $this->validate([
            'packageName' => ['required', 'string', 'min:3', 'max:80'],
        ], [
            'packageName.required' => 'Nama paket wajib diisi.',
            'packageName.min' => 'Nama paket minimal 3 karakter.',
        ]);

        $this->actionFeedback = $this->packageName.' berhasil disimpan.';
    }

    public function saveTrialStatus(): void
    {
        $this->actionFeedback = 'Status trial diperbarui menjadi '.$this->trialStatus.'.';
    }

    public function accountAction(string $accountName, string $action): void
    {
        $this->actionFeedback = $action.' untuk '.$accountName.' dibuka.';
    }

    public function categoryAction(string $action): void
    {
        $this->actionFeedback = $action.' tersedia pada pengaturan kategori.';
    }

    public function trialAction(string $action): void
    {
        $this->actionFeedback = $action.' tersedia pada pengaturan trial.';
    }

    public function render()
    {
        return view('livewire.admin.dashboard');
    }
}
