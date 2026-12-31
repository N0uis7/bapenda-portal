<?php

use App\Http\Controllers\Admin\BannerController as AdminBannerController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ComplaintController as AdminComplaintController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\InfoPageController as AdminInfoPageController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\ProfilePageController as AdminProfilePageController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\UppdController as AdminUppdController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\VideoNewsController as AdminVideoNewsController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Frontend\ComplaintController;
use App\Http\Controllers\Frontend\DataPpidController;
use App\Http\Controllers\Frontend\GalleryController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\LayananPajakController;
use App\Http\Controllers\Frontend\LayananSamsatController;
use App\Http\Controllers\Frontend\NewsController;
use App\Http\Controllers\Frontend\PajakController;
use App\Http\Controllers\Frontend\ProfilController;
use App\Http\Controllers\Frontend\SearchController;
use App\Http\Controllers\Frontend\ServiceController;
use App\Http\Controllers\Frontend\UppdController;
use App\Http\Controllers\Frontend\VideoNewsController;
use Illuminate\Support\Facades\Route;

// Frontend Publik (dilengkapi middleware pencatat kunjungan otomatis)
Route::middleware('track.visit')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::prefix('profil')->name('profil.')->group(function () {
        Route::get('/struktur-organisasi', [ProfilController::class, 'strukturOrganisasi'])->name('struktur');
        Route::get('/tupoksi', [ProfilController::class, 'tupoksi'])->name('tupoksi');
        Route::get('/kepala-bapenda', [ProfilController::class, 'kepalaBapenda'])->name('kepala');
        Route::get('/sekretariat', [ProfilController::class, 'sekretariat'])->name('sekretariat');
        Route::get('/bidang-pppd', [ProfilController::class, 'bidangPppd'])->name('pppd');
        Route::get('/bidang-ppd', [ProfilController::class, 'bidangPpd'])->name('ppd');
        Route::get('/bidang-ipsipd', [ProfilController::class, 'bidangIpsipd'])->name('ipsipd');
    });
    Route::prefix('pajak')->name('pajak.')->group(function () {
        Route::get('/', [PajakController::class, 'index'])->name('index');
        Route::get('/pkb', [PajakController::class, 'show'])->defaults('slug', 'pkb')->name('pkb');
        Route::get('/pbbkb', [PajakController::class, 'show'])->defaults('slug', 'pbbkb')->name('pbbkb');
        Route::get('/bbnkb', [PajakController::class, 'show'])->defaults('slug', 'bbnkb')->name('bbnkb');
        Route::get('/alat-berat', [PajakController::class, 'show'])->defaults('slug', 'alat-berat')->name('alat_berat');
        Route::get('/air-permukaan', [PajakController::class, 'show'])->defaults('slug', 'air-permukaan')->name('air_permukaan');
        Route::get('/rokok', [PajakController::class, 'show'])->defaults('slug', 'rokok')->name('rokok');
        Route::get('/opsen-mblb', [PajakController::class, 'show'])->defaults('slug', 'opsen-mblb')->name('opsen_mblb');
    });
    Route::prefix('layanan-pajak')->name('layanan_pajak.')->group(function () {
        Route::get('/', [LayananPajakController::class, 'index'])->name('index');
        Route::get('/alat-berat', [LayananPajakController::class, 'show'])->defaults('slug', 'alat-berat')->name('alat_berat');
        Route::get('/air-permukaan', [LayananPajakController::class, 'show'])->defaults('slug', 'air-permukaan')->name('air_permukaan');
    });
    Route::prefix('layanan-samsat')->name('layanan_samsat.')->group(function () {
        Route::redirect('/', '/layanan-samsat/pelayanan-kesamsatan')->name('index');
        Route::get('/{slug}', [LayananSamsatController::class, 'show'])->name('show');
    });
    Route::redirect('/layanan', '/layanan-samsat/pelayanan-kesamsatan')->name('layanan.index');
    Route::get('/direktori-layanan', [ServiceController::class, 'index'])->name('services.index');
    Route::get('/pencarian', [SearchController::class, 'index'])->name('search.index');
    Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
    Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('news.show');
    Route::get('/berita-video', [VideoNewsController::class, 'index'])->name('berita-video.index');
    Route::get('/galeri', [GalleryController::class, 'index'])->name('gallery.index');
    Route::get('/uppd', [UppdController::class, 'index'])->name('uppd.index');
    Route::get('/uppd/{slug}', [UppdController::class, 'show'])->name('uppd.show');
    Route::redirect('/direktori-uppd', '/uppd');
    Route::prefix('data')->name('data.')->group(function () {
        Route::redirect('/', '/data/regulasi')->name('index');
        Route::get('/{slug}', [DataPpidController::class, 'showData'])->name('show');
    });
    Route::prefix('ppid')->name('ppid.')->group(function () {
        Route::redirect('/', '/ppid/seputar-ppid-pelaksana')->name('index');
        Route::get('/{slug}', [DataPpidController::class, 'showPpid'])->name('show');
    });
    Route::get('/pengaduan', [ComplaintController::class, 'index'])
        ->middleware('throttle:complaints')
        ->name('complaints.index');
});
Route::post('/pengaduan', [ComplaintController::class, 'store'])
    ->middleware('throttle:complaints')
    ->name('complaints.store');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])
        ->middleware('throttle:login')
        ->name('login.post');
});
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// Panel Admin & Operator
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin,operator'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Konten & Pengaduan (Admin & Operator)
    Route::resource('categories', AdminCategoryController::class)->except(['create', 'show', 'edit']);
    Route::resource('news', AdminNewsController::class)->except(['show']);
    Route::resource('video-news', AdminVideoNewsController::class)->except(['show']);
    Route::resource('banners', AdminBannerController::class)->except(['show']);
    Route::resource('galleries', AdminGalleryController::class)->except(['show']);
    Route::resource('info-pages', AdminInfoPageController::class)->names('info_pages')->except(['show']);
    Route::resource('complaints', AdminComplaintController::class)->only(['index', 'show', 'update']);
    Route::get('/complaints/{complaint}/attachment', [AdminComplaintController::class, 'downloadAttachment'])->name('complaints.attachment');

    // Khusus Admin (Pengelola Sistem)
    Route::middleware('role:admin')->group(function () {
        Route::delete('/complaints/{complaint}', [AdminComplaintController::class, 'destroy'])->name('complaints.destroy');
        Route::resource('uppds', AdminUppdController::class)->except(['show']);
        Route::resource('services', AdminServiceController::class)->except(['show']);
        Route::get('/profil', [AdminProfilePageController::class, 'index'])->name('profil.index');
        Route::get('/profil/{profilePage}/edit', [AdminProfilePageController::class, 'edit'])->name('profil.edit');
        Route::put('/profil/{profilePage}', [AdminProfilePageController::class, 'update'])->name('profil.update');
        Route::resource('users', AdminUserController::class)->except(['show']);
        Route::get('/reports/activities', [AdminReportController::class, 'activities'])->name('reports.activities');
    });

    // Modul Laporan & Export PDF
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/news', [AdminReportController::class, 'news'])->name('news');
        Route::get('/complaints', [AdminReportController::class, 'complaints'])->name('complaints');
        Route::get('/uppds', [AdminReportController::class, 'uppds'])->name('uppds');
        Route::get('/banners', [AdminReportController::class, 'banners'])->name('banners');
        Route::get('/visits', [AdminReportController::class, 'visits'])->name('visits');
    });
});
