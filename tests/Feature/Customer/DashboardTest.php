<?php

use App\Livewire\Customer\Dashboard;
use Livewire\Livewire;

test('customer dashboard renders with design content and metrics', function () {
    $this->get('/customer')
        ->assertOk()
        ->assertSee('Customer / Ringkasan')
        ->assertSee('Selamat datang, Sarah')
        ->assertSee('Dashboard')
        ->assertSee('Buat Event Baru')
        ->assertSee('Total Event')
        ->assertDontSee('Vendor Terhubung')
        ->assertDontSee('Offering Aktif')
        ->assertSee('Pernikahan Sarah & Andi')
        ->assertSee('1 dari 4')
        ->assertSee('Engagement Dinner')
        ->assertSee('hari lagi')
        ->assertDontSee('hover:underline', escape: false)
        ->assertSee('Mulai rencana pernikahanmu')
        ->assertSee('Kebutuhan Vendor')
        ->assertSee('Catering')
        ->assertSee('Applied')
        ->assertSee('Foto & Gudang')
        ->assertSee('Offering')
        ->assertSee('MUA')
        ->assertSee('Not Deal')
        ->assertSee('Dekorasi')
        ->assertSee('Need Vendor');
});

test('customer dashboard filters vendor requirements by search query', function () {
    Livewire::test(Dashboard::class)
        ->set('search', 'Catering')
        ->assertSee('wire:key="req-101"', escape: false)
        ->assertDontSee('wire:key="req-104"', escape: false)
        ->set('search', 'tidak-ada')
        ->assertSee('Tidak ada kebutuhan Vendor yang cocok');
});

test('customer event index, event detail, and offer routes load successfully', function () {
    $this->get('/customer/event')
        ->assertOk()
        ->assertSee('Event Saya')
        ->assertSee('Pernikahan Sarah & Andi')
        ->assertSee('Engagement Dinner');

    $this->get('/customer/event/1')
        ->assertOk()
        ->assertSee('Pernikahan Sarah & Andi')
        ->assertSee('Dapur Sari Catering');

    $this->get('/customer/event/999')
        ->assertNotFound();

    $this->get('/customer/offer')
        ->assertOk()
        ->assertSee('Offering Privat')
        ->assertSee('Lensa Utama Studio');

    $this->get('/customer/calendar')
        ->assertOk()
        ->assertSee('Kalender');
});
