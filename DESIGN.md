# DESIGN.md — Weplan Design System

Dokumen ini adalah panduan desain kanonis untuk AI agent saat membangun, memodifikasi, atau mengaudit antarmuka **Weplan** berdasarkan 11 layar referensi pada direktori `design/` (**Customer Workspace**, **Vendor Workspace**, **Offering/Negotiation Workspace**, dan **Platform Admin**).

---

## 1. Design Philosophy & Visual Direction

- **Karakter:** Bersih, *airy*, flat-surface modern, dan berfokus pada keterbacaan transaksi (event, kebutuhan vendor, negosiasi offering, payment checkpoints, dan status persetujuan dua pihak).
- **Kontras:** Dominasi kanvas putih (`#FFFFFF`) dan permukaan abu-abu sangat lembut (`#F8F8F9`) dipadukan dengan *ink* gelap (`#242528` / `#000000`) untuk CTA utama dan tipografi, serta aksen **lime-chartreuse** (`#D6FC69`) sebagai penanda fokus aktif, metrik sorotan, dan indikator progres.
- **Permukaan tanpa garis berat:** Pisahkan hierarki ruang menggunakan kontras permukaan (`#FFFFFF` di atas `#F8F8F9`, atau sub-card `#FFFFFF` di dalam `#F8F8F9`) dan *border radius* besar alih-alih *drop shadow* tebal atau *divider* kontras tinggi.
- **Bahasa & Copy UI:** Bahasa Indonesia konsisten untuk label, microcopy, status domain, dan catatan privasi. Istilah teknis ringkas tetap dipertahankan sesuai desain (`Search...`, `Offering`, `Applied`, `Not Deal`, `Need Vendor`, `Form Open`, `Form Locked`, `Open for editing`, `Pending`, `Scheduled`, `History`, `Change History`, `Payment Checkpoints`, `QTY`).

---

## 2. Color Tokens (Measured from `design/*.png`)

Seluruh nilai warna di bawah terukur langsung dari aset referensi `design/` (`2880×1840` @2x / `1440×920` viewport).

### 2.1 Brand, Accent & Callout Surfaces

| Token | Hex Terukur | Penggunaan |
| :--- | :--- | :--- |
| `--color-accent-lime` | `#D6FC69` | Ikon navigasi aktif di left rail, chip filter aktif (`Semua`), dot indikator judul KPI, bar highlight grafik (`Ringkasan Offering`), progress bar profil (`80%`), pill progres `Kebutuhan Applied`, dan badge lingkaran `A WEPLAN` |
| `--color-accent-lime-hover` | `#C4ED52` | Hover state pada elemen aksen lime |
| `--color-accent-lime-soft` | `#F1FCCC` | Fill card event terpilih (`Dipilih • Pernikahan Sarah & Andi` pada layar Pilih Event) |
| `--color-accent-lime-border` | `#A0BA45` | Border `1px` pada card event terpilih (`#F1FCCC`) |
| `--color-accent-sage-tint` | `#F4F7EC` / `#F5F8ED` | Surface kartu informasi, edukasi, dan aturan domain (`Mulai rencana pernikahanmu`, `Aturan kebutuhan Vendor`, `Belum punya Event?`, `Akses Customer tanpa langganan`, `Atau buat Event baru`, `Trial 30 hari`, `Langganan hanya untuk Vendor`, `Trial & status` Admin) |
| `--color-accent-sage-border` | `#D7E4B8` | Border opsional yang sangat halus untuk callout berbasis sage bila diletakkan di atas `#F8F8F9` |

### 2.2 Neutrals (Surfaces, Borders, Ink, Disabled)

