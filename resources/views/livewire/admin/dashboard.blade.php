<div id="operational-platform" class="mx-auto w-full max-w-[1360px] px-4 py-5 sm:px-6 lg:px-9 lg:py-7">
    <!-- Top Bar -->
    <div class="flex flex-wrap items-center justify-between gap-4 pb-6">
        <p class="text-sm font-medium text-[#525561]">Admin / Platform Admin <span aria-hidden="true">·</span> <span class="text-[#6B7280]">Data contoh</span></p>
        <div class="flex w-full items-center gap-2 sm:w-auto">
            <div class="relative w-full sm:w-64">
                <label for="admin-search" class="sr-only">Cari data Admin</label>
                <svg class="pointer-events-none absolute top-1/2 left-4 size-4 -translate-y-1/2 text-[#525561]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="11" cy="11" r="7" /><path stroke-linecap="round" d="m20 20-3.5-3.5" /></svg>
                <input id="admin-search" type="search" wire:model.live.debounce.200ms="search" placeholder="Search..." class="min-h-11 w-full rounded-full border border-[#E5E7EB] bg-white py-2 pr-9 pl-10 text-sm text-[#242528] placeholder:text-[#6B7280] focus:border-[#242528] focus:outline-none" />
            </div>
            <span class="hidden size-10 items-center justify-center rounded-full bg-[#F0F1F4] text-xs font-semibold text-[#242528] sm:inline-flex">AD</span>
        </div>
    </div>

    <div class="pb-7">
        <h1 class="text-3xl font-medium tracking-[-0.025em] leading-[1.15] text-[#242528] sm:text-[40px]">Operasional platform</h1>
        <p class="mt-2 text-sm text-[#525561]">Kelola akun, kategori Vendor, paket, masa trial, dan status langganan.</p>
    </div>

    @if($actionFeedback)
        <div role="status" aria-live="polite" class="mb-5 rounded-2xl border border-[#D7E4B8] bg-[#F4F7EC] px-4 py-3 text-sm font-medium text-[#242528]">{{ $actionFeedback }}</div>
    @endif

    <!-- Account Table + Vendor Categories -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <section id="accounts" class="min-w-0 rounded-3xl bg-[#F8F8F9] p-6 sm:p-7 lg:col-span-8">
            <h2 class="text-xl font-semibold tracking-[-0.01em] text-[#242528]">Akun &amp; langganan</h2>
            <div class="mt-5 overflow-x-auto">
                <table class="w-full min-w-[720px] border-separate border-spacing-y-2 text-left text-sm">
                    <thead><tr class="bg-[#F0F1F4] text-[#4F4F4F]"><th class="rounded-s-2xl px-4 py-4 font-semibold">Akun</th><th class="px-4 py-4 font-semibold">Peran</th><th class="px-4 py-4 font-semibold">Status langganan</th><th class="px-4 py-4 font-semibold">Trial tersisa</th><th class="rounded-e-2xl px-4 py-4 font-semibold">Kelola</th></tr></thead>
                    <tbody>
                        @foreach($accounts as $account)
                            <tr wire:key="admin-account-{{ $account['name'] }}" class="text-[#242528]">
                                <td class="px-4 py-3 font-medium">{{ $account['name'] }}</td><td class="px-4 py-3">{{ $account['role'] }}</td><td class="px-4 py-3">{{ $account['subscriptionStatus'] }}</td><td class="px-4 py-3">{{ $account['trialRemaining'] }}</td>
                                <td class="px-4 py-3"><div class="flex flex-wrap gap-2"><button type="button" wire:click="accountAction('{{ $account['name'] }}', 'Kelola akun')" class="inline-flex min-h-10 cursor-pointer items-center rounded-full bg-[#F0F1F4] px-4 text-xs font-semibold text-[#242528] hover:bg-[#E5E7EB]">Kelola akun</button><button type="button" wire:click="accountAction('{{ $account['name'] }}', '{{ $account['secondaryAction'] }}')" class="inline-flex min-h-10 cursor-pointer items-center rounded-full bg-[#F0F1F4] px-4 text-xs font-semibold text-[#242528] hover:bg-[#E5E7EB]">{{ $account['secondaryAction'] }}</button></div></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section id="vendor-categories" class="min-w-0 rounded-3xl bg-[#F0F1F4] p-6 sm:p-7 lg:col-span-4">
            <h2 class="text-xl font-semibold tracking-[-0.01em] text-[#242528]">Kategori Vendor</h2>
            <div class="mt-5 space-y-4 text-base text-[#242528]">@foreach($categories as $category)<p wire:key="admin-category-{{ $category }}">{{ $category }}</p>@endforeach</div>
            <p class="mt-5 text-sm leading-relaxed text-[#525561]">Kategori lain dapat ditambahkan Admin.</p>
            <div class="mt-6 space-y-2"><button type="button" wire:click="categoryAction('Tambah kategori')" class="block min-h-10 cursor-pointer px-0 text-sm font-semibold text-[#242528] hover:underline">Tambah kategori</button><button type="button" wire:click="categoryAction('Ubah kategori')" class="block min-h-10 cursor-pointer px-0 text-sm font-semibold text-[#242528] hover:underline">Ubah kategori</button></div>
        </section>
    </div>

    <!-- Package + Trial -->
    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
        <section id="vendor-packages" class="min-w-0 rounded-3xl bg-[#F8F8F9] p-6 sm:p-7 lg:col-span-6">
            <h2 class="text-xl font-semibold tracking-[-0.01em] text-[#242528]">Paket Vendor</h2>
            <form wire:submit="savePackage" class="mt-5 space-y-4">
                <div><label for="package-name" class="text-sm text-[#525561]">Nama paket</label><input id="package-name" type="text" wire:model="packageName" placeholder="Masukkan nama paket" class="mt-2 min-h-14 w-full rounded-2xl border border-[#E5E7EB] bg-white px-4 text-sm text-[#242528] placeholder:text-[#6B7280] focus:border-[#242528] focus:outline-none" />@error('packageName')<p class="mt-2 text-xs text-[#900B09]">{{ $message }}</p>@enderror</div>
                <div><label for="package-price" class="text-sm text-[#525561]">Harga &amp; periode</label><input id="package-price" type="text" wire:model="packagePrice" class="mt-2 min-h-14 w-full rounded-2xl border border-[#E5E7EB] bg-white px-4 text-sm text-[#242528] focus:border-[#242528] focus:outline-none" /></div>
                <div><label for="package-limit" class="text-sm text-[#525561]">Batas fitur</label><input id="package-limit" type="text" wire:model="packageFeatureLimit" class="mt-2 min-h-14 w-full rounded-2xl border border-[#E5E7EB] bg-white px-4 text-sm text-[#242528] focus:border-[#242528] focus:outline-none" /></div>
                <button type="submit" class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-full bg-[#242528] px-5 text-sm font-semibold text-white hover:bg-black focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528]">Simpan paket</button>
            </form>
        </section>

        <section id="trial-status" class="min-w-0 rounded-3xl border border-[#D7E4B8] bg-[#F4F7EC] p-6 sm:p-7 lg:col-span-6">
            <h2 class="text-xl font-semibold tracking-[-0.01em] text-[#242528]">Trial &amp; status</h2>
            <div class="mt-5 space-y-4 text-sm text-[#242528]"><p class="text-base font-semibold">Dapur Sari Catering</p><p>Durasi trial awal: 30 hari</p><p>Sisa trial: 24 hari</p><label for="trial-status-select" class="sr-only">Status trial</label><select id="trial-status-select" wire:model="trialStatus" class="min-h-14 w-full rounded-2xl border border-[#E5E7EB] bg-white px-4 text-sm text-[#242528] focus:border-[#242528] focus:outline-none"><option value="Trial">Status: Trial</option><option value="Aktif">Status: Aktif</option><option value="Kedaluwarsa">Status: Kedaluwarsa</option></select><div class="flex flex-wrap gap-2"><button type="button" wire:click="trialAction('Ubah masa trial')" class="inline-flex min-h-10 cursor-pointer items-center rounded-full bg-[#F0F1F4] px-4 text-xs font-semibold text-[#242528] hover:bg-[#E5E7EB]">Ubah masa trial</button><button type="button" wire:click="trialAction('Ubah paket')" class="inline-flex min-h-10 cursor-pointer items-center rounded-full bg-[#F0F1F4] px-4 text-xs font-semibold text-[#242528] hover:bg-[#E5E7EB]">Ubah paket</button></div><button type="button" wire:click="saveTrialStatus" class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-full bg-[#242528] px-5 text-sm font-semibold text-white hover:bg-black focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#242528]">Simpan status</button><p class="pt-1 text-sm leading-relaxed text-[#4F4F4F]">Admin mengelola akses operasional. Chat dan riwayat Offering tetap privat bagi pihak terkait.</p></div>
        </section>
    </div>
</div>
