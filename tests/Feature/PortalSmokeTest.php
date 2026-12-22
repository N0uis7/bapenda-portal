<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Complaint;
use App\Models\News;
use App\Models\PageVisit;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortalSmokeTest extends TestCase
{
    use DatabaseTransactions;

    public function test_public_pages_render_successfully(): void
    {
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('id="bpdPreloader"', false)
            ->assertSee('id="bpdSearchBar"', false)
            ->assertSee('aria-label="Cari di portal"', false)
            ->assertSee('Bapenda Provinsi Kalimantan Selatan')
            ->assertDontSee('bpdPreloaderPercent')
            ->assertSee('id="heroBannerCarousel"', false)
            ->assertSee('Layanan Samsat')
            ->assertDontSee('BAPENDA KALSEL')
            ->assertDontSee('Layanan &amp; Pajak', false)
            ->assertSee('Galeri Kegiatan &amp; Publikasi', false)
            ->assertDontSee('Call Center &amp; Layanan Pengaduan Publik', false)
            ->assertDontSee('bpd-navbar-cta-btn')
            ->assertDontSee('Informasi dan Layanan Pajak Daerah')
            ->assertDontSee('bpdSoundToggleBtn')
            ->assertDontSee('Suara Aktif')
            ->assertDontSee('assets/css/modern-ui.css')
            ->assertSee('assets/css/frontend.css')
            ->assertSee('assets/js/ui-feedback.js')
            ->assertSee('Menu Aksesibilitas')
            ->assertSee('Aksesibilitas (CTRL+U)')
            ->assertSee('Profil Aksesibilitas')
            ->assertSee('Tunanetra / Suara')
            ->assertSee('Low Vision')
            ->assertSee('Mode Suara')
            ->assertSee('Perbesar Teks')
            ->assertSee('Tinggi Baris')
            ->assertSee('Perataan Teks')
            ->assertSee('Font Mudah Baca')
            ->assertSee('Kontras Tinggi')
            ->assertSee('Skala Abu-abu')
            ->assertSee('Sembunyikan Gambar')
            ->assertSee('Jeda Animasi')
            ->assertSee('Sorot Tautan')
            ->assertSee('Kursor Besar')
            ->assertDontSee('Statistik Pengunjung')
            ->assertDontSee('Total Hits')
            ->assertSee('Maps Bapenda')
            ->assertSee('assets/css/accessibility.css')
            ->assertSee('assets/js/accessibility.js');
        $this->get('/layanan')->assertRedirect('/layanan-samsat/pelayanan-kesamsatan');
        $this->get('/direktori-layanan')
            ->assertStatus(200)
            ->assertSee('Layanan Samsat')
            ->assertSee('/layanan-samsat/samsat-mall-pelayanan-publik')
            ->assertSee('/layanan-samsat/samsat-keliling')
            ->assertSee('/layanan-samsat/warung-samsat-sore-malam')
            ->assertDontSee('Informasi PKB &amp; BBNKB', false);
        $this->get('/layanan-samsat')->assertRedirect('/layanan-samsat/pelayanan-kesamsatan');
        $this->get('/layanan-samsat/pelayanan-kesamsatan')->assertStatus(200)->assertDontSee('bpd-page-header')->assertSee('bpd-uppd-office-btn')->assertSee('Pelayanan Kesamsatan')->assertSee('images/layanan-samsat/');
        $this->get('/layanan-samsat/samsat-pembantu')->assertStatus(200)->assertSee('Samsat Pembantu');
        $this->get('/layanan-samsat/samsat-keliling')->assertStatus(200)->assertSee('Samsat Keliling');
        $this->get('/layanan-samsat/samsat-mall-pelayanan-publik')->assertStatus(200)->assertSee('Samsat Mall Pelayanan Publik');
        $this->get('/layanan-samsat/warung-samsat-sore-malam')->assertStatus(200)->assertSee('Warung Samsat Sore Malam');
        $this->get('/layanan-samsat/samsat-antar-jemput')->assertStatus(200)->assertSee('Samsat Antar Jemput');
        $this->get('/layanan-samsat/galuh-samsat')->assertStatus(200)->assertSee('Galuh Samsat');
        $this->get('/layanan-samsat/kedai-samsat')->assertStatus(200)->assertSee('Kedai Samsat');
        $this->get('/layanan-samsat/tidak-ada')->assertStatus(404);
        $this->get('/profil/struktur-organisasi')->assertStatus(200)->assertSee('Bagan Struktur Organisasi')->assertSee('Tugas Pokok dan Fungsi Unsur Jabatan');
        $this->get('/profil/tupoksi')->assertStatus(200)->assertDontSee('bpd-page-intro')->assertSee('Tugas Pokok');
        $this->get('/profil/kepala-bapenda')->assertStatus(200)->assertSee('H. Subhan Nor Yaumil');
        $this->get('/profil/sekretariat')->assertStatus(200)->assertSee('Jaya Abadi');
        $this->get('/profil/bidang-pppd')->assertStatus(200)->assertSee('Dessy Erlinda');
        $this->get('/profil/bidang-ppd')->assertStatus(200)->assertSee('Indra Surya Saputra');
        $this->get('/profil/bidang-ipsipd')->assertStatus(200)->assertSee('Andi Irawan');
        $this->get('/pajak')->assertStatus(200)->assertDontSee('bpd-page-intro')->assertSee('Pajak Kendaraan Bermotor (PKB)');
        $this->get('/pajak/pkb')->assertStatus(200)->assertSee('Pajak Kendaraan Bermotor (PKB)');
        $this->get('/pajak/pbbkb')->assertStatus(200)->assertSee('Pajak Bahan Bakar Kendaraan Bermotor (PBBKB)');
        $this->get('/pajak/bbnkb')->assertStatus(200)->assertSee('Pajak Bea Balik Nama Kendaraan Bermotor (BBNKB)');
        $this->get('/pajak/alat-berat')->assertStatus(200)->assertSee('Pajak Alat Berat (PAB)');
        $this->get('/pajak/air-permukaan')->assertStatus(200)->assertSee('Pajak Air Permukaan (PAP)');
        $this->get('/pajak/rokok')->assertStatus(200)->assertSee('Pajak Rokok');
        $this->get('/pajak/opsen-mblb')->assertStatus(200)->assertSee('Opsen Pajak Mineral Bukan Logam dan Batuan (MBLB)');
        $this->get('/layanan-pajak')->assertStatus(200)->assertDontSee('bpd-page-intro')->assertSee('Pelayanan Pajak Alat Berat (PAB)');
        $this->get('/layanan-pajak/alat-berat')->assertStatus(200)->assertSee('Pelayanan Pajak Alat Berat (PAB)');
        $this->get('/layanan-pajak/air-permukaan')->assertStatus(200)->assertSee('Pelayanan Pajak Air Permukaan (PAP)');
        $this->get('/data')->assertRedirect('/data/regulasi');
        $this->get('/data/regulasi')->assertStatus(200)->assertSee('SALINAN PERDA PDRD')->assertSee('bpd-subpage-container');
        $this->get('/data/pka')->assertStatus(200)->assertSee('Perencanaan, Keuangan, dan Aset');
        $this->get('/data/lapor')->assertStatus(200)->assertSee('SP4N-LAPOR!');
        $this->get('/data/skm')->assertStatus(200)->assertSee('SKM (Survei Kepuasan Masyarakat)');
        $this->get('/data/pengaduan')->assertStatus(200)->assertSee('Tata Cara Pengaduan');
        $this->get('/data/kalender-kegiatan')->assertStatus(200)->assertSee('Kalender Kegiatan');
        $this->get('/data/tidak-ada')->assertStatus(404);

        $this->get('/ppid')->assertRedirect('/ppid/seputar-ppid-pelaksana');
        $this->get('/ppid/seputar-ppid-pelaksana')->assertStatus(200)->assertSee('Seputar PPID Pelaksana')->assertSee('bpd-subpage-container');
        $this->get('/ppid/sk-tim-ppid-pelaksana')->assertStatus(200)->assertSee('SK Tim PPID Pelaksana');
        $this->get('/ppid/sop')->assertStatus(200)->assertSee('SOP Permohonan Informasi Publik');
        $this->get('/ppid/informasi')->assertStatus(200)->assertSee('Informasi Berkala');
        $this->get('/ppid/standar-pelayanan-uppd-se-kalsel')->assertStatus(200)->assertSee('Standar Pelayanan UPPD Se-Kalsel');
        $this->get('/ppid/tidak-ada')->assertStatus(404);
        $this->get('/pencarian')
            ->assertStatus(200)
            ->assertSee('Cari Informasi di Portal Bapenda Kalsel')
            ->assertSee('Samsat Keliling');
        $this->get('/pencarian?q=PKB')
            ->assertStatus(200)
            ->assertSee('Pajak Kendaraan Bermotor (PKB)');
        $this->get('/pencarian?q=xyznonexistent123')
            ->assertStatus(200)
            ->assertSee('Hasil Tidak Ditemukan');

        $this->get('/berita')->assertStatus(200)->assertSee('UPPD Samsat Pelaihari');
        $this->get('/berita?q=Pelaihari')->assertStatus(200)->assertSee('UPPD Samsat Pelaihari');
        $this->get('/berita?category=layanan-samsat')->assertStatus(200);

        $published = News::published()->firstOrFail();
        $this->get('/berita/' . $published->slug)->assertStatus(200)->assertSee($published->title);

        $this->get('/uppd')
            ->assertStatus(200)
            ->assertDontSee('bpd-page-header')
            ->assertSee('UPPD Samsat Banjarmasin I')
            ->assertSee('Lihat Peta')
            ->assertSee('btn-bpd-indigo btn-sm w-100', false)
            ->assertSee('https://www.instagram.com/bapendakalselofficial/');
        $this->get('/uppd?regency=Kota+Banjarbaru')->assertStatus(200)->assertSee('UPPD Samsat Banjarbaru');
        $this->get('/uppd/banjarmasin-i')
            ->assertStatus(200)
            ->assertSee('M. Mirza Luffillah, SE')
            ->assertSee('Maklumat &amp; Standar Pelayanan', false)
            ->assertSee('bpd-uppd-standar-grid')
            ->assertSee('Layanan Unggulan')
            ->assertSee('Galuh Samsat')
            ->assertSee('bpd-uppd-unggulan-card')
            ->assertSee('Sarana Prasarana')
            ->assertSee('bpd-uppd-sarana-card')
            ->assertDontSee('Dokumentasi Kegiatan');

        $this->get('/uppd/banjarmasin-ii')
            ->assertStatus(200)
            ->assertSee('Samsat Keliling I – Masjid Sabilal Muhtadin')
            ->assertSee('Samsat Keliling II – Asrama PHB')
            ->assertSee('Samsat Drive Thru R2')
            ->assertDontSee('Samkel Ii Asrama Phb')
            ->assertDontSee('Layanan Unggulan 3');

        $this->get('/uppd/banjarbaru')
            ->assertStatus(200)
            ->assertSee('Indeks Kepuasan Masyarakat (IKM) 2025')
            ->assertSee('Alur Pelayanan Pajak Air Permukaan (PAP)')
            ->assertSee('Alur Pengaduan Loket')
            ->assertDontSee('Pengaduanloket');

        foreach (array_keys(\App\Http\Controllers\Frontend\UppdController::UPPD_SLUG_MAP) as $uppdSlug) {
            $this->get('/uppd/' . $uppdSlug)
                ->assertStatus(200)
                ->assertDontSee('bpd-page-header')
                ->assertDontSee('Dokumentasi Kegiatan')
                ->assertSee('Maklumat &amp; Standar Pelayanan', false)
                ->assertSee('Sarana Prasarana')
                ->assertSee('Lokasi Peta');
        }
        $this->get('/uppd/tidak-ada')->assertStatus(404);
        $this->get('/pengaduan')->assertStatus(200)->assertSee('Formulir Layanan Publik');
        $this->get('/pengaduan?tab=cek-tiket&ticket=BPD-20261124-0001&email=rizky.pratama@example.com')
            ->assertStatus(200)
            ->assertSee('Muhammad Rizky Pratama')
            ->assertSee('Selesai')
            ->assertSee('data-copy-ticket="BPD-20261124-0001"', false)
            ->assertSee('id="complaintSubmitForm"', false);

        // Negative test: ticket lookup without matching email must not reveal details
        $this->get('/pengaduan?tab=cek-tiket&ticket=BPD-20261124-0001&email=salah@example.com')
            ->assertStatus(200)
            ->assertDontSee('Muhammad Rizky Pratama')
            ->assertDontSee('Persyaratan Balik Nama Kendaraan');

        $this->get('/pengaduan?tab=cek-tiket&ticket=BPD-20261124-0001')
            ->assertStatus(200)
            ->assertDontSee('Muhammad Rizky Pratama');
    }

    public function test_public_can_submit_complaint_and_track_ticket(): void
    {
        Storage::fake('local');

        $response = $this->post('/pengaduan', [
            'reporter_name' => 'Budi Santoso',
            'reporter_email' => 'budi@example.com',
            'reporter_phone' => '081234567890',
            'type' => 'pengaduan',
            'subject' => 'Uji Pengaduan Layanan Samsat',
            'message' => 'Mohon informasi antrean layanan Samsat Keliling di Banjarmasin.',
            'attachment' => UploadedFile::fake()->image('bukti.jpg', 400, 400),
        ]);

        $response->assertRedirect();
        $created = Complaint::where('reporter_email', 'budi@example.com')->first();
        $this->assertNotNull($created);
        $this->assertEquals('Baru', $created->status);
        $this->assertMatchesRegularExpression('/^BPD-\d{8}-[A-Z0-9]{6}$/', $created->ticket_number);
        Storage::disk('local')->assertExists($created->attachment);

        // Tracking requires matching ticket + email
        $this->get('/pengaduan?tab=cek-tiket&ticket=' . $created->ticket_number . '&email=budi@example.com')
            ->assertStatus(200)
            ->assertSee('Budi Santoso')
            ->assertSee($created->ticket_number);

        $this->get('/pengaduan?tab=cek-tiket&ticket=' . $created->ticket_number . '&email=bukan@example.com')
            ->assertStatus(200)
            ->assertDontSee('Budi Santoso');

        // Admin can download private attachment and destroy cleans it up
        $admin = User::where('email', 'admin@bapenda.test')->firstOrFail();
        $attachmentPath = $created->attachment;
        $this->actingAs($admin)->get('/admin/complaints/' . $created->id . '/attachment')->assertStatus(200);
        $this->actingAs($admin)->delete('/admin/complaints/' . $created->id)->assertRedirect('/admin/complaints');
        Storage::disk('local')->assertMissing($attachmentPath);
    }

    public function test_role_based_access_and_admin_crud_with_audit_log(): void
    {
        $admin = User::where('email', 'admin@bapenda.test')->firstOrFail();
        $operator = User::where('email', 'operator@bapenda.test')->firstOrFail();

        // Operator can access dashboard & news, but not admin-only modules or audit trail
        $this->actingAs($operator)->get('/admin/dashboard')
            ->assertStatus(200)
            ->assertSee('Statistik Pengunjung &amp; Hits Portal', false)
            ->assertSee('Total Kunjungan Halaman');
        $this->actingAs($operator)->get('/admin/news')->assertStatus(200);
        $this->actingAs($operator)->get('/admin/info-pages?section=data')->assertStatus(200)->assertSee('Regulasi');
        $this->actingAs($operator)->get('/admin/info-pages?section=ppid')->assertStatus(200)->assertSee('Seputar PPID Pelaksana');
        $this->actingAs($operator)->get('/admin/info-pages/create')->assertStatus(200)->assertSee('admin-upload-preview-box');
        $this->actingAs($operator)->get('/admin/users')->assertStatus(403);
        $this->actingAs($operator)->get('/admin/uppds')->assertStatus(403);
        $this->actingAs($operator)->get('/admin/services')->assertStatus(403);
        $this->actingAs($operator)->get('/admin/reports/activities')->assertStatus(403);

        // Admin can access all modules
        $this->actingAs($admin)->get('/admin/users')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/uppds')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/services')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/banners')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/galleries')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/categories')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/complaints')->assertStatus(200);

        // Create news triggers audit log
        $category = Category::firstOrFail();
        $this->actingAs($operator)->post('/admin/news', [
            'category_id' => $category->id,
            'title' => 'Berita Uji PKL IPSIPD Bapenda',
            'excerpt' => 'Ringkasan berita uji.',
            'content' => 'Konten lengkap berita uji sistem.',
            'status' => 'published',
        ])->assertRedirect('/admin/news');

        $this->assertDatabaseHas('news', ['title' => 'Berita Uji PKL IPSIPD Bapenda']);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $operator->id,
            'action' => 'create',
            'module' => 'Berita',
        ]);
    }

    public function test_all_five_reports_preview_and_pdf_export(): void
    {
        $admin = User::where('email', 'admin@bapenda.test')->firstOrFail();

        $reportRoutes = [
            '/admin/reports/news',
            '/admin/reports/complaints',
            '/admin/reports/uppds',
            '/admin/reports/banners',
            '/admin/reports/activities',
            '/admin/reports/visits',
        ];

        foreach ($reportRoutes as $route) {
            $this->actingAs($admin)->get($route)->assertStatus(200);

            $pdfResponse = $this->actingAs($admin)->get($route . '?export_pdf=1');
            $pdfResponse->assertStatus(200);
            $this->assertStringContainsString('application/pdf', $pdfResponse->headers->get('content-type'));
        }
    }

    public function test_track_page_visit_middleware_records_public_and_excludes_admin(): void
    {
        $beforeCount = PageVisit::count();

        // Public route records 1 hit
        $this->get('/berita')->assertStatus(200);
        $this->assertEquals($beforeCount + 1, PageVisit::count());

        // AJAX request on public route does not record hit
        $this->get('/berita', ['X-Requested-With' => 'XMLHttpRequest'])->assertStatus(200);
        $this->assertEquals($beforeCount + 1, PageVisit::count());

        // Bot User-Agent request on public route does not record hit
        $this->get('/berita', ['User-Agent' => 'Googlebot/2.1 (+http://www.google.com/bot.html)'])->assertStatus(200);
        $this->assertEquals($beforeCount + 1, PageVisit::count());

        // Login and Admin routes do not record hits
        $this->get('/login')
            ->assertStatus(200)
            ->assertDontSee('Akun Demo PKL')
            ->assertDontSee('BapendaAdmin#2026')
            ->assertDontSee('BapendaOp#2026')
            ->assertSee('id="togglePasswordBtn"', false)
            ->assertSee('aria-label="Tampilkan kata sandi"', false);
        $admin = User::where('email', 'admin@bapenda.test')->firstOrFail();
        $this->actingAs($admin)->get('/admin/dashboard')->assertStatus(200);
        $this->assertEquals($beforeCount + 1, PageVisit::count());
    }

    public function test_security_headers_and_strong_password_and_rate_limiting(): void
    {
        // Security Headers check
        $res = $this->get('/');
        $res->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy', 'geolocation=(), microphone=(), camera=()');

        // Strong password validation on user creation
        $admin = User::where('email', 'admin@bapenda.test')->firstOrFail();
        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Test Weak User',
            'email' => 'weak@bapenda.test',
            'password' => 'password',
            'role' => 'operator',
        ])->assertSessionHasErrors('password');

        // Login rate limiting (max 5 attempts/minute)
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => 'bruteforce@bapenda.test',
                'password' => 'WrongPass123',
            ]);
        }
        $this->post('/login', [
            'email' => 'bruteforce@bapenda.test',
            'password' => 'WrongPass123',
        ])->assertStatus(429);

        // Complaint form rate limiting (max 3 submissions/5 minutes per IP)
        for ($i = 0; $i < 3; $i++) {
            $this->post('/pengaduan', [
                'reporter_name' => 'Spam Tester ' . $i,
                'reporter_email' => 'spam' . $i . '@example.com',
                'reporter_phone' => '081234567890',
                'type' => 'pengaduan',
                'subject' => 'Uji Rate Limit ' . $i,
                'message' => 'Pengujian pembatasan pengiriman formulir publik.',
            ])->assertRedirect();
        }
        $this->post('/pengaduan', [
            'reporter_name' => 'Spam Tester 4',
            'reporter_email' => 'spam4@example.com',
            'reporter_phone' => '081234567890',
            'type' => 'pengaduan',
            'subject' => 'Uji Rate Limit 4',
            'message' => 'Pengujian pembatasan pengiriman formulir publik ke-4.',
        ])->assertStatus(429);
    }

    public function test_admin_image_upload_service_auto_resizes_and_renders_preview_boxes(): void
    {
        Storage::fake('public');
        $admin = User::where('email', 'admin@bapenda.test')->firstOrFail();

        // Check admin form views include live aspect-ratio preview boxes
        $this->actingAs($admin)->get('/admin/galleries/create')->assertStatus(200)->assertSee('admin-upload-preview-box');
        $this->actingAs($admin)->get('/admin/banners/create')->assertStatus(200)->assertSee('admin-upload-preview-box');
        $this->actingAs($admin)->get('/admin/news/create')->assertStatus(200)->assertSee('admin-upload-preview-box');
        $this->actingAs($admin)->get('/admin/uppds/create')->assertStatus(200)->assertSee('maklumat_image')->assertSee('layanan_unggulan_image')->assertSee('sarana_prasarana_image');

        // Test Gallery 4:5 (800 x 1000 px) auto-resize
        $this->actingAs($admin)->post('/admin/galleries', [
            'title' => 'Galeri Uji Auto Resize',
            'category' => 'kegiatan',
            'image' => UploadedFile::fake()->image('kegiatan.jpg', 1600, 900),
            'is_active' => 1,
        ])->assertRedirect('/admin/galleries');

        $gallery = \App\Models\Gallery::where('title', 'Galeri Uji Auto Resize')->firstOrFail();
        Storage::disk('public')->assertExists($gallery->image);
        [$gW, $gH] = getimagesize(Storage::disk('public')->path($gallery->image));
        $this->assertSame(800, $gW);
        $this->assertSame(1000, $gH);

        // Cleanup via destroy deletes stored file
        $oldGalleryPath = $gallery->image;
        $this->actingAs($admin)->delete('/admin/galleries/' . $gallery->id)->assertRedirect('/admin/galleries');
        Storage::disk('public')->assertMissing($oldGalleryPath);

        // Test UPPD 3:4 (900 x 1200 px) contain-white and 16:10 (1200 x 750 px) cover
        $this->actingAs($admin)->post('/admin/uppds', [
            'code' => 'UPPD-TEST',
            'name' => 'UPPD Uji Media',
            'regency' => 'Kota Banjarbaru',
            'address' => 'Jl. Uji Coba No. 1',
            'operational_hours' => '08.00 - 15.00 WITA',
            'status' => 'aktif',
            'maklumat_image' => UploadedFile::fake()->image('maklumat.png', 1200, 800),
            'sarana_prasarana_image' => UploadedFile::fake()->image('sarana.jpg', 1600, 1200),
        ])->assertRedirect('/admin/uppds');

        $uppd = \App\Models\Uppd::where('code', 'UPPD-TEST')->firstOrFail();
        Storage::disk('public')->assertExists($uppd->maklumat_image);
        Storage::disk('public')->assertExists($uppd->sarana_prasarana_image);

        [$mW, $mH] = getimagesize(Storage::disk('public')->path($uppd->maklumat_image));
        $this->assertSame(900, $mW);
        $this->assertSame(1200, $mH);

        [$sW, $sH] = getimagesize(Storage::disk('public')->path($uppd->sarana_prasarana_image));
        $this->assertSame(1200, $sW);
        $this->assertSame(750, $sH);
    }

    public function test_security_and_logic_guards(): void
    {
        $admin = User::where('email', 'admin@bapenda.test')->firstOrFail();

        // Guard: logged-in admin cannot demote/deactivate self
        $this->actingAs($admin)->put('/admin/users/' . $admin->id, [
            'name' => $admin->name,
            'email' => $admin->email,
            'role' => 'operator',
            'is_active' => 0,
        ])->assertSessionHas('error');
        $this->assertEquals('admin', $admin->fresh()->role);

        // Guard: Banner link_url and UPPD maps_url validation
        $this->actingAs($admin)->post('/admin/banners', [
            'title' => 'Banner XSS Test',
            'image' => UploadedFile::fake()->image('banner.jpg', 1200, 600),
            'link_url' => 'javascript:alert(1)',
            'sort_order' => 1,
        ])->assertSessionHasErrors('link_url');

        $this->actingAs($admin)->post('/admin/uppds', [
            'code' => 'UPPD-SEC',
            'name' => 'UPPD Security Test',
            'regency' => 'Kota Banjarmasin',
            'address' => 'Jl. Test',
            'operational_hours' => '08.00 - 15.00',
            'status' => 'aktif',
            'maps_url' => 'https://evil.example.com/maps',
        ])->assertSessionHasErrors('maps_url');

        // Future published news is excluded by scopePublished
        $category = Category::firstOrFail();
        $futureNews = News::create([
            'category_id' => $category->id,
            'user_id' => $admin->id,
            'title' => 'Berita Terjadwal Masa Depan',
            'slug' => 'berita-terjadwal-masa-depan',
            'content' => 'Konten terjadwal.',
            'status' => 'published',
            'published_at' => now()->addDay(),
        ]);
        $this->assertFalse(News::published()->where('id', $futureNews->id)->exists());

        // Report date validation rejects end_date before start_date
        $this->actingAs($admin)->get('/admin/reports/news?start_date=2026-12-15&end_date=2026-12-01')
            ->assertSessionHasErrors('end_date');
    }
}
