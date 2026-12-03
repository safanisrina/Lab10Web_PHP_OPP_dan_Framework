<?php

class Database
{
    protected $conn;

    public function __construct()
    {
        $config = require __DIR__ . '/../config.php';

        $this->conn = new mysqli(
            $config['host'],
            $config['username'],
            $config['password'],
            $config['db_name']
        );

        if ($this->conn->connect_error) {
            die("Koneksi gagal: " . $this->conn->connect_error);
        }

        $this->conn->set_charset("utf8mb4");
    }

    // Menampilkan semua data barang
    public function getAllBarang()
    {
        $sql = "SELECT id_barang, nama, kategori, harga_beli,
                       harga_jual, stok, gambar
                FROM data_barang
                ORDER BY id_barang DESC";

        $result = $this->conn->query($sql);

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Mengambil satu data barang berdasarkan ID
    public function getBarang($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM data_barang WHERE id_barang = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    // Menambahkan data barang
    public function insertBarang($data)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO data_barang
            (nama, kategori, harga_beli, harga_jual, stok)
            VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssiii",
            $data["nama"],
            $data["kategori"],
            $data["harga_beli"],
            $data["harga_jual"],
            $data["stok"]
        );

        return $stmt->execute();
    }

    // Mengubah data barang
    public function updateBarang($id, $data)
    {
        $stmt = $this->conn->prepare(
            "UPDATE data_barang SET
            nama = ?,
            kategori = ?,
            harga_beli = ?,
            harga_jual = ?,
            stok = ?
            WHERE id_barang = ?"
        );

        $stmt->bind_param(
            "ssiiii",
            $data["nama"],
            $data["kategori"],
            $data["harga_beli"],
            $data["harga_jual"],
            $data["stok"],
            $id
        );

        return $stmt->execute();
    }

    // Menghapus data barang
    public function deleteBarang($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM data_barang WHERE id_barang = ?"
        );

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }

    // Menutup koneksi database
    public function close()
    {
        $this->conn->close();
    }
}

?>
