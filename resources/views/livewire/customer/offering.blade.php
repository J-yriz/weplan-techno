<div class="mx-auto w-full max-w-[1360px] px-4 py-5 sm:px-6 lg:px-9 lg:py-7">
    <!-- Top Bar -->
    <div class="flex flex-wrap items-center justify-between gap-4 pb-6">
        <p class="text-sm font-medium text-[#525561]">
            Customer / Offering privat <span aria-hidden="true">·</span> <span class="text-[#6B7280]">Data contoh</span>
        </p>

        <div class="relative w-full sm:w-64">
            <label for="customer-offering-search" class="sr-only">Cari Offering</label>
            <svg class="pointer-events-none absolute top-1/2 left-4 size-4 -translate-y-1/2 text-[#525561]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <circle cx="11" cy="11" r="7" />
                <path stroke-linecap="round" d="m20 20-3.5-3.5" />
            </svg>
            <input
                id="customer-offering-search"
                type="search"
                wire:model.live.debounce.200ms="search"
                placeholder="Search..."
                class="min-h-11 w-full rounded-full border border-[#E5E7EB] bg-white py-2 pr-9 pl-10 text-sm text-[#242528] placeholder:text-[#6B7280] focus:border-[#242528] focus:outline-none"
            />
        </div>
    </div>

    <!-- Page Header -->
    <div class="flex flex-col justify-between gap-4 pb-7 lg:flex-row lg:items-end">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.06em] text-[#525561]">OFFERING <span aria-hidden="true">/</span> FOTO &amp; GUDANG</p>
            <h1 class="mt-1.5 text-3xl font-medium tracking-[-0.025em] leading-[1.15] text-[#242528] sm:text-[40px]">Lumina Visual Studio</h1>
            <p class="mt-1.5 text-sm text-[#525561]">Pernikahan Sarah &amp; Andi <span aria-hidden="true">·</span> 12 Desember 2026</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <span class="inline-flex min-h-11 items-center rounded-full bg-[#FFF1C2] px-4 text-xs font-semibold text-[#682D03]">{{ $isNotDeal ? 'Not Deal' : 'Offering' }}</span>
            <button
                type="button"
                wire:click="showEventDetail"
                class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-full bg-[#F0F1F4] px-5 text-sm font-semibold text-[#242528] transition-colors hover:bg-[#E5E7EB] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528]"
            >
                Detail Event
            </button>
        </div>
    </div>

    @if($actionFeedback)
        <div role="status" aria-live="polite" class="mb-5 rounded-2xl border border-[#D7E4B8] bg-[#F4F7EC] px-4 py-3 text-sm font-medium text-[#242528]">
            {{ $actionFeedback }}
        </div>
    @endif

    <!-- Offering Workspace 8/4 -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <section aria-label="Form Offering Customer" class="min-w-0 rounded-3xl bg-[#F8F8F9] p-5 sm:p-7 lg:col-span-8">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="text-xl font-semibold tracking-[-0.01em] text-[#242528]">Form Offering</h2>
                    <p class="mt-1 text-sm text-[#525561]">Customer dan Vendor dapat mengedit saat form terbuka.</p>
                </div>

                <div class="flex items-center gap-2">
                    <span class="inline-flex min-h-11 items-center rounded-full bg-[#CFF7D3] px-4 text-xs font-semibold text-[#02542D]">Form Open</span>
                    <button type="button" class="inline-flex min-h-11 items-center rounded-full bg-[#F0F1F4] px-5 text-sm font-semibold text-[#242528]">History</button>
                </div>
            </div>

            <div class="mt-5 flex flex-wrap gap-6 border-b border-[#E5E7EB] text-sm font-semibold text-[#242528]">
                <button type="button" class="border-b-2 border-[#D6FC69] pb-3">Menu &amp; Layanan</button>
                <button type="button" class="pb-3 text-[#525561]">Payment Checkpoints</button>
            </div>

            <div class="mt-5 hidden grid-cols-12 gap-3 px-4 text-[11px] font-semibold uppercase tracking-[0.05em] text-[#525561] sm:grid">
                <span class="col-span-6">Item</span>
                <span class="col-span-2 text-right">QTY</span>
                <span class="col-span-2 text-right">Harga</span>
                <span class="col-span-2 text-right">Total</span>
            </div>

            <div class="mt-2.5 space-y-2.5">
                @foreach($items as $item)
                    @php($subtotal = (int) $item['qty'] * (int) $item['unitPrice'])
                    <div wire:key="customer-offering-item-{{ $item['id'] }}" class="rounded-2xl bg-white p-4">
                        <div class="flex flex-col gap-2 sm:grid sm:grid-cols-12 sm:items-center sm:gap-3">
                            <div class="min-w-0 sm:col-span-6">
                                <p class="text-sm font-semibold text-[#242528]">{{ $item['name'] }}</p>
                                <p class="text-xs text-[#525561]">{{ $item['subtitle'] }}</p>
                            </div>
                            <div class="flex items-center justify-between text-sm text-[#242528] sm:col-span-2 sm:justify-end">
                                <span class="sm:hidden text-xs text-[#525561]">QTY</span>
                                <span class="tabular-nums">{{ $item['qty'] }}</span>
                            </div>
                            <div class="flex items-center justify-between text-sm text-[#525561] sm:col-span-2 sm:justify-end">
                                <span class="sm:hidden text-xs">Harga</span>
                                <span class="tabular-nums">{{ $this->formatRupiah((int) $item['unitPrice']) }}</span>
                            </div>
                            <div class="flex items-center justify-between text-sm font-semibold text-[#242528] sm:col-span-2 sm:justify-end">
                                <span class="sm:hidden text-xs font-normal text-[#525561]">Total</span>
                                <span class="tabular-nums">{{ $this->formatRupiah($subtotal) }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-3 flex flex-wrap gap-2">
                @foreach(['Tambah item', 'Ubah item', 'Hapus item'] as $action)
                    <button
                        type="button"
                        wire:click="itemAction('{{ $action }}')"
                        class="inline-flex min-h-10 cursor-pointer items-center rounded-full bg-[#F0F1F4] px-4 text-sm font-semibold text-[#242528] transition-colors hover:bg-[#E5E7EB] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528]"
                    >
                        {{ $action }}
                    </button>
                @endforeach
            </div>

            <div class="mt-6 flex items-center justify-between border-t border-[#E5E7EB] pt-5">
                <span class="text-sm font-semibold text-[#242528]">Total Penawaran</span>
                <span class="text-2xl font-semibold tabular-nums text-[#242528]">{{ $this->formatRupiah($this->totalAmount()) }}</span>
            </div>

            <div class="mt-6">
                <h3 class="text-base font-semibold text-[#242528]">Payment Checkpoints</h3>
                <div class="mt-4 space-y-3">
                    @foreach($checkpoints as $checkpoint)
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold text-[#242528]">{{ $checkpoint['title'] }} <span aria-hidden="true">·</span> {{ $this->formatRupiah((int) $checkpoint['amount']) }}</p>
                                <p class="mt-1 text-xs text-[#525561]">{{ $checkpoint['note'] }}</p>
                            </div>
                            <span class="inline-flex min-h-10 items-center rounded-full px-4 text-xs font-semibold {{ $checkpoint['status'] === 'Belum dibayar' ? 'bg-[#FFF1C2] text-[#682D03]' : 'bg-[#F0F1F4] text-[#242528]' }}">{{ $checkpoint['status'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="mt-5 rounded-2xl bg-white p-4 text-sm text-[#4F4F4F]">
                <p class="font-medium text-[#242528]">Persetujuan Deal: {{ (int) $customerApproved + (int) $vendorApproved }} dari 2 pihak</p>
                <p class="mt-2">Customer: {{ $customerApproved ? 'sudah setuju' : 'belum setuju' }} <span aria-hidden="true">·</span> Vendor: {{ $vendorApproved ? 'sudah setuju' : 'belum setuju' }}</p>
                <p class="mt-2">Card menjadi Applied setelah keduanya setuju. Not Deal menyimpan Offering ini sebagai riwayat.</p>
            </div>

            <div class="mt-4 flex flex-wrap justify-end gap-2">
                <button
                    type="button"
                    wire:click="markNotDeal"
                    class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-full bg-[#F0F1F4] px-5 text-sm font-semibold text-[#242528] transition-colors hover:bg-[#FDD3D0] hover:text-[#900B09] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528]"
                >
                    Not Deal
                </button>
                <button
                    type="button"
                    wire:click="approveDeal"
                    @disabled($isNotDeal)
                    class="inline-flex min-h-11 items-center justify-center rounded-full px-5 text-sm font-semibold transition-colors {{ $isNotDeal ? 'bg-[#EDF0EC] text-[#AAABA5]' : 'cursor-pointer bg-[#242528] text-white hover:bg-black focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528]' }}"
                >
                    {{ $customerApproved ? 'Customer sudah setuju' : 'Setujui Deal' }}
                </button>
            </div>
        </section>

        <aside class="min-w-0 lg:col-span-4">
            <section class="flex min-h-[620px] flex-col rounded-3xl bg-[#F0F1F4] p-5 sm:p-7">
                <div class="flex items-start justify-between gap-3 border-b border-[#E5E7EB] pb-4">
                    <div>
                        <h2 class="text-xl font-semibold text-[#242528]">Percakapan</h2>
                        <p class="mt-1 text-xs text-[#525561]">Sarah Andini <span aria-hidden="true">·</span> Lumina Visual</p>
                    </div>
                    <span class="inline-flex min-h-10 items-center rounded-full bg-[#CFF7D3] px-4 text-xs font-semibold text-[#02542D]">Online</span>
                </div>

                <div class="mt-5 flex-1 space-y-6 overflow-auto">
                    @foreach($messages as $message)
                        <div class="flex gap-3" wire:key="customer-offering-message-{{ $message['id'] }}">
                            <span class="inline-flex size-8 shrink-0 items-center justify-center rounded-full bg-white text-[11px] font-semibold text-[#242528]">{{ $message['initials'] }}</span>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-[#242528]">{{ $message['sender'] }}</p>
                                <p class="mt-1 text-sm leading-relaxed text-[#242528]">{{ $message['body'] }}</p>
                                <p class="mt-1 text-xs text-[#6B7280]">{{ $message['time'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <form wire:submit="sendMessage" class="mt-5 flex items-center gap-2 border-t border-[#E5E7EB] pt-4">
                    <label for="customer-reply" class="sr-only">Tulis pesan</label>
                    <input
                        id="customer-reply"
                        type="text"
                        wire:model="replyMessage"
                        placeholder="Tulis pesan..."
                        class="min-h-11 min-w-0 flex-1 bg-transparent px-1 text-sm text-[#242528] placeholder:text-[#6B7280] focus:outline-none"
                    />
                    <button type="submit" class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-full bg-[#242528] px-5 text-sm font-semibold text-white hover:bg-black focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528]">Kirim</button>
                </form>
                @error('replyMessage')
                    <p class="mt-2 text-xs text-[#900B09]">{{ $message }}</p>
                @enderror
            </section>

            <section class="mt-5 rounded-3xl bg-[#F8F8F9] p-5 sm:p-6">
                <h2 class="text-base font-semibold text-[#242528]">Change History</h2>
                <div class="mt-4 space-y-4">
                    @foreach($history as $entry)
                        <div wire:key="customer-offering-history-{{ $entry['id'] }}">
                            <p class="text-sm text-[#4F4F4F]"><span class="font-semibold text-[#242528]">{{ $entry['actor'] }}</span> <span aria-hidden="true">·</span> {{ $entry['action'] }}</p>
                            <p class="mt-2 text-xs leading-relaxed text-[#6B7280]">{{ $entry['detail'] }}</p>
                        </div>
                    @endforeach
                </div>
            </section>

            <p class="mt-5 text-sm leading-relaxed text-[#4F4F4F]">Akses privat: Sarah Andini dan Lumina Visual Studio. Chat tetap aktif jika Vendor mengunci form.</p>
        </aside>
    </div>
</div>
