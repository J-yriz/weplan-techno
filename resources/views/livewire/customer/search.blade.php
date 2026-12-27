<div
    class="mx-auto w-full max-w-[1360px] px-4 py-5 sm:px-6 lg:px-9 lg:py-7"
>
    <!-- Top Bar -->
    <div class="flex flex-wrap items-center justify-between gap-4 pb-6">
        <p class="text-sm font-medium text-[#525561]">
            Customer / Profil Vendor dan Pilih Event<span aria-hidden="true">·</span> <span class="text-[#6B7280]">Data contoh</span>
        </p>

        <div class="relative w-full sm:w-64">
            <label for="customer-search" class="sr-only">Cari Vendor / Atelier MUA</label>
            <svg class="pointer-events-none absolute top-1/2 left-4 size-4 -translate-y-1/2 text-[#525561]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <circle cx="11" cy="11" r="7" />
                <path stroke-linecap="round" d="m20 20-3.5-3.5" />
            </svg>
            <input
                id="customer-search"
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

    @if($actionFeedback)
        <div role="status" aria-live="polite" class="mb-6 rounded-2xl border border-[#D7E4B8] bg-[#F4F7EC] px-4 py-3 text-sm font-medium text-[#242528]">
            {{ $actionFeedback }}
        </div>
    @endif

    <!-- Vendor Profile + Event Selection -->
    <div class="grid grid-cols-1 gap-5 lg:grid-cols-12 lg:gap-6">
        <aside class="min-w-0 rounded-3xl bg-[#F0F1F4] p-6 sm:p-7 lg:col-span-4">
            <h2 class="text-2xl font-semibold tracking-[-0.02em] text-[#242528]">Atelier MUA</h2>
            <p class="mt-5 text-base font-semibold text-[#242528]">MUA <span aria-hidden="true">·</span> Mulai Rp8 jt</p>
            <p class="mt-5 text-base text-[#242528]">Soft glam dan traditional makeup look.</p>

            <h3 class="mt-6 text-lg font-semibold text-[#242528]">Layanan</h3>
            <p class="mt-4 text-base leading-relaxed text-[#4F4F4F]">
                Makeup untuk kebutuhan pernikahan. Susun rincian layanan dan harga bersama Vendor melalui Form Offering.
            </p>

            <h3 class="mt-6 text-lg font-semibold text-[#242528]">Kontak Vendor</h3>
            <p class="mt-4 text-base leading-relaxed text-[#4F4F4F]">
                Mulai percakapan privat melalui Offering setelah memilih Event.
            </p>

            <button
                type="button"
                wire:click="startOffering"
                class="mt-6 inline-flex min-h-11 cursor-pointer items-center justify-center rounded-full bg-[#242528] px-5 text-sm font-semibold text-white transition-colors hover:bg-black focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528]"
            >
                Pilih Vendor / Mulai Offering
            </button>

            <p class="mt-5 text-sm text-[#525561]">Tanpa langganan untuk Customer.</p>
        </aside>

        <section class="min-w-0 rounded-3xl bg-[#F8F8F9] p-6 sm:p-7 lg:col-span-8">
            <h2 class="text-2xl font-semibold tracking-[-0.02em] text-[#242528]">Pilih Event untuk Offering</h2>
            <p class="mt-4 text-base text-[#4F4F4F]">Offering wajib terhubung ke satu Event dan satu Vendor.</p>

            <div class="mt-5 space-y-3">
                @foreach($events as $event)
                    @php($isSelected = $selectedEventId === $event['id'])
                    <button
                        type="button"
                        wire:click="selectEvent({{ $event['id'] }})"
                        wire:key="customer-event-{{ $event['id'] }}"
                        aria-pressed="{{ $isSelected ? 'true' : 'false' }}"
                        class="block w-full cursor-pointer rounded-2xl p-5 text-left transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528] {{ $isSelected ? 'border border-[#A0BA45] bg-[#F1FCCC]' : 'bg-[#F0F1F4] hover:bg-[#E5E7EB]' }}"
                    >
                        <p class="text-base font-semibold text-[#242528]">
                            {{ $isSelected ? 'Dipilih' : 'Pilih' }} <span aria-hidden="true">·</span> {{ $event['name'] }}
                        </p>
                        <p class="mt-4 text-sm text-[#4F4F4F]">{{ $event['date'] }} <span aria-hidden="true">·</span> {{ $event['location'] }}</p>

                        @if($isSelected && $event['hasNotDealVendor'])
                            <p class="mt-5 text-sm leading-relaxed text-[#242528]">
                                Gunakan card MUA yang berstatus Not Deal. Riwayat Offering sebelumnya tetap tersimpan.
                            </p>
                        @endif
                    </button>
                @endforeach
            </div>

            <button
                type="button"
                wire:click="startOffering"
                class="mt-5 inline-flex min-h-11 cursor-pointer items-center justify-center rounded-full bg-[#242528] px-5 text-sm font-semibold text-white transition-colors hover:bg-black focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528]"
            >
                Mulai Offering
            </button>
        </section>
    </div>

    <!-- Quick Create Event -->
    <section class="mt-5 rounded-3xl border border-[#EDF0EC] bg-[#F4F7EC] p-6 sm:p-7">
        <h2 class="text-xl font-semibold tracking-[-0.01em] text-[#242528]">Atau buat Event baru</h2>

        <form wire:submit="createEventAndStartOffering" class="mt-4">
            <label for="new-event-name" class="sr-only">Nama Event baru</label>
            <input
                id="new-event-name"
                type="text"
                wire:model.live="newEventName"
                placeholder="Nama Event baru *"
                class="min-h-14 w-full rounded-2xl border border-[#E5E7EB] bg-white px-4 text-base text-[#242528] placeholder:text-[#6B7280] focus:border-[#242528] focus:outline-none"
            />

            @error('newEventName')
                <p class="mt-2 text-sm text-[#900B09]">{{ $message }}</p>
            @enderror

            <button
                type="submit"
                @disabled(trim($newEventName) === '')
                class="mt-4 inline-flex min-h-11 items-center justify-center rounded-full px-5 text-sm font-semibold transition-colors {{ trim($newEventName) === '' ? 'bg-[#EDF0EC] text-[#AAABA5]' : 'cursor-pointer bg-[#242528] text-white hover:bg-black focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528]' }}"
            >
                Buat Event & mulai Offering
            </button>
        </form>

        <p class="mt-4 text-sm text-[#525561]">Isi nama Event untuk mengaktifkan tombol ini.</p>
    </section>

    <!-- After Offering -->
    <section class="mt-5 rounded-3xl bg-[#F8F8F9] p-6 sm:p-7">
        <h2 class="text-xl font-semibold tracking-[-0.01em] text-[#242528]">Setelah mulai Offering</h2>
        <p class="mt-4 text-base leading-relaxed text-[#4F4F4F]">
            Atelier MUA terhubung ke Event yang dipilih. Card MUA diperbarui menjadi Offering secara otomatis, lalu kamu masuk ke Chat dan Form tanpa membuka Kanban terlebih dahulu.
        </p>
    </section>
</div>
