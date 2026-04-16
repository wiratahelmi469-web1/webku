<?php
include_once 'koneksi.php';
include_once 'models/Jenis.php';

$obj_jenis = new Jenis();
$rs = $obj_jenis->index();

$ar_judul = ['NO', 'NAMA JENIS', 'AKSI'];
?>

<!-- CDN ICON -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<h3>Daftar Jenis Produk</h3>

<a href="index.php?hal=jenis_form" class="btn btn-primary mb-2">Tambah</a>

<table class="table table-striped">
    <thead>
        <tr>
            <?php foreach ($ar_judul as $jdl): ?>
                <th><?= $jdl ?></th>
            <?php endforeach; ?>
        </tr>
    </thead>

    <tbody>
        <?php $no = 1; foreach ($rs as $jenis): ?>
        <tr>
            <td><?= $no ?></td>
            <td><?= $jenis['nama'] ?></td>

            <td>
                <form method="POST" action="controller/jenis.php" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $jenis['id'] ?>">

                    <button type="submit" name="proses" value="hapus"
                        onclick="return confirm('Yakin mau hapus data ini?')"
                        style="border:none; background:none; cursor:pointer;">
                        
                        <i class="fa-solid fa-trash" style="color:red;"></i>
                    </button>
                </form>
            </td>
        </tr>
        <?php $no++; endforeach; ?>
    </tbody>
</table>