| Token | Hex Terukur | Penggunaan |
| :--- | :--- | :--- |
| `--color-bg-canvas` | `#FFFFFF` | Latar belakang utama halaman, top bar, serta latar kartu item/baris di dalam panel `#F8F8F9` |
| `--color-bg-rail` | `#FAFAFB` | Latar belakang *left navigation rail*, dipisahkan dari kanvas dengan garis kanan `1px` `#E5E7EB` |
| `--color-bg-surface` | `#F8F8F9` | Surface kartu utama, panel `Form Offering`, panel `Percakapan` / `Riwayat Perubahan`, kartu KPI, dan panel form |
| `--color-bg-surface-elevated` | `#F0F1F4` / `#EFF0F4` | Pill tombol sekunder (`Lihat semua Event`, `Bagikan`, `Edit Event`, `Filter`, `Ubah item`, `Hapus item`, `History`, `Lihat Paket`, `Hubungi Admin`, `Kelola akun`), chip inisial kategori (`CAT`, `FG`, `MU`, `EV`), header bar tabel Admin, segmen progres nonaktif, dan lingkaran avatar/bantuan |
| `--color-bg-media-placeholder` | `#E8EAED` / `#DCE3DE` / `#DDE0E6` | Placeholder thumbnail/media vendor di Vendor Directory (`03`) sebelum foto asli tersedia |
| `--color-border-subtle` | `#E5E7EB` | Border kanan left rail, border search pill (`Search...`), border input form, dan track progress bar nonaktif |
| `--color-ink-primary` | `#242528` (teks keras: `#000000`) | Heading halaman, angka metrik besar, label kategori, dan latar tombol CTA solid (`Buat Event Baru`, `Setujui Deal`, `Kirim`, `Simpan Perubahan`, `Simpan status`) |
| `--color-ink-secondary` | `#525561` / `#4F4F4F` | Subjudul halaman (`#525561`), teks isi kartu dan metadata event/vendor (`#4F4F4F`), greeting dashboard (`#60616A`) |
| `--color-ink-muted` | `#6B7280` / `#787976` | Breadcrumb, label mikro uppercase, helper text form, timestamp chat & riwayat perubahan |
| `--color-disabled-bg` | `#EDF0EC` | Latar tombol CTA nonaktif (mis. `Buat Event & mulai Offering` saat nama Event belum diisi) |
| `--color-disabled-ink` | `#AAABA5` | Warna teks pada tombol atau kontrol nonaktif |

### 2.3 Semantic & Status Pills

Gunakan pasangan *soft fill* + *saturated dark text* dengan `rounded-full` agar status mudah dipindai tanpa membebani layout:

| Status / Semantic | Fill Terukur | Text Terukur | Contoh Label & Konteks |
| :--- | :--- | :--- | :--- |
| **Success / Verified / Open** | `#CFF7D3` *(mini-pill dashboard `01`: `#E2F9E3`)* | `#02542D` | `Applied`, `Terverifikasi`, `Form Open`, `Open for editing`, `Online` |
| **Warning / Negotiation / Locked** | `#FFF1C2` | `#682D03` | `Offering`, `Belum dibayar`, `Pending`, `Form Locked`, `Trial tersisa 24 hari` |
| **Danger / Declined** | `#FDD3D0` *(mini-pill dashboard `01`: `#FCE4E2`)* | `#900B09` | `Not Deal` |
| **Neutral / Draft / Scheduled** | `#F0F1F4` | `#242528` / `#4F4F4F` | `Dalam perencanaan`, `Draft`, `Need Vendor`, `Terjadwal`, `Scheduled`, `History`, `Vendor sudah setuju`, `2 tahap` |

---

## 3. Typography

- **Font Family:** Sans-serif geometris/humanis bersih (`Plus Jakarta Sans`, `Inter`, `ui-sans-serif`, `system-ui`, `sans-serif`). Logo mark `WP` di pojok kiri atas menggunakan *custom script/display* wordmark.
  - *Catatan implementasi repo:* Starter template saat ini memuat `Instrument Sans` dan `Instrument Serif` di `resources/views/app.html` dan `resources/css/app.css` (`@theme --font-sans`). Saat membangun UI Weplan, sesuaikan `@theme` dan Google/Bunny Fonts ke `Plus Jakarta Sans` (atau pertahankan `Instrument Sans` hanya jika disepakati sebagai fallback).
