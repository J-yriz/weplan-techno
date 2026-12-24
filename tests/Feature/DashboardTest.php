<?php

use App\Livewire\Vendor\Dashboard;
use App\Models\User;
use Livewire\Livewire;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('login'));
});

test('authenticated users can visit the vendor dashboard', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->get(route('dashboard'));

    $response
        ->assertOk()
        ->assertSee('Selamat pagi, Dapur Sari')
        ->assertSee('Ringkasan Offering')
        ->assertSee('Lengkapi Profil Vendor')
        ->assertSee('Offering terbaru')
        ->assertSee('Sarah Andini')
        ->assertSee('Nadia Putri')
        ->assertSee('Maya Laras')
        ->assertSee('Trial 30 hari');
});

test('vendor dashboard filters offerings by search and status with empty state', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    Livewire::test(Dashboard::class)
        ->set('search', 'Nadia')
        ->assertSee('Nadia Putri')
        ->assertDontSee('Sarah Andini')
        ->set('search', 'tidak-ada-kecocokan')
        ->assertSee('Tidak ada Offering yang cocok.')
        ->call('resetFilters')
        ->assertSee('Sarah Andini')
        ->call('setStatusFilter', 'not_deal')
        ->assertSee('Dian Kusuma')
        ->assertDontSee('Sarah Andini')
        ->call('resetFilters')
        ->call('toggleShowAll')
        ->assertSee('Tari & Putra');
});

test('vendor dashboard opens modals and validates offering notes', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    Livewire::test(Dashboard::class)
        ->call('openOffering', 2)
        ->assertSee('Wedding Nadia & Raka')
        ->set('offeringNote', '')
        ->call('saveOfferingNote')
        ->assertHasErrors(['offeringNote'])
        ->set('offeringNote', 'Menu pembuka sudah dikirim.')
        ->call('saveOfferingNote')
        ->assertHasNoErrors()
        ->assertSee('Catatan contoh tersimpan untuk sesi ini.')
        ->call('openPackageModal')
        ->assertSee('Paket & Langganan Vendor', escape: false)
        ->call('openHelpModal')
        ->assertSee('Panduan Dashboard Vendor')
        ->call('closeModals')
        ->assertSet('showHelpModal', false)
        ->assertSet('showPackageModal', false)
        ->assertSet('selectedOfferingId', null);
});
