<?php

use App\Livewire\Vendor\Dashboard;
use App\Livewire\Vendor\OfferingWorkspace;
use App\Livewire\Vendor\Subscription;
use App\Livewire\Customer\Search;
use App\Livewire\Customer\Dashboard as CustomerDashboard;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? to_route('dashboard')
        : to_route('login');
})->name('home');

Route::livewire('customer/dashboard', CustomerDashboard::class)->name('customer.dashboard');
Route::livewire('customer/search', Search::class)->name('customer.search');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::livewire('dashboard', Dashboard::class)->name('dashboard');
    Route::livewire('vendor/offerings/{offering?}', OfferingWorkspace::class)->name('vendor.offerings.show');
    Route::livewire('vendor/langganan', Subscription::class)->name('vendor.subscription');

});

require __DIR__.'/settings.php';