- **Hierarki Tipografi (skala desktop `1440×920`):**
  - **Greeting Dashboard:** `24px–28px`, `font-weight: 400`, warna `#60616A` (`Selamat datang, Sarah`, `Selamat pagi, Dapur Sari`).
  - **Page Title (`H1`):** `34px–42px`, `font-weight: 500`, `letter-spacing: -0.025em`, `line-height: 1.15`, warna `#242528` / `#000000`.
  - **Section / Card Title (`H2`):** `18px–22px`, `font-weight: 600`, `letter-spacing: -0.01em`.
  - **KPI / Metric Value:** `36px–56px`, `font-weight: 500`, `tabular-nums`, `line-height: 1.05` (contoh: `2`, `20`, `1/4`, `80%`, `24 hari tersisa`).
  - **Body, Form & Table Cell:** `13px–14px`, `line-height: 1.5`.
  - **Micro Label / Table Header:** `10px–11px`, `font-weight: 600`, `uppercase`, `letter-spacing: 0.05em`, sering didahului dot/kotak sudut membulat `#D6FC69` (`8px–10px`).
- **Angka & Mata Uang:** Wajib `tabular-nums`. Gunakan format Rupiah tanpa spasi dan tanpa desimal sen (`Rp45.000.000`, `Rp59.000.000`, `Rp150.000`), serta ringkasan direktori `Mulai Rp25 jt`.

---

## 4. Layout & Spatial System

Acuan kanvas desktop adalah `1440×920` (setengah dari resolusi aset `2880×1840`).

### 4.1 App Shell

- **Left Navigation Rail (`~79px` / `w-20`, fixed):**
  - Latar `#FAFAFB` dengan border kanan `1px solid #E5E7EB`.
  - Atas: logo mark `WP`.
  - Tengah: daftar ikon navigasi vertikal dengan target `40px–44px` (`rounded-full`). Item aktif diberi fill `#D6FC69` dan ikon `#242528`.
    - **Customer (4 ikon):** Dashboard (Home), Events (Calendar), Cari Vendor (Search), Offering / Chat (Message).
    - **Vendor (5 ikon):** Dashboard (Home), Offerings (Grid), Layanan / Toko (Briefcase), Profil (User), Langganan (Calendar).
    - **Platform Admin (5 ikon):** Operasional (Home), Akun (Users), Paket (Briefcase), Kategori (Box), Trial / Jadwal (Calendar).
  - Bawah: tombol bantuan `?` dan avatar inisial pengguna (`SA`, `DS`, `AD`) dalam lingkaran `#F0F1F4`.
- **Top Bar (`~64px`, tanpa border bawah):**
  - Kiri: breadcrumb konteks (`Customer / Ringkasan • Data contoh`, `Vendor / Offering privat • Data contoh`, `Admin / Platform Admin • Data contoh`).
  - Kanan: search pill (`rounded-full`, `bg-[#FFFFFF]`, `border border-[#E5E7EB]`, teks placeholder `Search...`), indikator/aksi kecil, dan avatar mini pengguna.
- **Sub-Header Halaman:**
  - Di bawah top bar terdapat area judul: opsional breadcrumb sekunder (`My Events / Pernikahan Sarah & Andi`, `OFFERINGS / FOTO & GUDANG`), judul besar `H1`, subjudul/metadata (`12 Desember 2026 • Semarang`), dan kelompok tombol aksi/status di sisi kanan (`Buat Event Baru`, `Bagikan` + `Edit Event`, atau `Form Open` + `Kunci form` + `Setujui Deal`).

### 4.2 Pola Grid Konten

