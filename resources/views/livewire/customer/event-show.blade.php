<div class="mx-auto w-full max-w-[1360px] px-4 py-5 sm:px-6 lg:px-9 lg:py-7">
    <div class="flex flex-wrap items-center justify-between gap-4 pb-6">
        <p class="text-sm font-medium text-[#525561]">
            Customer / Event / {{ $event['title'] }} <span aria-hidden="true">•</span> <span class="text-[#6B7280]">Data contoh</span>
        </p>

        <a
            href="{{ route('customer.events.index') }}"
            wire:navigate
            class="inline-flex min-h-10 items-center justify-center rounded-full bg-[#F0F1F4] px-5 text-xs font-semibold text-[#242528] transition-colors hover:bg-[#E5E7EB]"
        >
            Semua Event
        </a>
    </div>

    <div class="flex flex-col justify-between gap-4 pb-7 md:flex-row md:items-end">
        <div>
            <h1 class="text-3xl font-medium tracking-[-0.025em] leading-[1.15] text-[#242528] sm:text-[40px]">
                {{ $event['title'] }}
            </h1>
            <p class="mt-1.5 text-sm text-[#525561]">
                {{ $event['dateLabel'] }} • {{ $event['city'] }} • {{ $event['status'] }}
            </p>
        </div>

        <span class="inline-flex min-h-9 w-fit items-center rounded-full bg-[#EFF0F4] px-4 text-xs font-semibold tabular-nums text-[#242528]">
            Vendor Deal: {{ $event['appliedCount'] }}/{{ $event['totalRequirements'] }}
        </span>
    </div>

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        @foreach($event['requirements'] as $req)
            @php
                $badgeClass = match ($req['status']) {
                    'applied' => 'bg-[#E2F9E3] text-[#02542D]',
                    'offering' => 'bg-[#FFF1C2] text-[#682D03]',
                    'not_deal' => 'bg-[#FCE4E2] text-[#900B09]',
                    default => 'bg-[#F0F1F4] text-[#4F4F4F]',
                };
            @endphp
            <article wire:key="event-req-{{ $req['id'] }}" class="flex flex-col justify-between rounded-3xl bg-[#F8F8F9] p-6">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex size-10 items-center justify-center rounded-xl bg-[#F0F1F4] text-xs font-semibold text-[#242528]">
                            {{ $req['code'] }}
                        </span>
                        <div>
                            <h2 class="text-base font-semibold text-[#242528]">{{ $req['category'] }}</h2>
                            <p class="text-xs text-[#525561]">{{ $req['vendor'] }}</p>
                        </div>
                    </div>

                    <span class="inline-flex items-center rounded-full px-3 py-1 text-[11px] font-semibold {{ $badgeClass }}">
                        {{ $req['statusLabel'] }}
                    </span>
                </div>

                <p class="mt-4 text-xs text-[#4F4F4F]">{{ $req['note'] }}</p>
            </article>
        @endforeach
    </div>
</div>
