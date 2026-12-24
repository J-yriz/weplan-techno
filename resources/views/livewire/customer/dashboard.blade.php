<div
    class="mx-auto w-full max-w-[1360px] px-4 py-5 sm:px-6 lg:px-9 lg:py-7"
    @keydown.escape.window="$wire.closeModals()"
>
    <!-- Top Bar -->
    <div class="flex flex-wrap items-center justify-between gap-4 pb-6">
        <p class="text-sm font-medium text-[#525561]">
            Customer / Dashboard<span aria-hidden="true">·</span> <span class="text-[#6B7280]">Data contoh</span>
        </p>

        <div class="relative w-full sm:w-64">
            <label for="subscription-search" class="sr-only">Customer Dashboard</label>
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
        </div>
    </div>

    <!-- Page Header -->
    <div class="pb-7">
        <h1 class="text-3xl font-medium tracking-[-0.025em] leading-[1.15] text-[#242528] sm:text-[40px]">
            Customer Dashboard
        </h1>
        <p class="mt-1.5 text-sm text-[#525561]">
            Ini adalah customer dashboard
        </p>
    </div>
</div>
