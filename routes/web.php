<?php

use App\Http\Controllers\PenukaranRewardController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NasabahController;
use App\Http\Controllers\DropPointController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\JenisResiduController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\ResiduController;
use App\Http\Controllers\WilayahController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\RewardController;
use App\Http\Controllers\MetodePenarikanController;
use App\Http\Controllers\NasabahPenarikanSaldoController;
use App\Http\Controllers\PenarikanSaldoController;
use App\Http\Controllers\PenarikanSaldoLogController;
use App\Http\Controllers\JenisSampahController;
use App\Http\Controllers\HargaSampahController;
use App\Http\Controllers\PengangkutanController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\PengepulController;
use App\Http\Controllers\KendaraanPengangkutController;
use App\Http\Controllers\SetoranController;
use App\Http\Controllers\StokGudangController;
use App\Http\Controllers\PenjualanPengepulController;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| Web Routes - EcoBank (Sistem Pengelolaan Bank Sampah Terpadu)
|--------------------------------------------------------------------------
*/

// Redirect halaman utama
Route::get('/', function () {
    if (Auth::check() && Auth::user()->isNasabah()) {
        return redirect()->route('pengumuman.public');
    }

    if (Auth::check() && (Auth::user()->isAdmin() || Auth::user()->isPetugas())) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('login');
})->name('home');

// --------------------------------------------------------------------------
// AUTENTIKASI PENGGUNA (FR-01: Login, Register, Logout)
// --------------------------------------------------------------------------
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --------------------------------------------------------------------------
// PORTAL INFORMASI PUBLIK / NASABAH (P-14 Read Only)
// --------------------------------------------------------------------------
Route::get('/pengumuman', [PengumumanController::class, 'publicIndex'])->name('pengumuman.public');
Route::get('/portal-pengumuman', [PengumumanController::class, 'publicIndex'])->name('pengumuman.index');
Route::get('/pengumuman/{pengumuman}', [PengumumanController::class, 'publicShow'])->name('pengumuman.public.show');
Route::get('/portal-pengumuman/{pengumuman}', [PengumumanController::class, 'publicShow'])->name('pengumuman.show');


// --------------------------------------------------------------------------
// MODUL RESIDU (P-15 & P-16: Jenis Residu & Pencatatan Residu)
// --------------------------------------------------------------------------
Route::middleware(['auth', 'role:Admin,Petugas'])->group(function () {
    Route::resource('jenis-residu', JenisResiduController::class);
    Route::resource('residu', ResiduController::class);

    // P-21: Kegiatan Penyuluhan & Peserta (Naila)
    Route::resource('kegiatan', KegiatanController::class);
    Route::post('kegiatan/{kegiatan}/peserta', [PesertaController::class, 'store'])->name('peserta.store');
    Route::patch('peserta/{peserta}/hadir', [PesertaController::class, 'updateHadir'])->name('peserta.hadir');
    Route::delete('peserta/{peserta}', [PesertaController::class, 'destroy'])->name('peserta.destroy');
});

// --------------------------------------------------------------------------
// MODUL RESIDU (P-05 & P-06: Jenis Residu & Pencatatan Residu)
// --------------------------------------------------------------------------
Route::middleware(['auth', 'role:Admin,Petugas'])->group(function () {
    Route::resource('jenis-residu', JenisResiduController::class);
    Route::resource('residu', ResiduController::class);
});

