<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::query()->where('email', 'admin@inventarisku.test')->first();
        $userId = $admin?->id;

        $activeItems = [
            [
                'code' => 'INV-ELK-001',
                'name' => 'Laptop Praktikum Asus VivoBook',
                'category' => 'Elektronik',
                'stock' => 18,
                'condition' => 'Baik',
                'location' => 'Lab Komputer 1',
                'notes' => 'Unit praktikum Dasar Komputer dan Pemrograman.',
            ],
            [
                'code' => 'INV-ELK-002',
                'name' => 'Proyektor Epson EB-X500',
                'category' => 'Elektronik',
                'stock' => 4,
                'condition' => 'Baik',
                'location' => 'Ruang Kuliah A201',
                'notes' => 'Dilengkapi kabel HDMI dan remote kontrol.',
            ],
            [
                'code' => 'INV-ELK-003',
                'name' => 'Router Mikrotik RB941',
                'category' => 'Elektronik',
                'stock' => 6,
                'condition' => 'Perlu Perbaikan',
                'location' => 'Lab Jaringan',
                'notes' => '2 unit adaptor perlu diganti.',
            ],
            [
                'code' => 'INV-LAB-004',
                'name' => 'Oscilloscope Digital Rigol',
                'category' => 'Alat Lab',
                'stock' => 5,
                'condition' => 'Baik',
                'location' => 'Lab Elektronika',
                'notes' => 'Kalibrasi terakhir bulan lalu.',
            ],
            [
                'code' => 'INV-LAB-005',
                'name' => 'Kit Arduino Uno R3 Starter',
                'category' => 'Alat Lab',
                'stock' => 24,
                'condition' => 'Baik',
                'location' => 'Lemari IoT Rak B',
                'notes' => 'Lengkap dengan sensor ultrasonik dan breadboard.',
            ],
            [
                'code' => 'INV-LAB-006',
                'name' => 'Multimeter Digital Fluke',
                'category' => 'Alat Lab',
                'stock' => 2,
                'condition' => 'Rusak',
                'location' => 'Gudang Perbaikan',
                'notes' => 'Layar LCD pecah, menunggu pengajuan sparepart.',
            ],
            [
                'code' => 'INV-FRN-007',
                'name' => 'Meja Komputer Ergonomis',
                'category' => 'Furnitur',
                'stock' => 30,
                'condition' => 'Baik',
                'location' => 'Lab Komputer 1',
                'notes' => 'Kapasitas 1 meja 1 PC.',
            ],
            [
                'code' => 'INV-FRN-008',
                'name' => 'Kursi Lab Hidrolik',
                'category' => 'Furnitur',
                'stock' => 32,
                'condition' => 'Perlu Perbaikan',
                'location' => 'Lab Komputer 2',
                'notes' => '3 unit roda kursi macet.',
            ],
            [
                'code' => 'INV-ATK-009',
                'name' => 'Spidol Whiteboard Snowman (Box)',
                'category' => 'ATK',
                'stock' => 12,
                'condition' => 'Baik',
                'location' => 'Ruang Admin Prodi',
                'notes' => 'Warna hitam dan biru.',
            ],
            [
                'code' => 'INV-LNY-010',
                'name' => 'Kabel Roll Listrik 10 Meter',
                'category' => 'Lainnya',
                'stock' => 7,
                'condition' => 'Baik',
                'location' => 'Ruang Teknisi',
                'notes' => 'Digunakan untuk acara seminar dan praktikum.',
            ],
        ];

        foreach ($activeItems as $data) {
            Item::query()->updateOrCreate(
                ['code' => $data['code']],
                [...$data, 'user_id' => $userId]
            );
        }

        // Seed 2 soft-deleted items so the Trash / Restore flow can be demoed immediately.
        $trashedItems = [
            [
                'code' => 'INV-ELK-098',
                'name' => 'Keyboard Mekanik Lawas',
                'category' => 'Elektronik',
                'stock' => 3,
                'condition' => 'Rusak',
                'location' => 'Gudang Arsip',
                'notes' => 'Contoh item di tempat sampah (soft-deleted).',
            ],
            [
                'code' => 'INV-ATK-099',
                'name' => 'Kertas Continuous Form',
                'category' => 'ATK',
                'stock' => 1,
                'condition' => 'Baik',
                'location' => 'Gudang Arsip',
                'notes' => 'Sudah tidak dipakai, bisa di-restore atau dihapus permanen.',
            ],
        ];

        foreach ($trashedItems as $data) {
            $item = Item::withTrashed()->updateOrCreate(
                ['code' => $data['code']],
                [...$data, 'user_id' => $userId]
            );

            if (! $item->trashed()) {
                $item->delete();
            }
        }

        if (AuditLog::query()->count() === 0) {
            AuditLog::query()->create([
                'triggered_by' => 'Seeder Awal',
                'summary' => 'Inisialisasi data awal inventaris berhasil dijalankan.',
                'total_items' => Item::query()->count(),
                'total_stock' => (int) Item::query()->sum('stock'),
                'trashed_count' => Item::onlyTrashed()->count(),
            ]);
        }

        Item::clearDashboardCache();
    }
}
