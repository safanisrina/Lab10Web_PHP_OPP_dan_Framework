<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo "Metode tidak diizinkan.";
    return;
}

if (!hash_equals(
    $_SESSION["csrf_token"],
    $_POST["csrf_token"] ?? ""
)) {
    die("Token tidak valid.");
}

$id = (int) ($_POST["id"] ?? 0);

if ($id > 0) {
    $db->deleteBarang($id);
}

header("Location: /Lab10Web/barang/index");
exit;