// --------------------------------------------------------------------------
// PANEL OPERASIONAL & MASTER DATA (KHUSUS ADMIN & PETUGAS)
// --------------------------------------------------------------------------
Route::prefix('admin')->middleware(['auth', 'role:Admin,Petugas'])->group(function () {
    // 1. Dashboard Terpadu
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // 2. P-01 CRUD Data Nasabah
    Route::resource('/nasabah', NasabahController::class)->names('admin.nasabah');

    // 3. P-02 CRUD Lokasi Drop Point
    Route::resource('/drop-points', DropPointController::class)->names('admin.drop-points');

    // P-07 CRUD Data Pengepul
    Route::resource('/pengepul', PengepulController::class)->names('admin.pengepul');

    // P-08 CRUD Kendaraan Pengangkut
    Route::resource('/kendaraan', KendaraanPengangkutController::class)->names('admin.kendaraan');

    // 4. P-03 CRUD Jenis Sampah & Harga (khusus Admin)
    Route::middleware('role:Admin')->group(function () {
        Route::get('/jenis-sampah/{jenis_sampah}/harga', [HargaSampahController::class, 'edit'])->name('admin.harga.edit');
        Route::put('/jenis-sampah/{jenis_sampah}/harga', [HargaSampahController::class, 'update'])->name('admin.harga.update');

        Route::patch('/jenis-sampah/{jenis_sampah}/status', [JenisSampahController::class, 'toggleStatus'])->name('admin.jenis-sampah.status');

        Route::resource('/jenis-sampah', JenisSampahController::class)
            ->parameters(['jenis-sampah' => 'jenis_sampah'])
            ->names('admin.jenis-sampah');
    });

    // 5. P-04 CRUD Kelola Promo/Bonus Harga (khusus Admin)
    Route::middleware('role:Admin')->group(function () {
        Route::resource('/promo', PromoController::class)->names('admin.promo');
    });

    // P-20 CRUD Pengangkutan ke Pengepul (khusus Admin)
    Route::middleware('role:Admin')->group(function () {
        Route::resource('/pengangkutan', PengangkutanController::class)
            ->parameters(['pengangkutan' => 'pengangkutan'])
            ->names('admin.pengangkutan');
    });

    // 6. P-09 CRUD Jadwal Pengumpulan
    Route::resource('/jadwal', JadwalController::class)->names('admin.jadwal');

    // 7. P-10 CRUD Wilayah/RW
    Route::resource('/wilayah', WilayahController::class)->names('admin.wilayah');

    // 8. P-11 CRUD Katalog Reward (Gracia Gebriella Sianturi)
    Route::get('/rewards/cetak', [RewardController::class, 'cetakLaporan'])->name('admin.rewards.cetak');
    Route::get('/rewards/export-csv', [RewardController::class, 'exportCsv'])->name('admin.rewards.export-csv');
    Route::patch('/rewards/{reward}/status', [RewardController::class, 'toggleStatus'])->name('admin.rewards.status');
    Route::patch('/rewards/{reward}/tambah-stok', [RewardController::class, 'tambahStok'])->name('admin.rewards.tambah-stok');
    Route::resource('/rewards', RewardController::class)->names('admin.rewards');

    // 9. P-12 CRUD Metode Penarikan (Gracia Gebriella Sianturi)
    Route::get('/metode-penarikan/export-csv', [MetodePenarikanController::class, 'exportCsv'])->name('admin.metode-penarikan.export-csv');
    Route::get('/metode-penarikan/rekap', [MetodePenarikanController::class, 'rekap'])->name('admin.metode-penarikan.rekap');
    Route::get('/metode-penarikan/cetak', [MetodePenarikanController::class, 'cetakRekap'])->name('admin.metode-penarikan.cetak');
    Route::patch('/metode-penarikan/{metode_penarikan}/status', [MetodePenarikanController::class, 'toggleStatus'])->name('admin.metode-penarikan.status');
    Route::resource('/metode-penarikan', MetodePenarikanController::class)->names('admin.metode-penarikan');

    // P-15 CRUD Setoran Sampah (Muhamad Malik Zhafran Badarudin)
    Route::resource('/setoran', SetoranController::class)->names('admin.setoran');

    // P-16 CRUD Penarikan Saldo (Gracia Gebriella Sianturi)
    Route::get('/penarikan-saldo/analitik', [PenarikanSaldoController::class, 'analitik'])->name('admin.penarikan-saldo.analitik');
    Route::get('/penarikan-saldo/log-aktivitas', [PenarikanSaldoLogController::class, 'logAktivitas'])->name('admin.penarikan-saldo.logs');
    Route::get('/penarikan-saldo/log-aktivitas/export-csv', [PenarikanSaldoLogController::class, 'exportLogCsv'])->name('admin.penarikan-saldo.logs.export-csv');
    Route::get('/penarikan-saldo/cetak', [PenarikanSaldoController::class, 'cetakLaporan'])->name('admin.penarikan-saldo.cetak');
    Route::get('/penarikan-saldo/export-csv', [PenarikanSaldoController::class, 'exportCsv'])->name('admin.penarikan-saldo.export-csv');
    Route::post('/penarikan-saldo/bulk', [PenarikanSaldoController::class, 'bulkAction'])->name('admin.penarikan-saldo.bulk');
    Route::get('/penarikan-saldo/nasabah/{nasabah}', [PenarikanSaldoController::class, 'riwayatNasabah'])->name('admin.penarikan-saldo.nasabah');
    Route::get('/penarikan-saldo/{penarikanSaldo}/struk', [PenarikanSaldoController::class, 'cetakStruk'])->name('admin.penarikan-saldo.struk');
    Route::patch('/penarikan-saldo/{penarikanSaldo}/setujui', [PenarikanSaldoController::class, 'setujui'])->name('admin.penarikan-saldo.setujui');
    Route::patch('/penarikan-saldo/{penarikanSaldo}/selesaikan', [PenarikanSaldoController::class, 'selesaikan'])->name('admin.penarikan-saldo.selesaikan');
    Route::resource('/penarikan-saldo', PenarikanSaldoController::class)->names('admin.penarikan-saldo');

    // P-19 CRUD Inventaris Stok Gudang (Muhammad Dhafin Razaqa)
    Route::get('/stok', [StokGudangController::class, 'index'])->name('admin.stok.index');
    Route::get('/stok/riwayat', [StokGudangController::class, 'riwayat'])->name('admin.stok.riwayat');
    Route::get('/stok/catat', [StokGudangController::class, 'create'])->name('admin.stok.create');
    Route::post('/stok', [StokGudangController::class, 'store'])->name('admin.stok.store');
    Route::get('/stok/jenis/{jenisSampah}', [StokGudangController::class, 'show'])->name('admin.stok.show');
    Route::get('/stok/jenis/{jenisSampah}/opname', [StokGudangController::class, 'opname'])->name('admin.stok.opname');
    Route::put('/stok/jenis/{jenisSampah}/opname', [StokGudangController::class, 'updateOpname'])->name('admin.stok.opname.update');
    Route::delete('/stok/mutasi/{mutasi}', [StokGudangController::class, 'destroy'])->name('admin.stok.destroy');
    // P-17 CRUD Penjualan ke Pengepul (Renaldi)
    Route::get('/penjualan/export-csv', [PenjualanPengepulController::class, 'exportCsv'])->name('admin.penjualan.export-csv');
    Route::get('/penjualan/cetak', [PenjualanPengepulController::class, 'cetak'])->name('admin.penjualan.cetak');
    Route::resource('/penjualan', PenjualanPengepulController::class)->names('admin.penjualan');

    // 10. P-13 CRUD Pengeluaran Operasional
    Route::get('/pengeluaran/export-csv', [PengeluaranController::class, 'exportCsv'])->name('admin.pengeluaran.export-csv');
    Route::get('/pengeluaran/cetak', [PengeluaranController::class, 'cetak'])->name('admin.pengeluaran.cetak');
    Route::resource('/pengeluaran', PengeluaranController::class)->names('admin.pengeluaran');

    // 11. P-14 CRUD Pengumuman & Informasi (Kelola Pengumuman)
    Route::patch('/pengumuman/{pengumuman}/pin', [PengumumanController::class, 'togglePin'])->name('admin.pengumuman.pin');
    Route::resource('/pengumuman', PengumumanController::class)->names('admin.pengumuman');
});

