<?php

use App\Livewire\Vendor\OfferingWorkspace;
use App\Models\User;
use Livewire\Livewire;

test('guests are redirected from vendor offering workspace', function () {
    $this->get(route('vendor.offerings.show'))
        ->assertRedirect(route('login'));
});

test('authenticated users can view vendor offering workspace in open state', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $this->get(route('vendor.offerings.show', 2))
        ->assertOk()
        ->assertSee('Catering: Paket Wedding')
        ->assertSee('Form Open')
        ->assertSee('Open for editing')
        ->assertSee('Paket Prasmanan Premium')
        ->assertSee('Rp59.000.000')
        ->assertSee('Payment Checkpoints')
        ->assertSee('Riwayat Perubahan');
});

test('vendor can add, edit, lock form, send chat while locked, approve deal, and mark not deal', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    Livewire::test(OfferingWorkspace::class, ['offering' => 2])
        ->assertSet('formLocked', false)
        ->call('openAddItem')
        ->set('newItemName', 'Dekorasi Meja Buffet')
        ->set('newItemQty', 1)
        ->set('newItemUnit', 'paket')
        ->set('newItemUnitPrice', 2000000)
        ->call('addItem')
        ->assertHasNoErrors()
        ->assertSee('Dekorasi Meja Buffet')
        ->assertSee('Rp61.000.000')
        ->call('toggleLock')
        ->assertSet('formLocked', true)
        ->assertSee('Form Locked')
        ->assertSee('Form terkunci. Kamu tetap bisa mengirim pesan.')
        ->set('replyMessage', '')
        ->call('sendMessage')
        ->assertHasErrors(['replyMessage'])
        ->set('replyMessage', 'Silakan cek kembali rincian menu.')
        ->call('sendMessage')
        ->assertHasNoErrors()
        ->assertSee('Silakan cek kembali rincian menu.')
        ->call('toggleLock')
        ->assertSet('formLocked', false)
        ->call('approveDeal')
        ->assertSet('vendorApproved', true)
        ->assertSet('formLocked', true)
        ->assertSee('Vendor sudah setuju')
        ->call('markNotDeal')
        ->assertSet('isNotDeal', true)
        ->assertSee('Not Deal');
});
