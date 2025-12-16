<?php $__env->startSection('title', 'Keranjang Belanja'); ?>

<?php $__env->startSection('content'); ?>

<?php if(session('error')): ?>
<div class="alert alert-warning rounded-4 shadow-sm">
    <?php echo e(session('error')); ?>

</div>
<?php endif; ?>

<style>
    body {
        background: #f4f1ec !important;
        font-family: 'Poppins', sans-serif;
    }

    /* PAGE HEADER */
    .cart-header {
        background: linear-gradient(135deg, #3b1f1f, #1f1211);
        color: #f5e8d8;
        padding: 2rem 2.5rem;
        border-radius: 22px;
        margin-bottom: 2rem;
        box-shadow: 0 18px 40px rgba(0,0,0,.35);
    }

    .cart-header h4 {
        font-weight: 700;
        margin-bottom: .2rem;
    }

    .cart-header p {
        font-size: .9rem;
        color: #d8c9b3;
    }

    /* CART ITEM */
    .cart-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 1.3rem;
        display: flex;
        gap: 18px;
        align-items: center;
        box-shadow: 0 10px 30px rgba(0,0,0,.12);
        border: 1px solid #e5dccd;
        margin-bottom: 1.4rem;
    }

    .cart-img {
        width: 110px;
        height: 110px;
        border-radius: 14px;
        object-fit: cover;
        border: 1px solid #e5dccd;
    }

    .cart-info {
        flex: 1;
    }

    .cart-info h6 {
        font-weight: 600;
        color: #2e1b19;
        margin-bottom: 4px;
    }

    .cart-info small {
        color: #7a6652;
    }

    /* QTY */
    .qty-box {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: #f6f2ea;
        padding: 6px 14px;
        border-radius: 12px;
        border: 1px solid #d6c8b5;
        margin-top: 10px;
    }

    .qty-btn {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        border: 1px solid #c7b299;
        background: #ffffff;
        color: #4a2c2a;
        font-weight: bold;
        transition: .2s;
    }

    .qty-btn:hover {
        background: #4a2c2a;
        color: #ffffff;
    }

    /* RIGHT */
    .cart-right {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        align-items: flex-end;
        height: 110px;
    }

    .item-total {
        font-weight: 700;
        color: #4a2c2a;
        font-size: 1rem;
    }

    .btn-remove {
        background: #8b3a3a;
        border: none;
        color: #fff;
        border-radius: 10px;
        padding: 6px 10px;
    }

    .btn-remove:hover {
        background: #6f2c2c;
    }

    /* SUMMARY */
    .summary-box {
        background: #ffffff;
        border-radius: 22px;
        padding: 1.6rem 2rem;
        margin-top: 2rem;
        box-shadow: 0 12px 35px rgba(0,0,0,.18);
        display: flex;
        justify-content: space-between;
        align-items: center;
        border: 1px solid #e5dccd;
    }

    .summary-box h5 {
        font-weight: 700;
        color: #2e1b19;
        margin: 0;
    }

    .btn-checkout {
        background: linear-gradient(135deg, #4a2c2a, #2e1b19);
        border: none;
        color: #f5e8d8;
        padding: 12px 28px;
        border-radius: 30px;
        font-weight: 600;
        font-size: 1rem;
        box-shadow: 0 10px 25px rgba(0,0,0,.35);
    }

    .btn-checkout:hover {
        background: linear-gradient(135deg, #2e1b19, #1a0f0e);
        color: #fff;
    }

    /* EMPTY */
    .empty-cart {
        background: #ffffff;
        border-radius: 24px;
        padding: 3rem;
        text-align: center;
        box-shadow: 0 12px 30px rgba(0,0,0,.15);
        color: #7a6652;
    }
</style>

<div class="container py-4">

    
    <div class="cart-header">
        <h4>Keranjang Belanja</h4>
        <p>Periksa pesanan sebelum melanjutkan pembayaran</p>
    </div>

    <?php if(empty($cart) || count($cart) === 0): ?>

        <div class="empty-cart">
            <i class="bi bi-cart-x fs-1 d-block mb-3"></i>
            Keranjang kamu masih kosong.
        </div>

    <?php else: ?>

        
        <?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="cart-card">

            <img src="<?php echo e(asset('storage/'.$item['foto'])); ?>" class="cart-img">

            <div class="cart-info">
                <h6><?php echo e($item['nama']); ?></h6>
                <small>Rp <?php echo e(number_format($item['harga'], 0, ',', '.')); ?></small>

                <div class="qty-box">
                    <form action="<?php echo e(route('user.cart.update', $id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="action" value="minus">
                        <button class="qty-btn">−</button>
                    </form>

                    <strong><?php echo e($item['qty']); ?></strong>

                    <form action="<?php echo e(route('user.cart.update', $id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="action" value="plus">
                        <button class="qty-btn">+</button>
                    </form>
                </div>
            </div>

            <div class="cart-right">
                <div class="item-total">
                    Rp <?php echo e(number_format($item['harga'] * $item['qty'], 0, ',', '.')); ?>

                </div>

                <form action="<?php echo e(route('user.cart.remove', $id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <button class="btn-remove">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
            </div>

        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        
        <div class="summary-box">
            <h5>
                Total Bayar:
                Rp <?php echo e(number_format(collect($cart)->sum(fn($c) => $c['harga'] * $c['qty']), 0, ',', '.')); ?>

            </h5>

            <form action="<?php echo e(route('user.checkout')); ?>" method="GET">
                <button class="btn-checkout">
                    <i class="bi bi-credit-card me-1"></i>
                    Checkout
                </button>
            </form>
        </div>

    <?php endif; ?>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Kasir2-main\resources\views/user/cart.blade.php ENDPATH**/ ?>