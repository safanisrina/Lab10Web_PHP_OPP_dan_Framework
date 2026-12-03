
<?php

$barang = $db->getAllBarang();

?>

<div class="page-heading">
    <div>
        <h2>Daftar Data Barang</h2>
        <p>Kelola dan pantau semua inventaris barang kamu.</p>
    </div>

    <a href="/Lab10Web/barang/tambah" class="btn btn-primary">
        + Tambah Barang
    </a>
</div>

<div class="table-card">

    <div class="table-heading">
        <h3>Data Inventaris</h3>
        <span class="total-data">
            <?= count($barang) ?> Barang
        </span>
    </div>

    <div class="table-responsive">
        <table class="inventory-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Harga Beli</th>
                    <th>Harga Jual</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (empty($barang)): ?>
                    <tr>
                        <td colspan="7" class="empty-state">
                            Belum ada data barang.
                        </td>
                    </tr>
                <?php else: ?>

                    <?php foreach ($barang as $i => $row): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>

                            <td class="product-name">
                                <?= htmlspecialchars($row["nama"]) ?>
                            </td>

                            <td>
                                <span class="category-badge">
                                    <?= htmlspecialchars($row["kategori"]) ?>
                                </span>
                            </td>

                            <td>
                                Rp <?= number_format($row["harga_beli"], 0, ',', '.') ?>
                            </td>

                            <td>
                                Rp <?= number_format($row["harga_jual"], 0, ',', '.') ?>
                            </td>

                            <td>
                                <span class="stock-badge">
                                    <?= (int) $row["stok"] ?> unit
                                </span>
                            </td>

                            <td class="action-buttons">

                                <a href="/Lab10Web/barang/ubah?id=<?= (int) $row["id_barang"] ?>"
                                   class="btn btn-edit">
                                    Ubah
                                </a>

                                <form action="/Lab10Web/barang/hapus"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus barang ini?')">

                                    <input type="hidden"
                                           name="id"
                                           value="<?= (int) $row["id_barang"] ?>">

                                    <input type="hidden"
                                           name="csrf_token"
                                           value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

                                    <button type="submit" class="btn btn-delete">
                                        Hapus
                                    </button>

                                </form>

                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>
