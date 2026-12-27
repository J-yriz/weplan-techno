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
        <div class="flex min-h-screen flex-col lg:flex-row">
            <!-- Mobile Header -->
            <header class="sticky top-0 z-30 flex items-center justify-between border-b border-[#E5E7EB] bg-white px-4 py-3 lg:hidden">
                <a
                    href="{{ route('customer.dashboard') }}"
                    wire:navigate
                    class="inline-flex min-h-11 items-center gap-2.5 rounded-full px-1 text-[#242528] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528]"
                >
                    <x-app-logo-icon class="h-8 w-auto text-[#242528]" aria-hidden="true" />
                    <span class="text-sm font-semibold tracking-tight">{{ config('app.name', 'Weplan') }}</span>
                </a>

                <div class="flex items-center gap-2">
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
                </div>
            </header>

            <!-- Mobile Navigation Drawer -->
            <div
                id="customer-mobile-nav"
                x-show="mobileMenuOpen"
                x-cloak
                role="dialog"
                aria-modal="true"
                aria-label="Navigasi customer"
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
                            <a href="{{ route('customer.dashboard') }}" wire:navigate class="inline-flex items-center gap-2.5">
                                <x-app-logo-icon class="h-8 w-auto text-[#242528]" aria-hidden="true" />
                                <span class="text-base font-semibold text-[#242528]">Weplan customer</span>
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
                                href="{{ route('customer.dashboard') }}"
                                wire:navigate
                                @click="mobileMenuOpen = false"
                                aria-current="{{ request()->routeIs('customer.dashboard') ? 'page' : 'false' }}"
                                class="flex min-h-11 items-center gap-3 rounded-full px-4 text-sm font-medium {{ request()->routeIs('customer.dashboard') ? 'border border-[#768D24] bg-[#D6FC69] text-[#242528]' : 'text-[#525561] hover:bg-[#F0F1F4] hover:text-[#242528]' }}"
                            >
                                <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5.5v-6h-5v6H4a1 1 0 0 1-1-1v-9.5Z" />
                                </svg>
                                <span>Dashboard</span>
                            </a>

                            

                            <a
                                href="{{ route('customer.offerings.show') }}"
                                wire:navigate
                                @click="mobileMenuOpen = false"
                                aria-current=""
                                class="flex min-h-11 items-center gap-3 rounded-full px-4 text-sm font-medium {{ request()->routeIs('customer.offerings.*') ? 'border border-[#768D24] bg-[#D6FC69] text-[#242528]' : 'text-[#525561] hover:bg-[#F0F1F4] hover:text-[#242528]' }}"
                            >
                                <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <rect x="4" y="4" width="6.5" height="6.5" rx="1.5" />
                                    <rect x="13.5" y="4" width="6.5" height="6.5" rx="1.5" />
                                    <rect x="4" y="13.5" width="6.5" height="6.5" rx="1.5" />
                                    <rect x="13.5" y="13.5" width="6.5" height="6.5" rx="1.5" />
                                </svg>
                                <span>Offering Privat</span>
                            </a>

                            <a
                                href=""
                                wire:navigate
                                @click="mobileMenuOpen = false"
                                class="flex min-h-11 items-center gap-3 rounded-full px-4 text-sm font-medium text-[#525561] hover:bg-[#F0F1F4] hover:text-[#242528]"
                            >
                                <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V5.5A1.5 1.5 0 0 1 9.5 4h5A1.5 1.5 0 0 1 16 5.5V7m-12 3h16v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-8Z" />
                                </svg>
                                <span>Paket & Layanan</span>
                            </a>

                            <a
                                href="{{ route('customer.search') }}"
                                wire:navigate
                                @click="mobileMenuOpen = false"
                                aria-current="{{ request()->routeIs('customer.search') ? 'page' : 'false' }}"
                                class="flex min-h-11 items-center gap-3 rounded-full px-4 text-sm font-medium {{ request()->routeIs('customer.search') ? 'border border-[#768D24] bg-[#D6FC69] text-[#242528]' : 'text-[#525561] hover:bg-[#F0F1F4] hover:text-[#242528]' }}"
                            >
                                <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <circle cx="10.8" cy="10.8" r="6.3" />
                                    <path stroke-linecap="round" d="m15.5 15.5 4 4" />
                                </svg>
                                <span>Cari customer</span>
                            </a>

                            <a
                               href=""
                                wire:navigate
                                @click="mobileMenuOpen = false"
                                class="flex min-h-11 items-center gap-3 rounded-full px-4 text-sm font-medium text-[#525561] hover:bg-[#F0F1F4] hover:text-[#242528]"
                            >
                                <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <circle cx="12" cy="8" r="3.5" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5.5 19.5a6.5 6.5 0 0 1 13 0" />
                                </svg>
                                <span>Profil customer</span>
                            </a>

                            <a
                                href=""
                                wire:navigate
                                @click="mobileMenuOpen = false"
                                aria-current="{{ request()->routeIs('customer.subscription') ? 'page' : 'false' }}"
                                class="flex min-h-11 items-center gap-3 rounded-full px-4 text-sm font-medium {{ request()->routeIs('customer.subscription') ? 'border border-[#768D24] bg-[#D6FC69] text-[#242528]' : 'text-[#525561] hover:bg-[#F0F1F4] hover:text-[#242528]' }}"
                            >
                                <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <rect x="4" y="5.5" width="16" height="14.5" rx="2.5" />
                                    <path stroke-linecap="round" d="M8 3.5v4M16 3.5v4M4 10h16" />
                                </svg>
                                <span>Langganan customer</span>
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
                            <span>Panduan customer</span>
                        </button>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="flex min-h-11 w-full cursor-pointer items-center gap-3 rounded-full px-4 text-left text-sm font-medium text-[#900B09] hover:bg-[#FDD3D0]/50"
                            >
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>
                </nav>
            </div>

            <!-- Desktop Left Navigation Rail -->
            <aside
                aria-label="Navigasi customer"
                class="hidden lg:sticky lg:top-0 lg:flex lg:h-screen lg:w-20 lg:shrink-0 lg:flex-col lg:items-center lg:justify-between lg:border-e lg:border-[#E5E7EB] lg:bg-[#FAFAFB] lg:py-6"
            >
                <a
                    href=""
                    wire:navigate
                    aria-label="Beranda Weplan customer"
                    class="inline-flex size-14 items-center justify-center rounded-2xl text-[#242528] transition-colors hover:bg-[#F0F1F4] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528]"
                >
                    <x-app-logo-icon class="h-10 w-auto text-[#242528]" aria-hidden="true" />
                </a>

                <nav aria-label="Menu utama" class="flex flex-col items-center gap-2.5">
                    <a
                        href="{{ route('customer.dashboard') }}"
                        wire:navigate
                        title="Dashboard"
                        aria-label="Dashboard"
                        aria-current="{{ request()->routeIs('customer.dashboard') ? 'page' : 'false' }}"
                        class="inline-flex size-11 items-center justify-center rounded-full transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528] {{ request()->routeIs('customer.dashboard') ? 'border border-[#768D24] bg-[#D6FC69] text-[#242528]' : 'text-[#525561] hover:bg-[#F0F1F4] hover:text-[#242528]' }}"
                    >
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5.5v-6h-5v6H4a1 1 0 0 1-1-1v-9.5Z" />
                        </svg>
                    </a>

                    

                    <a
                        href="{{ route('customer.offerings.show') }}"
                        wire:navigate
                        title="Offering Privat"
                        aria-label="Offering Privat"
                        aria-current="{{ request()->routeIs('customer.offerings.*') ? 'page' : 'false' }}"
                        class="inline-flex size-11 items-center justify-center rounded-full transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528] {{ request()->routeIs('customer.offerings.*') ? 'border border-[#768D24] bg-[#D6FC69] text-[#242528]' : 'text-[#525561] hover:bg-[#F0F1F4] hover:text-[#242528]' }}"
                    >
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <rect x="4" y="4" width="6.5" height="6.5" rx="1.5" />
                            <rect x="13.5" y="4" width="6.5" height="6.5" rx="1.5" />
                            <rect x="4" y="13.5" width="6.5" height="6.5" rx="1.5" />
                            <rect x="13.5" y="13.5" width="6.5" height="6.5" rx="1.5" />
                        </svg>
                    </a>

                    <a
                        href=""
                        wire:navigate
                        title="Paket & Layanan"
                        aria-label="Paket & Layanan"
                        class="inline-flex size-11 items-center justify-center rounded-full text-[#525561] transition-colors hover:bg-[#F0F1F4] hover:text-[#242528] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528]"
                    >
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V5.5A1.5 1.5 0 0 1 9.5 4h5A1.5 1.5 0 0 1 16 5.5V7m-12 3h16v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-8Z" />
                        </svg>
                    </a>

                    <a
                        href="{{ route('customer.search') }}"
                        wire:navigate
                        title="Cari customer"
                        aria-label="Cari customer"
                        aria-current="{{ request()->routeIs('customer.search') ? 'page' : 'false' }}"
                        class="inline-flex size-11 items-center justify-center rounded-full transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528] {{ request()->routeIs('customer.search') ? 'border border-[#768D24] bg-[#D6FC69] text-[#242528]' : 'text-[#525561] hover:bg-[#F0F1F4] hover:text-[#242528]' }}"
                    >
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <circle cx="10.8" cy="10.8" r="6.3" />
                            <path stroke-linecap="round" d="m15.5 15.5 4 4" />
                        </svg>
                    </a>

                    <a
                        href=""
                        wire:navigate
                        title="Profil customer"
                        aria-label="Profil dan pengaturan akun"
                        class="inline-flex size-11 items-center justify-center rounded-full text-[#525561] transition-colors hover:bg-[#F0F1F4] hover:text-[#242528] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528]"
                    >
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <circle cx="12" cy="8" r="3.5" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5.5 19.5a6.5 6.5 0 0 1 13 0" />
                        </svg>
                    </a>

                    <a
                        href=""
                        wire:navigate
                        title="Langganan customer"
                        aria-label="Langganan customer"
                        aria-current="{{ request()->routeIs('customer.subscription') ? 'page' : 'false' }}"
                        class="inline-flex size-11 items-center justify-center rounded-full transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528] {{ request()->routeIs('customer.subscription') ? 'border border-[#768D24] bg-[#D6FC69] text-[#242528]' : 'text-[#525561] hover:bg-[#F0F1F4] hover:text-[#242528]' }}"
                    >
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <rect x="4" y="5.5" width="16" height="14.5" rx="2.5" />
                            <path stroke-linecap="round" d="M8 3.5v4M16 3.5v4M4 10h16" />
                        </svg>
                    </a>
                </nav>

                <div class="flex flex-col items-center gap-3">
                    <button
                        type="button"
                        @click="helpOpen = true"
                        title="Panduan customer"
                        aria-label="Buka Panduan customer"
                        class="inline-flex size-11 cursor-pointer items-center justify-center rounded-full bg-[#F0F1F4] text-sm font-semibold text-[#242528] transition-colors hover:bg-[#E5E7EB] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528]"
                    >
                        ?
                    </button>

                    <div class="relative" x-data="{ accountOpen: false }" @keydown.escape.window="accountOpen = false">
                        <button
                            type="button"
                            @click="accountOpen = !accountOpen"
                            :aria-expanded="accountOpen.toString()"
                            aria-label="Menu akun"
                            class="inline-flex size-11 cursor-pointer items-center justify-center rounded-full bg-[#F0F1F4] text-xs font-semibold text-[#242528] transition-colors hover:bg-[#E5E7EB] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528]"
                        >
                            DS
                        </button>

                        <div
                            x-show="accountOpen"
                            x-cloak
                            @click.outside="accountOpen = false"
                            class="absolute bottom-0 left-14 z-40 w-56 rounded-2xl border border-[#E5E7EB] bg-white p-2"
                        >
                            <div class="px-3 py-2">
                                <p class="truncate text-sm font-semibold text-[#242528]">Dapur Sari</p>
                                <p class="truncate text-xs text-[#525561]">test@example.com</p>
                            </div>
                            <div class="my-1 border-t border-[#E5E7EB]"></div>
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
                                    data-test="logout-button"
                                    class="flex min-h-11 w-full cursor-pointer items-center rounded-xl px-3 text-left text-sm font-medium text-[#900B09] hover:bg-[#FDD3D0]/40"
                                >
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </aside>

            <!-- Main Content Area -->
            <main class="min-w-0 flex-1 bg-white">
                {{ $slot }}
            </main>
        </div>

        <!-- Shared Panduan customer Modal -->
        <div
            x-show="helpOpen"
            x-cloak
            role="dialog"
            aria-modal="true"
            aria-labelledby="shared-help-modal-title"
            class="fixed inset-0 z-50 flex items-center justify-center p-4"
        >
            <div class="fixed inset-0 bg-[#242528]/40" @click="helpOpen = false" aria-hidden="true"></div>

            <div class="relative z-10 w-full max-w-lg rounded-3xl bg-white p-6 sm:p-7">
                <div class="flex items-start justify-between gap-4">
                    <h3 id="shared-help-modal-title" class="text-xl font-semibold text-[#242528]">
                        Panduan Workspace customer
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
                    <p>Workspace customer menggunakan data contoh untuk meninjau alur Dashboard, Offering Privat, dan Langganan customer.</p>
                    <p>Di halaman <strong>Offering Privat</strong>, customer dapat mengunci atau membuka kembali form tanpa menonaktifkan percakapan.</p>
                    <p>Status <strong>Applied</strong> aktif hanya setelah customer dan customer sama-sama menyetujui penawaran.</p>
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
