<?php

use App\Livewire\Admin\Dashboard;
use Livewire\Livewire;

test('guest can view admin platform dashboard', function () {
    $this->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Operasional platform')
        ->assertSee('Akun & langganan')
        ->assertSee('Kategori Vendor')
        ->assertSee('Paket Vendor')
        ->assertSee('Trial & status')
        ->assertSee('Dapur Sari Catering');
});

test('login page exposes admin demo entry point', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('Masuk sebagai Admin (Demo)')
        ->assertSee(route('admin.dashboard'));
});

test('admin can save a package and update trial status', function () {
    Livewire::test(Dashboard::class)
        ->set('packageName', '')
        ->call('savePackage')
        ->assertHasErrors(['packageName'])
        ->set('packageName', 'Paket Growth Vendor')
        ->set('packagePrice', 'Rp500.000 / bulan')
        ->set('packageFeatureLimit', '10 kategori aktif')
        ->call('savePackage')
        ->assertHasNoErrors()
        ->assertSee('Paket Growth Vendor berhasil disimpan.')
        ->set('trialStatus', 'Aktif')
        ->call('saveTrialStatus')
        ->assertSee('Status trial diperbarui menjadi Aktif.');
});
