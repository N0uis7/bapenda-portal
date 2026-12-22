<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Seeder;

class ActivityLogSeeder extends Seeder
{
    public function run(): void
    {
        if (ActivityLog::count() > 0) {
            return;
        }

        $admin = User::where('email', 'admin@bapenda.test')->first();
        $operator = User::where('email', 'operator@bapenda.test')->first();

        $logs = [
            [
                'user_id' => $admin?->id,
                'user_name' => $admin?->name ?? 'Administrator Bapenda Kalsel',
                'user_role' => 'admin',
                'action' => 'create',
                'module' => 'Banner',
                'record_id' => 1,
                'description' => 'Menambahkan banner utama Portal Resmi Bapenda Provinsi Kalimantan Selatan.',
                'ip_address' => '127.0.0.1',
                'created_at' => '2026-11-25 08:30:00',
            ],
            [
                'user_id' => $admin?->id,
                'user_name' => $admin?->name ?? 'Administrator Bapenda Kalsel',
                'user_role' => 'admin',
                'action' => 'create',
                'module' => 'UPPD',
                'record_id' => 1,
                'description' => 'Memperbarui data direktori 14 unit UPPD Samsat se-Kalimantan Selatan.',
                'ip_address' => '127.0.0.1',
                'created_at' => '2026-11-26 09:15:00',
            ],
            [
                'user_id' => $operator?->id,
                'user_name' => $operator?->name ?? 'Operator Bidang IPSIPD',
                'user_role' => 'operator',
                'action' => 'create',
                'module' => 'Berita',
                'record_id' => 2,
                'description' => 'Mempublikasikan berita kegiatan Samsat Keliling UPPD Batulicin di Kecamatan Sungai Loban.',
                'ip_address' => '127.0.0.1',
                'created_at' => '2026-11-30 14:35:00',
            ],
            [
                'user_id' => $operator?->id,
                'user_name' => $operator?->name ?? 'Operator Bidang IPSIPD',
                'user_role' => 'operator',
                'action' => 'response',
                'module' => 'Pengaduan',
                'record_id' => 1,
                'description' => 'Memberikan tanggapan resmi pada tiket BPD-20261124-0001 dan mengubah status menjadi Selesai.',
                'ip_address' => '127.0.0.1',
                'created_at' => '2026-11-24 11:20:00',
            ],
            [
                'user_id' => $admin?->id,
                'user_name' => $admin?->name ?? 'Administrator Bapenda Kalsel',
                'user_role' => 'admin',
                'action' => 'update',
                'module' => 'Galeri',
                'record_id' => 8,
                'description' => 'Mengaktifkan dokumentasi galeri kegiatan pelayanan prima Bapenda Kalsel.',
                'ip_address' => '127.0.0.1',
                'created_at' => '2026-12-01 08:10:00',
            ],
        ];

        foreach ($logs as $log) {
            ActivityLog::create($log);
        }
    }
}