// Daftar Harga (P-03 / Aisyah)
Route::get('/daftar-harga', [HargaSampahController::class, 'index'])
    ->middleware('auth')
    ->name('admin.harga.index');

// Katalog Reward, Metode Penarikan & Penarikan Saldo untuk Nasabah (P-11, P-12, P-16 / Gracia)
Route::middleware('auth')->group(function () {
    Route::get('/katalog-reward', [RewardController::class, 'nasabahIndex'])->name('rewards.public');
    Route::get('/katalog-reward/{reward}', [RewardController::class, 'nasabahShow'])->name('rewards.public.show');
    Route::get('/metode-penarikan', [MetodePenarikanController::class, 'nasabahIndex'])->name('metode-penarikan.public');
    Route::get('/metode-penarikan/{metodePenarikan}', [MetodePenarikanController::class, 'nasabahShow'])->name('metode-penarikan.public.show');

    Route::prefix('penarikan-saldo')->group(function () {
        Route::get('/', [NasabahPenarikanSaldoController::class, 'nasabahIndex'])->name('penarikan-saldo.public');
        Route::get('/cetak-riwayat', [NasabahPenarikanSaldoController::class, 'nasabahCetakRiwayat'])->name('penarikan-saldo.public.cetak-riwayat');
        Route::get('/ajukan', [NasabahPenarikanSaldoController::class, 'nasabahCreate'])->name('penarikan-saldo.public.create');
        Route::post('/', [NasabahPenarikanSaldoController::class, 'nasabahStore'])->name('penarikan-saldo.public.store');
        Route::get('/{penarikanSaldo}/struk', [NasabahPenarikanSaldoController::class, 'nasabahCetakStruk'])->name('penarikan-saldo.public.struk');
        Route::get('/{penarikanSaldo}', [NasabahPenarikanSaldoController::class, 'nasabahShow'])->name('penarikan-saldo.public.show');
        Route::delete('/{penarikanSaldo}', [NasabahPenarikanSaldoController::class, 'nasabahDestroy'])->name('penarikan-saldo.public.destroy');
    });
});

// P-18 Penukaran Reward (Hasbi)
Route::middleware('auth')->group(function () {
    Route::get('/penukaran-reward', [PenukaranRewardController::class, 'nasabahIndex'])->name('penukaran.index');
    Route::post('/katalog-reward/{reward}/tukar', [PenukaranRewardController::class, 'store'])->name('penukaran.store');
    Route::patch('/penukaran-reward/{penukaran}/batal', [PenukaranRewardController::class, 'batal'])->name('penukaran.batal');
});

Route::prefix('admin')->middleware(['auth', 'role:Admin,Petugas'])->group(function () {
    Route::get('/penukaran-reward', [PenukaranRewardController::class, 'index'])->name('admin.penukaran.index');
    Route::patch('/penukaran-reward/{penukaran}', [PenukaranRewardController::class, 'update'])->name('admin.penukaran.update');
});
