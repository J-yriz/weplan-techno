<?php

namespace App\Support;

class CustomerDummyData
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public static function events(): array
    {
        return [
            [
                'id' => 1,
                'title' => 'Pernikahan Sarah & Andi',
                'date' => '2026-12-12',
                'dateLabel' => '12 Desember 2026',
                'dayNumber' => 12,
                'city' => 'Semarang',
                'status' => 'Dalam perencanaan',
                'statusTone' => 'neutral',
                'appliedCount' => 1,
                'totalRequirements' => 4,
                'summary' => 'Catering sudah Deal. Foto & Gudang sedang Offering.',
                'requirements' => [
                    [
                        'id' => 101,
                        'code' => 'CAT',
                        'category' => 'Catering',
                        'vendor' => 'Dapur Sari Catering',
                        'status' => 'applied',
                        'statusLabel' => 'Applied',
                        'note' => 'Paket Prasmanan Nusantara · Rp45.000.000',
                    ],
                    [
                        'id' => 102,
                        'code' => 'FG',
                        'category' => 'Foto & Gudang',
                        'vendor' => 'Lensa Utama Studio',
                        'status' => 'offering',
                        'statusLabel' => 'Offering',
                        'note' => 'Paket Dokumentasi Full Day · 3 perubahan form',
                    ],
                    [
                        'id' => 103,
                        'code' => 'MU',
                        'category' => 'MUA',
                        'vendor' => 'Atelier MUA',
                        'status' => 'not_deal',
                        'statusLabel' => 'Not Deal',
                        'note' => 'Jadwal bentrok · Riwayat Offering tersimpan',
                    ],
                    [
                        'id' => 104,
                        'code' => 'EV',
                        'category' => 'Dekorasi',
                        'vendor' => 'Belum dipilih',
                        'status' => 'need_vendor',
                        'statusLabel' => 'Need Vendor',
                        'note' => 'Belum ada Vendor untuk kebutuhan ini',
                    ],
                ],
            ],
            [
                'id' => 2,
                'title' => 'Engagement Dinner',
                'date' => '2027-01-20',
                'dateLabel' => '20 Januari 2027',
                'dayNumber' => 20,
                'city' => 'Semarang',
                'status' => 'Draft',
                'statusTone' => 'neutral',
                'appliedCount' => 0,
                'totalRequirements' => 2,
                'summary' => 'Tentukan Venue dan Dekorasi untuk mulai Offering.',
                'requirements' => [
                    [
                        'id' => 201,
                        'code' => 'VN',
                        'category' => 'Venue',
                        'vendor' => 'Belum dipilih',
                        'status' => 'need_vendor',
                        'statusLabel' => 'Need Vendor',
                        'note' => 'Belum ada Vendor untuk kebutuhan ini',
                    ],
                    [
                        'id' => 202,
                        'code' => 'DK',
                        'category' => 'Dekorasi',
                        'vendor' => 'Belum dipilih',
                        'status' => 'need_vendor',
                        'statusLabel' => 'Need Vendor',
                        'note' => 'Belum ada Vendor untuk kebutuhan ini',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function findEvent(int|string $eventId): ?array
    {
        foreach (self::events() as $event) {
            if ((string) $event['id'] === (string) $eventId) {
                return $event;
            }
        }

        return null;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function offers(): array
    {
        return [
            [
                'id' => 1,
                'eventId' => 1,
                'eventTitle' => 'Pernikahan Sarah & Andi',
                'category' => 'Foto & Gudang',
                'vendor' => 'Lensa Utama Studio',
                'status' => 'offering',
                'statusLabel' => 'Offering',
                'updatedAt' => '1 jam lalu',
                'summary' => 'Diskusi dan penawaran berjalan',
            ],
            [
                'id' => 2,
                'eventId' => 1,
                'eventTitle' => 'Pernikahan Sarah & Andi',
                'category' => 'Catering',
                'vendor' => 'Dapur Sari Catering',
                'status' => 'applied',
                'statusLabel' => 'Applied',
                'updatedAt' => 'Kemarin',
                'summary' => 'Deal disepakati · 2 / 2 pihak setuju',
            ],
            [
                'id' => 3,
                'eventId' => 1,
                'eventTitle' => 'Pernikahan Sarah & Andi',
                'category' => 'MUA',
                'vendor' => 'Atelier MUA',
                'status' => 'not_deal',
                'statusLabel' => 'Not Deal',
                'updatedAt' => '3 hari lalu',
                'summary' => 'Riwayat Offering tersimpan privat',
            ],
        ];
    }
}
