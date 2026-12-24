<?php

use App\Livewire\Vendor\Subscription;
use App\Models\User;
use Livewire\Livewire;

test('guests are redirected from vendor subscription page', function () {
    $this->get(route('vendor.subscription'))
        ->assertRedirect(route('login'));
});

test('authenticated users can view vendor subscription page', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $this->get(route('vendor.subscription'))
        ->assertOk()
        ->assertSee('Langganan Vendor')
        ->assertSee('24 hari tersisa')
        ->assertSee('Paket Vendor')
        ->assertSee('Langganan hanya berlaku untuk Vendor')
        ->assertSee('Informasi langganan');
});

test('vendor subscription modals open and validate admin contact message', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    Livewire::test(Subscription::class)
        ->call('openPackagesModal')
        ->assertSee('Ringkasan Paket Vendor')
        ->call('openContactModal')
        ->assertSee('Hubungi Admin')
        ->set('adminMessage', '')
        ->call('sendAdminRequest')
        ->assertHasErrors(['adminMessage'])
        ->set('adminMessage', 'Mohon aktifkan paket Vendor untuk Dapur Sari.')
        ->call('sendAdminRequest')
        ->assertHasNoErrors()
        ->assertSee('Permintaan aktivasi contoh dicatat untuk ditinjau Platform Admin.');
});
