@php
    use App\Support\VendorDummyData;
@endphp

<div
    class="mx-auto w-full max-w-[1360px] px-4 py-5 sm:px-6 lg:px-9 lg:py-7"
    @keydown.escape.window="$wire.set('showCustomerPreview', false)"
>
    <!-- Top Bar -->
    <div class="flex flex-wrap items-center justify-between gap-4 pb-6">
        <p class="text-sm font-medium text-[#525561]">
            Vendor / {{ $formLocked ? 'Offering terkunci' : 'Offering privat' }} <span aria-hidden="true">·</span> <span class="text-[#6B7280]">Data contoh</span>
        </p>

        <div class="relative w-full sm:w-64">
            <label for="offering-search" class="sr-only">Cari item atau riwayat perubahan</label>
            <svg class="pointer-events-none absolute top-1/2 left-4 size-4 -translate-y-1/2 text-[#525561]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <circle cx="11" cy="11" r="7" />
                <path stroke-linecap="round" d="m20 20-3.5-3.5" />
            </svg>
            <input
                id="offering-search"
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
    <div class="flex flex-col justify-between gap-4 pb-7 lg:flex-row lg:items-end">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.06em] text-[#525561]">
                OFFERINGS / {{ strtoupper($event) }}
            </p>
            <h1 class="mt-1.5 text-3xl font-medium tracking-[-0.025em] leading-[1.15] text-[#242528] sm:text-[40px]">
                {{ $category }}: {{ $packageTitle }}
            </h1>
            <p class="mt-1.5 text-sm text-[#525561]">
                Customer: {{ $customer }} <span aria-hidden="true">·</span> Kebutuhan {{ $category }}
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            @if($isNotDeal)
                <span class="inline-flex min-h-11 items-center rounded-full bg-[#FDD3D0] px-4 text-xs font-semibold text-[#900B09]">
                    Not Deal
                </span>
            @elseif($formLocked)
                <span class="inline-flex min-h-11 items-center rounded-full bg-[#FFF1C2] px-4 text-xs font-semibold text-[#682D03]">
                    Form Locked
                </span>
                <button
                    type="button"
                    wire:click="toggleLock"
                    class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-full bg-[#F0F1F4] px-5 text-sm font-medium text-[#242528] transition-colors hover:bg-[#E5E7EB] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528]"
                >
                    Buka kembali form
                </button>
            @else
                <span class="inline-flex min-h-11 items-center rounded-full bg-[#CFF7D3] px-4 text-xs font-semibold text-[#02542D]">
                    Form Open
                </span>
                <button
                    type="button"
                    wire:click="toggleLock"
                    class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-full bg-[#F0F1F4] px-5 text-sm font-medium text-[#242528] transition-colors hover:bg-[#E5E7EB] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528]"
                >
                    Kunci form
                </button>
            @endif

            @if($vendorApproved && ! $isNotDeal)
                <span class="inline-flex min-h-11 items-center rounded-full bg-[#F0F1F4] px-5 text-sm font-medium text-[#242528]">
                    Vendor sudah setuju
                </span>
            @elseif(! $isNotDeal)
                <button
                    type="button"
                    wire:click="approveDeal"
                    class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-full bg-[#242528] px-5 text-sm font-semibold text-white transition-colors hover:bg-black focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528]"
                >
                    Setujui Deal
                </button>
            @endif
        </div>
    </div>

    @if($actionFeedback)
        <div role="status" aria-live="polite" class="mb-5 flex flex-wrap items-center justify-between gap-2 rounded-2xl border border-[#D7E4B8] bg-[#F4F7EC] px-4 py-3 text-sm font-medium text-[#242528]">
            <span>{{ $actionFeedback }}</span>
            <button
                type="button"
                wire:click="$set('actionFeedback', null)"
                class="inline-flex min-h-9 cursor-pointer items-center rounded-full bg-white px-3 text-xs font-semibold text-[#242528] hover:bg-[#F0F1F4]"
            >
                Tutup
            </button>
        </div>
    @endif

    <!-- Split Workspace 8/4 -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Left 8 Cols: Form Offering + Payment Checkpoints + Deal Approval -->
        <section aria-label="Form Offering Vendor" class="min-w-0 rounded-3xl bg-[#F8F8F9] p-5 sm:p-7 lg:col-span-8">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="text-xl font-semibold tracking-[-0.01em] text-[#242528]">Form Offering</h2>
                    <p class="mt-1 text-xs text-[#525561]">
                        {{ $formLocked ? 'Form hanya-baca. Vendor dapat membukanya kembali.' : 'Customer dan Vendor dapat menambah, mengubah, dan menghapus item.' }}
                    </p>
                </div>

                @if($formLocked)
                    <span class="inline-flex items-center rounded-full bg-[#FFF1C2] px-3.5 py-1.5 text-xs font-semibold text-[#682D03]">
                        Form Locked
                    </span>
                @else
                    <span class="inline-flex items-center rounded-full bg-[#CFF7D3] px-3.5 py-1.5 text-xs font-semibold text-[#02542D]">
                        Open for editing
                    </span>
                @endif
            </div>

            <!-- Sub-Tabs -->
            <div role="tablist" aria-label="Bagian Form Offering" class="mt-5 flex flex-wrap gap-2 border-b border-[#E5E7EB] pb-2">
                <button
                    type="button"
                    role="tab"
                    wire:click="setTab('menu')"
                    aria-selected="{{ $activeTab === 'menu' ? 'true' : 'false' }}"
                    class="min-h-11 cursor-pointer rounded-full px-4 text-xs font-semibold transition-colors {{ $activeTab === 'menu' ? 'bg-white text-[#242528]' : 'text-[#525561] hover:bg-white/60 hover:text-[#242528]' }}"
                >
                    Menu & Layanan
                </button>
                <button
                    type="button"
                    role="tab"
                    wire:click="setTab('checkpoints')"
                    aria-selected="{{ $activeTab === 'checkpoints' ? 'true' : 'false' }}"
                    class="min-h-11 cursor-pointer rounded-full px-4 text-xs font-semibold transition-colors {{ $activeTab === 'checkpoints' ? 'bg-white text-[#242528]' : 'text-[#525561] hover:bg-white/60 hover:text-[#242528]' }}"
                >
                    Payment Checkpoints
                </button>
                <button
                    type="button"
                    role="tab"
                    wire:click="setTab('history')"
                    aria-selected="{{ $activeTab === 'history' ? 'true' : 'false' }}"
                    class="min-h-11 cursor-pointer rounded-full px-4 text-xs font-semibold transition-colors {{ $activeTab === 'history' ? 'bg-white text-[#242528]' : 'text-[#525561] hover:bg-white/60 hover:text-[#242528]' }}"
                >
                    Change History
                </button>
            </div>

            @if($activeTab === 'menu' || $activeTab === 'checkpoints')
                @if($activeTab === 'menu')
                    <!-- Items Table Header -->
                    <div class="mt-5 hidden grid-cols-12 gap-3 px-4 text-[11px] font-semibold uppercase tracking-[0.05em] text-[#525561] sm:grid">
                        <span class="col-span-5">Item / Layanan</span>
                        <span class="col-span-2 text-right">Jumlah</span>
                        <span class="col-span-2 text-right">Harga</span>
                        <span class="col-span-3 text-right">Subtotal</span>
                    </div>

                    <!-- Items Rows -->
                    <div class="mt-2.5 space-y-2.5">
                        @forelse($this->filteredItems as $item)
                            @php($subtotal = ((int) $item['qty']) * ((int) $item['unitPrice']))
                            <div
                                wire:key="form-item-{{ $item['id'] }}"
                                class="rounded-2xl bg-white p-4"
                            >
                                <div class="flex flex-col justify-between gap-2 sm:grid sm:grid-cols-12 sm:items-center sm:gap-3">
                                    <div class="min-w-0 sm:col-span-5">
                                        <p class="text-sm font-semibold text-[#242528]">{{ $item['name'] }}</p>
                                        <p class="text-xs text-[#525561]">{{ $item['subtitle'] }}</p>
                                    </div>
                                    <div class="flex items-center justify-between text-xs text-[#525561] sm:col-span-2 sm:justify-end">
                                        <span class="sm:hidden">Jumlah</span>
                                        <span class="font-medium tabular-nums text-[#242528]">{{ $item['qty'] }} {{ $item['unit'] }}</span>
                                    </div>
                                    <div class="flex items-center justify-between text-xs text-[#525561] sm:col-span-2 sm:justify-end">
                                        <span class="sm:hidden">Harga</span>
                                        <span class="tabular-nums">{{ VendorDummyData::formatRupiah((int) $item['unitPrice']) }}</span>
                                    </div>
                                    <div class="flex items-center justify-between text-sm sm:col-span-3 sm:justify-end">
                                        <span class="text-xs text-[#525561] sm:hidden">Subtotal</span>
                                        <span class="font-semibold tabular-nums text-[#242528]">{{ VendorDummyData::formatRupiah($subtotal) }}</span>
                                    </div>
                                </div>

                                @if(! $formLocked)
                                    <div class="mt-3 flex flex-wrap justify-end gap-2 border-t border-[#F0F1F4] pt-2.5">
                                        <button
                                            type="button"
                                            wire:click="startEditItem({{ $item['id'] }})"
                                            class="inline-flex min-h-9 cursor-pointer items-center rounded-full bg-[#F0F1F4] px-3.5 text-xs font-medium text-[#242528] hover:bg-[#E5E7EB]"
                                        >
                                            Ubah item
                                        </button>
                                        <button
                                            type="button"
                                            wire:click="removeItem({{ $item['id'] }})"
                                            class="inline-flex min-h-9 cursor-pointer items-center rounded-full bg-[#F0F1F4] px-3.5 text-xs font-medium text-[#900B09] hover:bg-[#FDD3D0]/60"
                                        >
                                            Hapus item
                                        </button>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="rounded-2xl bg-white p-5 text-center text-sm text-[#525561]">
                                Tidak ada item yang cocok dengan pencarian "{{ $search }}".
                            </div>
                        @endforelse
                    </div>

                    <!-- Open-mode quick actions -->
                    @if(! $formLocked)
                        <div class="mt-4 flex flex-wrap items-center gap-2.5">
                            <button
                                type="button"
                                wire:click="openAddItem"
                                class="inline-flex min-h-11 cursor-pointer items-center rounded-full px-3 text-xs font-semibold text-[#242528] hover:bg-white"
                            >
                                + Tambah item
                            </button>
                            <button
                                type="button"
                                wire:click="startEditItem"
                                class="inline-flex min-h-11 cursor-pointer items-center rounded-full bg-[#F0F1F4] px-4 text-xs font-medium text-[#242528] hover:bg-[#E5E7EB]"
                            >
                                Ubah item
                            </button>
                            <button
                                type="button"
                                wire:click="removeItem"
                                class="inline-flex min-h-11 cursor-pointer items-center rounded-full bg-[#F0F1F4] px-4 text-xs font-medium text-[#242528] hover:bg-[#E5E7EB]"
                            >
                                Hapus item
                            </button>
                        </div>

                        @if($showAddItemForm)
                            <form wire:submit="addItem" class="mt-4 space-y-3 rounded-2xl bg-white p-4">
                                <p class="text-xs font-semibold text-[#242528]">Tambah item baru</p>
                                <div class="grid grid-cols-1 gap-3 sm:grid-cols-12">
                                    <div class="sm:col-span-5">
                                        <label for="new-item-name" class="block text-xs font-medium text-[#525561]">Nama item</label>
                                        <input id="new-item-name" type="text" wire:model="newItemName" placeholder="Contoh: Dekorasi Meja VIP" class="mt-1 min-h-11 w-full rounded-xl border border-[#E5E7EB] px-3 text-sm text-[#242528]" />
                                        @error('newItemName') <p role="alert" class="mt-1 text-xs text-[#900B09]">{{ $message }}</p> @enderror
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label for="new-item-qty" class="block text-xs font-medium text-[#525561]">Jumlah</label>
                                        <input id="new-item-qty" type="number" min="1" wire:model="newItemQty" class="mt-1 min-h-11 w-full rounded-xl border border-[#E5E7EB] px-3 text-sm text-[#242528]" />
                                        @error('newItemQty') <p role="alert" class="mt-1 text-xs text-[#900B09]">{{ $message }}</p> @enderror
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label for="new-item-unit" class="block text-xs font-medium text-[#525561]">Satuan</label>
                                        <input id="new-item-unit" type="text" wire:model="newItemUnit" placeholder="unit" class="mt-1 min-h-11 w-full rounded-xl border border-[#E5E7EB] px-3 text-sm text-[#242528]" />
                                    </div>
                                    <div class="sm:col-span-3">
                                        <label for="new-item-price" class="block text-xs font-medium text-[#525561]">Harga satuan (Rp)</label>
                                        <input id="new-item-price" type="number" min="1000" step="1000" wire:model="newItemUnitPrice" class="mt-1 min-h-11 w-full rounded-xl border border-[#E5E7EB] px-3 text-sm text-[#242528]" />
                                        @error('newItemUnitPrice') <p role="alert" class="mt-1 text-xs text-[#900B09]">{{ $message }}</p> @enderror
                                    </div>
                                </div>
                                <div class="flex justify-end gap-2">
                                    <button type="button" wire:click="$set('showAddItemForm', false)" class="min-h-11 cursor-pointer rounded-full bg-[#F0F1F4] px-4 text-xs font-medium text-[#242528]">Batal</button>
                                    <button type="submit" class="min-h-11 cursor-pointer rounded-full bg-[#242528] px-5 text-xs font-semibold text-white">Simpan item</button>
                                </div>
                            </form>
                        @endif

                        @if($editingItemId !== null)
                            <form wire:submit="updateItem" class="mt-4 space-y-3 rounded-2xl bg-white p-4">
                                <p class="text-xs font-semibold text-[#242528]">Ubah item terpilih</p>
                                <div class="grid grid-cols-1 gap-3 sm:grid-cols-12">
                                    <div class="sm:col-span-5">
                                        <label for="edit-item-name" class="block text-xs font-medium text-[#525561]">Nama item</label>
                                        <input id="edit-item-name" type="text" wire:model="editItemName" class="mt-1 min-h-11 w-full rounded-xl border border-[#E5E7EB] px-3 text-sm text-[#242528]" />
                                        @error('editItemName') <p role="alert" class="mt-1 text-xs text-[#900B09]">{{ $message }}</p> @enderror
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label for="edit-item-qty" class="block text-xs font-medium text-[#525561]">Jumlah</label>
                                        <input id="edit-item-qty" type="number" min="1" wire:model="editItemQty" class="mt-1 min-h-11 w-full rounded-xl border border-[#E5E7EB] px-3 text-sm text-[#242528]" />
                                        @error('editItemQty') <p role="alert" class="mt-1 text-xs text-[#900B09]">{{ $message }}</p> @enderror
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label for="edit-item-unit" class="block text-xs font-medium text-[#525561]">Satuan</label>
                                        <input id="edit-item-unit" type="text" wire:model="editItemUnit" class="mt-1 min-h-11 w-full rounded-xl border border-[#E5E7EB] px-3 text-sm text-[#242528]" />
                                    </div>
                                    <div class="sm:col-span-3">
                                        <label for="edit-item-price" class="block text-xs font-medium text-[#525561]">Harga satuan (Rp)</label>
                                        <input id="edit-item-price" type="number" min="1000" step="1000" wire:model="editItemUnitPrice" class="mt-1 min-h-11 w-full rounded-xl border border-[#E5E7EB] px-3 text-sm text-[#242528]" />
                                        @error('editItemUnitPrice') <p role="alert" class="mt-1 text-xs text-[#900B09]">{{ $message }}</p> @enderror
                                    </div>
                                </div>
                                <div class="flex justify-end gap-2">
                                    <button type="button" wire:click="$set('editingItemId', null)" class="min-h-11 cursor-pointer rounded-full bg-[#F0F1F4] px-4 text-xs font-medium text-[#242528]">Batal</button>
                                    <button type="submit" class="min-h-11 cursor-pointer rounded-full bg-[#242528] px-5 text-xs font-semibold text-white">Perbarui item</button>
                                </div>
                            </form>
                        @endif
                    @endif

                    <!-- Total Penawaran -->
                    <div class="mt-6 flex flex-wrap items-center justify-between gap-2 border-t border-[#E5E7EB] pt-5">
                        <span class="text-sm font-medium text-[#525561]">Total Penawaran</span>
                        <span class="text-2xl font-semibold tabular-nums text-[#242528] sm:text-3xl">{{ $this->formattedTotal() }}</span>
                    </div>
                @endif

                <!-- Payment Checkpoints -->
                <div class="mt-7 border-t border-[#E5E7EB] pt-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h3 class="text-base font-semibold text-[#242528]">Payment Checkpoints</h3>

                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center rounded-full bg-[#F0F1F4] px-3 py-1 text-xs font-medium text-[#242528]">
                                {{ count($checkpoints) }} tahap
                            </span>
                            @if(! $formLocked)
                                <button
                                    type="button"
                                    wire:click="toggleAddCheckpoint"
                                    class="inline-flex min-h-10 cursor-pointer items-center rounded-full px-3 text-xs font-semibold text-[#242528] hover:bg-white"
                                >
                                    + Tambah checkpoint
                                </button>
                            @endif
                        </div>
                    </div>

                    <div class="mt-4 space-y-3">
                        @foreach($checkpoints as $checkpoint)
                            <div
                                wire:key="checkpoint-{{ $checkpoint['id'] }}"
                                class="flex flex-col justify-between gap-3 rounded-2xl bg-white p-4 sm:flex-row sm:items-center"
                            >
                                <div>
                                    <p class="text-sm font-semibold tabular-nums text-[#242528]">
                                        {{ $checkpoint['title'] }} · {{ VendorDummyData::formatRupiah((int) $checkpoint['amount']) }}
                                    </p>
                                    <p class="mt-0.5 text-xs text-[#525561]">{{ $checkpoint['note'] }}</p>
                                </div>

                                <div class="flex flex-wrap items-center gap-2">
                                    @if($checkpoint['status'] === 'Lunas')
                                        <span class="inline-flex items-center rounded-full bg-[#CFF7D3] px-3.5 py-1.5 text-xs font-semibold text-[#02542D]">
                                            {{ $checkpoint['status'] }}
                                        </span>
                                    @elseif($checkpoint['status'] === 'Pending')
                                        <span class="inline-flex items-center rounded-full bg-[#FFF1C2] px-3.5 py-1.5 text-xs font-semibold text-[#682D03]">
                                            {{ $checkpoint['status'] }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-[#F0F1F4] px-3.5 py-1.5 text-xs font-semibold text-[#242528]">
                                            {{ $checkpoint['status'] }}
                                        </span>
                                    @endif

                                    @if(! $formLocked)
                                        <button
                                            type="button"
                                            wire:click="cycleCheckpointStatus({{ $checkpoint['id'] }})"
                                            class="inline-flex min-h-10 cursor-pointer items-center rounded-full bg-[#F0F1F4] px-4 text-xs font-medium text-[#242528] hover:bg-[#E5E7EB]"
                                        >
                                            Perbarui
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if($showAddCheckpointForm && ! $formLocked)
                        <form wire:submit="addCheckpoint" class="mt-4 space-y-3 rounded-2xl bg-white p-4">
                            <p class="text-xs font-semibold text-[#242528]">Tambah tahap pembayaran</p>
                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                                <div>
                                    <label for="cp-title" class="block text-xs font-medium text-[#525561]">Nama tahap</label>
                                    <input id="cp-title" type="text" wire:model="newCheckpointTitle" placeholder="Contoh: Termin 2" class="mt-1 min-h-11 w-full rounded-xl border border-[#E5E7EB] px-3 text-sm text-[#242528]" />
                                    @error('newCheckpointTitle') <p role="alert" class="mt-1 text-xs text-[#900B09]">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label for="cp-amount" class="block text-xs font-medium text-[#525561]">Nominal (Rp)</label>
                                    <input id="cp-amount" type="number" min="10000" step="10000" wire:model="newCheckpointAmount" class="mt-1 min-h-11 w-full rounded-xl border border-[#E5E7EB] px-3 text-sm text-[#242528]" />
                                    @error('newCheckpointAmount') <p role="alert" class="mt-1 text-xs text-[#900B09]">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label for="cp-note" class="block text-xs font-medium text-[#525561]">Jatuh tempo</label>
                                    <input id="cp-note" type="text" wire:model="newCheckpointNote" placeholder="H-14 acara" class="mt-1 min-h-11 w-full rounded-xl border border-[#E5E7EB] px-3 text-sm text-[#242528]" />
                                    @error('newCheckpointNote') <p role="alert" class="mt-1 text-xs text-[#900B09]">{{ $message }}</p> @enderror
                                </div>
                            </div>
                            <div class="flex justify-end gap-2">
                                <button type="button" wire:click="$set('showAddCheckpointForm', false)" class="min-h-11 cursor-pointer rounded-full bg-[#F0F1F4] px-4 text-xs font-medium text-[#242528]">Batal</button>
                                <button type="submit" class="min-h-11 cursor-pointer rounded-full bg-[#242528] px-5 text-xs font-semibold text-white">Simpan tahap</button>
                            </div>
                        </form>
                    @endif

                    @if(! $formLocked)
                        <div class="mt-5 flex flex-wrap justify-end gap-2.5">
                            <button
                                type="button"
                                wire:click="saveChanges"
                                class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-full bg-[#242528] px-5 text-xs font-semibold text-white transition-colors hover:bg-black"
                            >
                                Simpan Perubahan
                            </button>
                            <button
                                type="button"
                                wire:click="toggleCustomerPreview"
                                class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-full bg-white px-5 text-xs font-semibold text-[#242528] transition-colors hover:bg-[#F0F1F4]"
                            >
                                Preview Customer
                            </button>
                        </div>
                    @endif
                </div>
            @else
                <!-- Full Change History Tab -->
                <div class="mt-5 space-y-3">
                    @forelse($this->filteredHistory as $entry)
                        <div wire:key="tab-history-{{ $entry['id'] }}" class="flex items-start gap-3 rounded-2xl bg-white p-4">
                            <span class="inline-flex size-9 shrink-0 items-center justify-center rounded-full bg-[#F0F1F4] text-xs font-semibold text-[#242528]">
                                {{ $entry['initials'] }}
                            </span>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-[#242528]">{{ $entry['actor'] }}</p>
                                <p class="text-xs text-[#525561]">{{ $entry['action'] }}</p>
                                <p class="mt-0.5 text-xs text-[#6B7280]">{{ $entry['detail'] }} · {{ $entry['time'] }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-2xl bg-white p-5 text-center text-sm text-[#525561]">
                            Belum ada riwayat yang cocok.
                        </div>
                    @endforelse
                </div>
            @endif

            <!-- Persetujuan Deal Footer Card -->
            <div class="mt-6 rounded-2xl bg-white p-5">
                <p class="text-sm font-semibold text-[#242528]">
                    @if($isNotDeal)
                        Persetujuan Deal: Status Not Deal
                    @elseif($vendorApproved && $customerApproved)
                        Persetujuan Deal: 2 / 2 · Customer sudah setuju · Vendor sudah setuju
                    @elseif($vendorApproved)
                        Persetujuan Deal: 1 / 2 · Customer belum setuju · Vendor sudah setuju
                    @else
                        Persetujuan Deal: Customer belum setuju · Vendor belum setuju
                    @endif
                </p>
                <p class="mt-1.5 text-xs leading-relaxed text-[#525561]">
                    @if($isNotDeal)
                        Offering dihentikan sebagai Not Deal. Seluruh riwayat perubahan dan percakapan tetap tersimpan privat.
                    @elseif($vendorApproved)
                        Menunggu persetujuan Customer. Card tetap Offering sampai kedua pihak setuju.
                    @else
                        Applied hanya setelah kedua pihak setuju. Kunci atau buka kembali form tanpa menonaktifkan Chat.
                    @endif
                </p>

                @if(! $isNotDeal)
                    <div class="mt-4">
                        <button
                            type="button"
                            wire:click="markNotDeal"
                            class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-full bg-[#F0F1F4] px-5 text-xs font-semibold text-[#242528] transition-colors hover:bg-[#FDD3D0] hover:text-[#900B09]"
                        >
                            Not Deal
                        </button>
                    </div>
                @endif
            </div>
        </section>

        <!-- Right 4 Cols: Percakapan + Riwayat Perubahan + Privacy Notice -->
        <aside aria-label="Percakapan dan Riwayat" class="min-w-0 space-y-5 lg:col-span-4">
            <!-- Percakapan -->
            <div class="rounded-3xl bg-[#F8F8F9] p-5">
                <div class="flex items-center gap-3 pb-3">
                    <span class="inline-flex size-10 shrink-0 items-center justify-center rounded-full bg-white text-xs font-semibold text-[#242528]">
                        NP
                    </span>
                    <div>
                        <h2 class="text-sm font-semibold text-[#242528]">{{ $customer }}</h2>
                        <p class="text-xs text-[#525561]">
                            {{ $formLocked ? 'Chat aktif · Form terkunci' : 'Customer · Online' }}
                        </p>
                    </div>
                </div>

                @if($formLocked)
                    <p class="mb-3 rounded-xl bg-white px-3 py-2 text-xs font-semibold text-[#242528]">
                        Form terkunci. Kamu tetap bisa mengirim pesan.
                    </p>
                @endif

                <div class="space-y-3 py-2">
                    @foreach($messages as $msg)
                        <div wire:key="chat-msg-{{ $msg['id'] }}" class="flex items-start gap-2.5">
                            <span class="inline-flex size-7 shrink-0 items-center justify-center rounded-full bg-white text-[10px] font-semibold text-[#242528]">
                                {{ $msg['initials'] }}
                            </span>
                            <div class="min-w-0">
                                <p class="text-xs font-semibold text-[#242528]">{{ $msg['sender'] }}</p>
                                <p class="mt-0.5 text-sm text-[#242528]">{{ $msg['body'] }}</p>
                                <p class="mt-0.5 text-[11px] text-[#6B7280]">{{ $msg['time'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <form wire:submit="sendMessage" class="mt-4">
                    <div class="flex items-center gap-2 rounded-full bg-white p-1.5 pl-4">
                        <label for="offering-chat-input" class="sr-only">Balas pesan ke {{ $customer }}</label>
                        <input
                            id="offering-chat-input"
                            type="text"
                            wire:model="replyMessage"
                            placeholder="Balas pesan..."
                            class="min-h-10 w-full bg-transparent text-sm text-[#242528] placeholder:text-[#6B7280] focus:outline-none"
                        />
                        <button
                            type="submit"
                            class="inline-flex min-h-10 shrink-0 cursor-pointer items-center justify-center rounded-full bg-[#242528] px-5 text-xs font-semibold text-white transition-colors hover:bg-black"
                        >
                            Kirim
                        </button>
                    </div>
                    @error('replyMessage')
                        <p role="alert" class="mt-1.5 px-2 text-xs font-medium text-[#900B09]">{{ $message }}</p>
                    @enderror
                </form>
            </div>

            <!-- Riwayat Perubahan -->
            <div class="rounded-3xl bg-[#F8F8F9] p-5">
                <h2 class="text-base font-semibold text-[#242528]">Riwayat Perubahan</h2>

                <div class="mt-4 space-y-4">
                    @foreach(array_slice($this->filteredHistory, 0, 4) as $entry)
                        <div wire:key="side-history-{{ $entry['id'] }}" class="flex items-start gap-3">
                            <span class="inline-flex size-8 shrink-0 items-center justify-center rounded-full bg-white text-[11px] font-semibold text-[#242528]">
                                {{ $entry['initials'] }}
                            </span>
                            <div class="min-w-0">
                                <p class="text-xs font-semibold text-[#242528]">{{ $entry['actor'] }}</p>
                                <p class="text-xs text-[#525561]">{{ $entry['action'] }}</p>
                                <p class="mt-0.5 text-[11px] text-[#6B7280]">{{ $entry['detail'] }} · {{ $entry['time'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Privacy Notice outside card -->
            <p class="px-1 text-xs leading-relaxed text-[#525561]">
                Privat untuk {{ $customer }} dan Dapur Sari Catering. Riwayat tetap tersimpan jika Not Deal.
            </p>
        </aside>
    </div>

    <!-- Customer Preview Modal -->
    @if($showCustomerPreview)
        <div
            role="dialog"
            aria-modal="true"
            aria-labelledby="preview-modal-title"
            class="fixed inset-0 z-50 flex items-center justify-center p-4"
        >
            <div class="fixed inset-0 bg-[#242528]/40" wire:click="toggleCustomerPreview" aria-hidden="true"></div>
            <div class="relative z-10 w-full max-w-lg rounded-3xl bg-white p-6 sm:p-7">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <span class="inline-flex items-center rounded-full bg-[#F4F7EC] px-3 py-1 text-xs font-semibold text-[#242528]">
                            Pratinjau Tampilan Customer
                        </span>
                        <h3 id="preview-modal-title" class="mt-2.5 text-xl font-semibold text-[#242528]">
                            {{ $event }} · {{ $category }}
                        </h3>
                    </div>
                    <button
                        type="button"
                        wire:click="toggleCustomerPreview"
                        aria-label="Tutup pratinjau"
                        class="inline-flex size-11 cursor-pointer items-center justify-center rounded-full bg-[#F0F1F4] text-[#242528] hover:bg-[#E5E7EB]"
                    >
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="mt-4 space-y-2 rounded-2xl bg-[#F8F8F9] p-4 text-sm">
                    @foreach($items as $item)
                        <div class="flex justify-between gap-3">
                            <span class="text-[#242528]">{{ $item['name'] }} ({{ $item['qty'] }} {{ $item['unit'] }})</span>
                            <span class="font-semibold tabular-nums text-[#242528]">{{ VendorDummyData::formatRupiah(((int) $item['qty']) * ((int) $item['unitPrice'])) }}</span>
                        </div>
                    @endforeach
                    <div class="flex justify-between border-t border-[#E5E7EB] pt-2.5 font-semibold text-[#242528]">
                        <span>Total Penawaran</span>
                        <span class="tabular-nums">{{ $this->formattedTotal() }}</span>
                    </div>
                </div>

                <div class="mt-5 flex justify-end">
                    <button
                        type="button"
                        wire:click="toggleCustomerPreview"
                        class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-full bg-[#242528] px-5 text-sm font-semibold text-white hover:bg-black"
                    >
                        Tutup Pratinjau
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
