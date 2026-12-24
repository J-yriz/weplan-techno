<div
    class="mx-auto w-full max-w-[1360px] px-4 py-5 sm:px-6 lg:px-9 lg:py-7"
    @keydown.escape.window="$wire.closeModals()"
>
    <!-- Top Bar -->
    <div class="flex flex-wrap items-center justify-between gap-4 pb-6">
        <p class="text-sm font-medium text-[#525561]">
            Vendor / Dashboard <span aria-hidden="true">·</span> <span class="text-[#6B7280]">Data contoh</span>
        </p>

        <div class="relative w-full sm:w-64">
            <label for="vendor-search" class="sr-only">Cari Customer atau Event</label>
            <svg class="pointer-events-none absolute top-1/2 left-4 size-4 -translate-y-1/2 text-[#525561]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <circle cx="11" cy="11" r="7" />
                <path stroke-linecap="round" d="m20 20-3.5-3.5" />
            </svg>
            <input
                id="vendor-search"
                type="search"
                wire:model.live.debounce.200ms="search"
                placeholder="Search..."
                class="min-h-11 w-full rounded-full border border-[#E5E7EB] bg-white py-2 pr-9 pl-10 text-sm text-[#242528] placeholder:text-[#6B7280] focus:border-[#242528] focus:outline-none"
            />
            @if($search !== '')
                <button
                    type="button"
                    wire:click="$set('search', '')"
                    aria-label="Hapus kata kunci pencarian"
                    class="absolute top-1/2 right-2 inline-flex size-8 -translate-y-1/2 cursor-pointer items-center justify-center rounded-full text-[#525561] hover:bg-[#F0F1F4] hover:text-[#242528]"
                >
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            @endif
        </div>
    </div>

    <!-- Page Sub-Header -->
    <div class="flex flex-col justify-between gap-4 pb-7 md:flex-row md:items-end">
        <div>
            <p class="text-xl font-normal text-[#60616A] sm:text-2xl">Selamat pagi, Dapur Sari</p>
            <h1 class="mt-1 text-3xl font-medium tracking-[-0.025em] leading-[1.15] text-[#242528] sm:text-[40px]">
                Dashboard
            </h1>
            <p class="mt-1.5 text-sm text-[#525561]">
                Kelola permintaan dan penawaran dari satu dashboard.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <span class="inline-flex min-h-11 items-center rounded-full bg-[#FFF1C2] px-4 text-xs font-semibold text-[#682D03]">
                Trial tersisa 24 hari
            </span>
            <a
                href="{{ route('vendor.subscription') }}"
                wire:navigate
                class="inline-flex min-h-11 items-center justify-center rounded-full bg-[#F0F1F4] px-5 text-sm font-medium text-[#242528] transition-colors hover:bg-[#E5E7EB] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528]"
            >
                Lihat Paket
            </a>
        </div>
    </div>

    <!-- Row 1: Bento Grid (3 cols / 6 cols / 3 cols on desktop) -->
    <section aria-label="Ringkasan metrik Vendor" class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-12 lg:gap-6">
        <!-- Card 1: Offering Baru -->
        <article class="flex min-w-0 flex-col justify-between rounded-3xl bg-[#F8F8F9] p-6 lg:col-span-3">
            <div>
                <div class="flex items-center gap-2">
                    <span class="inline-block size-2.5 rounded-[3px] border border-[#768D24] bg-[#D6FC69]" aria-hidden="true"></span>
                    <span class="text-[11px] font-semibold uppercase tracking-[0.05em] text-[#525561]">Offering baru</span>
                </div>
                <p class="mt-3 text-5xl font-medium leading-[1.05] tabular-nums text-[#242528]">8</p>
                <p class="mt-1 text-xs text-[#525561]">Perlu ditinjau</p>
            </div>

            <div class="mt-8 grid grid-cols-2 gap-4 border-t border-[#E5E7EB] pt-5">
                <div>
                    <div class="flex items-center gap-1.5">
                        <span class="inline-block size-2 rounded-full bg-[#D97706]" aria-hidden="true"></span>
                        <span class="text-[10px] font-semibold uppercase tracking-[0.04em] text-[#525561]">Sedang negosiasi</span>
                    </div>
                    <p class="mt-2 text-2xl font-medium tabular-nums text-[#242528]">5</p>
                    <p class="mt-0.5 text-xs text-[#525561]">Offering aktif</p>
                </div>

                <div>
                    <div class="flex items-center gap-1.5">
                        <span class="inline-block size-2 rounded-full bg-[#15803D]" aria-hidden="true"></span>
                        <span class="text-[10px] font-semibold uppercase tracking-[0.04em] text-[#525561]">Deal disepakati</span>
                    </div>
                    <p class="mt-2 text-2xl font-medium tabular-nums text-[#242528]">12</p>
                    <p class="mt-0.5 text-xs text-[#525561]">Pada seluruh Event</p>
                </div>
            </div>
        </article>

        <!-- Card 2: Ringkasan Offering Vertical Pill Bar Chart -->
        <article class="flex min-w-0 flex-col justify-between rounded-3xl bg-[#F8F8F9] p-6 lg:col-span-6">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="flex items-center gap-2.5 text-lg font-semibold tracking-[-0.01em] text-[#242528]">
                    <span class="inline-block size-2.5 rounded-[3px] border border-[#768D24] bg-[#D6FC69]" aria-hidden="true"></span>
                    <span>Ringkasan Offering</span>
                </h2>

                @if($statusFilter !== 'all')
                    <button
                        type="button"
                        wire:click="setStatusFilter('{{ $statusFilter }}')"
                        class="inline-flex min-h-9 cursor-pointer items-center rounded-full bg-white px-3 text-xs font-medium text-[#242528] hover:bg-[#F0F1F4]"
                    >
                        Filter aktif · Reset
                    </button>
                @endif
            </div>

            <div class="mt-8 grid grid-cols-3 items-end gap-4 pt-4 sm:gap-8 sm:px-6">
                <!-- Bar 1: Offering (5) -->
                <button
                    type="button"
                    wire:click="setStatusFilter('offering')"
                    aria-pressed="{{ $statusFilter === 'offering' ? 'true' : 'false' }}"
                    class="group flex cursor-pointer flex-col items-center rounded-2xl p-2 transition-colors hover:bg-white/70 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528] {{ $statusFilter === 'offering' ? 'bg-white ring-1 ring-[#242528]' : '' }}"
                >
                    <span class="text-xs font-semibold tabular-nums text-[#242528]">5</span>
                    <span class="mt-1 text-xs font-medium text-[#525561]">Offering</span>
                    <span class="mt-3 flex h-32 items-end justify-center">
                        <span class="block h-14 w-11 rounded-full bg-[#242528] transition-transform group-hover:scale-[1.03]" aria-hidden="true"></span>
                    </span>
                </button>

                <!-- Bar 2: Applied (12) -->
                <button
                    type="button"
                    wire:click="setStatusFilter('applied')"
                    aria-pressed="{{ $statusFilter === 'applied' ? 'true' : 'false' }}"
                    class="group flex cursor-pointer flex-col items-center rounded-2xl p-2 transition-colors hover:bg-white/70 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528] {{ $statusFilter === 'applied' ? 'bg-white ring-1 ring-[#768D24]' : '' }}"
                >
                    <span class="text-xs font-semibold tabular-nums text-[#242528]">12</span>
                    <span class="mt-1 text-xs font-medium text-[#525561]">Applied</span>
                    <span class="mt-3 flex h-32 items-end justify-center">
                        <span class="block h-32 w-11 rounded-full border border-[#768D24] bg-[#D6FC69] transition-transform group-hover:scale-[1.03]" aria-hidden="true"></span>
                    </span>
                </button>

                <!-- Bar 3: Not Deal (2) -->
                <button
                    type="button"
                    wire:click="setStatusFilter('not_deal')"
                    aria-pressed="{{ $statusFilter === 'not_deal' ? 'true' : 'false' }}"
                    class="group flex cursor-pointer flex-col items-center rounded-2xl p-2 transition-colors hover:bg-white/70 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528] {{ $statusFilter === 'not_deal' ? 'bg-white ring-1 ring-[#242528]' : '' }}"
                >
                    <span class="text-xs font-semibold tabular-nums text-[#242528]">2</span>
                    <span class="mt-1 text-xs font-medium text-[#525561]">Not Deal</span>
                    <span class="mt-3 flex h-32 items-end justify-center">
                        <span class="block h-6 w-11 rounded-full bg-[#242528] transition-transform group-hover:scale-[1.03]" aria-hidden="true"></span>
                    </span>
                </button>
            </div>
        </article>

        <!-- Card 3: Lengkapi Profil Vendor -->
        <article class="flex min-w-0 flex-col justify-between rounded-3xl bg-[#F8F8F9] p-6 md:col-span-2 lg:col-span-3">
            <div>
                <h2 class="text-lg font-semibold tracking-[-0.01em] text-[#242528]">
                    Lengkapi Profil Vendor
                </h2>
                <p class="mt-4 text-5xl font-medium leading-[1.05] tabular-nums text-[#242528]">80%</p>
                <p class="mt-3 text-sm leading-relaxed text-[#525561]">
                    Profil lengkap membantu Customer memahami layananmu.
                </p>
            </div>

            <div class="mt-6">
                <div
                    role="progressbar"
                    aria-valuenow="80"
                    aria-valuemin="0"
                    aria-valuemax="100"
                    aria-label="Kelengkapan profil vendor 80 persen"
                    class="h-2.5 w-full overflow-hidden rounded-full bg-[#E5E7EB]"
                >
                    <div class="h-full w-4/5 rounded-full border border-[#768D24] bg-[#D6FC69]"></div>
                </div>
                <p class="mt-2 text-xs font-medium text-[#525561]">80% selesai</p>

                <a
                    href="{{ route('profile.edit') }}"
                    wire:navigate
                    class="mt-5 inline-flex min-h-11 items-center justify-center rounded-full bg-[#F0F1F4] px-5 text-sm font-medium text-[#242528] transition-colors hover:bg-[#E5E7EB] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528]"
                >
                    Lengkapi Profil
                </a>
            </div>
        </article>
    </section>

    <!-- Row 2: Offering Terbaru + Trial Info -->
    <section class="mt-6 grid grid-cols-1 gap-5 lg:grid-cols-12 lg:gap-6">
        <!-- Offering Terbaru -->
        <div id="offering-terbaru" class="min-w-0 rounded-3xl bg-[#F8F8F9] p-6 lg:col-span-8">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h2 class="text-xl font-semibold tracking-[-0.01em] text-[#242528]">Offering terbaru</h2>
                    <p class="mt-1 text-xs text-[#525561]">
                        Setiap Offering terhubung ke satu Event dan satu kebutuhan.
                    </p>
                </div>

                <button
                    type="button"
                    wire:click="toggleShowAll"
                    class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-full bg-white px-5 text-xs font-semibold text-[#242528] transition-colors hover:bg-[#F0F1F4] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528]"
                >
                    {{ $showAll ? 'Tampilkan 3' : 'Lihat semua' }}
                </button>
            </div>

            <!-- Loading State -->
            <div
                wire:loading.flex
                wire:target="search,statusFilter,showAll,resetFilters"
                role="status"
                aria-live="polite"
                class="mt-4 items-center gap-2 rounded-2xl bg-white px-4 py-3 text-xs font-medium text-[#525561]"
            >
                <span>Memuat daftar Offering...</span>
            </div>

            <!-- Offerings List or Empty State -->
            <div class="mt-5 space-y-3" wire:loading.class="opacity-60" wire:target="search,statusFilter,showAll,resetFilters">
                @forelse($this->filteredOfferings as $item)
                    <article
                        wire:key="offering-{{ $item['id'] }}"
                        class="flex flex-col justify-between gap-4 rounded-2xl bg-white p-4 sm:flex-row sm:items-center"
                    >
                        <div class="flex min-w-0 items-center gap-3.5">
                            <span
                                aria-hidden="true"
                                class="inline-flex size-10 shrink-0 items-center justify-center rounded-full bg-[#F0F1F4] text-xs font-semibold text-[#242528]"
                            >
                                {{ $item['initials'] }}
                            </span>

                            <div class="min-w-0">
                                <h3 class="truncate text-sm font-semibold text-[#242528]">{{ $item['customer'] }}</h3>
                                <p class="truncate text-xs text-[#525561]">
                                    {{ $item['event'] }} <span aria-hidden="true">·</span> {{ $item['category'] }}
                                </p>
                                <p class="mt-0.5 text-xs font-semibold tabular-nums text-[#242528]">
                                    {{ $item['valueLabel'] }}
                                </p>
                            </div>
                        </div>

                        <div class="flex shrink-0 flex-row items-center justify-between gap-3 sm:flex-col sm:items-end sm:gap-2">
                            <span class="text-xs font-medium text-[#525561]">{{ $item['metaRight'] }}</span>
                            <a
                                href="{{ route('vendor.offerings.show', $item['id']) }}"
                                wire:navigate
                                class="inline-flex min-h-11 items-center justify-center rounded-full bg-[#242528] px-5 text-xs font-semibold text-white transition-colors hover:bg-black focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528]"
                            >
                                Buka Offering
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="rounded-2xl bg-white p-6 text-center">
                        <p class="text-sm font-medium text-[#242528]">Tidak ada Offering yang cocok.</p>
                        <p class="mt-1 text-xs text-[#525561]">
                            Coba ubah kata kunci pencarian atau tampilkan kembali seluruh status Offering.
                        </p>
                        <button
                            type="button"
                            wire:click="resetFilters"
                            class="mt-4 inline-flex min-h-11 cursor-pointer items-center justify-center rounded-full bg-[#242528] px-5 text-xs font-semibold text-white transition-colors hover:bg-black"
                        >
                            Reset filter
                        </button>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Trial 30 Hari Sage Callout -->
        <aside class="flex min-w-0 flex-col justify-between rounded-3xl border border-[#D7E4B8] bg-[#F4F7EC] p-6 lg:col-span-4">
            <div>
                <h2 class="text-base font-semibold text-[#242528]">
                    Trial 30 hari <span aria-hidden="true">·</span> 24 hari tersisa
                </h2>
                <p class="mt-3 text-sm leading-relaxed text-[#4F4F4F]">
                    Profil aktif muncul di direktori sesuai kategori. Lengkapi profil bisnis, layanan/menu, serta kontak sebelum menerima Offering.
                </p>
                <p class="mt-3 text-sm leading-relaxed text-[#4F4F4F]">
                    Langganan hanya untuk Vendor. Customer dapat merencanakan Event dan berdiskusi tanpa berlangganan.
                </p>
            </div>

            <div class="mt-6 flex flex-wrap gap-2">
                <a
                    href="{{ route('vendor.subscription') }}"
                    wire:navigate
                    class="inline-flex min-h-11 items-center justify-center rounded-full bg-white px-4 text-xs font-semibold text-[#242528] transition-colors hover:bg-[#F0F1F4]"
                >
                    Detail masa trial
                </a>
                <a
                    href="{{ route('profile.edit') }}"
                    wire:navigate
                    class="inline-flex min-h-11 items-center justify-center rounded-full bg-[#242528] px-4 text-xs font-semibold text-white transition-colors hover:bg-black"
                >
                    Atur profil akun
                </a>
            </div>
        </aside>
    </section>

    <!-- Modal: Detail Offering -->
    @if($this->selectedOffering)
        @php($selected = $this->selectedOffering)
        <div
            role="dialog"
            aria-modal="true"
            aria-labelledby="offering-modal-title"
            class="fixed inset-0 z-50 flex items-center justify-center p-4"
        >
            <div class="fixed inset-0 bg-[#242528]/40" wire:click="closeOffering" aria-hidden="true"></div>

            <div class="relative z-10 max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-3xl bg-white p-6 sm:p-7">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            @if($selected['status'] === 'applied')
                                <span class="inline-flex items-center rounded-full bg-[#CFF7D3] px-3 py-1 text-xs font-semibold text-[#02542D]">
                                    {{ $selected['statusLabel'] }}
                                </span>
                            @elseif($selected['status'] === 'not_deal')
                                <span class="inline-flex items-center rounded-full bg-[#FDD3D0] px-3 py-1 text-xs font-semibold text-[#900B09]">
                                    {{ $selected['statusLabel'] }}
                                </span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-[#FFF1C2] px-3 py-1 text-xs font-semibold text-[#682D03]">
                                    {{ $selected['statusLabel'] }}
                                </span>
                            @endif
                            <span class="text-xs font-medium text-[#525561]">Data contoh</span>
                        </div>
                        <h3 id="offering-modal-title" class="mt-2 text-xl font-semibold text-[#242528]">
                            {{ $selected['event'] }}
                        </h3>
                        <p class="mt-0.5 text-sm text-[#525561]">
                            {{ $selected['customer'] }} · {{ $selected['eventDate'] }} · {{ $selected['location'] }}
                        </p>
                    </div>

                    <button
                        type="button"
                        wire:click="closeOffering"
                        aria-label="Tutup detail Offering"
                        class="inline-flex size-11 shrink-0 cursor-pointer items-center justify-center rounded-full bg-[#F0F1F4] text-[#242528] hover:bg-[#E5E7EB]"
                    >
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="mt-5 rounded-2xl bg-[#F8F8F9] p-4">
                    <div class="flex items-center justify-between text-xs font-semibold uppercase tracking-[0.04em] text-[#525561]">
                        <span>Rincian layanan · {{ $selected['category'] }}</span>
                        <span>{{ $selected['pax'] }}</span>
                    </div>

                    <ul class="mt-3 space-y-2.5">
                        @foreach($selected['items'] as $line)
                            @php($lineSubtotal = \App\Support\VendorDummyData::formatRupiah(((int) $line['qty']) * ((int) $line['unitPrice'])))
                            <li class="flex items-center justify-between gap-3 rounded-xl bg-white px-3.5 py-2.5 text-sm">
                                <div>
                                    <p class="font-medium text-[#242528]">{{ $line['name'] }}</p>
                                    <p class="text-xs text-[#525561]">{{ $line['qty'] }} {{ $line['unit'] }}</p>
                                </div>
                                <span class="font-semibold tabular-nums text-[#242528]">{{ $lineSubtotal }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <div class="mt-4 flex items-center justify-between border-t border-[#E5E7EB] pt-3 text-sm">
                        <span class="font-medium text-[#525561]">Total nilai</span>
                        <span class="text-base font-semibold tabular-nums text-[#242528]">{{ $selected['valueFormatted'] }}</span>
                    </div>
                </div>

                <div class="mt-4 rounded-2xl bg-[#F4F7EC] p-4 text-xs text-[#4F4F4F]">
                    <p class="font-semibold text-[#242528]">Status persetujuan: {{ $selected['approval'] }}</p>
                    <p class="mt-1">Catatan terbaru: {{ $selected['note'] }}</p>
                    <p class="mt-1.5 text-[#525561]">
                        Ruang Offering dan catatan ini bersifat privat antara Dapur Sari dan {{ $selected['customer'] }}.
                    </p>
                </div>

                <form wire:submit="saveOfferingNote" class="mt-5 space-y-3">
                    <div>
                        <label for="offering-note-input" class="block text-xs font-semibold text-[#242528]">
                            Perbarui catatan internal contoh
                        </label>
                        <input
                            id="offering-note-input"
                            type="text"
                            wire:model="offeringNote"
                            placeholder="Tulis catatan penawaran atau jadwal..."
                            class="mt-1.5 min-h-11 w-full rounded-xl border border-[#E5E7EB] bg-white px-3.5 text-sm text-[#242528] placeholder:text-[#6B7280] focus:border-[#242528] focus:outline-none"
                        />
                        @error('offeringNote')
                            <p role="alert" class="mt-1.5 text-xs font-medium text-[#900B09]">{{ $message }}</p>
                        @enderror
                        @if($noteFeedback)
                            <p role="status" class="mt-1.5 text-xs font-medium text-[#02542D]">{{ $noteFeedback }}</p>
                        @endif
                    </div>

                    <div class="flex flex-wrap justify-end gap-2 pt-1">
                        <button
                            type="button"
                            wire:click="closeOffering"
                            class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-full bg-[#F0F1F4] px-5 text-sm font-medium text-[#242528] hover:bg-[#E5E7EB]"
                        >
                            Tutup
                        </button>
                        <button
                            type="submit"
                            class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-full bg-[#242528] px-5 text-sm font-semibold text-white hover:bg-black"
                        >
                            Simpan Catatan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Modal: Paket & Trial Vendor -->
    @if($showPackageModal)
        <div
            role="dialog"
            aria-modal="true"
            aria-labelledby="package-modal-title"
            class="fixed inset-0 z-50 flex items-center justify-center p-4"
        >
            <div class="fixed inset-0 bg-[#242528]/40" wire:click="closeModals" aria-hidden="true"></div>

            <div class="relative z-10 w-full max-w-lg rounded-3xl bg-white p-6 sm:p-7">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <span class="inline-flex items-center rounded-full bg-[#FFF1C2] px-3 py-1 text-xs font-semibold text-[#682D03]">
                            Trial 30 hari · 24 hari tersisa
                        </span>
                        <h3 id="package-modal-title" class="mt-2.5 text-xl font-semibold text-[#242528]">
                            Paket & Langganan Vendor
                        </h3>
                    </div>

                    <button
                        type="button"
                        wire:click="closeModals"
                        aria-label="Tutup informasi paket"
                        class="inline-flex size-11 shrink-0 cursor-pointer items-center justify-center rounded-full bg-[#F0F1F4] text-[#242528] hover:bg-[#E5E7EB]"
                    >
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="mt-5 space-y-3 rounded-2xl bg-[#F4F7EC] p-4 text-sm text-[#4F4F4F]">
                    <p class="font-semibold text-[#242528]">Status saat ini: Masa percobaan aktif (Data contoh)</p>
                    <p>Profil Dapur Sari tampil di direktori kategori Catering dan dapat menerima Offering dari Customer.</p>
                    <p>Aktivasi paket setelah masa trial dikelola langsung oleh Admin platform tanpa pemotongan otomatis.</p>
                </div>

                <div class="mt-5 flex justify-end gap-2">
                    <button
                        type="button"
                        wire:click="closeModals"
                        class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-full bg-[#242528] px-5 text-sm font-semibold text-white hover:bg-black"
                    >
                        Mengerti
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Modal: Panduan Vendor -->
    @if($showHelpModal)
        <div
            role="dialog"
            aria-modal="true"
            aria-labelledby="help-modal-title"
            class="fixed inset-0 z-50 flex items-center justify-center p-4"
        >
            <div class="fixed inset-0 bg-[#242528]/40" wire:click="closeModals" aria-hidden="true"></div>

            <div class="relative z-10 w-full max-w-lg rounded-3xl bg-white p-6 sm:p-7">
                <div class="flex items-start justify-between gap-4">
                    <h3 id="help-modal-title" class="text-xl font-semibold text-[#242528]">
                        Panduan Dashboard Vendor
                    </h3>

                    <button
                        type="button"
                        wire:click="closeModals"
                        aria-label="Tutup panduan"
                        class="inline-flex size-11 shrink-0 cursor-pointer items-center justify-center rounded-full bg-[#F0F1F4] text-[#242528] hover:bg-[#E5E7EB]"
                    >
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="mt-4 space-y-3 text-sm leading-relaxed text-[#4F4F4F]">
                    <p>Halaman ini menampilkan ringkasan permintaan dengan data contoh agar alur kerja Vendor dapat ditinjau sebelum terhubung ke database transaksi.</p>
                    <p>Klik batang grafik <strong>Offering</strong>, <strong>Applied</strong>, atau <strong>Not Deal</strong> untuk menyaring daftar, atau gunakan kolom pencarian di kanan atas.</p>
                    <p>Status <strong>Applied</strong> menandakan kedua pihak menyetujui penawaran, sedangkan <strong>Not Deal</strong> menyimpan riwayat percakapan secara privat.</p>
                </div>

                <div class="mt-6 flex justify-end">
                    <button
                        type="button"
                        wire:click="closeModals"
                        class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-full bg-[#242528] px-5 text-sm font-semibold text-white hover:bg-black"
                    >
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
