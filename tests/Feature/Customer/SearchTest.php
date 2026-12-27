<?php

use App\Livewire\Customer\Search;
use Livewire\Livewire;

test('guest can view vendor profile and event selection screen', function () {
    $this->get(route('customer.search'))
        ->assertOk()
        ->assertSee('Cari Vendor / Atelier MUA')
        ->assertSee('Atelier MUA')
        ->assertSee('Pilih Event untuk Offering')
        ->assertSee('Pernikahan Sarah & Andi')
        ->assertSee('Nama Event baru *');
});

test('customer can select an event and create a new event for offering', function () {
    Livewire::test(Search::class)
        ->assertSet('selectedEventId', 1)
        ->call('selectEvent', 2)
        ->assertSet('selectedEventId', 2)
        ->call('startOffering')
        ->assertSee('Offering akan dimulai untuk Engagement Dinner.')
        ->set('newEventName', '')
        ->call('createEventAndStartOffering')
        ->assertHasErrors(['newEventName'])
        ->set('newEventName', 'Akad Sarah & Andi')
        ->call('createEventAndStartOffering')
        ->assertHasNoErrors()
        ->assertSet('selectedEventId', 3)
        ->assertSee('Akad Sarah & Andi')
        ->assertSee('Event baru dibuat. Offering akan dimulai untuk Akad Sarah & Andi.');
});
