@extends('layouts.user')

@section('content')

<style>
    body {
        background: linear-gradient(180deg, #f4f1ec, #efe9df);
        font-family: 'Poppins', sans-serif;
        min-height: 100vh;
    }

    /* HERO */
    .hero {
        background: linear-gradient(135deg, #48252F, #2d1b1f);
        color: #E7D4BB;
        padding: 3rem 2rem;
        border-radius: 22px;
        margin-bottom: 2.5rem;
        box-shadow: 0 20px 40px rgba(0,0,0,.25);
        position: relative;
        overflow: hidden;
    }

    .hero::after {
        content: "";
        position: absolute;
        top: -50%;
        right: -30%;
        width: 400px;
        height: 400px;
        background: rgba(231,212,187,0.08);
        border-radius: 50%;
    }

    .hero h1 {
        font-size: 2.4rem;
        font-weight: 700;
    }

    .hero p {
        color: #e6d2b5;
        font-size: 1.05rem;
    }

    /* SEARCH */
    .search-box {
        background: rgba(255,255,255,0.85);
        backdrop-filter: blur(8px);
        border-radius: 18px;
        padding: 1.6rem;
        margin-bottom: 2.5rem;
        box-shadow: 0 10px 25px rgba(0,0,0,.12);
    }

    .search-input,
    .filter-select {
        border-radius: 14px;
        padding: 12px 14px;
        border: 1px solid #d2c4af;
        background: #fff;
    }

    /* GRID */
    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(270px, 1fr));
        gap: 2rem;
    }

    /* CARD */
    .product-card {
        background: #fff;
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 12px 28px rgba(0,0,0,.15);
        transition: .35s ease;
        position: relative;
    }

    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 25px 45px rgba(0,0,0,.25);
    }

    .product-image {
        height: 190px;
        position: relative;
        overflow: hidden;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: .4s ease;
    }

    .product-card:hover img {
        transform: scale(1.08);
    }

    /* BADGE */
    .badge-kategori {
        position: absolute;
        top: 14px;
        left: 14px;
        background: rgba(72,37,47,.9);
        color: #E7D4BB;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: .7rem;
        font-weight: 600;
    }

    .badge-stock {
        position: absolute;
        top: 14px;
        right: 14px;
        background: #b02a37;
        color: #fff;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: .7rem;
        font-weight: 600;
    }

    /* INFO */
    .product-info {
        padding: 1.4rem;
    }

    .product-name {
        font-size: 1.1rem;
        font-weight: 600;
        color: #2b1c1f;
        margin-bottom: 6px;
    }

    .product-price {
        font-size: 1.15rem;
        font-weight: 700;
        color: #48252F;
        margin-bottom: 14px;
    }

    /* BUTTON */
    .btn-coffee {
        background: linear-gradient(135deg, #48252F, #2b1c1f);
        color: #E7D4BB;
        border-radius: 16px;
        font-weight: 600;
        width: 100%;
        padding: 10px;
        transition: .3s;
    }

    .btn-coffee:hover {
        opacity: .9;
    }

    .btn-disabled {
        background: #e0e0e0;
        color: #777;
        border-radius: 16px;
    }

    /* EMPTY */
    .empty-state {
        grid-column: 1/-1;
        text-align: center;
        padding: 4rem;
        color: #48252F;
    }
</style>

<div class="container-fluid px-4">

    {{-- HERO --}}
    <div class="hero">
        <h1>Welcome Back ☕</h1>
        <p>Nikmati kopi pilihan terbaik, {{ Auth::user()->name }}</p>
    </div>

    {{-- SEARCH --}}
    <div class="search-box">
        <div class="row g-3">
            <div class="col-md-8">
                <input type="text" id="search" class="form-control search-input" placeholder="Cari kopi favoritmu...">
            </div>
            <div class="col-md-4">
                <select id="filterKategori" class="form-select filter-select">
                    <option value="">Semua Kategori</option>
                    @foreach($kategori as $k)
                        <option value="{{ $k->id }}">{{ $k->nama }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    {{-- PRODUK --}}
    <div class="product-grid">
        @forelse($produk as $item)
        <div class="produk-item" data-kategori="{{ $item->kategori_id }}">
            <div class="product-card">

                <div class="product-image">
                    <img src="{{ asset('storage/'.$item->foto) }}">

                    <div class="badge-kategori">{{ $item->kategori->nama }}</div>

                    @if($item->stock <= 0)
                        <div class="badge-stock">Habis</div>
                    @endif
                </div>

                <div class="product-info">
                    <div class="product-name">{{ $item->nama }}</div>
                    <div class="product-price">
                        Rp {{ number_format($item->harga,0,',','.') }}
                    </div>

                    @if($item->stock > 0)
                        <form action="{{ route('user.cart.add', $item->id) }}" method="POST">
                            @csrf
                            <button class="btn btn-coffee">
                                + Tambah ke Keranjang
                            </button>
                        </form>
                    @else
                        <button class="btn btn-disabled w-100" disabled>
                            Tidak Tersedia
                        </button>
                    @endif
                </div>

            </div>
        </div>
        @empty
        <div class="empty-state">
            <h5>Belum ada produk tersedia</h5>
        </div>
        @endforelse
    </div>

</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const search = document.getElementById('search');
    const filter = document.getElementById('filterKategori');

    function filterProduk() {
        let q = search.value.toLowerCase();
        let k = filter.value;

        document.querySelectorAll('.produk-item').forEach(item => {
            let matchText = item.textContent.toLowerCase().includes(q);
            let matchKategori = k === "" || item.dataset.kategori === k;
            item.style.display = (matchText && matchKategori) ? "" : "none";
        });
    }

    search.addEventListener('keyup', filterProduk);
    filter.addEventListener('change', filterProduk);
});
</script>

@endsection
