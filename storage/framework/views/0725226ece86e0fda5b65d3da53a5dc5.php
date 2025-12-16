<?php $__env->startSection('content'); ?>

<style>
    body {
        background:#f1f3f5;
        font-family:'Poppins',sans-serif;
    }

    /* WRAPPER */
    .edit-wrapper {
        max-width:1100px;
        margin:auto;
        padding:2rem 1rem;
    }

    /* HEADER */
    .edit-header {
        background:linear-gradient(135deg,#0f172a,#1e293b);
        color:#f8fafc;
        padding:2rem 2.5rem;
        border-radius:22px;
        margin-bottom:2rem;
        box-shadow:0 20px 45px rgba(0,0,0,.35);
    }

    .edit-header h3 {
        font-weight:800;
        margin-bottom:.2rem;
    }

    .edit-header small {
        color:#cbd5e1;
    }

    /* CARD */
    .edit-card {
        background:#fff;
        border-radius:22px;
        box-shadow:0 14px 35px rgba(0,0,0,.15);
        border:1px solid #e5e7eb;
        overflow:hidden;
    }

    .edit-body {
        padding:2rem;
    }

    label {
        font-weight:600;
        font-size:.85rem;
        color:#334155;
        margin-bottom:.25rem;
    }

    .form-control,
    .form-select {
        border-radius:14px;
        padding:10px 14px;
        border:1px solid #cbd5e1;
    }

    .form-control:focus,
    .form-select:focus {
        border-color:#0f172a;
        box-shadow:0 0 0 2px rgba(15,23,42,.15);
    }

    /* IMAGE PREVIEW */
    .image-preview {
        background:#f8fafc;
        border-radius:18px;
        border:2px dashed #cbd5e1;
        height:100%;
        display:flex;
        align-items:center;
        justify-content:center;
        flex-direction:column;
        padding:1rem;
        text-align:center;
    }

    .image-preview img {
        max-width:100%;
        max-height:220px;
        border-radius:16px;
        margin-bottom:12px;
        box-shadow:0 10px 25px rgba(0,0,0,.2);
    }

    .image-preview span {
        font-size:.8rem;
        color:#64748b;
    }

    /* ACTION */
    .action-bar {
        margin-top:2rem;
        display:flex;
        gap:1rem;
        justify-content:flex-end;
    }

    .btn-save {
        background:#0f172a;
        color:#fff;
        border-radius:30px;
        padding:10px 26px;
        font-weight:600;
        border:none;
        transition:.3s;
    }

    .btn-save:hover {
        background:#020617;
    }

    .btn-back {
        background:#e5e7eb;
        color:#1e293b;
        border-radius:30px;
        padding:10px 22px;
        font-weight:600;
        border:none;
    }
</style>

<div class="edit-wrapper">

    
    <div class="edit-header">
        <h3>Edit Produk</h3>
        <small>Ubah detail produk secara presisi</small>
    </div>

    <form action="<?php echo e(route('admin.produk.update', $produk->id)); ?>" 
          method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="edit-card">
            <div class="edit-body">

                <div class="row g-4">

                    
                    <div class="col-md-7">

                        <div class="mb-3">
                            <label>Nama Produk</label>
                            <input type="text" name="nama"
                                   class="form-control"
                                   value="<?php echo e(old('nama',$produk->nama)); ?>" required>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label>Harga</label>
                                <input type="number" name="harga"
                                       class="form-control"
                                       value="<?php echo e(old('harga',$produk->harga)); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label>Stok</label>
                                <input type="number" name="stock"
                                       class="form-control"
                                       value="<?php echo e(old('stock',$produk->stock)); ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label>Kategori</label>
                            <select name="kategori_id" class="form-select" required>
                                <?php $__currentLoopData = $kategori; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($k->id); ?>"
                                        <?php echo e((string)old('kategori_id',$produk->kategori_id)===(string)$k->id?'selected':''); ?>>
                                        <?php echo e($k->nama); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi"
                                      class="form-control"
                                      rows="4"
                                      required><?php echo e(old('deskripsi',$produk->deskripsi)); ?></textarea>
                        </div>

                    </div>

                    
                    <div class="col-md-5">

                        <label>Preview Foto Produk</label>

                        <div class="image-preview">
                            <?php if($produk->foto): ?>
                                <img src="<?php echo e(asset('storage/'.$produk->foto)); ?>">
                            <?php else: ?>
                                <span>Tidak ada foto</span>
                            <?php endif; ?>

                            <input type="file" name="foto" class="form-control mt-2">
                            <span>Biarkan kosong jika tidak diganti</span>
                        </div>

                    </div>

                </div>

                
                <div class="action-bar">
                    <a href="<?php echo e(route('admin.produk.index')); ?>" class="btn-back">
                        Kembali
                    </a>
                    <button class="btn-save">
                        Simpan Perubahan
                    </button>
                </div>

            </div>
        </div>
    </form>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Kasir2-main\resources\views/admin/produk/edit.blade.php ENDPATH**/ ?>