- **Padding Konten:** `28px–36px` horizontal, jarak antar kartu bento `20px–24px`.
- **Dashboard Customer (`01`) & Vendor (`05`):** Grid bento 2 baris. Baris atas 3 kolom (KPI ringkas | Kartu fokus/grafik tengah | Kartu event berikutnya / kelengkapan profil); baris bawah 2 kolom (Callout aksi/info | Daftar ringkas `Kebutuhan Vendor` atau `Offering terbaru`).
- **Event Workspace (`02`):** Grid asimetris (`8 cols` daftar card kebutuhan vendor 2×2 | `4 cols` kartu KPI `VENDOR DEAL` + callout sage `Aturan kebutuhan Vendor`).
- **Vendor Directory (`03`):** Search bar lebar penuh + filter pill horizontal (`Semua`, `Catering`, `Foto & Gudang`, `MUA`, `Dekorasi`, `Venue`, `Entertainment`), lalu grid featured bento (`2/3` kartu vendor utama di kiri + `1/3` dua kartu vendor bertumpuk di kanan) dan banner callout sage penuh di bawah.
- **Offering Split Workspace (`04`, `06`, `11`):** Split `~8 cols` kiri (`Form Offering` + `Payment Checkpoints` + footer `Persetujuan Deal`) dan `~4 cols` kanan (`Percakapan` real-time di atas + `Change History` / `Riwayat Perubahan` di bawah + catatan privasi di luar kartu).
- **Create Event (`07`) & Pilih Event (`08`):** Split `8 cols` form/seleksi | `4 cols` panduan & callout sage (pada `08`, profil vendor berada di kiri `4 cols` dan daftar event + buat event baru berada di kanan `8 cols`, ditutup banner footer `Setelah mulai Offering`).
- **Platform Admin (`10`):** Grid 2×2: atas (`8 cols` tabel `Akun & langganan` | `4 cols` `Kategori Vendor`), bawah (`6 cols` form `Paket Vendor` | `6 cols` panel sage `Trial & status`).

### 4.3 Border Radius & Elevation

- **Kartu besar / panel workspace:** `24px–28px` (`rounded-3xl`).
- **Sub-card item / input field / baris daftar:** `16px–20px` (`rounded-2xl` untuk sub-card; `12px–14px` / `rounded-xl` untuk input form).
- **Tombol aksi, chip filter, avatar, & badge status:** `9999px` (`rounded-full`).
- **Elevation:** `shadow-none` di seluruh aplikasi. Jangan gunakan drop shadow tebal; andalkan perbedaan warna surface (`#FFFFFF` vs `#F8F8F9` vs `#F4F7EC`).

---

## 5. Key Components, States & Screen Reference (01–11)

### 5.1 Tombol & Aksi
1. **Primary CTA Pill:** Latar `#242528` (atau `#000000`), teks `#FFFFFF`, `rounded-full`, padding horizontal nyaman (`px-5 py-2.5`). Contoh: `Buat Event Baru`, `Tambah Kebutuhan`, `Setujui Deal`, `Kirim`, `Simpan Perubahan`, `Buat Event`, `Mulai Offering`, `Simpan paket`, `Simpan status`.
2. **Secondary / Ghost Pill:** Latar `#F0F1F4` (di atas `#FFFFFF`) atau `#FFFFFF` / `#F0F1F4` (di atas `#F8F8F9`), teks `#242528`. Contoh: `Cari Vendor`, `Lihat Offering`, `Buka Offering`, `Bagikan`, `Edit Event`, `Ubah item`, `Hapus item`, `Kunci form`, `Buka kembali form`, `Preview Customer`, `Batal`.
3. **Inline Text Link Action:** Teks `#242528` font medium tanpa pill untuk aksi tambah ringan di dalam form (`+ Tambah item`, `+ Tambah checkpoint`).
4. **Disabled CTA:** Latar `#EDF0EC`, teks `#AAABA5` (contoh: `Buat Event & mulai Offering` sebelum input `Nama Event baru *` terisi).

### 5.2 Requirement / Vendor Card (`02 Event Workspace`)
- Satu card mewakili **satu kebutuhan** dan maksimal **satu Vendor aktif**; jika Customer butuh dua Vendor di kategori sama, buat card baru.
- Struktur card (`#F8F8F9` dengan sub-elemen rapi):
  - Header: chip inisial kategori 2–3 huruf (`CAT`, `FG`, `MU`, `EV`) dalam kotak membulat `#F0F1F4`, nama kategori, nama vendor (atau `Belum dipilih`), dan status pill di kanan (`Applied`, `Offering`, `Not Deal`, `Need Vendor`).
  - Body: ringkasan singkat (paket & harga, jumlah perubahan form, atau keterangan `Not Deal` / `Belum ada Vendor`).
  - Footer: status persetujuan singkat di kiri + aksi kontekstual di kanan (`Lihat Offering`, `Buka Offering`, `Cari Vendor` + `Riwayat Offering`, atau `Pilih Vendor`).

