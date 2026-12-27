# Pembagian Tugas UI & Workspace Weplan

Dokumen ini membagi implementasi 11 layar referensi pada direktori `design/` berdasarkan panduan `DESIGN.md` untuk 3 anggota tim: **Fajar**, **Alip**, dan **Zul**.

## Status Fondasi Bersama

- [x] Routing `/` mengarahkan guest ke `/login` dan user login ke `/dashboard` (`routes/web.php`)
- [x] Pembaruan ikon brand `public/Brand.svg`, `public/Brand-white.svg`, komponen `resources/views/components/app-logo-icon.blade.php`, dan favicon (`public/favicon.svg`, `public/favicon.ico`, `public/apple-touch-icon.png`)
- [x] Pengaturan font `Plus Jakarta Sans` dan base interaction styles (`vite.config.js`, `resources/css/app.css`)
- [ ] Pemisahan role / akses workspace (`Customer`, `Vendor`, `Admin`) pada database dan routing
- [ ] Integrasi data transaksi database untuk menggantikan label `Data contoh`

---

## 1. Fajar (Vendor Workspace)

Fokus pada seluruh alur kerja Vendor, termasuk Offering sisi Vendor dan status langganan/trial.

- [x] **`design/05 Vendor Dashboard.png`**: Vendor Dashboard (`Dapur Sari`)
  - Left navigation rail Vendor (`resources/views/layouts/vendor-layout.blade.php`) dan mobile drawer
  - KPI `Offering baru`, grafik batang kapsul `Ringkasan Offering` dengan filter status, progres profil `80%`, daftar `Offering terbaru`, callout `Trial 30 hari`, modal detail Offering, Paket, dan Panduan (`app/Livewire/Vendor/Dashboard.php`, `resources/views/livewire/vendor/dashboard.blade.php`)
- [x] **`design/06 Vendor Offering Workspace.png`**: Offering Privat Vendor (`Form Open`) (`app/Livewire/Vendor/OfferingWorkspace.php`, `resources/views/livewire/vendor/offering-workspace.blade.php`)
  - Split layout 8/4 (`Form Offering` + `Payment Checkpoints` + footer `Persetujuan Deal` di kiri; `Percakapan` + `Change History` + catatan privasi di kanan)
  - Aksi `Kunci form`, `Setujui Deal`, `Tambah/Ubah/Hapus item`, `Perbarui` checkpoint, `Simpan Perubahan`, dan `Preview Customer`
- [x] **`design/11 Offering Vendor • Form terkunci.png`**: State Offering Terkunci (`Form Locked`) (`app/Livewire/Vendor/OfferingWorkspace.php`, `resources/views/livewire/vendor/offering-workspace.blade.php`)
  - Mode read-only saat form dikunci (`Buka kembali form`, badge `Vendor sudah setuju`, persetujuan `1 / 2`, aksi `Not Deal`)
  - Memastikan kolom chat tetap aktif saat form terkunci (`Chat aktif · Form terkunci`)
- [x] **`design/09 Langganan Vendor.png`**: Halaman Langganan & Trial Vendor (`app/Livewire/Vendor/Subscription.php`, `resources/views/livewire/vendor/subscription.blade.php`)
  - Hero countdown `24 hari tersisa`, status paket yang dikelola Admin, dan informasi kebijakan non-auto-billing
  - Menghubungkan tautan tombol `Lihat Paket` dan ikon kalender di rail Vendor ke halaman ini

---

## 2. Alip (Customer Planning & Vendor Discovery)

Fokus pada dashboard Customer, pembuatan Event, pengelolaan kebutuhan vendor per Event, dan direktori Vendor.

- [ ] **`design/01 Customer Dashboard.png`**: Customer Dashboard (`Customer / Ringkasan`)
  - App shell Customer (`4 ikon` rail kiri: Dashboard, Events, Cari Vendor, Offering/Chat)
  - Bento dashboard, segmented pill progress `Kebutuhan Applied`, lingkaran brand `A WEPLAN`, ringkasan 4 status, dan daftar Event/Kebutuhan
- [ ] **`design/07 Buat Event.png`**: Halaman Buat Event
  - Form minimal pembuatan Event, validasi input wajib (`Nama Event baru *`), disabled state `#EDF0EC` / `#AAABA5`
  - Helper sidebar dan callout sage `Akses Customer tanpa langganan`
- [ ] **`design/02 Event Workspace.png`**: Detail Event & Requirement Cards
  - Grid asimetris 8/4: kartu kebutuhan vendor (`CAT`, `FG`, `MU`, `EV`) dengan status pill (`Applied`, `Offering`, `Not Deal`, `Need Vendor`)
  - Kartu KPI `VENDOR DEAL` (`1/4`), callout sage `Aturan kebutuhan Vendor`, dan tombol aksi kontekstual
- [ ] **`design/03 Vendor Directory.png`**: Direktori Vendor (`Cari Vendor`)
  - Search bar lebar penuh dan filter chip kategori horizontal (`Semua`, `Catering`, `Foto & Gudang`, `MUA`, `Dekorasi`, `Venue`, `Entertainment`)
  - Grid featured bento 2/3 + 1/3, placeholder media, dan banner callout sage di bagian bawah

---

## 3. Zul (Customer Offering, Profil Vendor & Platform Admin)

Fokus pada pemilihan Event dari profil Vendor, Offering sisi Customer, serta panel operasional Admin.

- [x] **`design/08 Profil Vendor dan Pilih Event.png`**: Profil Vendor & Pilih Event
  - Layout 4/8: profil vendor di kiri, daftar kartu Event selectable (`#F1FCCC` + border `#A0BA45` saat dipilih) dan quick-create Event di kanan
  - Banner footer `Setelah mulai Offering` dan penanganan kategori berstatus `Not Deal`
- [x] **`design/04 Customer Offering.png`**: Offering Privat Customer
  - Split 8/4 form Offering + `Change History` + chat real-time dengan badge `Offering`, tombol `Detail Event`, dan persetujuan dua pihak
  - Catatan privasi di bawah panel kanan (riwayat dan chat privat antara Customer dan Vendor)
- [x] **`design/10 Platform Admin.png`**: Platform Admin
  - App shell Admin (`5 ikon` rail kiri: Operasional, Akun, Paket, Kategori, Trial/Jadwal)
  - Grid 2x2: tabel `Akun & langganan` (`Kelola akun`, `Trial / paket`, `Akses`), chip `Kategori Vendor`, form `Paket Vendor`, dan panel sage `Trial & status` beserta catatan privasi Admin

---

## Ringkasan Progres

| Anggota | Area | Total Layar | Selesai | Sisa |
| :--- | :--- | :---: | :---: | :---: |
| **Fajar** | Vendor Workspace (`05`, `06`, `11`, `09`) | 4 | 4 (`05`, `06`, `11`, `09`) | 0 |
| **Alip** | Customer Planning & Discovery (`01`, `07`, `02`, `03`) | 4 | 0 | 4 |
| **Zul** | Customer Offering, Profil Vendor & Admin (`08`, `04`, `10`) | 3 | 3(`08`, `04`, `10`) | 0 |
| **Total** | **Seluruh layar `design/`** | **11** | **4** | **7** |
