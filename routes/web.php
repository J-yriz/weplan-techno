<?php

use App\Livewire\Customer\Calendar as CustomerCalendar;
use App\Livewire\Customer\Dashboard as CustomerDashboard;
use App\Livewire\Customer\EventIndex as CustomerEventIndex;
use App\Livewire\Customer\EventShow as CustomerEventShow;
use App\Livewire\Customer\OfferIndex as CustomerOfferIndex;
use App\Livewire\Customer\Search;
use App\Livewire\Vendor\Dashboard;
use App\Livewire\Vendor\OfferingWorkspace;
use App\Livewire\Vendor\Subscription;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? to_route('dashboard')
        : to_route('login');
})->name('home');

Route::prefix('customer')->name('customer.')->group(function () {
    Route::livewire('/', CustomerDashboard::class)->name('home');
    Route::livewire('dashboard', CustomerDashboard::class)->name('dashboard');
    Route::livewire('event', CustomerEventIndex::class)->name('events.index');
    Route::livewire('event/{eventId}', CustomerEventShow::class)->name('events.show');
    Route::livewire('calendar', CustomerCalendar::class)->name('calendar');
    Route::livewire('offer', CustomerOfferIndex::class)->name('offers.index');
    Route::livewire('search', Search::class)->name('search');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::livewire('dashboard', Dashboard::class)->name('dashboard');
    Route::livewire('vendor/offerings/{offering?}', OfferingWorkspace::class)->name('vendor.offerings.show');
    Route::livewire('vendor/langganan', Subscription::class)->name('vendor.subscription');
});

require __DIR__.'/settings.php';
