<?php $__env->startSection('content'); ?>

<style>
    body {
        background:#f1f3f5;
        font-family:'Poppins',sans-serif;
    }

    /* WRAPPER */
    .kategori-wrapper {
        max-width:1100px;
        margin:auto;
        padding:2rem 1rem;
    }

    /* HEADER */
    .kategori-header {
        background:linear-gradient(135deg,#111827,#1f2937);
        color:#f9fafb;
        padding:2rem 2.5rem;
        border-radius:22px;
        margin-bottom:2rem;
        box-shadow:0 20px 45px rgba(0,0,0,.35);
    }

    .kategori-header h3 {
        font-weight:800;
        margin-bottom:.2rem;
    }

    .kategori-header small {
        color:#d1d5db;
    }

    /* LAYOUT */
    .kategori-layout {
        display:grid;
        grid-template-columns: 360px 1fr;
        gap:2rem;
    }

    /* FORM */
    .kategori-form {
        background:#fff;
        border-radius:22px;
        padding:1.6rem;
        box-shadow:0 14px 35px rgba(0,0,0,.15);
        border:1px solid #e5e7eb;
        height:fit-content;
    }

    .kategori-form label {
        font-weight:600;
        font-size:.85rem;
        color:#374151;
        margin-bottom:.3rem;
    }

    .kategori-form input {
        border-radius:14px;
        padding:10px 14px;
        border:1px solid #cbd5e1;
    }

    .kategori-form input:focus {
        border-color:#111827;
        box-shadow:0 0 0 2px rgba(17,24,39,.15);
    }

    .btn-add {
        background:#111827;
        color:#fff;
        border-radius:30px;
        padding:10px;
        font-weight:600;
        border:none;
        width:100%;
        margin-top:1rem;
    }

    /* GRID */
    .kategori-grid {
        display:grid;
        grid-template-columns:repeat(auto-fill,minmax(220px,1fr));
        gap:1.4rem;
    }

    /* CARD */
    .kategori-card {
        background:#fff;
        border-radius:20px;
        padding:1.4rem;
        box-shadow:0 12px 30px rgba(0,0,0,.14);
        border:1px solid #e5e7eb;
        transition:.25s;
        position:relative;
    }

    .kategori-card:hover {
        transform:translateY(-6px);
        box-shadow:0 20px 40px rgba(0,0,0,.22);
    }

    .kategori-name {
        font-weight:700;
        color:#111827;
        font-size:1rem;
    }

    .kategori-id {
        font-size:.75rem;
        color:#6b7280;
        margin-bottom:.6rem;
    }

    /* ACTION */
    .kategori-action {
        display:flex;
        gap:.4rem;
        margin-top:1rem;
    }

    .btn-edit {
        flex:1;
        background:#facc15;
        border:none;
        border-radius:14px;
        font-size:.75rem;
        font-weight:600;
        padding:6px;
    }

    .btn-delete {
        flex:1;
        background:#ef4444;
        border:none;
        color:#fff;
        border-radius:14px;
        font-size:.75rem;
        font-weight:600;
        padding:6px;
    }

    /* EMPTY */
    .empty-box {
        background:#fff;
        border-radius:26px;
        padding:3rem;
        text-align:center;
        box-shadow:0 20px 45px rgba(0,0,0,.2);
        color:#6b7280;
    }

    @media(max-width:900px){
        .kategori-layout {
            grid-template-columns:1fr;
        }
    }
</style>

<div class="kategori-wrapper">

    
    <div class="kategori-header">
        <h3>Manajemen Kategori</h3>
        <small>Atur dan kelola kategori produk</small>
    </div>

    <div class="kategori-layout">

        
        <div class="kategori-form">
            <form action="<?php echo e(route('admin.kategori.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>

                <label>Nama Kategori</label>
                <input type="text" name="nama" class="form-control" placeholder="Contoh: Espresso" required>

                <button class="btn-add">
                    + Tambah Kategori
                </button>
            </form>
        </div>

        
        <div>

            <?php if($kategori->isEmpty()): ?>
                <div class="empty-box">
                    Belum ada kategori
                </div>
            <?php else: ?>

            <div class="kategori-grid">

                <?php $__currentLoopData = $kategori; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                <div class="kategori-card">

                    <div class="kategori-id">
                        ID #<?php echo e($item->id); ?>

                    </div>

                    <div class="kategori-name">
                        <?php echo e($item->nama); ?>

                    </div>

                    <div class="kategori-action">
                        <a href="<?php echo e(route('admin.kategori.edit',$item->id)); ?>"
                           class="btn-edit">
                            Edit
                        </a>

                        <form action="<?php echo e(route('admin.kategori.destroy',$item->id)); ?>"
                              method="POST"
                              onsubmit="return confirm('Hapus kategori ini?')">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button class="btn-delete">
                                Hapus
                            </button>
                        </form>
                    </div>

                </div>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </div>

            <div class="mt-4">
                <?php echo e($kategori->links()); ?>

            </div>

            <?php endif; ?>
        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Kasir2-main\resources\views/admin/kategori/index.blade.php ENDPATH**/ ?>