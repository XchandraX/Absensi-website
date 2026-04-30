<?php

use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BulkActionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SemesterController;    // <-- Tambahkan ini
use App\Http\Controllers\SettingController; // <-- Tambahkan ini
use App\Http\Controllers\SiswaController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('landing');
});
// di file routes/web.php

Route::resource('absensi', AbsensiController::class);
// Rute untuk registrasi dan login (untuk semua pengunjung)
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- Grup untuk SEMUA PENGGUNA YANG SUDAH LOGIN (Siswa & Admin) ---
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth'])->name('dashboard');
Route::get('/profil', [ProfileController::class, 'edit'])->name('profil.edit');
Route::patch('/profil', [ProfileController::class, 'update'])->name('profil.update');

// Siswa bisa MELIHAT & MENGISI form absensi
Route::get('/absensi/create', [AbsensiController::class, 'create'])->middleware(['auth'])->name('absensi.create');
Route::post('/absensi', [AbsensiController::class, 'store'])->name('absensi.store');
Route::get('/laporan-pribadi', [DashboardController::class, 'laporanPribadi'])->name('laporan.pribadi');

// Nanti di sini kita akan buat halaman untuk siswa melihat absensinya sendiri

// --- Grup KHUSUS UNTUK ADMIN ---
Route::middleware(['auth', AdminMiddleware::class])->group(function () {
    // Admin bisa melihat SEMUA riwayat absensi
    Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi.index');
    // Admin juga bisa melihat detail, mengedit, dan menghapus absensi (jika nanti fiturnya dibuat)
    // Route::get('/absensi/{absensi}', [AbsensiController::class, 'show'])->name('absensi.show');

    // Admin bisa mengelola siswa (CRUD)
    Route::resource('siswa', SiswaController::class)->except(['show']);
    Route::get('/laporan/absensi', [AbsensiController::class, 'laporan'])->name('absensi.laporan');
    // --- TAMBAHKAN RUTE-RUTE INI ---
    // Menampilkan halaman daftar persetujuan
    Route::get('/persetujuan/absensi', [AbsensiController::class, 'showPersetujuan'])->name('absensi.persetujuan');
    // Memproses tombol "Setujui"
    Route::post('/persetujuan/absensi/{absensi}/setujui', [AbsensiController::class, 'setujui'])->name('absensi.setujui');
    // Memproses tombol "Tolak"
    Route::post('/persetujuan/absensi/{absensi}/tolak', [AbsensiController::class, 'tolak'])->name('absensi.tolak');

    // API untuk pencarian siswa
    Route::get('/cari-siswa', [SiswaController::class, 'search'])->name('siswa.search');
    Route::get('/pengaturan', [SettingController::class, 'index'])->name('pengaturan.index');
    Route::post('/pengaturan', [SettingController::class, 'update'])->name('pengaturan.update');
    Route::get('/laporan/absensi/export', [AbsensiController::class, 'exportLaporan'])->name('absensi.export');
    Route::resource('kelas', KelasController::class)->except(['show']);
    Route::resource('jurusan', JurusanController::class)->except(['show']);
    Route::get('/aksi-massal', [BulkActionController::class, 'index'])->name('bulk.index');
    Route::post('/aksi-massal/naik-kelas', [BulkActionController::class, 'naikKelas'])->name('bulk.naikKelas');
    Route::post('/aksi-massal/luluskan', [BulkActionController::class, 'luluskan'])->name('bulk.luluskan');
    Route::get('/alumni', [SiswaController::class, 'alumniIndex'])->name('alumni.index');
    Route::get('/semester', [SemesterController::class, 'index'])->name('semester.index');
    Route::post('/semester', [SemesterController::class, 'store'])->name('semester.store');
    Route::post('/semester/{semester}/activate', [SemesterController::class, 'activate'])->name('semester.activate');
    Route::delete('/semester/{semester}', [SemesterController::class, 'destroy'])->name('semester.destroy');
    Route::resource('semester', App\Http\Controllers\SemesterController::class);
});
