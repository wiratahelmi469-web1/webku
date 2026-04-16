<?php
include_once 'koneksi.php';
include_once 'models/Produk.php';

$id = isset($_REQUEST['id']) ? (int)$_REQUEST['id'] : 0; // tangkap request produk id di URL
$model = new Produk(); // ciptakan obj dari class Produk
$rs = $model->getProduk($id); // panggil fungsi u/ mendetailkan produk
?>
<div class="card mb-3">
 <div class="row g-0">
  <div class="col-md-4">
   <?php if (!empty($rs['foto'])): ?>
    <img src="img/<?= htmlspecialchars($rs['foto']) ?>" class="img-fluid rounded-start" alt="<?= htmlspecialchars($rs['nama'] ?? 'Foto produk') ?>" />
   <?php else: ?>
    <img src="img/nophoto.jpg" class="img-fluid rounded-start" alt="No photo" />
   <?php endif; ?>
  </div>
  <div class="col-md-8">
   <div class="card-body">
    <h5 class="card-title"><?= htmlspecialchars($rs['nama'] ?? '') ?></h5>
    <p class="card-text">
     Jenis Produk: <?= htmlspecialchars($rs['kategori'] ?? '') ?> <br/>
     Kode Produk: <?= htmlspecialchars($rs['kode'] ?? '') ?> <br/>
     Kondisi Produk: <?= htmlspecialchars($rs['kondisi'] ?? '') ?> <br/>
     Harga Produk: Rp. <?= number_format($rs['harga'] ?? 0, 0, ',', '.') ?> <br/>
     Stok Produk: <?= htmlspecialchars($rs['stok'] ?? '') ?> <br/>
    </p>
    <p class="card-text">
     <a href="index.php?hal=produk_list" class="btn btn-primary">Kembali</a>
    </p>
   </div>
  </div>
 </div>
</div>