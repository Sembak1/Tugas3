<?php
require_once __DIR__ . '/koneksi.php';
$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    $stmt = $connection->prepare("DELETE FROM mahasiswa WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}
header("Location: speda.php");
exit;
