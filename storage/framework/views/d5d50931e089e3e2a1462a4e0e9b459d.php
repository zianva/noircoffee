<?php $__env->startSection('content'); ?>

<style>
    body {
        background:#0f172a;
        font-family:'Poppins',sans-serif;
    }

    /* CENTER WRAPPER */
    .edit-wrapper {
        min-height:100vh;
        display:flex;
        align-items:center;
        justify-content:center;
        padding:2rem 1rem;
    }

    /* PANEL */
    .edit-panel {
        width:100%;
        max-width:520px;
        background:#ffffff;
        border-radius:26px;
        padding:2.4rem 2.2rem;
        box-shadow:0 30px 70px rgba(0,0,0,.45);
        position:relative;
        animation:fadeUp .45s ease;
    }

    @keyframes fadeUp {
        from {
            opacity:0;
            transform:translateY(30px);
        }
        to {
            opacity:1;
            transform:translateY(0);
        }
    }

    /* HEADER */
    .edit-header {
        margin-bottom:1.8rem;
    }

    .edit-header h3 {
        font-weight:800;
        color:#111827;
        margin-bottom:.2rem;
    }

    .edit-header small {
        color:#6b7280;
    }

    /* INPUT */
    .edit-panel label {
        font-weight:600;
        font-size:.85rem;
        color:#374151;
        margin-bottom:.3rem;
    }

    .edit-panel input {
        border-radius:16px;
        padding:12px 16px;
        border:1px solid #cbd5e1;
        font-size:.95rem;
    }

    .edit-panel input:focus {
        border-color:#111827;
        box-shadow:0 0 0 3px rgba(17,24,39,.18);
    }

    /* ACTION */
    .action-group {
        display:flex;
        gap:.8rem;
        margin-top:2rem;
    }

    .btn-save {
        flex:1;
        background:#111827;
        color:#fff;
        border:none;
        border-radius:30px;
        padding:12px;
        font-weight:700;
        letter-spacing:.3px;
    }

    .btn-save:hover {
        background:#020617;
    }

    .btn-cancel {
        flex:1;
        background:#e5e7eb;
        color:#374151;
        border:none;
        border-radius:30px;
        padding:12px;
        font-weight:600;
        text-align:center;
    }

    .btn-cancel:hover {
        background:#d1d5db;
    }

    /* DECOR */
    .edit-panel::before {
        content:'';
        position:absolute;
        inset:-2px;
        border-radius:28px;
        background:linear-gradient(135deg,#38bdf8,#6366f1,#ec4899);
        z-index:-1;
        opacity:.35;
        filter:blur(20px);
    }

</style>

<div class="edit-wrapper">

    <div class="edit-panel">

        
        <div class="edit-header">
            <h3>Edit Kategori</h3>
            <small>Perbarui nama kategori produk</small>
        </div>

        
        <form action="<?php echo e(route('admin.kategori.update',$kategori->id)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="mb-3">
                <label>Nama Kategori</label>
                <input type="text"
                       name="nama"
                       value="<?php echo e(old('nama',$kategori->nama)); ?>"
                       class="form-control"
                       placeholder="Masukkan nama kategori"
                       required>
            </div>

            <div class="action-group">
                <button class="btn-save">
                    Simpan Perubahan
                </button>

                <a href="<?php echo e(route('admin.kategori.index')); ?>"
                   class="btn-cancel">
                    Batal
                </a>
            </div>
        </form>

    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Kasir2-main\resources\views/admin/kategori/edit.blade.php ENDPATH**/ ?>