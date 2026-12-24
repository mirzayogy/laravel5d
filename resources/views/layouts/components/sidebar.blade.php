<aside class="app-sidebar shadow-sm" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="{{ route('dashboard') }}" class="brand-link d-flex align-items-center gap-2 text-decoration-none">
            @include('partials.brand-mark')
            <span class="brand-text fw-bold text-white">LaundryKu</span>
        </a>
    </div>

    <div class="sidebar-wrapper">
        <nav class="mt-2 pb-3" aria-label="Menu utama">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false" id="navigation">
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-grid" aria-hidden="true"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-header">OPERASIONAL</li>
                <li class="nav-item">
                    <a href="{{ route('transaksi.index') }}" class="nav-link {{ request()->routeIs('transaksi.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-receipt-cutoff" aria-hidden="true"></i>
                        <p>{{ auth()->user()?->isPelanggan() ? 'Pesanan Saya' : 'Transaksi' }}</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('pembayaran.index') }}" class="nav-link {{ request()->routeIs('pembayaran.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-cash-coin" aria-hidden="true"></i>
                        <p>Pembayaran</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('komplain.index') }}" class="nav-link {{ request()->routeIs('komplain.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-flag" aria-hidden="true"></i>
                        <p>Klaim Garansi</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('poin.index') }}" class="nav-link {{ request()->routeIs('poin.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-award" aria-hidden="true"></i>
                        <p>Poin & Hadiah</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('pengambilan.index') }}" class="nav-link {{ request()->routeIs('pengambilan.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-box2-heart" aria-hidden="true"></i>
                        <p>Rak & Pengambilan</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('langganan.index') }}" class="nav-link {{ request()->routeIs('langganan.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-bag-heart" aria-hidden="true"></i>
                        <p>Paket Langganan</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('ulasan.index') }}" class="nav-link {{ request()->routeIs('ulasan.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-star" aria-hidden="true"></i>
                        <p>Ulasan</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('notifikasi.index') }}" class="nav-link {{ request()->routeIs('notifikasi.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-bell" aria-hidden="true"></i>
                        <p>Notifikasi</p>
                    </a>
                </li>

                @if (auth()->user()?->isStaff())
                    <li class="nav-item">
                        <a href="{{ route('jadwal.index') }}" class="nav-link {{ request()->routeIs('jadwal.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-calendar-week" aria-hidden="true"></i>
                            <p>Jadwal Harian</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('pengantaran.index') }}" class="nav-link {{ request()->routeIs('pengantaran.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-truck" aria-hidden="true"></i>
                            <p>Antar-Jemput</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('bahan.index') }}" class="nav-link {{ request()->routeIs('bahan.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-box-seam" aria-hidden="true"></i>
                            <p>Stok Bahan</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('mesin.index') }}" class="nav-link {{ request()->routeIs('mesin.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-cpu" aria-hidden="true"></i>
                            <p>Mesin & Siklus</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('shift.index') }}" class="nav-link {{ request()->routeIs('shift.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-clock-history" aria-hidden="true"></i>
                            <p>Shift Kasir</p>
                        </a>
                    </li>

                    <li class="nav-header">DATA MASTER</li>
                    <li class="nav-item {{ request()->routeIs('kategori.*', 'layanan.*', 'pewangi.*', 'pelanggan.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('kategori.*', 'layanan.*', 'pewangi.*', 'pelanggan.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-folder2-open" aria-hidden="true"></i>
                            <p>
                                Master Laundry
                                <i class="nav-arrow bi bi-chevron-right" aria-hidden="true"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('kategori.index') }}" class="nav-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-tags" aria-hidden="true"></i>
                                    <p>Kategori Layanan</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('layanan.index') }}" class="nav-link {{ request()->routeIs('layanan.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-basket2" aria-hidden="true"></i>
                                    <p>Layanan</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('pewangi.index') }}" class="nav-link {{ request()->routeIs('pewangi.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-droplet-half" aria-hidden="true"></i>
                                    <p>Pewangi</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('pelanggan.index') }}" class="nav-link {{ request()->routeIs('pelanggan.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-people" aria-hidden="true"></i>
                                    <p>Pelanggan</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-header">LAPORAN</li>
                    <li class="nav-item">
                        <a href="{{ route('laporan.index') }}" class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-file-earmark-pdf" aria-hidden="true"></i>
                            <p>Laporan & Ekspor</p>
                        </a>
                    </li>
                @endif

                <li class="nav-item">
                    <a href="{{ route('tracking.index') }}" class="nav-link {{ request()->routeIs('tracking.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-search" aria-hidden="true"></i>
                        <p>Lacak Cucian</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('estimasi.index') }}" class="nav-link {{ request()->routeIs('estimasi.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-calculator" aria-hidden="true"></i>
                        <p>Kalkulator Harga</p>
                    </a>
                </li>

                @if (auth()->user()?->isAdmin())
                    <li class="nav-header">SISTEM</li>
                    <li class="nav-item">
                        <a href="{{ route('performa.index') }}" class="nav-link {{ request()->routeIs('performa.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-graph-up-arrow" aria-hidden="true"></i>
                            <p>Performa Outlet</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('pengeluaran.index') }}" class="nav-link {{ request()->routeIs('pengeluaran.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-wallet2" aria-hidden="true"></i>
                            <p>Pengeluaran & Laba</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('aktivitas.index') }}" class="nav-link {{ request()->routeIs('aktivitas.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-journal-text" aria-hidden="true"></i>
                            <p>Log Aktivitas</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('promo.index') }}" class="nav-link {{ request()->routeIs('promo.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-ticket-perforated" aria-hidden="true"></i>
                            <p>Promo & Voucher</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-person-gear" aria-hidden="true"></i>
                            <p>Kelola Pengguna</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('pengaturan.edit') }}" class="nav-link {{ request()->routeIs('pengaturan.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-sliders" aria-hidden="true"></i>
                            <p>Profil Outlet</p>
                        </a>
                    </li>
                @endif
            </ul>
        </nav>
    </div>
</aside>
