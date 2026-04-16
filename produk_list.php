<?php
include_once 'koneksi.php';
include_once 'models/Produk.php';

$ar_judul = ['NO', 'KODE', 'NAMA', 'KATEGORI', 'KONDISI', 'HARGA', 'STOK', 'FOTO'];

$obj_produk = new Produk();
$rs = $obj_produk->index();
?>

<!-- CDN Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<h3>Daftar Produk</h3>

<a href="index.php?hal=produk_form" class="btn btn-primary">Tambah</a>

<table class="table table-striped">
    <thead>
        <tr>
            <?php foreach ($ar_judul as $jdl): ?>
                <th><?= $jdl ?></th>
            <?php endforeach; ?>
        </tr>
    </thead>

    <tbody>
        <?php $no = 1; foreach ($rs as $produk): ?>
        <tr>
            <td><?= $no ?></td>
            <td><?= $produk['kode'] ?></td>
            <td><?= $produk['nama'] ?></td>
            <td><?= $produk['kategori'] ?></td>
            <td><?= $produk['kondisi'] ?></td>
            <td>Rp. <?= number_format($produk['harga'], 0, ',', '.') ?></td>
            <td><?= $produk['stok'] ?></td>

            <td width="15%">
                <img src="img/<?= !empty($produk['foto']) ? $produk['foto'] : 'nophoto.jpg' ?>" width="50%">
            </td>

            <td>
                <form method="POST" action="controller/produk.php">
                    <a href="index.php?hal=produk_detail&id=<?= $produk['id'] ?>"
                        title="Detail Produk" class="btn btn-info btn-sm">
                            <i class="bi bi-eye"></i>
                    </a>
                    <a href="index.php?hal=produk_form&id=<?= $produk['id'] ?>"
                        title="Ubah Produk" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i>
                    </a>
                    <button type="submit" title="Hapus Produk"
                        class="btn btn-danger btn-sm" name="proses"
                        value="hapus" onclick="return confirm('Anda Yakin diHapus?')">
                            <i class="bi bi-trash"></i>
                    </button>
                    <input type="hidden" name="id" value="<?= $produk['id'] ?>" />
                </form>
            </td>

        </tr>
        <?php $no++; endforeach; ?>
    </tbody>
</table>