### 5.3 Selectable Event Card (`08 Profil Vendor dan Pilih Event`)
- **Default state:** Latar `#F0F1F4` / `#F8F8F9`, tanpa border mencolok, label `Pilih • {Nama Event}`.
- **Selected state:** Latar `#F1FCCC`, border `1px solid #A0BA45`, label `Dipilih • {Nama Event}`, disertai helper context (mis. catatan bila kategori `Not Deal` akan dipakai ulang tanpa menghapus riwayat).

### 5.4 Offering Workspace State Machine (`04`, `06`, `11`)
Workspace Offering harus membedakan **peran** (Customer vs Vendor) dan **kunci form** (`Open` vs `Locked`):
- **Header kanan:**
  - Customer (`04`): badge `Offering` + tombol `Detail Event`.
  - Vendor Open (`06`): badge `Form Open` + tombol `Kunci form` + CTA `Setujui Deal`.
  - Vendor Locked (`11`): badge `Form Locked` + tombol `Buka kembali form` + badge netral `Vendor sudah setuju`.
- **Form Offering (kolom kiri):**
  - Tab navigasi: `Menu & Layanan`, `Payment Checkpoints`, serta `Change History` (tampil di tab Vendor `06`/`11`).
  - Saat **Open** (`04`, `06`): kedua pihak bisa mengedit item (`Tambah item`, `Ubah item`, `Hapus item`). Vendor juga dapat memperbarui `Payment Checkpoints` (`+ Tambah checkpoint`, tombol `Perbarui`, `Simpan Perubahan`, `Preview Customer`).
  - Saat **Locked** (`11`): form menjadi *read-only* (`Form hanya-baca. Vendor dapat membukanya kembali.`), seluruh tombol edit item & `Setujui Deal` disembunyikan bila Vendor sudah setuju, menyisakan aksi `Not Deal` di footer persetujuan (`Persetujuan Deal: 1 / 2 • Customer belum setuju • Vendor sudah setuju`).
- **Percakapan & Riwayat (kolom kanan):**
  - Chat privat real-time tetap **aktif meskipun form dikunci** (`Chat aktif • Form terkunci`, `Form terkunci. Kamu tetap bisa mengirim pesan.`).
  - Setiap perubahan kuantitas, harga, item, maupun status kunci (`Form: Open → Locked`) dicatat otomatis di `Change History` / `Riwayat Perubahan` dengan avatar inisial (`DS`, `NP`, `SA`), nilai lama → baru, dan timestamp (`29 Nov 2026, 10.26 WIB`).
  - Selalu sertakan catatan privasi di bawah kolom kanan bahwa Offering, Chat, dan Riwayat hanya dapat diakses oleh Customer dan Vendor terkait (dan tetap tersimpan saat `Not Deal`).

### 5.5 Data Visualization & Progress Elements
- **Segmented Pill Progress (`01`):** Deretan kapsul vertikal tinggi (`rounded-full`) untuk rasio kebutuhan `Applied` (`#D6FC69` untuk terisi, `#E5E7EB` / `#F0F1F4` untuk sisa).
- **Vertical Pill Bar Chart (`05`):** Kolom vertikal berkapsul penuh (`rounded-full`) membandingkan `Offering` (`#242528`), `Applied` (`#D6FC69` sebagai highlight utama), dan `Not Deal` (`#242528`), dengan angka dan label di atas batang.
- **Linear Progress Bar (`05`):** Track `8px` (`#E5E7EB`, `rounded-full`) dengan fill `#D6FC69` untuk kelengkapan profil Vendor (`80% selesai`).
- **Hero Grade / Brand Circle (`01`):** Lingkaran solid `#D6FC69` berisi huruf/skor besar `A` dan micro-label `WEPLAN` di `#242528`.

