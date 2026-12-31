<?php

namespace Tests\Feature;

use App\Models\Complaint;
use App\Models\Category;
use App\Models\News;
use App\Models\PageVisit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PortalSmokeTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_public_pages_render_successfully(): void
    {
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('assets/css/frontend.css')
            ->assertSee('assets/css/accessibility.css')
            ->assertSee('Plus+Jakarta+Sans', false)
            ->assertInertia(fn (Assert $page) => $page
                ->component('Frontend/Home')
                ->has('banners')
                ->has('latestNews')
                ->has('galleries')
                ->has('uppds')
                ->has('uppdNav')
                ->where('auth.user', null)
            );

        $this->get('/layanan')->assertRedirect('/layanan-samsat/pelayanan-kesamsatan');

        $this->get('/direktori-layanan')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page
                ->component('Frontend/Services/Index')
                ->has('samsatServices')
                ->where('samsatServices', fn ($services) => collect($services)
                    ->contains(fn ($s) => ($s['detail_url'] ?? '') === url('/layanan-samsat/samsat-keliling')))
            );

        $this->get('/layanan-samsat')->assertRedirect('/layanan-samsat/pelayanan-kesamsatan');

        $samsatSlugs = [
            'pelayanan-kesamsatan',
            'samsat-pembantu',
            'samsat-keliling',
            'samsat-mall-pelayanan-publik',
            'warung-samsat-sore-malam',
            'samsat-antar-jemput',
            'galuh-samsat',
            'kedai-samsat',
        ];
        foreach ($samsatSlugs as $slug) {
            $this->get('/layanan-samsat/' . $slug)
                ->assertStatus(200)
                ->assertInertia(fn (Assert $page) => $page
                    ->component('Frontend/LayananSamsat/Show')
                    ->where('service.slug', $slug)
                    ->has('services', 8)
                );
        }
        $this->get('/layanan-samsat/tidak-ada')->assertStatus(404);

        $this->get('/profil/struktur-organisasi')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page->component('Frontend/Profil/StrukturOrganisasi')->has('units'));
        $this->get('/profil/tupoksi')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page->component('Frontend/Profil/Tupoksi')->has('uraianTugas'));
        $this->get('/profil/kepala-bapenda')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page->component('Frontend/Profil/KepalaBapenda')->has('leader'));
        foreach (['sekretariat', 'bidang-pppd', 'bidang-ppd', 'bidang-ipsipd'] as $unitSlug) {
            $this->get('/profil/' . $unitSlug)
                ->assertStatus(200)
                ->assertInertia(fn (Assert $page) => $page->component('Frontend/Profil/Unit')->has('unit'));
        }

        $this->get('/pajak')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page->component('Frontend/Pajak/Index')->has('taxes', 7));
        foreach (['pkb', 'pbbkb', 'bbnkb', 'alat-berat', 'air-permukaan', 'rokok', 'opsen-mblb'] as $pajakSlug) {
            $this->get('/pajak/' . $pajakSlug)
                ->assertStatus(200)
                ->assertInertia(fn (Assert $page) => $page->component('Frontend/Pajak/Show')->where('tax.slug', $pajakSlug));
        }

        $this->get('/layanan-pajak')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page->component('Frontend/LayananPajak/Index')->has('services', 2));
        $this->get('/layanan-pajak/alat-berat')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page->component('Frontend/LayananPajak/Show')->where('service.slug', 'alat-berat'));
        $this->get('/layanan-pajak/air-permukaan')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page->component('Frontend/LayananPajak/Show')->where('service.slug', 'air-permukaan'));

        $this->get('/data')->assertRedirect('/data/regulasi');
        foreach (['regulasi', 'pka', 'lapor', 'skm', 'pengaduan', 'kalender-kegiatan'] as $dataSlug) {
            $this->get('/data/' . $dataSlug)
                ->assertStatus(200)
                ->assertInertia(fn (Assert $page) => $page->component('Frontend/Data/Show')->where('page.slug', $dataSlug));
        }
        $this->get('/data/tidak-ada')->assertStatus(404);

        $this->get('/ppid')->assertRedirect('/ppid/seputar-ppid-pelaksana');
        foreach (['seputar-ppid-pelaksana', 'sk-tim-ppid-pelaksana', 'sop', 'informasi', 'standar-pelayanan-uppd-se-kalsel'] as $ppidSlug) {
            $this->get('/ppid/' . $ppidSlug)
                ->assertStatus(200)
                ->assertInertia(fn (Assert $page) => $page->component('Frontend/Ppid/Show')->where('page.slug', $ppidSlug));
        }
        $this->get('/ppid/tidak-ada')->assertStatus(404);

        $this->get('/pencarian')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page->component('Frontend/Search/Index')->where('query', '')->has('suggestions'));
        $this->get('/pencarian?q=PKB')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page
                ->component('Frontend/Search/Index')
                ->where('query', 'PKB')
                ->where('totalResults', fn ($n) => $n > 0));
        $this->get('/pencarian?q=xyznonexistent123')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page->component('Frontend/Search/Index')->where('totalResults', 0));

        // Infinite scroll pages
        $this->get('/berita')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page->component('Frontend/News/Index')->has('newsItems')->has('newsMeta')->has('categories'));
        $this->get('/berita?q=Pelaihari')->assertStatus(200);
        $this->get('/berita?category=layanan-samsat')->assertStatus(200);

        $published = News::published()->firstOrFail();
        $this->get('/berita/' . $published->slug)
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page->component('Frontend/News/Show')->where('news.slug', $published->slug));

        $this->get('/berita-video')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page->component('Frontend/VideoNews/Index')->has('videoItems')->has('videoMeta'));

        $this->get('/galeri')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page->component('Frontend/Gallery/Index')->has('galleryItems')->has('galleryMeta'));

        $this->get('/uppd')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page->component('Frontend/Uppd/Index')->has('uppds')->has('regencies'));
        $this->get('/uppd?regency=Kota+Banjarbaru')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page->component('Frontend/Uppd/Index')->has('uppds'));

        foreach (array_keys(\App\Http\Controllers\Frontend\UppdController::UPPD_SLUG_MAP) as $uppdSlug) {
            $this->get('/uppd/' . $uppdSlug)
                ->assertStatus(200)
                ->assertInertia(fn (Assert $page) => $page->component('Frontend/Uppd/Show')->where('unit.slug', $uppdSlug));
        }
        $this->get('/uppd/tidak-ada')->assertStatus(404);

        $this->get('/pengaduan')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page->component('Frontend/Complaints/Index')->where('ticketResult', null));

        $this->get('/pengaduan?tab=cek-tiket&ticket=BPD-20261124-0001&email=rizky.pratama@example.com')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page
                ->component('Frontend/Complaints/Index')
                ->where('ticketResult.reporter_name', 'Muhammad Rizky Pratama')
                ->where('ticketResult.status', 'Selesai')
            );

        // Negative test: ticket lookup without matching email must not reveal details
        $this->get('/pengaduan?tab=cek-tiket&ticket=BPD-20261124-0001&email=salah@example.com')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page->component('Frontend/Complaints/Index')->where('ticketResult', null));

        $this->get('/pengaduan?tab=cek-tiket&ticket=BPD-20261124-0001')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page->component('Frontend/Complaints/Index')->where('ticketResult', null));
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

        $this->get('/pengaduan?tab=cek-tiket&ticket=' . $created->ticket_number . '&email=budi@example.com')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page
                ->component('Frontend/Complaints/Index')
                ->where('ticketResult.reporter_name', 'Budi Santoso')
                ->where('ticketResult.ticket_number', $created->ticket_number)
            );

        $this->get('/pengaduan?tab=cek-tiket&ticket=' . $created->ticket_number . '&email=bukan@example.com')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page->where('ticketResult', null));

        $admin = User::where('email', 'admin@bapenda.test')->firstOrFail();

        // Auto-status guard: Selesai requires official_response
        $this->actingAs($admin)->put('/admin/complaints/' . $created->id, [
            'status' => 'Selesai',
            'official_response' => '',
        ])->assertSessionHasErrors('official_response');

        // Auto-status: Baru + response -> Diproses
        $this->actingAs($admin)->put('/admin/complaints/' . $created->id, [
            'status' => 'Baru',
            'official_response' => 'Laporan Anda sedang ditindaklanjuti oleh tim UPPD.',
        ])->assertRedirect('/admin/complaints/' . $created->id);
        $this->assertEquals('Diproses', $created->fresh()->status);
        $this->assertNotNull($created->fresh()->responded_at);

        $attachmentPath = $created->attachment;
        $this->actingAs($admin)->get('/admin/complaints/' . $created->id . '/attachment')->assertStatus(200);
        $this->actingAs($admin)->delete('/admin/complaints/' . $created->id)->assertRedirect('/admin/complaints');
        Storage::disk('local')->assertMissing($attachmentPath);
    }

    public function test_role_based_access_and_admin_crud_with_audit_log(): void
    {
        $admin = User::where('email', 'admin@bapenda.test')->firstOrFail();
        $operator = User::where('email', 'operator@bapenda.test')->firstOrFail();

        $this->actingAs($operator)->get('/admin/dashboard')
            ->assertStatus(200)
            ->assertSee('assets/css/admin.css')
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/Dashboard')
                ->has('stats')
                ->has('visitorStats')
                ->has('newComplaintsCount')
                ->where('auth.user.role', 'operator')
            );
        $this->actingAs($operator)->get('/admin/news')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page->component('Admin/News/Index')->has('newsItems')->has('newsMeta'));
        $this->actingAs($operator)->get('/admin/info-pages?section=data')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page->component('Admin/InfoPages/Index')->where('section', 'data'));
        $this->actingAs($operator)->get('/admin/info-pages?section=ppid')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page->component('Admin/InfoPages/Index')->where('section', 'ppid'));
        $this->actingAs($operator)->get('/admin/info-pages/create')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page->component('Admin/InfoPages/Form'));

        $this->actingAs($operator)->get('/admin/users')->assertStatus(403);
        $this->actingAs($operator)->get('/admin/uppds')->assertStatus(403);
        $this->actingAs($operator)->get('/admin/services')->assertStatus(403);
        $this->actingAs($operator)->get('/admin/reports/activities')->assertStatus(403);

        $this->actingAs($admin)->get('/admin/users')->assertInertia(fn (Assert $page) => $page->component('Admin/Users/Index'));
        $this->actingAs($admin)->get('/admin/uppds')->assertInertia(fn (Assert $page) => $page->component('Admin/Uppds/Index'));
        $this->actingAs($admin)->get('/admin/services')->assertInertia(fn (Assert $page) => $page->component('Admin/Services/Index'));
        $this->actingAs($admin)->get('/admin/banners')->assertInertia(fn (Assert $page) => $page->component('Admin/Banners/Index'));
        $this->actingAs($admin)->get('/admin/galleries')->assertInertia(fn (Assert $page) => $page->component('Admin/Galleries/Index'));
        $this->actingAs($admin)->get('/admin/categories')->assertInertia(fn (Assert $page) => $page->component('Admin/Categories/Index'));
        $this->actingAs($admin)->get('/admin/complaints')
            ->assertInertia(fn (Assert $page) => $page->component('Admin/Complaints/Index')->has('complaintItems')->has('complaintMeta'));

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

        $reportComponents = [
            '/admin/reports/news' => 'Admin/Reports/News',
            '/admin/reports/complaints' => 'Admin/Reports/Complaints',
            '/admin/reports/uppds' => 'Admin/Reports/Uppds',
            '/admin/reports/banners' => 'Admin/Reports/Banners',
            '/admin/reports/activities' => 'Admin/Reports/Activities',
            '/admin/reports/visits' => 'Admin/Reports/Visits',
        ];

        foreach ($reportComponents as $route => $component) {
            $this->actingAs($admin)->get($route)
                ->assertStatus(200)
                ->assertInertia(fn (Assert $page) => $page->component($component));

            $pdfResponse = $this->actingAs($admin)->get($route . '?export_pdf=1');
            $pdfResponse->assertStatus(200);
            $this->assertStringContainsString('application/pdf', $pdfResponse->headers->get('content-type'));
        }
    }

    public function test_track_page_visit_middleware_records_public_and_excludes_admin(): void
    {
        $beforeCount = PageVisit::count();

        $this->get('/berita')->assertStatus(200);
        $this->assertEquals($beforeCount + 1, PageVisit::count());

        $this->get('/berita', ['X-Requested-With' => 'XMLHttpRequest'])->assertStatus(200);
        $this->assertEquals($beforeCount + 1, PageVisit::count());

        $this->get('/berita', ['User-Agent' => 'Googlebot/2.1 (+http://www.google.com/bot.html)'])->assertStatus(200);
        $this->assertEquals($beforeCount + 1, PageVisit::count());

        $this->get('/login')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page->component('Auth/Login'));

        $admin = User::where('email', 'admin@bapenda.test')->firstOrFail();
        $this->actingAs($admin)->get('/admin/dashboard')->assertStatus(200);
        $this->assertEquals($beforeCount + 1, PageVisit::count());
    }

    public function test_security_headers_and_strong_password_and_rate_limiting(): void
    {
        $res = $this->get('/');
        $res->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy', 'geolocation=(), microphone=(), camera=()');

        $admin = User::where('email', 'admin@bapenda.test')->firstOrFail();
        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Test Weak User',
            'email' => 'weak@bapenda.test',
            'password' => 'password',
            'role' => 'operator',
        ])->assertSessionHasErrors('password');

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

        $this->actingAs($admin)->get('/admin/galleries/create')->assertInertia(fn (Assert $page) => $page->component('Admin/Galleries/Form'));
        $this->actingAs($admin)->get('/admin/banners/create')->assertInertia(fn (Assert $page) => $page->component('Admin/Banners/Form'));
        $this->actingAs($admin)->get('/admin/news/create')->assertInertia(fn (Assert $page) => $page->component('Admin/News/Form'));
        $this->actingAs($admin)->get('/admin/uppds/create')->assertInertia(fn (Assert $page) => $page->component('Admin/Uppds/Form'));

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

        $oldGalleryPath = $gallery->image;
        $this->actingAs($admin)->delete('/admin/galleries/' . $gallery->id)->assertRedirect('/admin/galleries');
        Storage::disk('public')->assertMissing($oldGalleryPath);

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

        $this->actingAs($admin)->put('/admin/users/' . $admin->id, [
            'name' => $admin->name,
            'email' => $admin->email,
            'role' => 'operator',
            'is_active' => 0,
        ])->assertSessionHas('error');
        $this->assertEquals('admin', $admin->fresh()->role);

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

        $this->actingAs($admin)->get('/admin/reports/news?start_date=2026-12-15&end_date=2026-12-01')
            ->assertSessionHasErrors('end_date');

        $banner = \App\Models\Banner::firstOrFail();
        $originalBannerImage = $banner->image;
        $this->actingAs($admin)->put('/admin/banners/' . $banner->id, [
            'title' => $banner->title . ' (Updated)',
            'image' => null,
            'sort_order' => $banner->sort_order,
            'is_active' => $banner->is_active ? 1 : 0,
        ])->assertRedirect('/admin/banners');
        $this->assertSame($originalBannerImage, $banner->fresh()->image);
    }
}
