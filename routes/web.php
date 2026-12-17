<?php



use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
    Route::resource('anggota', AnggotaController::class);
    Route::resource('layanan', LayananController::class);

    Route::get('/pengaduan', [PengaduanController::class, 'adminIndex'])->name('pengaduan.index');
    Route::get('/pengaduan/{pengaduan}', [PengaduanController::class, 'adminShow'])->name('pengaduan.show');
    Route::patch('/pengaduan/{pengaduan}/status', [PengaduanController::class, 'updateStatus'])->name('pengaduan.status');
    Route::post('/pengaduan/{pengaduan}/interaksi', [PengaduanController::class, 'storeInteraksi'])->name('pengaduan.interaksi');
});

Route::middleware(['auth', 'role:anggota'])->prefix('anggota')->name('anggota.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'anggota'])->name('dashboard');
    Route::get('/layanan', [LayananController::class, 'anggotaIndex'])->name('layanan.index'); // <-- Tambahan baru
    

    Route::get('/pengaduan', [PengaduanController::class, 'anggotaIndex'])->name('pengaduan.index');
    Route::get('/pengaduan/create', [PengaduanController::class, 'anggotaCreate'])->name('pengaduan.create');
    Route::post('/pengaduan', [PengaduanController::class, 'anggotaStore'])->name('pengaduan.store');
    Route::get('/pengaduan/{pengaduan}', [PengaduanController::class, 'anggotaShow'])->name('pengaduan.show');
    Route::post('/pengaduan/{pengaduan}/interaksi', [PengaduanController::class, 'storeInteraksi'])->name('pengaduan.interaksi');
    Route::post('/pengaduan/{pengaduan}/survei', [PengaduanController::class, 'storeSurvei'])->name('pengaduan.survei');
});