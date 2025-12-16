<?php $__env->startSection('content'); ?>

<style>
    body {
        background: #f1f3f5;
        font-family: 'Poppins', sans-serif;
    }

    /* PAGE HEADER */
    .admin-header {
        background: linear-gradient(135deg, #1e293b, #0f172a);
        color: #f8fafc;
        padding: 2.5rem 2rem;
        border-radius: 22px;
        margin-bottom: 2.5rem;
        box-shadow: 0 20px 40px rgba(0,0,0,.25);
    }

    .admin-header h2 {
        font-weight: 700;
        margin-bottom: .3rem;
    }

    .admin-header p {
        color: #cbd5e1;
        font-size: .95rem;
    }

    /* STAT CARD */
    .stat-card {
        background: #fff;
        border-radius: 22px;
        padding: 1.8rem;
        box-shadow: 0 14px 30px rgba(0,0,0,.12);
        position: relative;
        overflow: hidden;
        transition: .3s ease;
    }

    .stat-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 24px 45px rgba(0,0,0,.2);
    }

    .stat-card::after {
        content: "";
        position: absolute;
        width: 120px;
        height: 120px;
        right: -40px;
        top: -40px;
        border-radius: 50%;
        opacity: .15;
    }

    .stat-primary::after {
        background: #2563eb;
    }

    .stat-success::after {
        background: #16a34a;
    }

    .stat-warning::after {
        background: #f59e0b;
    }

    .stat-label {
        font-size: .85rem;
        color: #64748b;
        margin-bottom: .3rem;
    }

    .stat-value {
        font-size: 2.1rem;
        font-weight: 700;
        color: #0f172a;
    }

    /* SEARCH PANEL */
    .search-panel {
        background: #ffffff;
        border-radius: 22px;
        padding: 1.6rem;
        margin-top: 2.5rem;
        box-shadow: 0 12px 25px rgba(0,0,0,.1);
        position: relative;
    }

    .search-panel input {
        border-radius: 14px;
        padding: 12px 16px;
        border: 1px solid #cbd5e1;
    }

    .search-result {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: #fff;
        border-radius: 18px;
        margin-top: .6rem;
        box-shadow: 0 20px 40px rgba(0,0,0,.18);
        display: none;
        z-index: 20;
    }

    .search-result ul {
        margin: 0;
        padding: .6rem;
    }

    .search-result li {
        border-radius: 12px;
        cursor: pointer;
    }

    .search-result li:hover {
        background: #f1f5f9;
    }
</style>

<div class="container-fluid px-4 py-3">

    
    <div class="admin-header">
        <h2>Dashboard Admin</h2>
        <p>Ringkasan data & aktivitas sistem hari ini</p>
    </div>

    
    <div class="row g-4">

        <div class="col-md-4">
            <div class="stat-card stat-primary">
                <div class="stat-label">Total Produk</div>
                <div class="stat-value">
                    <?php echo e($totalProduk); ?>

                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card stat-success">
                <div class="stat-label">Pesanan Masuk</div>
                <div class="stat-value">
                    <?php echo e($totalPesanan); ?>

                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card stat-warning">
                <div class="stat-label">Transaksi Hari Ini</div>
                <div class="stat-value">
                    Rp <?php echo e(number_format($transaksiHariIni, 0, ',', '.')); ?>

                </div>
            </div>
        </div>

    </div>

    
    <div class="search-panel mt-5">
        <input type="text" id="search" class="form-control" placeholder="Cari produk / pesanan...">

        <div class="search-result" id="searchResult">
            <ul class="list-group list-group-flush" id="resultList"></ul>
        </div>
    </div>

</div>

<!-- AJAX Script (TIDAK DIUBAH) -->
<script>
    document.getElementById('search').addEventListener('keyup', function() {
        let q = this.value;

        if (q.length < 2) {
            document.getElementById('searchResult').style.display = "none";
            return;
        }

        let dummy = [
            "Produk: Arabica Blend",
            "Produk: Espresso Roast",
            "Pesanan #INV00001",
            "Pesanan #INV00002",
        ];

        let list = document.getElementById('resultList');
        list.innerHTML = "";

        dummy.forEach(item => {
            let li = document.createElement('li');
            li.className = "list-group-item";
            li.textContent = item;
            list.appendChild(li);
        });

        document.getElementById('searchResult').style.display = "block";
    });
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Kasir2-main\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>