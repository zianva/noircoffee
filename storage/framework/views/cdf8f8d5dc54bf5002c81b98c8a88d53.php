<?php $__env->startSection('content'); ?>

<style>
    body {
        background: #f1f3f5;
        font-family: 'Poppins', sans-serif;
    }

    /* PAGE HEADER */
    .page-header {
        background: linear-gradient(135deg, #1e293b, #0f172a);
        color: #f8fafc;
        padding: 2rem 2.5rem;
        border-radius: 22px;
        margin-bottom: 2.5rem;
        box-shadow: 0 20px 40px rgba(0,0,0,.25);
    }

    .page-header h2 {
        font-weight: 700;
        margin-bottom: .2rem;
    }

    .page-header p {
        color: #cbd5e1;
        font-size: .95rem;
    }

    /* FILTER */
    .filter-box {
        background: #fff;
        border-radius: 18px;
        padding: 1.4rem;
        box-shadow: 0 10px 25px rgba(0,0,0,.1);
        margin-bottom: 2rem;
    }

    .filter-box select,
    .filter-box input {
        border-radius: 14px;
        padding: 10px 14px;
        border: 1px solid #cbd5e1;
        max-width: 200px;
    }

    /* ORDER CARD */
    .order-card {
        background: #fff;
        border-radius: 22px;
        box-shadow: 0 12px 30px rgba(0,0,0,.12);
        margin-bottom: 1.8rem;
        overflow: hidden;
    }

    .order-head {
        background: #f8fafc;
        padding: 1.2rem 1.6rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #e2e8f0;
    }

    .order-user {
        font-weight: 600;
        color: #0f172a;
    }

    .order-date {
        font-size: .8rem;
        color: #64748b;
    }

    .order-body {
        padding: 1.4rem 1.6rem;
    }

    .order-item {
        display: flex;
        justify-content: space-between;
        font-size: .9rem;
        padding: .4rem 0;
    }

    .order-item span {
        color: #475569;
    }

    .order-summary {
        background: #f8fafc;
        padding: 1rem 1.6rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid #e2e8f0;
    }

    .order-total {
        font-weight: 700;
        color: #0f172a;
    }

    .order-method {
        font-size: .8rem;
        color: #64748b;
    }

    /* EMPTY */
    .empty-box {
        background: #fff;
        padding: 3rem;
        border-radius: 22px;
        box-shadow: 0 12px 30px rgba(0,0,0,.12);
        text-align: center;
        color: #64748b;
    }
</style>

<div class="container-fluid px-4 py-3">

    
    <div class="page-header">
        <h2>Pesanan Masuk</h2>
        <p>Daftar pesanan pelanggan berdasarkan waktu & tanggal</p>
    </div>

    
    <form method="GET" class="filter-box d-flex flex-wrap gap-3 align-items-center">

        <select name="filter" class="form-select">
            <option value="">Semua</option>
            <option value="today" <?php echo e(request('filter') == 'today' ? 'selected' : ''); ?>>Hari Ini</option>
            <option value="yesterday" <?php echo e(request('filter') == 'yesterday' ? 'selected' : ''); ?>>Kemarin</option>
            <option value="date" <?php echo e(request('filter') == 'date' ? 'selected' : ''); ?>>Pilih Tanggal</option>
        </select>

        <input type="date"
               name="date"
               value="<?php echo e(request('date')); ?>"
               class="form-control">

        <button class="btn btn-primary px-4">
            Terapkan
        </button>
    </form>

    
    <?php if($orders->isEmpty()): ?>
        <div class="empty-box">
            Tidak ada pesanan ditemukan.
        </div>
    <?php else: ?>

        <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="order-card">

                <div class="order-head">
                    <div class="order-user">
                        <?php echo e($order->user->name); ?>

                    </div>
                    <div class="order-date">
                        <?php echo e($order->created_at->format('d M Y H:i')); ?>

                    </div>
                </div>

                <div class="order-body">
                    <?php $__currentLoopData = $order->details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="order-item">
                            <span>
                                <?php echo e(optional($detail->produk)->nama ?? 'Produk sudah dihapus'); ?>

                                (ID: <?php echo e($detail->produk_id); ?>)
                                — <?php echo e($detail->qty); ?> × Rp <?php echo e(number_format($detail->harga_satuan, 0, ',', '.')); ?>

                            </span>
                            <span>
                                Rp <?php echo e(number_format($detail->subtotal, 0, ',', '.')); ?>

                            </span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <div class="order-summary">
                    <div class="order-total">
                        Total: Rp <?php echo e(number_format($order->total, 0, ',', '.')); ?>

                    </div>
                    <div class="order-method">
                        Metode: <?php echo e($order->metode_pembayaran ?? 'Tidak ada'); ?>

                    </div>
                </div>

            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <?php endif; ?>

</div>


<script>
    const filterSelect = document.querySelector('select[name="filter"]');
    const dateInput = document.querySelector('input[name="date"]');

    function updateDateState() {
        if (filterSelect.value === 'date') {
            dateInput.disabled = false;
            dateInput.style.background = '#fff';
        } else {
            dateInput.disabled = true;
            dateInput.value = '';
            dateInput.style.background = '#e9ecef';
        }
    }

    filterSelect.addEventListener('change', updateDateState);
    updateDateState();
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Kasir2-main\resources\views/admin/pesanan/index.blade.php ENDPATH**/ ?>