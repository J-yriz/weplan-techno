<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body
        class="min-h-screen bg-white text-[#242528] antialiased"
        x-data="{
            mobileMenuOpen: false,
            helpOpen: false,
            closeMenu() {
                this.mobileMenuOpen = false;
                this.$nextTick(() => this.$refs.mobileMenuButton?.focus());
            }
        }"
        @keydown.escape.window="if (mobileMenuOpen) closeMenu(); if (helpOpen) helpOpen = false;"
    >
        @php
            $displayName = auth()->check() ? auth()->user()->name : 'Sarah Andini';
            $displayEmail = auth()->check() ? auth()->user()->email : 'sarah@weplan.id';
            $displayInitials = auth()->check() ? auth()->user()->initials() : 'SA';
            $isDashboardActive = request()->routeIs('customer.home', 'customer.dashboard');
            $isEventsActive = request()->routeIs('customer.events.*');
            $isCalendarActive = request()->routeIs('customer.calendar');
            $isSearchActive = request()->routeIs('customer.search');
            $isOffersActive = request()->routeIs('customer.offers.*');
        @endphp

        <div class="flex min-h-screen flex-col lg:flex-row">
            <!-- Mobile Header -->
            <header class="sticky top-0 z-30 flex items-center justify-between border-b border-[#E5E7EB] bg-white px-4 py-3 lg:hidden">
                <a
                    href="{{ route('customer.home') }}"
                    wire:navigate
                    class="inline-flex min-h-11 items-center gap-2.5 rounded-full px-1 text-[#242528] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528]"
                >
                    <x-app-logo-icon class="h-8 w-auto text-[#242528]" aria-hidden="true" />
                    <span class="text-sm font-semibold tracking-tight">{{ config('app.name', 'Weplan') }}</span>
                </a>

                <button
                    type="button"
                    x-ref="mobileMenuButton"
                    @click="mobileMenuOpen = true"
                    :aria-expanded="mobileMenuOpen.toString()"
                    aria-controls="customer-mobile-nav"
                    class="inline-flex min-h-11 cursor-pointer items-center gap-2 rounded-full bg-[#F0F1F4] px-4 text-sm font-medium text-[#242528] transition-colors hover:bg-[#E5E7EB] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528]"
                >
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                    <span>Menu</span>
                </button>
            </header>

            <!-- Mobile Navigation Drawer -->
            <div
                id="customer-mobile-nav"
                x-show="mobileMenuOpen"
                x-cloak
                role="dialog"
                aria-modal="true"
                aria-label="Navigasi Customer"
                class="fixed inset-0 z-50 flex lg:hidden"
            >
                <div
                    class="fixed inset-0 bg-[#242528]/35"
                    @click="closeMenu()"
                    aria-hidden="true"
                ></div>

                <nav class="relative z-10 flex h-full w-72 max-w-[85vw] flex-col justify-between border-e border-[#E5E7EB] bg-[#FAFAFB] p-5">
                    <div>
                        <div class="flex items-center justify-between pb-6">
                            <a href="{{ route('customer.home') }}" wire:navigate class="inline-flex items-center gap-2.5">
                                <x-app-logo-icon class="h-8 w-auto text-[#242528]" aria-hidden="true" />
                                <span class="text-base font-semibold text-[#242528]">Weplan Customer</span>
                            </a>
                            <button
                                type="button"
                                @click="closeMenu()"
                                aria-label="Tutup menu"
                                class="inline-flex size-11 cursor-pointer items-center justify-center rounded-full bg-[#F0F1F4] text-[#242528] hover:bg-[#E5E7EB] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528]"
                            >
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <div class="space-y-1.5">
                            <a
                                href="{{ route('customer.home') }}"
                                wire:navigate
                                @click="mobileMenuOpen = false"
                                aria-current="{{ $isDashboardActive ? 'page' : 'false' }}"
                                class="flex min-h-11 items-center gap-3 rounded-full px-4 text-sm font-medium {{ $isDashboardActive ? 'bg-[#D6FC69] text-[#242528]' : 'text-[#525561] hover:bg-[#F0F1F4] hover:text-[#242528]' }}"
                            >
                                <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5.5v-6h-5v6H4a1 1 0 0 1-1-1v-9.5Z" />
                                </svg>
                                <span>Dashboard</span>
                            </a>

                            <a
                                href="{{ route('customer.events.index') }}"
                                wire:navigate
                                @click="mobileMenuOpen = false"
                                aria-current="{{ $isEventsActive ? 'page' : 'false' }}"
                                class="flex min-h-11 items-center gap-3 rounded-full px-4 text-sm font-medium {{ $isEventsActive ? 'bg-[#D6FC69] text-[#242528]' : 'text-[#525561] hover:bg-[#F0F1F4] hover:text-[#242528]' }}"
                            >
                                <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 9.5a2.25 2.25 0 0 1 0 5v2.25A1.5 1.5 0 0 0 5.25 18.25h13.5a1.5 1.5 0 0 0 1.5-1.5V14.5a2.25 2.25 0 0 1 0-5V7.25a1.5 1.5 0 0 0-1.5-1.5H5.25a1.5 1.5 0 0 0-1.5 1.5V9.5Z" />
                                    <path stroke-linecap="round" stroke-dasharray="2 2.5" d="M13.5 6.5v11" />
                                </svg>
                                <span>Event Saya</span>
                            </a>

                            <a
                                href="{{ route('customer.calendar') }}"
                                wire:navigate
                                @click="mobileMenuOpen = false"
                                aria-current="{{ $isCalendarActive ? 'page' : 'false' }}"
                                class="flex min-h-11 items-center gap-3 rounded-full px-4 text-sm font-medium {{ $isCalendarActive ? 'bg-[#D6FC69] text-[#242528]' : 'text-[#525561] hover:bg-[#F0F1F4] hover:text-[#242528]' }}"
                            >
                                <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <rect x="4" y="5.5" width="16" height="14.5" rx="2.5" />
                                    <path stroke-linecap="round" d="M8 3.5v4M16 3.5v4M4 10h16" />
                                </svg>
                                <span>Kalender</span>
                            </a>

                            <a
                                href="{{ route('customer.search') }}"
                                wire:navigate
                                @click="mobileMenuOpen = false"
                                aria-current="{{ $isSearchActive ? 'page' : 'false' }}"
                                class="flex min-h-11 items-center gap-3 rounded-full px-4 text-sm font-medium {{ $isSearchActive ? 'bg-[#D6FC69] text-[#242528]' : 'text-[#525561] hover:bg-[#F0F1F4] hover:text-[#242528]' }}"
                            >
                                <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <circle cx="11" cy="11" r="6.5" />
                                    <path stroke-linecap="round" d="m16 16 4 4" />
                                </svg>
                                <span>Cari Vendor</span>
                            </a>

                            <a
                                href="{{ route('customer.offers.index') }}"
                                wire:navigate
                                @click="mobileMenuOpen = false"
                                aria-current="{{ $isOffersActive ? 'page' : 'false' }}"
                                class="flex min-h-11 items-center gap-3 rounded-full px-4 text-sm font-medium {{ $isOffersActive ? 'bg-[#D6FC69] text-[#242528]' : 'text-[#525561] hover:bg-[#F0F1F4] hover:text-[#242528]' }}"
                            >
                                <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 18.5 4 20l1.1-3.4A7.5 7.5 0 1 1 12 19.5a7.4 7.4 0 0 1-4.5-1Z" />
                                </svg>
                                <span>Offering</span>
                            </a>
                        </div>
                    </div>

                    <div class="space-y-2 border-t border-[#E5E7EB] pt-4">
                        <button
                            type="button"
                            @click="mobileMenuOpen = false; helpOpen = true;"
                            class="flex min-h-11 w-full cursor-pointer items-center gap-3 rounded-full px-4 text-left text-sm font-medium text-[#525561] hover:bg-[#F0F1F4] hover:text-[#242528]"
                        >
                            <span class="inline-flex size-6 items-center justify-center rounded-full bg-[#F0F1F4] text-xs font-semibold text-[#242528]">?</span>
                            <span>Panduan Customer</span>
                        </button>

                        @auth
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button
                                    type="submit"
                                    class="flex min-h-11 w-full cursor-pointer items-center gap-3 rounded-full px-4 text-left text-sm font-medium text-[#900B09] hover:bg-[#FDD3D0]/50"
                                >
                                    <span>Keluar ({{ $displayName }})</span>
                                </button>
                            </form>
                        @endauth
                    </div>
                </nav>
            </div>

            <!-- Desktop Left Navigation Rail (4 Customer Icons) -->
            <aside
                aria-label="Navigasi Customer"
                class="hidden lg:sticky lg:top-0 lg:flex lg:h-screen lg:w-20 lg:shrink-0 lg:flex-col lg:items-center lg:justify-between lg:border-e lg:border-[#E5E7EB] lg:bg-[#FAFAFB] lg:py-6"
            >
                <a
                    href="{{ route('customer.home') }}"
                    wire:navigate
                    aria-label="Beranda Weplan Customer"
                    class="inline-flex size-14 items-center justify-center rounded-2xl text-[#242528] transition-colors hover:bg-[#F0F1F4] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528]"
                >
                    <x-app-logo-icon class="h-10 w-auto text-[#242528]" aria-hidden="true" />
                </a>

                <nav aria-label="Menu utama Customer" class="flex flex-col items-center gap-3">
                    <a
                        href="{{ route('customer.home') }}"
                        wire:navigate
                        title="Dashboard"
                        aria-label="Dashboard"
                        aria-current="{{ $isDashboardActive ? 'page' : 'false' }}"
                        class="inline-flex size-11 items-center justify-center rounded-full transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528] {{ $isDashboardActive ? 'bg-[#D6FC69] text-[#242528]' : 'bg-[#F0F1F4]/70 text-[#525561] hover:bg-[#F0F1F4] hover:text-[#242528]' }}"
                    >
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5.5v-6h-5v6H4a1 1 0 0 1-1-1v-9.5Z" />
                        </svg>
                    </a>

                    <a
                        href="{{ route('customer.events.index') }}"
                        wire:navigate
                        title="Event Saya"
                        aria-label="Event Saya"
                        aria-current="{{ $isEventsActive ? 'page' : 'false' }}"
                        class="inline-flex size-11 items-center justify-center rounded-full transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528] {{ $isEventsActive ? 'bg-[#D6FC69] text-[#242528]' : 'bg-[#F0F1F4]/70 text-[#525561] hover:bg-[#F0F1F4] hover:text-[#242528]' }}"
                    >
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 9.5a2.25 2.25 0 0 1 0 5v2.25A1.5 1.5 0 0 0 5.25 18.25h13.5a1.5 1.5 0 0 0 1.5-1.5V14.5a2.25 2.25 0 0 1 0-5V7.25a1.5 1.5 0 0 0-1.5-1.5H5.25a1.5 1.5 0 0 0-1.5 1.5V9.5Z" />
                            <path stroke-linecap="round" stroke-dasharray="2 2.5" d="M13.5 6.5v11" />
                        </svg>
                    </a>

                    <a
                        href="{{ route('customer.calendar') }}"
                        wire:navigate
                        title="Kalender"
                        aria-label="Kalender"
                        aria-current="{{ $isCalendarActive ? 'page' : 'false' }}"
                        class="inline-flex size-11 items-center justify-center rounded-full transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528] {{ $isCalendarActive ? 'bg-[#D6FC69] text-[#242528]' : 'bg-[#F0F1F4]/70 text-[#525561] hover:bg-[#F0F1F4] hover:text-[#242528]' }}"
                    >
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <rect x="4" y="5.5" width="16" height="14.5" rx="2.5" />
                            <path stroke-linecap="round" d="M8 3.5v4M16 3.5v4M4 10h16" />
                        </svg>
                    </a>

                    <a
                        href="{{ route('customer.search') }}"
                        wire:navigate
                        title="Cari Vendor"
                        aria-label="Cari Vendor"
                        aria-current="{{ $isSearchActive ? 'page' : 'false' }}"
                        class="inline-flex size-11 items-center justify-center rounded-full transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528] {{ $isSearchActive ? 'bg-[#D6FC69] text-[#242528]' : 'bg-[#F0F1F4]/70 text-[#525561] hover:bg-[#F0F1F4] hover:text-[#242528]' }}"
                    >
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <circle cx="11" cy="11" r="6.5" />
                            <path stroke-linecap="round" d="m16 16 4 4" />
                        </svg>
                    </a>

                    <a
                        href="{{ route('customer.offers.index') }}"
                        wire:navigate
                        title="Offering"
                        aria-label="Offering dan Chat"
                        aria-current="{{ $isOffersActive ? 'page' : 'false' }}"
                        class="inline-flex size-11 items-center justify-center rounded-full transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528] {{ $isOffersActive ? 'bg-[#D6FC69] text-[#242528]' : 'bg-[#F0F1F4]/70 text-[#525561] hover:bg-[#F0F1F4] hover:text-[#242528]' }}"
                    >
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 18.5 4 20l1.1-3.4A7.5 7.5 0 1 1 12 19.5a7.4 7.4 0 0 1-4.5-1Z" />
                        </svg>
                    </a>
                </nav>

                <div class="flex flex-col items-center gap-3">
                    <button
                        type="button"
                        @click="helpOpen = true"
                        title="Panduan Customer"
                        aria-label="Buka Panduan Customer"
                        class="inline-flex size-11 cursor-pointer items-center justify-center rounded-full bg-[#F0F1F4] text-sm font-semibold text-[#242528] transition-colors hover:bg-[#E5E7EB] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528]"
                    >
                        ?
                    </button>

                    <div class="relative" x-data="{ accountOpen: false }" @keydown.escape.window="accountOpen = false">
                        <button
                            type="button"
                            @click="accountOpen = !accountOpen"
                            :aria-expanded="accountOpen.toString()"
                            aria-label="Menu akun {{ $displayName }}"
                            class="inline-flex size-11 cursor-pointer items-center justify-center rounded-full bg-[#F0F1F4] text-xs font-semibold text-[#242528] transition-colors hover:bg-[#E5E7EB] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528]"
                        >
                            {{ $displayInitials }}
                        </button>

                        <div
                            x-show="accountOpen"
                            x-cloak
                            @click.outside="accountOpen = false"
                            class="absolute bottom-0 left-14 z-40 w-56 rounded-2xl border border-[#E5E7EB] bg-white p-2"
                        >
                            <div class="px-3 py-2">
                                <p class="truncate text-sm font-semibold text-[#242528]">{{ $displayName }}</p>
                                <p class="truncate text-xs text-[#525561]">{{ $displayEmail }}</p>
                            </div>
                            <div class="my-1 border-t border-[#E5E7EB]"></div>
                            @auth
                                <a
                                    href="{{ route('profile.edit') }}"
                                    wire:navigate
                                    class="flex min-h-11 items-center rounded-xl px-3 text-sm font-medium text-[#242528] hover:bg-[#F8F8F9]"
                                >
                                    Pengaturan Akun
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button
                                        type="submit"
                                        class="flex min-h-11 w-full cursor-pointer items-center rounded-xl px-3 text-left text-sm font-medium text-[#900B09] hover:bg-[#FDD3D0]/40"
                                    >
                                        Keluar
                                    </button>
                                </form>
                            @else
                                <a
                                    href="{{ route('login') }}"
                                    class="flex min-h-11 items-center rounded-xl px-3 text-sm font-medium text-[#242528] hover:bg-[#F8F8F9]"
                                >
                                    Masuk
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </aside>

            <!-- Main Content Area -->
            <main class="min-w-0 flex-1 bg-white">
                {{ $slot }}
            </main>
        </div>

        <!-- Shared Panduan Customer Modal -->
        <div
            x-show="helpOpen"
            x-cloak
            role="dialog"
            aria-modal="true"
            aria-labelledby="customer-help-modal-title"
            class="fixed inset-0 z-50 flex items-center justify-center p-4"
        >
            <div class="fixed inset-0 bg-[#242528]/40" @click="helpOpen = false" aria-hidden="true"></div>

            <div class="relative z-10 w-full max-w-lg rounded-3xl bg-white p-6 sm:p-7">
                <div class="flex items-start justify-between gap-4">
                    <h3 id="customer-help-modal-title" class="text-xl font-semibold text-[#242528]">
                        Panduan Workspace Customer
                    </h3>

                    <button
                        type="button"
                        @click="helpOpen = false"
                        aria-label="Tutup panduan"
                        class="inline-flex size-11 shrink-0 cursor-pointer items-center justify-center rounded-full bg-[#F0F1F4] text-[#242528] hover:bg-[#E5E7EB]"
                    >
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="mt-4 space-y-3 text-sm leading-relaxed text-[#4F4F4F]">
                    <p>Workspace Customer menggunakan data contoh untuk meninjau alur perencanaan Event, pencarian Vendor, dan negosiasi Offering.</p>
                    <p>Akses Customer gratis tanpa langganan. Buat Event terlebih dahulu atau cari Vendor untuk langsung membuka Offering privat.</p>
                    <p>Status <strong>Applied</strong> aktif setelah Customer dan Vendor sama-sama menyetujui penawaran.</p>
                </div>

                <div class="mt-6 flex justify-end">
                    <button
                        type="button"
                        @click="helpOpen = false"
                        class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-full bg-[#242528] px-5 text-sm font-semibold text-white hover:bg-black"
                    >
                        Tutup
                    </button>
                </div>
            </div>
        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
