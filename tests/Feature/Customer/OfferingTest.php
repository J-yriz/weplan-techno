<?php

use App\Livewire\Customer\Offering;
use Livewire\Livewire;

test('guest can view customer offering workspace', function () {
    $this->get(route('customer.offerings.show'))
        ->assertOk()
        ->assertSee('Lumina Visual Studio')
        ->assertSee('Form Offering')
        ->assertSee('Wedding Day Photo')
        ->assertSee('Percakapan')
        ->assertSee('Change History')
        ->assertSee('Persetujuan Deal: 0 dari 2 pihak');
});

test('customer can send a message and approve the offering', function () {
    Livewire::test(Offering::class)
        ->set('replyMessage', '')
        ->call('sendMessage')
        ->assertHasErrors(['replyMessage'])
        ->set('replyMessage', 'Bisa ditambahkan satu album cetak lagi?')
        ->call('sendMessage')
        ->assertHasNoErrors()
        ->assertSee('Bisa ditambahkan satu album cetak lagi?')
        ->call('approveDeal')
        ->assertSet('customerApproved', true)
        ->assertSee('Customer sudah setuju');
});

test('customer can mark an offering as not deal while keeping its history', function () {
    Livewire::test(Offering::class)
        ->call('markNotDeal')
        ->assertSet('isNotDeal', true)
        ->assertSee('Not Deal')
        ->assertSee('Riwayat tetap tersimpan secara privat.');
});