### 5.6 Admin Operational Tables (`10 Platform Admin`)
- Header tabel dibungkus bar `#F0F1F4` dengan sudut membulat (`rounded-2xl` / `rounded-full`), teks header `#4F4F4F`.
- Baris data memakai permukaan `#FFFFFF` atau pemisah sangat halus, tombol aksi kecil di kanan (`Kelola akun`, `Trial / paket`, `Akses`).
- Catatan tata kelola & privasi eksplisit di bagian bawah panel `Trial & status`: Admin mengelola akses operasional, sedangkan Chat dan riwayat Offering tetap privat bagi pihak terkait.

### 5.7 Peta Layar Referensi (`design/`)

| File | Peran & Layar | Fokus Pola UI |
| :--- | :--- | :--- |
| `01 Customer Dashboard.png` | Customer / Ringkasan | Bento dashboard, segmented pill progress, `A WEPLAN` badge, ringkasan 4 status |
| `02 Event Workspace.png` | Customer / Detail Event | Requirement cards (`CAT`, `FG`, `MU`, `EV`), KPI `1/4`, sage rules callout |
| `03 Vendor Directory.png` | Customer / Cari Vendor | Full-width search + filter chips, 2/3 + 1/3 featured media grid, sage CTA banner |
| `04 Customer Offering.png` | Customer / Offering privat | Split 8/4 form + chat + `Change History`, `Form Open`, dual-party approval |
| `05 Vendor Dashboard.png` | Vendor / Dashboard | Trial pill, vertical pill bar chart, 80% progress bar, daftar `Offering terbaru` |
| `06 Vendor Offering Workspace.png` | Vendor / Offering privat | Editable form + payment checkpoints (`Perbarui`), `Kunci form`, `Preview Customer` |
| `07 Buat Event.png` | Customer / Buat Event | Form minimalis + helper sidebar + callout `Akses Customer tanpa langganan` |
| `08 Profil Vendor dan Pilih Event.png` | Customer / Profil Vendor | Profil vendor + pemilihan event (`#F1FCCC` / `#A0BA45`) + quick-create event |
| `09 Langganan Vendor.png` | Vendor / Langganan Vendor | Hero countdown `24 hari tersisa`, status paket Admin-managed, info non-auto-billing |
| `10 Platform Admin.png` | Admin / Platform Admin | Tabel `Akun & langganan`, chip `Kategori Vendor`, form `Paket Vendor`, panel `Trial & status` |
| `11 Offering Vendor • Form terkunci.png` | Vendor / Offering terkunci | State `Form Locked` read-only, `Buka kembali form`, `1 / 2` approval, chat tetap aktif |

---

## 6. Accessibility & Guardrails

- **Kontras Status & Aksen:** Jangan menaruh teks abu-abu terang atau putih di atas `#D6FC69` atau `#F1FCCC`—selalu gunakan `#242528` atau `#000000`. Pertahankan pasangan warna terukur untuk status pill (`#02542D` di `#CFF7D3`, `#682D03` di `#FFF1C2`, `#900B09` di `#FDD3D0`).
- **Indikator Data Contoh & Privasi:** Pertahankan label `Data contoh` di breadcrumb topbar selama memakai mock/seed data, serta tampilkan catatan privasi eksplisit pada layar Offering (`04`, `06`, `11`), Buat Event (`07`), dan Platform Admin (`10`).
- **Guardrail Anti-Slop:**
  - Jangan menambahkan *drop shadow* tebal, *neon gradient*, *glassmorphism* (`backdrop-blur`), atau border kartu yang kontras dan ramai.
  - Jangan mengganti tombol `Not Deal` dengan warna merah menyala solid yang agresif—gunakan pill sekunder netral untuk aksi tombol dan pill `#FDD3D0` / `#900B09` hanya untuk status badge `Not Deal`.
  - Pastikan semua fitur interaksi tetap menampilkan *state* yang jelas saat terkunci (`Form Locked`), kosong (`Need Vendor` / `Belum dipilih`), atau belum memenuhi syarat input (`#EDF0EC` / `#AAABA5`).
