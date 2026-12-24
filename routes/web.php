<?php

use App\Http\Controllers\AktivitasController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BahanBakuController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EstimasiController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\KategoriLayananController;
use App\Http\Controllers\KomplainController;
use App\Http\Controllers\LanggananController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\MesinController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PengambilanController;
use App\Http\Controllers\PengantaranController;
use App\Http\Controllers\PengaturanOutletController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\PerformaController;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\PewangiController;
use App\Http\Controllers\PoinController;
use App\Http\Controllers\PraktikumController;
use App\Http\Controllers\ProdiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ShiftKasirController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\UlasanController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : redirect()->route('login'));
Route::get('/tracking', [TrackingController::class, 'index'])->name('tracking.index');
Route::get('/estimasi', [EstimasiController::class, 'index'])->name('estimasi.index');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::get('/pembayaran/create', [PembayaranController::class, 'create'])->name('pembayaran.create');
    Route::post('/pembayaran', [PembayaranController::class, 'store'])->name('pembayaran.store');

    Route::get('/komplain', [KomplainController::class, 'index'])->name('komplain.index');
    Route::get('/komplain/create', [KomplainController::class, 'create'])->name('komplain.create');
    Route::post('/komplain', [KomplainController::class, 'store'])->name('komplain.store');
    Route::get('/komplain/{komplain}', [KomplainController::class, 'show'])->name('komplain.show')->whereNumber('komplain');

    Route::get('/poin', [PoinController::class, 'index'])->name('poin.index');
    Route::post('/poin/tukar', [PoinController::class, 'tukar'])->name('poin.tukar');

    Route::get('/pengambilan', [PengambilanController::class, 'index'])->name('pengambilan.index');
    Route::patch('/pengambilan/{pengambilan}/slot', [PengambilanController::class, 'updateSlot'])->name('pengambilan.slot')->whereNumber('pengambilan');

    Route::get('/langganan', [LanggananController::class, 'index'])->name('langganan.index');

    Route::get('/ulasan', [UlasanController::class, 'index'])->name('ulasan.index');
    Route::post('/ulasan', [UlasanController::class, 'store'])->name('ulasan.store');

    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::patch('/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])->name('notifikasi.baca-semua');
    Route::patch('/notifikasi/{notifikasi}/baca', [NotifikasiController::class, 'baca'])->name('notifikasi.baca')->whereNumber('notifikasi');

    Route::middleware('role:admin,kasir')->group(function () {
        Route::resource('pelanggan', PelangganController::class);
        Route::patch('/komplain/{komplain}/tanggapi', [KomplainController::class, 'tanggapi'])->name('komplain.tanggapi');

        Route::get('/bahan', [BahanBakuController::class, 'index'])->name('bahan.index');
        Route::get('/bahan/{bahan}', [BahanBakuController::class, 'show'])->name('bahan.show')->whereNumber('bahan');
        Route::post('/bahan/{bahan}/mutasi', [BahanBakuController::class, 'catatMutasi'])->name('bahan.mutasi')->whereNumber('bahan');

        Route::get('/transaksi/create', [TransaksiController::class, 'create'])->name('transaksi.create');
        Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
        Route::get('/transaksi/{transaksi}/edit', [TransaksiController::class, 'edit'])->name('transaksi.edit');
        Route::put('/transaksi/{transaksi}', [TransaksiController::class, 'update'])->name('transaksi.update');
        Route::patch('/transaksi/{transaksi}/status', [TransaksiController::class, 'updateStatus'])->name('transaksi.status');
        Route::delete('/transaksi/{transaksi}', [TransaksiController::class, 'destroy'])->name('transaksi.destroy');

        Route::patch('/pembayaran/{pembayaran}/verifikasi', [PembayaranController::class, 'verifikasi'])->name('pembayaran.verifikasi');
        Route::delete('/pembayaran/{pembayaran}', [PembayaranController::class, 'destroy'])->name('pembayaran.destroy');

        Route::resource('pengantaran', PengantaranController::class)->except('show');
        Route::patch('/pengantaran/{pengantaran}/status', [PengantaranController::class, 'updateStatus'])->name('pengantaran.status');
        Route::post('/pengambilan', [PengambilanController::class, 'store'])->name('pengambilan.store');
        Route::patch('/pengambilan/{pengambilan}/serahkan', [PengambilanController::class, 'serahkan'])->name('pengambilan.serahkan')->whereNumber('pengambilan');
        Route::post('/langganan', [LanggananController::class, 'store'])->name('langganan.store');
        Route::patch('/langganan/{langganan}/pakai', [LanggananController::class, 'pakai'])->name('langganan.pakai')->whereNumber('langganan');
        Route::patch('/ulasan/{ulasan}/balas', [UlasanController::class, 'balas'])->name('ulasan.balas')->whereNumber('ulasan');
        Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');

        Route::get('/laporan', [ReportController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/transaksi/pdf', [ReportController::class, 'transaksiPdf'])->name('laporan.transaksi.pdf');
        Route::get('/laporan/pendapatan/pdf', [ReportController::class, 'pendapatanPdf'])->name('laporan.pendapatan.pdf');
        Route::get('/export/transaksi/csv', [ExportController::class, 'transaksiCsv'])->name('export.transaksi.csv');
        Route::get('/export/pembayaran/csv', [ExportController::class, 'pembayaranCsv'])->name('export.pembayaran.csv');
        Route::get('/export/bahan/csv', [ExportController::class, 'bahanBakuCsv'])->name('export.bahan.csv');

        Route::get('/mesin', [MesinController::class, 'index'])->name('mesin.index');
        Route::post('/mesin/{mesin}/mulai', [MesinController::class, 'mulaiProses'])->name('mesin.mulai')->whereNumber('mesin');
        Route::post('/mesin/{mesin}/selesai', [MesinController::class, 'selesaiProses'])->name('mesin.selesai')->whereNumber('mesin');

        Route::get('/shift', [ShiftKasirController::class, 'index'])->name('shift.index');
        Route::post('/shift/buka', [ShiftKasirController::class, 'buka'])->name('shift.buka');
        Route::patch('/shift/{shift}/tutup', [ShiftKasirController::class, 'tutup'])->name('shift.tutup')->whereNumber('shift');

        Route::get('/kategori', [KategoriLayananController::class, 'index'])->name('kategori.index');
        Route::get('/layanan', [LayananController::class, 'index'])->name('layanan.index');
        Route::get('/layanan/{layanan}', [LayananController::class, 'show'])->name('layanan.show')->whereNumber('layanan');
        Route::get('/pewangi', [PewangiController::class, 'index'])->name('pewangi.index');
    });

    Route::middleware('role:admin')->group(function () {
        Route::resource('kategori', KategoriLayananController::class)->except(['index', 'show']);
        Route::resource('layanan', LayananController::class)->except(['index', 'show']);
        Route::resource('pewangi', PewangiController::class)->except(['index', 'show']);
        Route::resource('promo', PromoController::class)->except('show');
        Route::resource('bahan', BahanBakuController::class)->except(['index', 'show']);
        Route::resource('mesin', MesinController::class)->except(['index', 'show']);
        Route::get('/performa', [PerformaController::class, 'index'])->name('performa.index');
        Route::get('/aktivitas', [AktivitasController::class, 'index'])->name('aktivitas.index');
        Route::get('/export/aktivitas/csv', [ExportController::class, 'aktivitasCsv'])->name('export.aktivitas.csv');
        Route::post('/langganan/paket', [LanggananController::class, 'storePaket'])->name('langganan.paket.store');
        Route::get('/pengeluaran', [PengeluaranController::class, 'index'])->name('pengeluaran.index');
        Route::post('/pengeluaran', [PengeluaranController::class, 'store'])->name('pengeluaran.store');
        Route::delete('/pengeluaran/{pengeluaran}', [PengeluaranController::class, 'destroy'])->name('pengeluaran.destroy')->whereNumber('pengeluaran');
        Route::get('/laporan/laba-rugi/pdf', [ReportController::class, 'labaRugiPdf'])->name('laporan.labarugi.pdf');
        Route::get('/export/pengeluaran/csv', [ExportController::class, 'pengeluaranCsv'])->name('export.pengeluaran.csv');
        Route::get('/pengaturan', [PengaturanOutletController::class, 'edit'])->name('pengaturan.edit');
        Route::put('/pengaturan', [PengaturanOutletController::class, 'update'])->name('pengaturan.update');
        Route::resource('users', UserController::class)->except('show');
    });

    Route::get('/transaksi/{transaksi}', [TransaksiController::class, 'show'])->name('transaksi.show')->whereNumber('transaksi');
    Route::get('/transaksi/{transaksi}/nota', [ReportController::class, 'notaPdf'])->name('transaksi.nota')->whereNumber('transaksi');

    // Rute materi praktikum dari repo utama
    Route::view('/tables', 'tables')->name('tables');
    Route::view('/edit', 'edit')->name('edit');
    Route::resource('periode', PeriodeController::class);
    Route::get('/laporan/periode', [PeriodeController::class, 'cetak'])->name('laporan.periode');
    Route::resource('prodi', ProdiController::class)->except('show');
    Route::get('/laporan/prodi', [ProdiController::class, 'cetak'])->name('laporan.prodi');
    Route::resource('praktikum', PraktikumController::class)->except('show');
});
