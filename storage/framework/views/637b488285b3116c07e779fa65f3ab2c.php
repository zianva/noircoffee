<?php $__env->startSection('content'); ?>

<style>
    body {
        background: #f1f3f5;
        font-family: 'Poppins', sans-serif;
    }

    /* PAGE TITLE */
    .page-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 1.5rem;
    }

    /* CARD */
    .card-modern {
        border: none;
        border-radius: 22px;
        box-shadow: 0 15px 35px rgba(0,0,0,.12);
        overflow: hidden;
        margin-bottom: 2rem;
    }

    .card-modern .card-header {
        background: linear-gradient(135deg, #1e293b, #0f172a);
        color: #f8fafc;
        font-weight: 600;
        padding: 1.2rem 1.6rem;
    }

    .card-modern .card-body {
        padding: 1.6rem;
    }

    /* FORM */
    label {
        font-size: .85rem;
        font-weight: 600;
        color: #475569;
        margin-bottom: .3rem;
    }

    .form-control,
    .form-select {
        border-radius: 14px;
        padding: 10px 14px;
        border: 1px solid #cbd5e1;
    }

    /* SEARCH */
    .search-box {
        background: #fff;
        border-radius: 18px;
        padding: 1.2rem 1.6rem;
        box-shadow: 0 10px 25px rgba(0,0,0,.1);
        margin-bottom: 2rem;
    }

    /* TABLE */
    table {
        border-collapse: separate;
        border-spacing: 0 10px;
    }

    table thead th {
        border: none;
        font-size: .8rem;
        text-transform: uppercase;
        color: #64748b;
    }

    table tbody tr {
        background: #fff;
        box-shadow: 0 6px 18px rgba(0,0,0,.08);
        border-radius: 14px;
    }

    table tbody td {
        border: none;
        vertical-align: middle;
        padding: 14px;
    }

    table tbody tr td:first-child {
        border-radius: 14px 0 0 14px;
    }

    table tbody tr td:last-child {
        border-radius: 0 14px 14px 0;
    }

    /* BUTTON */
    .btn-add {
        background: linear-gradient(135deg, #2563eb, #1e40af);
        border: none;
        border-radius: 14px;
        font-weight: 600;
        padding: 8px 18px;
    }

    .btn-warning {
        border-radius: 12px;
        font-size: .8rem;
    }

    .btn-danger {
        border-radius: 12px;
        font-size: .8rem;
    }

    img.product-thumb {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 12px;
    }
</style>

<div class="container-fluid px-4 py-3">

    
    <div class="page-title">Kelola Produk</div>

    
    <div class="search-box">
        <input type="text" id="search" class="form-control" placeholder="Cari produk berdasarkan nama, kategori, harga...">
    </div>

    
    <div class="card-modern">
        <div class="card-header">
            Tambah Produk Baru
        </div>
        <div class="card-body">
            <form action="<?php echo e(route('admin.produk.store')); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>

                <div class="row g-4">
                    <div class="col-md-6">
                        <label>Nama Produk</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>

                    <div class="col-md-3">
                        <label>Harga</label>
                        <input type="number" name="harga" class="form-control" required>
                    </div>

                    <div class="col-md-3">
                        <label>Stok</label>
                        <input type="number" name="stock" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label>Kategori</label>
                        <select name="kategori_id" class="form-select" required>
                            <option value="" disabled selected>Pilih kategori</option>
                            <?php $__currentLoopData = $kategori; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($k->id); ?>"><?php echo e($k->nama); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label>Foto Produk</label>
                        <input type="file" name="foto" class="form-control" required>
                    </div>

                    <div class="col-12">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
                    </div>

                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-add text-white">
                            + Tambah Produk
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>

    
    <div class="card-modern">
        <div class="card-header">
            Daftar Produk
        </div>

        <div class="card-body table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Deskripsi</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody id="produkList">
                    <?php $__empty_1 = true; $__currentLoopData = $produk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <?php if($item->foto): ?>
                                <img src="<?php echo e(asset('storage/'.$item->foto)); ?>" class="product-thumb">
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td class="fw-semibold"><?php echo e($item->nama); ?></td>
                        <td><?php echo e($item->kategori->nama ?? '-'); ?></td>
                        <td>Rp <?php echo e(number_format($item->harga,0,',','.')); ?></td>
                        <td><?php echo e($item->stock); ?></td>
                        <td><?php echo e($item->deskripsi); ?></td>
                        <td class="text-end">
                            <a href="<?php echo e(route('admin.produk.edit', $item->id)); ?>"
                               class="btn btn-warning btn-sm mb-1">
                                Edit
                            </a>

                            <form action="<?php echo e(route('admin.produk.destroy', $item->id)); ?>"
                                  method="POST"
                                  style="display:inline-block"
                                  onsubmit="return confirm('Hapus produk ini?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button class="btn btn-danger btn-sm mb-1">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            Belum ada produk
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <?php echo e($produk->links()); ?>

        </div>
    </div>

</div>


<script>
document.getElementById('search').addEventListener('keyup', function() {
    let query = this.value.toLowerCase();
    let rows = document.querySelectorAll('#produkList tr');

    rows.forEach(row => {
        let text = row.textContent.toLowerCase();
        row.style.display = text.includes(query) ? '' : 'none';
    });
});
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Kasir2-main\resources\views/admin/produk/index.blade.php ENDPATH**/ ?>