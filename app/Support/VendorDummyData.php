<?php

namespace App\Support;

class VendorDummyData
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public static function offerings(): array
    {
        return [
            [
                'id' => 1,
                'initials' => 'SA',
                'customer' => 'Sarah Andini',
                'event' => 'Pernikahan Sarah & Andi',
                'category' => 'Catering',
                'packageTitle' => 'Paket Prasmanan Nusantara',
                'valueLabel' => 'Deal · Rp45.000.000',
                'valueFormatted' => 'Rp45.000.000',
                'status' => 'applied',
                'statusLabel' => 'Applied',
                'metaRight' => 'Applied · 2 pihak setuju',
                'eventDate' => '12 Desember 2026',
                'location' => 'Semarang',
                'pax' => '300 porsi prasmanan',
                'customerApproved' => true,
                'vendorApproved' => true,
                'formLocked' => true,
                'approval' => '2 / 2 pihak setuju',
                'items' => [
                    [
                        'id' => 101,
                        'name' => 'Paket Prasmanan Nusantara',
                        'subtitle' => 'Menu / layanan',
                        'qty' => 300,
                        'unit' => 'porsi',
                        'unitPrice' => 130000,
                    ],
                    [
                        'id' => 102,
                        'name' => 'Pondokan Soto & Es Dawet',
                        'subtitle' => 'Menu / layanan',
                        'qty' => 2,
                        'unit' => 'stall',
                        'unitPrice' => 3000000,
                    ],
                ],
                'checkpoints' => [
                    [
                        'id' => 1,
                        'title' => 'DP 30%',
                        'amount' => 13500000,
                        'note' => 'Jatuh tempo setelah Deal · Pencatatan saja',
                        'status' => 'Lunas',
                    ],
                    [
                        'id' => 2,
                        'title' => 'Pelunasan',
                        'amount' => 31500000,
                        'note' => 'H-7 acara · Pencatatan saja',
                        'status' => 'Scheduled',
                    ],
                ],
                'messages' => [
                    [
                        'id' => 1,
                        'initials' => 'SA',
                        'sender' => 'Sarah Andini',
                        'role' => 'customer',
                        'body' => 'Kami sudah konfirmasi jumlah 300 porsi dan 2 pondokan.',
                        'time' => '09.15',
                    ],
                    [
                        'id' => 2,
                        'initials' => 'DS',
                        'sender' => 'Dapur Sari',
                        'role' => 'vendor',
                        'body' => 'Terima kasih, jadwal test food sudah kami catat.',
                        'time' => '09.24',
                    ],
                ],
                'history' => [
                    [
                        'id' => 1,
                        'initials' => 'DS',
                        'actor' => 'Dapur Sari Catering',
                        'action' => 'Menyetujui Deal dan mengunci form',
                        'detail' => 'Form: Open → Locked',
                        'time' => '28 Nov 2026, 14.10 WIB',
                    ],
                ],
                'note' => 'Jadwal test food sudah disepakati.',
            ],
            [
                'id' => 2,
                'initials' => 'NP',
                'customer' => 'Nadia Putri',
                'event' => 'Wedding Nadia & Raka',
                'category' => 'Catering',
                'packageTitle' => 'Paket Wedding',
                'valueLabel' => 'Penawaran Rp59.000.000',
                'valueFormatted' => 'Rp59.000.000',
                'status' => 'offering',
                'statusLabel' => 'Offering',
                'metaRight' => '1 jam lalu',
                'eventDate' => '24 Januari 2027',
                'location' => 'Yogyakarta',
                'pax' => '350 porsi prasmanan',
                'customerApproved' => false,
                'vendorApproved' => false,
                'formLocked' => false,
                'approval' => '0 / 2 · Menunggu persetujuan kedua pihak',
                'items' => [
                    [
                        'id' => 201,
                        'name' => 'Paket Prasmanan Premium',
                        'subtitle' => 'Menu / layanan',
                        'qty' => 350,
                        'unit' => 'porsi',
                        'unitPrice' => 150000,
                    ],
                    [
                        'id' => 202,
                        'name' => 'Meja VIP',
                        'subtitle' => 'Menu / layanan',
                        'qty' => 10,
                        'unit' => 'unit',
                        'unitPrice' => 350000,
                    ],
                    [
                        'id' => 203,
                        'name' => 'Pondokan keluarga',
                        'subtitle' => 'Menu / layanan',
                        'qty' => 2,
                        'unit' => 'unit',
                        'unitPrice' => 1500000,
                    ],
                ],
                'checkpoints' => [
                    [
                        'id' => 1,
                        'title' => 'DP 30%',
                        'amount' => 17700000,
                        'note' => 'Jatuh tempo setelah Deal · Pencatatan saja',
                        'status' => 'Pending',
                    ],
                    [
                        'id' => 2,
                        'title' => 'Pelunasan',
                        'amount' => 41300000,
                        'note' => 'H-7 acara · Pencatatan saja',
                        'status' => 'Scheduled',
                    ],
                ],
                'messages' => [
                    [
                        'id' => 1,
                        'initials' => 'NP',
                        'sender' => 'Nadia Putri',
                        'role' => 'customer',
                        'body' => 'Bisa ditambahkan 50 porsi?',
                        'time' => '10.20',
                    ],
                    [
                        'id' => 2,
                        'initials' => 'DS',
                        'sender' => 'Dapur Sari',
                        'role' => 'vendor',
                        'body' => 'Sudah kami update di form.',
                        'time' => '10.23',
                    ],
                    [
                        'id' => 3,
                        'initials' => 'NP',
                        'sender' => 'Nadia Putri',
                        'role' => 'customer',
                        'body' => 'Baik, saya cek totalnya.',
                        'time' => '10.25',
                    ],
                ],
                'history' => [
                    [
                        'id' => 1,
                        'initials' => 'DS',
                        'actor' => 'Dapur Sari Catering',
                        'action' => 'Mengubah jumlah Paket Prasmanan',
                        'detail' => '300 → 350 porsi',
                        'time' => '29 Nov 2026, 10.23 WIB',
                    ],
                    [
                        'id' => 2,
                        'initials' => 'NP',
                        'actor' => 'Nadia Putri',
                        'action' => 'Menambahkan Meja VIP',
                        'detail' => '0 → 10 unit',
                        'time' => '29 Nov 2026, 10.16 WIB',
                    ],
                    [
                        'id' => 3,
                        'initials' => 'DS',
                        'actor' => 'Dapur Sari Catering',
                        'action' => 'Mengubah harga satuan',
                        'detail' => 'Rp145.000 → Rp150.000',
                        'time' => '29 Nov 2026, 09.58 WIB',
                    ],
                ],
                'note' => 'Menunggu konfirmasi pilihan menu pembuka.',
            ],
            [
                'id' => 3,
                'initials' => 'ML',
                'customer' => 'Maya Laras',
                'event' => 'Wedding Maya & Fajar',
                'category' => 'Catering',
                'packageTitle' => 'Paket Intimate Buffet',
                'valueLabel' => 'Estimasi Rp28.000.000',
                'valueFormatted' => 'Rp28.000.000',
                'status' => 'offering',
                'statusLabel' => 'Offering',
                'metaRight' => 'Kemarin',
                'eventDate' => '8 Februari 2027',
                'location' => 'Solo',
                'pax' => '200 porsi prasmanan',
                'customerApproved' => false,
                'vendorApproved' => false,
                'formLocked' => false,
                'approval' => '0 / 2 · Perlu ditinjau Vendor',
                'items' => [
                    [
                        'id' => 301,
                        'name' => 'Paket Intimate Buffet',
                        'subtitle' => 'Menu / layanan',
                        'qty' => 200,
                        'unit' => 'porsi',
                        'unitPrice' => 125000,
                    ],
                    [
                        'id' => 302,
                        'name' => 'Snack Box Akad',
                        'subtitle' => 'Menu / layanan',
                        'qty' => 100,
                        'unit' => 'box',
                        'unitPrice' => 30000,
                    ],
                ],
                'checkpoints' => [
                    [
                        'id' => 1,
                        'title' => 'DP 30%',
                        'amount' => 8400000,
                        'note' => 'Jatuh tempo setelah Deal · Pencatatan saja',
                        'status' => 'Pending',
                    ],
                    [
                        'id' => 2,
                        'title' => 'Pelunasan',
                        'amount' => 19600000,
                        'note' => 'H-7 acara · Pencatatan saja',
                        'status' => 'Scheduled',
                    ],
                ],
                'messages' => [
                    [
                        'id' => 1,
                        'initials' => 'ML',
                        'sender' => 'Maya Laras',
                        'role' => 'customer',
                        'body' => 'Mohon estimasi untuk 200 tamu resepsi siang.',
                        'time' => 'Kemarin',
                    ],
                ],
                'history' => [
                    [
                        'id' => 1,
                        'initials' => 'ML',
                        'actor' => 'Maya Laras',
                        'action' => 'Membuat permintaan Offering baru',
                        'detail' => 'Estimasi Rp28.000.000',
                        'time' => '28 Nov 2026, 16.05 WIB',
                    ],
                ],
                'note' => 'Permintaan estimasi awal untuk resepsi siang.',
            ],
            [
                'id' => 4,
                'initials' => 'RA',
                'customer' => 'Rina & Adi',
                'event' => 'Resepsi Rina & Adi',
                'category' => 'Catering',
                'packageTitle' => 'Paket Nusantara Gold',
                'valueLabel' => 'Penawaran Rp36.500.000',
                'valueFormatted' => 'Rp36.500.000',
                'status' => 'offering',
                'statusLabel' => 'Offering',
                'metaRight' => '2 hari lalu',
                'eventDate' => '19 Februari 2027',
                'location' => 'Semarang',
                'pax' => '250 porsi prasmanan',
                'customerApproved' => false,
                'vendorApproved' => true,
                'formLocked' => false,
                'approval' => '1 / 2 · Diskusi aktif',
                'items' => [
                    [
                        'id' => 401,
                        'name' => 'Paket Nusantara Gold',
                        'subtitle' => 'Menu / layanan',
                        'qty' => 250,
                        'unit' => 'porsi',
                        'unitPrice' => 130000,
                    ],
                    [
                        'id' => 402,
                        'name' => 'Meja VIP Keluarga',
                        'subtitle' => 'Menu / layanan',
                        'qty' => 4,
                        'unit' => 'meja',
                        'unitPrice' => 1000000,
                    ],
                ],
                'checkpoints' => [
                    [
                        'id' => 1,
                        'title' => 'DP 30%',
                        'amount' => 10950000,
                        'note' => 'Jatuh tempo setelah Deal · Pencatatan saja',
                        'status' => 'Pending',
                    ],
                    [
                        'id' => 2,
                        'title' => 'Pelunasan',
                        'amount' => 25550000,
                        'note' => 'H-7 acara · Pencatatan saja',
                        'status' => 'Scheduled',
                    ],
                ],
                'messages' => [
                    [
                        'id' => 1,
                        'initials' => 'RA',
                        'sender' => 'Rina & Adi',
                        'role' => 'customer',
                        'body' => 'Apakah ada opsi menu bebas kacang?',
                        'time' => '2 hari lalu',
                    ],
                ],
                'history' => [
                    [
                        'id' => 1,
                        'initials' => 'DS',
                        'actor' => 'Dapur Sari Catering',
                        'action' => 'Menyetujui penawaran awal',
                        'detail' => 'Rp36.500.000',
                        'time' => '27 Nov 2026, 11.40 WIB',
                    ],
                ],
                'note' => 'Customer menanyakan opsi menu bebas kacang.',
            ],
            [
                'id' => 5,
                'initials' => 'DK',
                'customer' => 'Dian Kusuma',
                'event' => 'Lamaran Dian & Bima',
                'category' => 'Catering',
                'packageTitle' => 'Paket Lamaran Hangat',
                'valueLabel' => 'Tidak lanjut · Rp22.000.000',
                'valueFormatted' => 'Rp22.000.000',
                'status' => 'not_deal',
                'statusLabel' => 'Not Deal',
                'metaRight' => '3 hari lalu',
                'eventDate' => '2 Maret 2027',
                'location' => 'Salatiga',
                'pax' => '150 porsi prasmanan',
                'customerApproved' => false,
                'vendorApproved' => false,
                'formLocked' => true,
                'approval' => 'Not Deal · Riwayat privat tersimpan',
                'items' => [
                    [
                        'id' => 501,
                        'name' => 'Paket Lamaran Hangat',
                        'subtitle' => 'Menu / layanan',
                        'qty' => 150,
                        'unit' => 'porsi',
                        'unitPrice' => 146666,
                    ],
                ],
                'checkpoints' => [
                    [
                        'id' => 1,
                        'title' => 'DP 30%',
                        'amount' => 6600000,
                        'note' => 'Jatuh tempo setelah Deal · Pencatatan saja',
                        'status' => 'Pending',
                    ],
                ],
                'messages' => [
                    [
                        'id' => 1,
                        'initials' => 'DS',
                        'sender' => 'Dapur Sari',
                        'role' => 'vendor',
                        'body' => 'Mohon maaf tanggal 2 Maret sudah penuh di jadwal kami.',
                        'time' => '3 hari lalu',
                    ],
                ],
                'history' => [
                    [
                        'id' => 1,
                        'initials' => 'DS',
                        'actor' => 'Dapur Sari Catering',
                        'action' => 'Menandai status Not Deal',
                        'detail' => 'Offering → Not Deal',
                        'time' => '26 Nov 2026, 15.20 WIB',
                    ],
                ],
                'note' => 'Tanggal bentrok dengan jadwal katering lain.',
            ],
            [
                'id' => 6,
                'initials' => 'TP',
                'customer' => 'Tari & Putra',
                'event' => 'Akad Tari & Putra',
                'category' => 'Catering',
                'packageTitle' => 'Paket Akad & Syukuran',
                'valueLabel' => 'Deal · Rp31.000.000',
                'valueFormatted' => 'Rp31.000.000',
                'status' => 'applied',
                'statusLabel' => 'Applied',
                'metaRight' => 'Applied · 2 pihak setuju',
                'eventDate' => '15 Maret 2027',
                'location' => 'Magelang',
                'pax' => '220 porsi prasmanan',
                'customerApproved' => true,
                'vendorApproved' => true,
                'formLocked' => true,
                'approval' => '2 / 2 pihak setuju',
                'items' => [
                    [
                        'id' => 601,
                        'name' => 'Paket Akad & Syukuran',
                        'subtitle' => 'Menu / layanan',
                        'qty' => 220,
                        'unit' => 'porsi',
                        'unitPrice' => 140909,
                    ],
                ],
                'checkpoints' => [
                    [
                        'id' => 1,
                        'title' => 'DP 30%',
                        'amount' => 9300000,
                        'note' => 'Jatuh tempo setelah Deal · Pencatatan saja',
                        'status' => 'Pending',
                    ],
                    [
                        'id' => 2,
                        'title' => 'Pelunasan',
                        'amount' => 21700000,
                        'note' => 'H-7 acara · Pencatatan saja',
                        'status' => 'Scheduled',
                    ],
                ],
                'messages' => [
                    [
                        'id' => 1,
                        'initials' => 'TP',
                        'sender' => 'Tari & Putra',
                        'role' => 'customer',
                        'body' => 'Kami setuju dengan penawaran dan jadwal DP.',
                        'time' => '4 hari lalu',
                    ],
                ],
                'history' => [
                    [
                        'id' => 1,
                        'initials' => 'TP',
                        'actor' => 'Tari & Putra',
                        'action' => 'Menyetujui Deal',
                        'detail' => 'Persetujuan 2 / 2 pihak',
                        'time' => '25 Nov 2026, 13.00 WIB',
                    ],
                ],
                'note' => 'DP tahap 1 dijadwalkan minggu depan.',
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function findOffering(int $id): array
    {
        foreach (self::offerings() as $offering) {
            if ($offering['id'] === $id) {
                return $offering;
            }
        }

        return self::offerings()[1];
    }

    public static function formatRupiah(int $amount): string
    {
        return 'Rp'.number_format($amount, 0, ',', '.');
    }
}
