
<?php

$pesan = "";

$form = new Form("", "Simpan Barang");

$form->addField("nama_barang", "Nama Barang");
$form->addField("kategori", "Kategori");
$form->addField("harga_beli", "Harga Beli");
$form->addField("harga_jual", "Harga Jual");
$form->addField("stok", "Stok");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!hash_equals(
        $_SESSION["csrf_token"],
        $_POST["csrf_token"] ?? ""
    )) {
        die("Token tidak valid.");
    }

    $data = [
        "nama_barang" => trim($_POST["nama_barang"] ?? ""),
        "kategori" => trim($_POST["kategori"] ?? ""),
        "harga_beli" => (int) ($_POST["harga_beli"] ?? 0),
        "harga_jual" => (int) ($_POST["harga_jual"] ?? 0),
        "stok" => (int) ($_POST["stok"] ?? 0)
    ];

    if (
        $data["nama_barang"] === "" ||
        $data["kategori"] === "" ||
        $data["harga_beli"] < 0 ||
        $data["harga_jual"] < 0 ||
        $data["stok"] < 0
    ) {
        $pesan = "Data belum lengkap atau terdapat nilai yang tidak valid.";
    } else {
        if ($db->insertBarang($data)) {
            header("Location: /Lab10Web/barang/index");
            exit;
        } else {
            $pesan = "Data gagal disimpan.";
        }
    }
}

?>

<h2>Tambah Data Barang</h2>

<p><?= htmlspecialchars($pesan) ?></p>

<?php
$form->displayForm(
    $_POST,
    [
        "csrf_token" => $_SESSION["csrf_token"]
    ]
);
?>
