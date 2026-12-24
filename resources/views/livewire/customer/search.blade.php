<div
    class="mx-auto w-full max-w-[1360px] px-4 py-5 sm:px-6 lg:px-9 lg:py-7"
    @keydown.escape.window="$wire.closeModals()"
>
    <!-- Top Bar -->
    <div class="flex flex-wrap items-center justify-between gap-4 pb-6">
        <p class="text-sm font-medium text-[#525561]">
            Customer / Profil Vendor dan Pilih Event<span aria-hidden="true">·</span> <span class="text-[#6B7280]">Data contoh</span>
        </p>

        <div class="relative w-full sm:w-64">
            <label for="subscription-search" class="sr-only">Cari Vendor / Atelier MUA</label>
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
            Cari Vendor / Atelier MUA
        </h1>
        <p class="mt-1.5 text-sm text-[#525561]">
            Vendor sudah dipilih. Hubungkan ke Event untuk membuka Offering.
        </p>
    </div>
</div>
