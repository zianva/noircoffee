@extends('layouts.user')
@section('title', 'Riwayat Pesanan')

@section('content')

<style>
body {
    background:#efe9df !important;
    font-family: 'Poppins', sans-serif;
}

/* WRAPPER */
.history-wrap {
    max-width: 900px;
    margin: auto;
    padding: 2rem 1rem 4rem;
}

/* TITLE */
.history-title {
    font-weight: 800;
    font-size: 1.8rem;
    color:#2b1a17;
    margin-bottom: .3rem;
}

.history-sub {
    color:#7a6652;
    font-size:.9rem;
    margin-bottom:2rem;
}

/* TIMELINE */
.timeline {
    position: relative;
    padding-left: 32px;
}

.timeline::before {
    content:'';
    position:absolute;
    left:10px;
    top:0;
    bottom:0;
    width:2px;
    background:#cdbba7;
}

/* CARD */
.order-card {
    position: relative;
    background:#fff;
    border-radius:22px;
    padding:1.4rem 1.6rem;
    margin-bottom:2rem;
    box-shadow:0 14px 40px rgba(0,0,0,.18);
}

/* DOT */
.order-card::before {
    content:'';
    position:absolute;
    left:-32px;
    top:28px;
    width:14px;
    height:14px;
    border-radius:50%;
    background:#4a2c2a;
    border:3px solid #efe9df;
}

/* HEADER */
.order-head {
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:.6rem;
}

.order-code {
    font-weight:700;
    letter-spacing:.5px;
    color:#2e1b19;
}

.order-date {
    font-size:.75rem;
    color:#7a6652;
}

/* ITEM */
.order-item {
    display:flex;
    gap:14px;
    margin-top:1rem;
}

.order-item img {
    width:90px;
    height:90px;
    object-fit:cover;
    border-radius:14px;
    border:1px solid #d6c8b5;
}

.order-item-name {
    font-weight:600;
    font-size:.95rem;
    color:#2e1b19;
}

.order-item-sub {
    font-size:.8rem;
    color:#7a6652;
}

/* FOOTER */
.order-footer {
    margin-top:1rem;
    padding-top:1rem;
    border-top:1px dashed #d6c8b5;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.order-total {
    font-weight:800;
    color:#2e1b19;
}

.btn-receipt {
    background:#2e1b19;
    color:#fff;
    border:none;
    padding:8px 18px;
    border-radius:30px;
    font-size:.75rem;
    letter-spacing:.5px;
    transition:.3s;
}

.btn-receipt:hover {
    background:#1b100e;
}

/* EMPTY */
.empty-box {
    background:#fff;
    border-radius:26px;
    padding:3rem;
    text-align:center;
    box-shadow:0 20px 45px rgba(0,0,0,.2);
    color:#7a6652;
}
</style>

<div class="history-wrap">

    <div class="mb-4">
        <div class="history-title">Riwayat Pesanan</div>
        <div class="history-sub">Semua transaksi kopimu tersimpan rapi</div>
    </div>

    @if ($orders->isEmpty())
        <div class="empty-box">
            <i class="bi bi-receipt fs-1 d-block mb-3"></i>
            Belum ada transaksi
        </div>
    @else

    <div class="timeline">

        @foreach ($orders as $order)

        @php
            $first = $order->details->first();
        @endphp

        <div class="order-card">

            <div class="order-head">
                <div class="order-code">
                    ORDER #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
                </div>
                <div class="order-date">
                    {{ $order->created_at->timezone('Asia/Jakarta')->format('d M Y • H:i') }}
                </div>
            </div>

            @if($first)
                @php
                    $foto = $first->produk
                        ? 'storage/'.$first->produk->foto
                        : 'https://via.placeholder.com/100';
                @endphp

                <div class="order-item">
                    <img src="{{ asset($foto) }}">

                    <div class="flex-grow-1">
                        <div class="order-item-name">
                            {{ $first->produk->nama ?? 'Produk' }}
                        </div>
                        <div class="order-item-sub">
                            {{ $first->qty }} × Rp {{ number_format($first->harga_satuan,0,',','.') }}
                        </div>

                        @if($order->details->count() > 1)
                        <div class="order-item-sub mt-1">
                            +{{ $order->details->count() - 1 }} item lainnya
                        </div>
                        @endif
                    </div>
                </div>
            @endif

            <div class="order-footer">
                <div class="order-total">
                    Rp {{ number_format($order->total,0,',','.') }}
                </div>

                <a href="{{ route('user.struk', $order->id) }}" class="btn-receipt">
                    CETAK STRUK
                </a>
            </div>

        </div>

        @endforeach

    </div>
    @endif
</div>

@endsection
