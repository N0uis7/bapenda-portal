<?php

namespace Database\Seeders;

use App\Models\Complaint;
use App\Models\Uppd;
use App\Models\User;
use Illuminate\Database\Seeder;

class ComplaintSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@bapenda.test')->first();
        $operator = User::where('email', 'operator@bapenda.test')->first();

        $bjm1 = Uppd::where('code', 'UPPD-BJM1')->first();
        $bjb = Uppd::where('code', 'UPPD-BJB')->first();
        $plh = Uppd::where('code', 'UPPD-PLH')->first();
        $btl = Uppd::where('code', 'UPPD-BTL')->first();

        $complaints = [
            [
                'ticket_number' => 'BPD-20261124-0001',
                'reporter_name' => 'Muhammad Rizky Pratama',
                'reporter_email' => 'rizky.pratama@example.com',
                'reporter_phone' => '081250012345',
                'type' => 'pertanyaan_pajak',
                'uppd_id' => $bjm1?->id,
                'subject' => 'Persyaratan Balik Nama Kendaraan (BBNKB II) Antar Kabupaten',
                'message' => 'Selamat pagi, saya ingin menanyakan persyaratan lengkap untuk proses balik nama kendaraan roda dua dari Kabupaten Banjar ke Kota Banjarmasin beserta estimasi biayanya.',
                'status' => 'Selesai',
                'official_response' => 'Terima kasih atas pertanyaan Anda. Untuk proses BBNKB II antar kabupaten dalam Provinsi Kalsel, silakan menyiapkan KTP asli pemilik baru, STNK asli, BPKB asli, kwitansi jual beli bermeterai, serta melakukan cek fisik kendaraan di UPPD Samsat Banjarmasin I. Program pembebasan pokok BBNKB II berlaku sesuai ketentuan yang berjalan; Anda hanya dikenakan biaya penerbitan PNBP STNK/TNKB dan PKB berjalan.',
                'responded_by' => $operator?->id,
                'responded_at' => '2026-11-24 11:20:00',
                'created_at' => '2026-11-24 09:05:00',
                'updated_at' => '2026-11-24 11:20:00',
            ],
            [
                'ticket_number' => 'BPD-20261126-0002',
                'reporter_name' => 'Siti Norhaliza',
                'reporter_email' => 'siti.norhaliza@example.com',
                'reporter_phone' => '085248991122',
                'type' => 'permohonan_informasi',
                'uppd_id' => $bjb?->id,
                'subject' => 'Jadwal Operasional Samsat Sore Malam & Kedai Samsat Banjarbaru',
                'message' => 'Mohon informasi jadwal terbaru Kedai Samsat dan Samsat Sore Malam di wilayah Banjarbaru pada hari kerja dan akhir pekan.',
                'status' => 'Selesai',
                'official_response' => 'Layanan Kedai Samsat dan Samsat Sore Malam UPPD Banjarbaru beroperasi pada Senin–Jumat pukul 16.00 s.d. 20.00 WITA dan Sabtu pukul 09.00 s.d. 13.00 WITA. Melayani perpanjangan PKB tahunan seluruh wilayah Kalimantan Selatan.',
                'responded_by' => $admin?->id,
                'responded_at' => '2026-11-26 15:10:00',
                'created_at' => '2026-11-26 13:45:00',
                'updated_at' => '2026-11-26 15:10:00',
            ],
            [
                'ticket_number' => 'BPD-20261128-0003',
                'reporter_name' => 'Hendra Wijaya',
                'reporter_email' => 'hendra.w@example.com',
                'reporter_phone' => '081348776655',
                'type' => 'pengaduan',
                'uppd_id' => $plh?->id,
                'subject' => 'Kendala Validasi Pembayaran E-Samsat di Aplikasi SIGNAL',
                'message' => 'Saya sudah melakukan transfer pembayaran PKB melalui kode bayar SIGNAL untuk nopol DA 1234 XX namun status pengesahan belum berubah setelah 2 jam.',
                'status' => 'Diproses',
                'official_response' => 'Laporan Anda telah diteruskan ke Tim Teknis IPSIPD dan Bendahara Penerima UPPD Pelaihari untuk dilakukan rekonsiliasi transaksi perbankan. Mohon kesediaannya menunggu verifikasi maksimal 1x24 jam kerja.',
                'responded_by' => $operator?->id,
                'responded_at' => '2026-11-28 16:00:00',
                'created_at' => '2026-11-28 14:20:00',
                'updated_at' => '2026-11-28 16:00:00',
            ],
            [
                'ticket_number' => 'BPD-20261129-0004',
                'reporter_name' => 'Dewi Anggraini',
                'reporter_email' => 'dewi.anggraini@example.com',
                'reporter_phone' => '082155667788',
                'type' => 'permohonan_informasi',
                'uppd_id' => $btl?->id,
                'subject' => 'Permohonan Data Realisasi PAD Sektor PKB Tahun 2025 untuk Penelitian Skripsi',
                'message' => 'Yth. PPID Bapenda Kalsel, saya mahasiswi yang sedang menyusun tugas akhir mengajukan permohonan informasi data agregat realisasi PKB tahun 2023–2025.',
                'status' => 'Diproses',
                'official_response' => 'Permohonan informasi publik Anda sedang diverifikasi oleh Tim PPID Pelaksana Bapenda Provinsi Kalimantan Selatan sesuai SOP layanan PPID.',
                'responded_by' => $admin?->id,
                'responded_at' => '2026-11-30 09:30:00',
                'created_at' => '2026-11-29 10:15:00',
                'updated_at' => '2026-11-30 09:30:00',
            ],
            [
                'ticket_number' => 'BPD-20261201-0005',
                'reporter_name' => 'Ahmad Fauzi',
                'reporter_email' => 'ahmad.fauzi@example.com',
                'reporter_phone' => '081150998877',
                'type' => 'pengaduan',
                'uppd_id' => $bjm1?->id,
                'subject' => 'Usulan Penambahan Loket Antrean Khusus Lansia di Samsat Induk',
                'message' => 'Mohon kiranya disediakan kursi tunggu dan loket prioritas tambahan bagi wajib pajak lansia di area pendaftaran Samsat Induk pada jam ramai pagi hari.',
                'status' => 'Baru',
                'official_response' => null,
                'responded_by' => null,
                'responded_at' => null,
                'created_at' => '2026-12-01 08:40:00',
                'updated_at' => '2026-12-01 08:40:00',
            ],
            [
                'ticket_number' => 'BPD-20261201-0006',
                'reporter_name' => 'Rahmawati',
                'reporter_email' => 'rahmawati.kalsel@example.com',
                'reporter_phone' => '087812349876',
                'type' => 'pertanyaan_pajak',
                'uppd_id' => $bjb?->id,
                'subject' => 'Syarat Pengambilan Layanan Galuh Samsat & Samsat Antar Jemput',
                'message' => 'Apakah layanan Samsat Antar Jemput bisa digunakan untuk perpanjangan pajak tahunan di wilayah Landasan Ulin Banjarbaru?',
                'status' => 'Baru',
                'official_response' => null,
                'responded_by' => null,
                'responded_at' => null,
                'created_at' => '2026-12-01 10:15:00',
                'updated_at' => '2026-12-01 10:15:00',
            ],
        ];

        foreach ($complaints as $item) {
            Complaint::updateOrCreate(['ticket_number' => $item['ticket_number']], $item);
        }
    }
}
