<div
    class="mx-auto w-full max-w-[1360px] px-4 py-5 sm:px-6 lg:px-9 lg:py-7"
    @keydown.escape.window="$wire.closeModals()"
>
    <!-- Top Bar -->
    <div class="flex flex-wrap items-center justify-between gap-4 pb-6">
        <p class="text-sm font-medium text-[#525561]">
            Vendor / Langganan Vendor <span aria-hidden="true">·</span> <span class="text-[#6B7280]">Data contoh</span>
        </p>

        <div class="relative w-full sm:w-64">
            <label for="subscription-search" class="sr-only">Cari informasi langganan</label>
            <svg class="pointer-events-none absolute top-1/2 left-4 size-4 -translate-y-1/2 text-[#525561]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <circle cx="11" cy="11" r="7" />
                <path stroke-linecap="round" d="m20 20-3.5-3.5" />
            </svg>
            <input
                id="subscription-search"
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

    <!-- Page Header -->
    <div class="pb-7">
        <h1 class="text-3xl font-medium tracking-[-0.025em] leading-[1.15] text-[#242528] sm:text-[40px]">
            Langganan Vendor
        </h1>
        <p class="mt-1.5 text-sm text-[#525561]">
            Dapur Sari Catering <span aria-hidden="true">·</span> Kelola trial dan paket workspace.
        </p>
    </div>

    <!-- Row 1: Trial Aktif (4 cols) + Paket Vendor (8 cols) -->
    <section class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <article class="flex min-w-0 flex-col justify-between rounded-3xl bg-[#F8F8F9] p-6 sm:p-7 lg:col-span-4">
            <div>
                <p class="text-sm font-semibold text-[#242528]">Trial aktif</p>
                <p class="mt-4 text-4xl font-medium leading-[1.08] tabular-nums text-[#242528] sm:text-[42px]">
                    {{ $trialRemainingDays }} hari tersisa
                </p>
                <p class="mt-2 text-xs text-[#525561]">Dari masa trial {{ $trialTotalDays }} hari</p>

                <p class="mt-5 text-sm leading-relaxed text-[#4F4F4F]">
                    Profil Vendor aktif dan dapat muncul di direktori sesuai kategori layanan.
                </p>

                <dl class="mt-5 space-y-2 text-sm text-[#4F4F4F]">
                    <div class="flex flex-wrap gap-1">
                        <dt class="font-semibold text-[#242528]">Status akun:</dt>
                        <dd>Aktif</dd>
                    </div>
                    <div class="flex flex-wrap gap-1">
                        <dt class="font-semibold text-[#242528]">Kategori:</dt>
                        <dd>Catering</dd>
                    </div>
                    <div class="flex flex-wrap gap-1">
                        <dt class="font-semibold text-[#242528]">Paket berbayar:</dt>
                        <dd>belum dipilih</dd>
                    </div>
                </dl>
            </div>

            <div class="mt-7">
                <button
                    type="button"
                    wire:click="openPackagesModal"
                    class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-full bg-[#242528] px-5 text-xs font-semibold text-white transition-colors hover:bg-black focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528]"
                >
                    Lihat paket Vendor
                </button>
            </div>
        </article>

        <article id="paket-vendor" class="flex min-w-0 flex-col justify-between rounded-3xl bg-[#F8F8F9] p-6 sm:p-7 lg:col-span-8">
            <div>
                <h2 class="text-xl font-semibold tracking-[-0.01em] text-[#242528]">Paket Vendor</h2>
                <p class="mt-3 text-sm text-[#4F4F4F]">
                    Paket dan status langganan dikelola Platform Admin.
                </p>

                <div class="mt-5 space-y-4">
                    <div>
                        <p class="text-sm font-semibold text-[#242528]">Harga & periode</p>
                        <p class="mt-1 text-base text-[#525561]">Belum ditetapkan</p>
                    </div>

                    <div>
                        <p class="text-sm font-semibold text-[#242528]">Batas fitur & kustomisasi</p>
                        <p class="mt-1 text-sm leading-relaxed text-[#4F4F4F]">
                            Rincian akan mengikuti paket yang ditetapkan Admin. Tidak ada pembelian otomatis pada tampilan ini.
                        </p>
                    </div>
                </div>
            </div>

            <div class="mt-7">
                <button
                    type="button"
                    wire:click="openContactModal"
                    class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-full bg-[#F0F1F4] px-5 text-xs font-semibold text-[#242528] transition-colors hover:bg-[#E5E7EB] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528]"
                >
                    Hubungi Admin
                </button>
            </div>
        </article>
    </section>

    <!-- Row 2: Sage Notice (4 cols) + Informasi Langganan (8 cols) -->
    <section class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
        <aside class="min-w-0 rounded-3xl border border-[#D7E4B8] bg-[#F4F7EC] p-6 sm:p-7 lg:col-span-4">
            <h2 class="text-base font-semibold text-[#242528]">
                Langganan hanya berlaku untuk Vendor
            </h2>
            <p class="mt-2.5 text-sm leading-relaxed text-[#4F4F4F]">
                Customer tetap dapat membuat Event, mencari Vendor, dan menggunakan Offering tanpa berlangganan Weplan.
            </p>
        </aside>

        <article class="min-w-0 rounded-3xl bg-[#F8F8F9] p-6 sm:p-7 lg:col-span-8">
            <h2 class="text-base font-semibold text-[#242528]">Informasi langganan</h2>
            <p class="mt-2.5 text-sm leading-relaxed text-[#4F4F4F]">
                Trial: masa coba 30 hari. Aktif: paket Vendor berlaku. Kedaluwarsa: masa trial atau langganan telah berakhir.
            </p>
            <p class="mt-3 text-sm leading-relaxed text-[#4F4F4F]">
                Hubungi Admin untuk memperbarui paket atau status. Batas fitur setiap paket masih perlu dipastikan sebelum development.
            </p>

            @if($search !== '')
                <p class="mt-4 rounded-2xl bg-white px-4 py-2.5 text-xs text-[#525561]">
                    Menampilkan informasi terkait kata kunci: <strong class="text-[#242528]">{{ $search }}</strong>.
                </p>
            @endif
        </article>
    </section>

    <!-- Modal: Daftar Paket Vendor (Data contoh) -->
    @if($showPackagesModal)
        <div
            role="dialog"
            aria-modal="true"
            aria-labelledby="vendor-packages-title"
            class="fixed inset-0 z-50 flex items-center justify-center p-4"
        >
            <div class="fixed inset-0 bg-[#242528]/40" wire:click="closeModals" aria-hidden="true"></div>
            <div class="relative z-10 w-full max-w-lg rounded-3xl bg-white p-6 sm:p-7">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <span class="inline-flex items-center rounded-full bg-[#FFF1C2] px-3 py-1 text-xs font-semibold text-[#682D03]">
                            Data contoh · Dikelola Admin
                        </span>
                        <h3 id="vendor-packages-title" class="mt-2.5 text-xl font-semibold text-[#242528]">
                            Ringkasan Paket Vendor
                        </h3>
                    </div>
                    <button
                        type="button"
                        wire:click="closeModals"
                        aria-label="Tutup daftar paket"
                        class="inline-flex size-11 cursor-pointer items-center justify-center rounded-full bg-[#F0F1F4] text-[#242528] hover:bg-[#E5E7EB]"
                    >
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="mt-4 space-y-3">
                    <div class="rounded-2xl bg-[#F4F7EC] p-4">
                        <p class="text-sm font-semibold text-[#242528]">Trial 30 hari (Aktif saat ini)</p>
                        <p class="mt-1 text-xs text-[#4F4F4F]">Tersisa {{ $trialRemainingDays }} hari. Profil aktif di direktori dan dapat bernegosiasi pada Offering.</p>
                    </div>
                    <div class="rounded-2xl bg-[#F8F8F9] p-4">
                        <p class="text-sm font-semibold text-[#242528]">Paket Berbayar (Menunggu penetapan Admin)</p>
                        <p class="mt-1 text-xs text-[#4F4F4F]">Harga, periode, dan batas fitur diatur langsung oleh Platform Admin tanpa penagihan otomatis.</p>
                    </div>
                </div>

                <div class="mt-5 flex justify-end gap-2">
                    <button
                        type="button"
                        wire:click="openContactModal"
                        class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-full bg-[#F0F1F4] px-5 text-xs font-semibold text-[#242528] hover:bg-[#E5E7EB]"
                    >
                        Hubungi Admin
                    </button>
                    <button
                        type="button"
                        wire:click="closeModals"
                        class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-full bg-[#242528] px-5 text-xs font-semibold text-white hover:bg-black"
                    >
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Modal: Hubungi Admin -->
    @if($showContactModal)
        <div
            role="dialog"
            aria-modal="true"
            aria-labelledby="contact-admin-title"
            class="fixed inset-0 z-50 flex items-center justify-center p-4"
        >
            <div class="fixed inset-0 bg-[#242528]/40" wire:click="closeModals" aria-hidden="true"></div>
            <div class="relative z-10 w-full max-w-lg rounded-3xl bg-white p-6 sm:p-7">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <span class="inline-flex items-center rounded-full bg-[#F4F7EC] px-3 py-1 text-xs font-semibold text-[#242528]">
                            Permintaan ke Platform Admin
                        </span>
                        <h3 id="contact-admin-title" class="mt-2.5 text-xl font-semibold text-[#242528]">
                            Hubungi Admin
                        </h3>
                    </div>
                    <button
                        type="button"
                        wire:click="closeModals"
                        aria-label="Tutup form hubungi Admin"
                        class="inline-flex size-11 cursor-pointer items-center justify-center rounded-full bg-[#F0F1F4] text-[#242528] hover:bg-[#E5E7EB]"
                    >
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit="sendAdminRequest" class="mt-4 space-y-3">
                    <div>
                        <label for="admin-request-message" class="block text-xs font-semibold text-[#242528]">
                            Pesan aktivasi atau pertanyaan paket
                        </label>
                        <textarea
                            id="admin-request-message"
                            rows="3"
                            wire:model="adminMessage"
                            placeholder="Contoh: Mohon info aktivasi paket Vendor untuk Dapur Sari setelah trial selesai."
                            class="mt-1.5 w-full rounded-2xl border border-[#E5E7EB] bg-white p-3.5 text-sm text-[#242528] placeholder:text-[#6B7280] focus:border-[#242528] focus:outline-none"
                        ></textarea>
                        @error('adminMessage')
                            <p role="alert" class="mt-1.5 text-xs font-medium text-[#900B09]">{{ $message }}</p>
                        @enderror
                        @if($adminFeedback)
                            <p role="status" class="mt-1.5 text-xs font-medium text-[#02542D]">{{ $adminFeedback }}</p>
                        @endif
                    </div>

                    <div class="flex justify-end gap-2 pt-1">
                        <button
                            type="button"
                            wire:click="closeModals"
                            class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-full bg-[#F0F1F4] px-5 text-xs font-semibold text-[#242528] hover:bg-[#E5E7EB]"
                        >
                            Tutup
                        </button>
                        <button
                            type="submit"
                            class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-full bg-[#242528] px-5 text-xs font-semibold text-white hover:bg-black"
                        >
                            Kirim Permintaan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
