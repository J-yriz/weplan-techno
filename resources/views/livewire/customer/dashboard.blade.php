@php
    $displayFirstName = auth()->check() ? str(auth()->user()->name)->before(' ')->toString() : 'Sarah';
    $displayInitials = auth()->check() ? auth()->user()->initials() : 'SA';
    $activeEvent = $this->activeEvent;
    $nextEvent = $this->nextEvent;
    $appliedCount = (int) $activeEvent['appliedCount'];
    $totalRequirements = max(1, (int) $activeEvent['totalRequirements']);
@endphp

<div class="mx-auto w-full max-w-[1360px] px-4 py-5 sm:px-6 lg:px-9 lg:py-7">
    <!-- Top Bar -->
    <div class="flex flex-wrap items-center justify-between gap-4 pb-6">
        <p class="text-sm font-medium text-[#525561]">
            Customer / Ringkasan <span aria-hidden="true">•</span> <span class="text-[#6B7280]">Data contoh</span>
        </p>

        <div class="flex w-full items-center gap-3 sm:w-auto">
            <div class="relative min-w-0 flex-1 sm:w-56">
                <label for="customer-search" class="sr-only">Cari kebutuhan Vendor</label>
                <svg class="pointer-events-none absolute top-1/2 left-4 size-4 -translate-y-1/2 text-[#525561]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" />
                    <path stroke-linecap="round" d="m20 20-3.5-3.5" />
                </svg>
                <input
                    id="customer-search"
                    type="search"
                    wire:model.live.debounce.200ms="search"
                    placeholder="Search..."
                    class="min-h-10 w-full rounded-full border border-[#E5E7EB] bg-white py-2 pr-8 pl-10 text-sm text-[#242528] placeholder:text-[#6B7280] focus:border-[#242528] focus:outline-none"
                />
                @if($search !== '')
                    <button
                        type="button"
                        wire:click="$set('search', '')"
                        aria-label="Hapus kata kunci pencarian"
                        class="absolute top-1/2 right-2 inline-flex size-7 -translate-y-1/2 cursor-pointer items-center justify-center rounded-full text-[#525561] hover:bg-[#F0F1F4] hover:text-[#242528]"
                    >
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                @endif
            </div>

            <span
                aria-hidden="true"
                class="hidden size-8 shrink-0 items-center justify-center rounded-full text-[#6B7280] sm:inline-flex"
            >
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-dasharray="2.5 2.5">
                    <circle cx="12" cy="12" r="8" />
                </svg>
            </span>

            <span
                aria-hidden="true"
                class="hidden size-8 shrink-0 items-center justify-center rounded-full bg-[#F0F1F4] text-[11px] font-semibold text-[#242528] sm:inline-flex"
            >
                {{ $displayInitials }}
            </span>
        </div>
    </div>

    <!-- Page Sub-Header -->
    <div class="flex flex-col justify-between gap-4 pb-6 md:flex-row md:items-center">
        <div>
            <p class="text-xl font-normal text-[#60616A] sm:text-2xl">Selamat datang, {{ $displayFirstName }}</p>
            <h1 class="mt-0.5 text-3xl font-medium tracking-[-0.025em] leading-[1.12] text-[#242528] sm:text-[42px]">
                Dashboard
            </h1>
            <p class="mt-1.5 text-sm text-[#525561]">
                Satu tempat untuk mengatur setiap detail hari istimewamu.
            </p>
        </div>

        <a
            href="{{ route('customer.events.index') }}"
            wire:navigate
            class="inline-flex min-h-11 shrink-0 items-center justify-center rounded-full bg-[#242528] px-5 text-sm font-medium text-white transition-colors hover:bg-black focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528]"
        >
            Buat Event Baru
        </a>
    </div>

    <!-- Row 1: Bento Grid (3 / 6 / 3 on desktop) -->
    <section aria-label="Ringkasan Event Customer" class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-12 lg:gap-5">
        <!-- Card 1: TOTAL EVENT -->
        <article class="flex min-w-0 flex-col justify-between rounded-3xl bg-[#F8F8F9] p-6 shadow-[0_8px_24px_-12px_rgba(36,37,40,0.12),0_2px_6px_-2px_rgba(36,37,40,0.06)] lg:col-span-3">
            <div>
                <div class="flex items-center gap-2">
                    <span class="inline-block size-2.5 rounded-[3px] bg-[#D6FC69]" aria-hidden="true"></span>
                    <span class="text-[11px] font-semibold uppercase tracking-[0.05em] text-[#525561]">Total Event</span>
                </div>
                <p class="mt-1.5 text-xs text-[#525561]">Ringkasan Event aktifmu.</p>
                <p class="mt-4 text-5xl font-medium leading-[1.05] tabular-nums text-[#242528]">{{ count($events) }}</p>
                <p class="mt-2 text-xs text-[#525561]">Event sedang direncanakan</p>
            </div>
        </article>

        <!-- Card 2: Event Kamu + Segmented Circle Progress -->
        <article class="flex min-w-0 flex-col justify-between rounded-3xl bg-[#F8F8F9] px-6 pt-6 pb-0 shadow-[0_8px_24px_-12px_rgba(36,37,40,0.12),0_2px_6px_-2px_rgba(36,37,40,0.06)] lg:col-span-6">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="inline-block size-2.5 rounded-[3px] bg-[#D6FC69]" aria-hidden="true"></span>
                        <h2 class="text-[11px] font-semibold uppercase tracking-[0.05em] text-[#525561]">Event kamu</h2>
                    </div>
                    <p class="mt-1.5 text-xs text-[#525561]">Lanjutkan perencanaan pernikahanmu.</p>
                </div>

                <a
                    href="{{ route('customer.events.index') }}"
                    wire:navigate
                    class="inline-flex min-h-9 shrink-0 items-center justify-center rounded-full bg-[#EFF0F4] px-4 text-xs font-semibold text-[#242528] transition-colors hover:bg-[#E5E7EB] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528]"
                >
                    Lihat semua Event
                </a>
            </div>

            <!-- Inner Receipt Card -->
            <div class="mt-4 flex flex-1 flex-col justify-between rounded-tl-3xl rounded-tr-3xl rounded-b-none bg-white p-5 shadow-[0_-6px_18px_-10px_rgba(36,37,40,0.12)]">
                <div class="flex flex-wrap items-center justify-between gap-3 pb-4">
                    <div>
                        <h3 class="text-xl font-medium tracking-[-0.01em] text-[#242528]">
                            {{ $activeEvent['title'] }}
                        </h3>
                        <p class="mt-0.5 text-xs text-[#525561]">
                            {{ $activeEvent['dateLabel'] }} <span aria-hidden="true">•</span> {{ $activeEvent['city'] }}
                        </p>
                    </div>

                    <span class="inline-flex min-h-8 items-center rounded-full bg-[#EFF0F4] px-4 text-xs font-medium text-[#242528]">
                        {{ $activeEvent['status'] }}
                    </span>
                </div>

                <div class="pt-2">
                    <div class="flex items-center justify-between gap-2 text-xs">
                        <span class="font-medium text-[#525561]">Kebutuhan Applied</span>
                        <span class="font-semibold tabular-nums text-[#242528]">{{ $appliedCount }} dari {{ $totalRequirements }}</span>
                    </div>

                    <!-- Segmented Circle Progress with Hover Tooltip -->
                    <div
                        role="group"
                        aria-label="Kebutuhan Applied {{ $appliedCount }} dari {{ $totalRequirements }}"
                        class="mt-4 flex flex-wrap items-center justify-start gap-3 pb-1"
                    >
                        @foreach($activeEvent['requirements'] as $req)
                            @php
                                $isApplied = $req['status'] === 'applied';
                                $tooltipLabel = $req['category'].' · '.$req['statusLabel'];
                            @endphp
                            <a
                                wire:key="progress-circle-{{ $req['id'] }}"
                                href="{{ route('customer.events.show', $activeEvent['id']) }}"
                                wire:navigate
                                aria-label="{{ $tooltipLabel }}"
                                class="group relative inline-flex size-10 items-center justify-center rounded-full transition-all duration-300 ease-out hover:-translate-y-1.5 hover:scale-110 focus-visible:-translate-y-1.5 focus-visible:scale-110 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528] sm:size-11 {{ $isApplied ? 'bg-[#D6FC69] hover:shadow-[0_10px_20px_-6px_rgba(118,141,36,0.45)] hover:ring-4 hover:ring-[#D6FC69]/45' : 'bg-[#E6E7EC] hover:bg-[#DDE0E6] hover:shadow-[0_10px_20px_-6px_rgba(36,37,40,0.2)] hover:ring-4 hover:ring-[#242528]/10' }}"
                            >
                                <span
                                    aria-hidden="true"
                                    class="size-2 rounded-full opacity-0 transition-all duration-1000 ease-out group-hover:scale-125 group-hover:opacity-100 group-focus-visible:scale-125 group-focus-visible:opacity-100 {{ $isApplied ? 'bg-[#242528]' : 'bg-[#525561]' }}"
                                ></span>
                                <span
                                    role="tooltip"
                                    class="pointer-events-none absolute -top-10 left-1/2 z-10 -translate-x-1/2 translate-y-1.5 scale-95 whitespace-nowrap rounded-full bg-[#242528] px-3 py-1 text-[11px] font-medium text-white opacity-0 shadow-md transition-all duration-200 ease-out group-hover:translate-y-0 group-hover:scale-100 group-hover:opacity-100 group-focus-visible:translate-y-0 duration-1000 group-focus-visible:scale-100 group-focus-visible:opacity-100"
                                >
                                    {{ $tooltipLabel }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </article>

        <!-- Card 3: Event Berikutnya -->
        @if($nextEvent)
            @php
                $daysUntilNextEvent = max(0, (int) now()->startOfDay()->diffInDays(\Illuminate\Support\Carbon::parse($nextEvent['date'])->startOfDay(), false));
            @endphp
            <article class="flex min-w-0 flex-col justify-between rounded-3xl bg-[#F8F8F9] p-6 shadow-[0_8px_24px_-12px_rgba(36,37,40,0.12),0_2px_6px_-2px_rgba(36,37,40,0.06)] md:col-span-2 lg:col-span-3">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="inline-block size-2.5 rounded-[3px] bg-[#D6FC69]" aria-hidden="true"></span>
                        <span class="text-[11px] font-semibold uppercase tracking-[0.05em] text-[#525561]">Event berikutnya</span>
                    </div>
                    <p class="mt-1.5 text-xs text-[#525561]">Jadwal terdekat yang disiapkan.</p>

                    <div class="mt-4 flex items-baseline gap-2">
                        <p class="text-5xl font-medium leading-[1.05] tabular-nums text-[#242528]">
                            {{ $daysUntilNextEvent }}
                        </p>
                        <span class="text-xs font-medium text-[#525561]">hari lagi</span>
                    </div>

                    <h2 class="mt-7 text-lg font-medium text-[#242528]">
                        {{ $nextEvent['title'] }}
                    </h2>
                    <p class="mt-1 text-xs text-[#525561]">
                        {{ $nextEvent['dateLabel'] }} <span aria-hidden="true">•</span> {{ $nextEvent['city'] }}
                    </p>

                    <p class="mt-4 text-xs font-medium text-[#4F4F4F]">{{ $nextEvent['status'] }}</p>
                </div>
            </article>
        @endif
    </section>

    <!-- Row 2: Sage CTA Banner + Kebutuhan Vendor -->
    <section class="mt-5 grid grid-cols-1 gap-5 lg:grid-cols-12 lg:gap-5">
        <!-- Left Callout: Mulai rencana pernikahanmu -->
        <article class="flex min-w-0 items-center justify-between gap-4 rounded-3xl bg-[#F4F7EC] p-6 shadow-[0_8px_24px_-12px_rgba(36,37,40,0.12),0_2px_6px_-2px_rgba(36,37,40,0.06)] sm:p-7 lg:col-span-5">
            <div class="min-w-0">
                <h2 class="text-xl font-medium tracking-[-0.015em] text-[#242528] sm:text-2xl">
                    Mulai rencana pernikahanmu
                </h2>
                <p class="mt-2 max-w-[260px] text-xs leading-relaxed text-[#525561]">
                    Buat Event atau cari Vendor dulu. Keduanya terhubung di Offering.
                </p>

                <div class="mt-5 flex flex-wrap items-center gap-2.5">
                    <a
                        href="{{ route('customer.events.index') }}"
                        wire:navigate
                        class="inline-flex min-h-10 items-center justify-center rounded-full bg-[#242528] px-5 text-xs font-semibold text-white transition-colors hover:bg-black focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528]"
                    >
                        Buat Event
                    </a>
                    <a
                        href="{{ route('customer.search') }}"
                        wire:navigate
                        class="inline-flex min-h-10 items-center justify-center rounded-full bg-white px-5 text-xs font-semibold text-[#242528] transition-colors hover:bg-[#F0F1F4] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528]"
                    >
                        Cari Vendor
                    </a>
                </div>
            </div>

            <!-- Brand Grade Circle -->
            <div
                aria-hidden="true"
                class="hidden size-28 shrink-0 flex-col items-center justify-center rounded-full bg-[#D6FC69] text-[#242528] sm:flex lg:size-32"
            >
                <span class="text-4xl font-semibold leading-none tracking-tight">A</span>
                <span class="mt-1 text-[11px] font-semibold tracking-[0.06em]">WEPLAN</span>
            </div>
        </article>

        <!-- Right Card: Kebutuhan Vendor -->
        <article class="flex min-w-0 flex-col justify-between rounded-3xl bg-[#F8F8F9] p-6 shadow-[0_8px_24px_-12px_rgba(36,37,40,0.12),0_2px_6px_-2px_rgba(36,37,40,0.06)] sm:p-7 lg:col-span-7">
            <div>
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.05em] text-[#525561]">
                            <span class="inline-block size-2.5 rounded-[3px] bg-[#D6FC69]" aria-hidden="true"></span>
                            <span>Kebutuhan Vendor</span>
                        </h2>
                        <p class="mt-1.5 text-xs text-[#525561]">
                            {{ $activeEvent['summary'] }}
                        </p>
                    </div>

                    <a
                        href="{{ route('customer.events.show', $activeEvent['id']) }}"
                        wire:navigate
                        class="inline-flex min-h-9 shrink-0 items-center justify-center rounded-full bg-[#242528] px-4 text-xs font-semibold text-white transition-colors hover:bg-black focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528]"
                    >
                        Buka Event
                    </a>
                </div>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
                @forelse($this->filteredRequirements as $req)
                    @php
                        $badgeClass = match ($req['status']) {
                            'applied' => 'bg-[#E2F9E3] text-[#02542D]',
                            'offering' => 'bg-[#FFF1C2] text-[#682D03]',
                            'not_deal' => 'bg-[#FCE4E2] text-[#900B09]',
                            default => 'bg-[#F0F1F4] text-[#4F4F4F]',
                        };
                    @endphp
                    <a
                        wire:key="req-{{ $req['id'] }}"
                        href="{{ route('customer.events.show', $activeEvent['id']) }}"
                        wire:navigate
                        class="flex min-w-0 flex-col justify-between rounded-2xl bg-white p-4 shadow-[0_2px_8px_-4px_rgba(36,37,40,0.08)] transition-all duration-200 hover:-translate-y-0.5 hover:shadow-[0_6px_16px_-6px_rgba(36,37,40,0.12)] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528]"
                    >
                        <span class="truncate text-xs font-semibold text-[#242528]">{{ $req['category'] }}</span>
                        <span class="mt-2.5 inline-flex w-fit items-center rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $badgeClass }}">
                            {{ $req['statusLabel'] }}
                        </span>
                    </a>
                @empty
                    <div class="col-span-full rounded-2xl bg-white p-4 text-center text-xs text-[#525561]">
                        Tidak ada kebutuhan Vendor yang cocok dengan "{{ $search }}".
                    </div>
                @endforelse
            </div>
        </article>
    </section>
</div>
