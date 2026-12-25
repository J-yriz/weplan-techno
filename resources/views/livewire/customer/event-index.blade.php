<div class="mx-auto w-full max-w-[1360px] px-4 py-5 sm:px-6 lg:px-9 lg:py-7">
    <div class="flex flex-wrap items-center justify-between gap-4 pb-6">
        <p class="text-sm font-medium text-[#525561]">
            Customer / Event <span aria-hidden="true">•</span> <span class="text-[#6B7280]">Data contoh</span>
        </p>

        <div class="relative w-full sm:w-56">
            <label for="customer-event-search" class="sr-only">Cari Event</label>
            <svg class="pointer-events-none absolute top-1/2 left-4 size-4 -translate-y-1/2 text-[#525561]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <circle cx="11" cy="11" r="7" />
                <path stroke-linecap="round" d="m20 20-3.5-3.5" />
            </svg>
            <input
                id="customer-event-search"
                type="search"
                wire:model.live.debounce.200ms="search"
                placeholder="Search..."
                class="min-h-10 w-full rounded-full border border-[#E5E7EB] bg-white py-2 pr-4 pl-10 text-sm text-[#242528] placeholder:text-[#6B7280] focus:border-[#242528] focus:outline-none"
            />
        </div>
    </div>

    <div class="flex flex-col justify-between gap-4 pb-7 md:flex-row md:items-end">
        <div>
            <h1 class="text-3xl font-medium tracking-[-0.025em] leading-[1.15] text-[#242528] sm:text-[40px]">
                Event Saya
            </h1>
            <p class="mt-1.5 text-sm text-[#525561]">
                Kelola seluruh Event dan kebutuhan Vendor kamu dari sini.
            </p>
        </div>

        <a
            href="{{ route('customer.home') }}"
            wire:navigate
            class="inline-flex min-h-10 items-center justify-center rounded-full bg-[#F0F1F4] px-5 text-xs font-semibold text-[#242528] transition-colors hover:bg-[#E5E7EB]"
        >
            Kembali ke Dashboard
        </a>
    </div>

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        @forelse($this->filteredEvents as $event)
            <article wire:key="event-{{ $event['id'] }}" class="flex flex-col justify-between rounded-3xl bg-[#F8F8F9] p-6">
                <div>
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 class="text-xl font-medium text-[#242528]">{{ $event['title'] }}</h2>
                        <span class="inline-flex items-center rounded-full bg-[#EFF0F4] px-3 py-1 text-xs font-medium text-[#242528]">
                            {{ $event['status'] }}
                        </span>
                    </div>
                    <p class="mt-1 text-xs text-[#525561]">{{ $event['dateLabel'] }} • {{ $event['city'] }}</p>
                    <p class="mt-4 text-sm text-[#4F4F4F]">{{ $event['summary'] }}</p>
                </div>

                <div class="mt-6 flex items-center justify-between gap-3">
                    <span class="text-xs font-semibold tabular-nums text-[#525561]">
                        Kebutuhan Applied: {{ $event['appliedCount'] }}/{{ $event['totalRequirements'] }}
                    </span>

                    <a
                        href="{{ route('customer.events.show', $event['id']) }}"
                        wire:navigate
                        class="inline-flex min-h-10 items-center justify-center rounded-full bg-[#242528] px-5 text-xs font-semibold text-white transition-colors hover:bg-black"
                    >
                        Buka Event
                    </a>
                </div>
            </article>
        @empty
            <div class="col-span-full rounded-3xl bg-[#F8F8F9] p-8 text-center text-sm text-[#525561]">
                Tidak ada Event yang cocok dengan pencarian "{{ $search }}".
            </div>
        @endforelse
    </div>
</div>
