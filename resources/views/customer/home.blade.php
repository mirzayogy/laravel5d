
@extends('layouts.customer.app')

@section('title', 'Beranda - E-Commerce')

@section('content')

<style>
    .welcome-banner {
        background: linear-gradient(120deg, #dbeafe, #eff6ff);
        padding: 35px;
        border-radius: 14px;
        margin-bottom: 35px;
    }

    .welcome-banner h1 {
        font-size: 28px;
        margin-bottom: 10px;
        color: #1e3a8a;
    }

    .welcome-banner p {
        color: #475569;
    }

    .section-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 22px;
    }

    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
        gap: 22px;
    }

    .product-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        transition: .2s;
    }

    .product-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(0,0,0,.07);
    }

    .product-image {
        width: 100%;
        height: 190px;
        object-fit: contain;
        padding: 12px;
        background: #fff;
    }

    .no-image {
        height: 190px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f1f5f9;
        color: #64748b;
        font-size: 13px;
    }

    .product-info {
        padding: 16px;
    }

    .product-name {
        font-size: 16px;
        margin-bottom: 8px;
        color: #1e293b;
    }

    .product-category {
        font-size: 13px;
        color: #64748b;
        margin-bottom: 12px;
    }

    .product-price {
        font-size: 18px;
        font-weight: bold;
        color: #2563eb;
        margin-bottom: 8px;
    }

    .product-stock {
        font-size: 13px;
        color: #64748b;
        margin-bottom: 15px;
    }

    .cart-button {
        display: block;
        width: 100%;
        padding: 11px;
        border: none;
        border-radius: 7px;
        background: #2563eb;
        color: white;
        cursor: pointer;
        font-size: 14px;
    }

    .cart-button:hover {
        background: #1d4ed8;
    }

    @media(max-width: 600px) {
        .welcome-banner {
            padding: 22px;
        }

        .welcome-banner h1 {
            font-size: 23px;
        }
    }
</style>

<div class="welcome-banner">
    <h1>Selamat Datang, {{ Auth::user()->name }}!</h1>
    <p>
        Temukan berbagai produk kebutuhan Anda dengan mudah dan praktis.
    </p>
</div>

<div class="section-heading">
    <div>
        <h2>Produk Tersedia</h2>
        <p style="color:#64748b; font-size:14px; margin-top:5px;">
            Temukan produk pilihan Anda.
        </p>
    </div>
</div>

<div class="product-grid">

    @forelse($products as $product)

        <div class="product-card">

            @if($product->image)
                <img
                    src="{{ asset('storage/'.$product->image) }}"
                    alt="{{ $product->name }}"
                    class="product-image">
            @else
                <div class="no-image">
                    Gambar belum tersedia
                </div>
            @endif

            <div class="product-info">

                <h3 class="product-name">
                    {{ $product->name }}
                </h3>

                <p class="product-category">
                    {{ $product->category->name ?? 'Tanpa kategori' }}
                </p>

                <p class="product-price">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </p>

                <p class="product-stock">
                    Stok tersedia: {{ $product->stock }}
                </p>

                <button type="button" class="cart-button" disabled
                        title="Fitur keranjang akan dihubungkan pada tahap berikutnya">
                    <i class="bi bi-cart-plus"></i>
                    Tambah ke Keranjang
                </button>

            </div>
        </div>

    @empty

        <p>Belum ada produk yang tersedia.</p>

    @endforelse

</div>

@endsection
