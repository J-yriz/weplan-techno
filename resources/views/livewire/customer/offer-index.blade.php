<div class="mx-auto w-full max-w-[1360px] px-4 py-5 sm:px-6 lg:px-9 lg:py-7">
    <div class="flex flex-wrap items-center justify-between gap-4 pb-6">
        <p class="text-sm font-medium text-[#525561]">
            Customer / Offering <span aria-hidden="true">•</span> <span class="text-[#6B7280]">Data contoh</span>
        </p>

        <div class="relative w-full sm:w-56">
            <label for="customer-offer-search" class="sr-only">Cari Offering</label>
            <svg class="pointer-events-none absolute top-1/2 left-4 size-4 -translate-y-1/2 text-[#525561]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <circle cx="11" cy="11" r="7" />
                <path stroke-linecap="round" d="m20 20-3.5-3.5" />
            </svg>
            <input
                id="customer-offer-search"
                type="search"
                wire:model.live.debounce.200ms="search"
                placeholder="Search..."
                class="min-h-10 w-full rounded-full border border-[#E5E7EB] bg-white py-2 pr-4 pl-10 text-sm text-[#242528] placeholder:text-[#6B7280] focus:border-[#242528] focus:outline-none"
            />
        </div>
    </div>

    <div class="pb-7">
        <h1 class="text-3xl font-medium tracking-[-0.025em] leading-[1.15] text-[#242528] sm:text-[40px]">
            Offering Privat
        </h1>
        <p class="mt-1.5 text-sm text-[#525561]">
            Daftar diskusi dan penawaran aktif antara kamu dan Vendor.
        </p>
    </div>

    <div class="space-y-3 rounded-3xl bg-[#F8F8F9] p-6">
        @forelse($this->filteredOffers as $offer)
            @php
                $badgeClass = match ($offer['status']) {
                    'applied' => 'bg-[#E2F9E3] text-[#02542D]',
                    'offering' => 'bg-[#FFF1C2] text-[#682D03]',
                    'not_deal' => 'bg-[#FCE4E2] text-[#900B09]',
                    default => 'bg-[#F0F1F4] text-[#4F4F4F]',
                };
            @endphp
            <article wire:key="offer-{{ $offer['id'] }}" class="flex flex-col justify-between gap-3 rounded-2xl bg-white p-4 sm:flex-row sm:items-center">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-sm font-semibold text-[#242528]">{{ $offer['vendor'] }}</h2>
                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $badgeClass }}">
                            {{ $offer['statusLabel'] }}
                        </span>
                    </div>
                    <p class="mt-0.5 text-xs text-[#525561]">
                        {{ $offer['eventTitle'] }} • {{ $offer['category'] }}
                    </p>
                    <p class="mt-1 text-xs text-[#4F4F4F]">{{ $offer['summary'] }}</p>
                </div>

                <div class="flex items-center gap-3">
                    <span class="text-xs text-[#6B7280]">{{ $offer['updatedAt'] }}</span>
                    <a
                        href="{{ route('customer.events.show', $offer['eventId']) }}"
                        wire:navigate
                        class="inline-flex min-h-9 items-center justify-center rounded-full bg-[#242528] px-4 text-xs font-semibold text-white transition-colors hover:bg-black"
                    >
                        Lihat Event
                    </a>
                </div>
            </article>
        @empty
            <div class="rounded-2xl bg-white p-6 text-center text-sm text-[#525561]">
                Tidak ada Offering yang cocok dengan pencarian "{{ $search }}".
            </div>
        @endforelse
    </div>
</div>
