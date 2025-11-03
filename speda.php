<?php
require_once __DIR__ . '/koneksi.php';

$q = trim($_GET['q'] ?? '');
if ($q !== '') {
  $stmt = $connection->prepare("SELECT * FROM mahasiswa WHERE nim LIKE CONCAT('%',?,'%') OR nama LIKE CONCAT('%',?,'%')");
  $stmt->bind_param("ss", $q, $q);
} else {
  $stmt = $connection->prepare("SELECT * FROM mahasiswa ORDER BY id ASC");
}
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Speda - Home</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background: #f4f4f4;
    }

    nav {
      background: #000000;
      color: white;
      padding: 10px 100px;
      display: flex;
      align-items: center;
    }

    nav a {
      color: white;
      text-decoration: none;
      margin-left: 15px;
    }

    .container {
      width: 90%;
      margin: 20px auto;
      background: white;
      padding: 20px;
      border-radius: 6px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
    }

    h2 {
      margin-bottom: 15px;
    }

    input[type="text"] {
      padding: 8px;
      width: 250px;
      margin-bottom: 10px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }

    th,
    td {
      border: 1px solid #ccc;
      padding: 10px;
      text-align: center;
    }

    th {
      background: #000000;
      color: white;
    }

    .btn {
      padding: 6px 12px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      text-decoration: none;
    }

    .btn-primary {
      background: #007bff;
      color: white;
      height: 35px;
    }

    .btn-danger {
      background: #ff0019;
      color: white;
    }

    .btn-secondary {
      background: #6c757d;
      color: white;
    }

    .modal {
      display: none;
      position: fixed;
      z-index: 1;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.5);
    }

    .modal:target {
      display: block;
    }

    .modal-content {
      background: white;
      position: fixed;
      top: 20px;
      left: 50%;
      transform: translateX(-50%);
      padding: 20px;
      border-radius: 6px;
      width: 400px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
      animation: slideDown 0.3s ease;
    }

    @keyframes slideDown {
      from {
        top: -100px;
        opacity: 0;
      }

      to {
        top: 20px;
        opacity: 1;
      }
    }

    .modal-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-weight: bold;
      margin-bottom: 10px;
    }

    .modal-header a {
      text-decoration: none;
      font-size: 20px;
      color: black;
    }

    .modal-body {
      margin: 15px 0;
    }

    .modal-footer {
      display: flex;
      justify-content: flex-end;
      gap: 10px;
    }
  </style>
</head>

<body>
  <nav>
    <div>
      <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQfPNOFdIQDNIZIHFVFdWlZoZAKg_W-3PdP-g&s"
        width="40" height="40" style="vertical-align:middle; margin-right:8px;">
      <b>Speda</b>
    </div>
    <div>
      <a href="speda.php">Home</a>
      <a href="tambahspeda.php">Tambah Mahasiswa</a>
    </div>
  </nav>

  <div class="container">
    <h2>Daftar Mahasiswa</h2>

    <form method="get">
      <input type="text" name="q" placeholder="Cari Mahasiswa..." value="<?= htmlspecialchars($q) ?>">
      <button type="submit" class="btn btn-primary">Cari</button>
    </form>

    <table>
      <thead>
        <tr>
          <th>No</th>
          <th>NIM</th>
          <th>Nama</th>
          <th>Jenis Kelamin</th>
          <th>Tanggal</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php $no = 1;
        while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['nim']) ?></td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td><?= htmlspecialchars($row['jenis_kelamin']) ?></td>
            <td><?= htmlspecialchars($row['created_at']) ?></td>
            <td>
              <a href="updatespeda.php?id=<?= $row['id'] ?>" class="btn btn-primary">Update</a>
              <a href="#deleteModal<?= $row['id'] ?>" class="btn btn-danger">Delete</a>
            </td>
          </tr>
          <div id="deleteModal<?= $row['id'] ?>" class="modal">
            <div class="modal-content">
              <div class="modal-header">
                <span>Hapus Data</span>
                <a href="#">&times;</a>
              </div>
              <div class="modal-body">
                <p>Yakin ingin menghapus <b><?= htmlspecialchars($row['nama']) ?></b>?</p>
              </div>
              <div class="modal-footer">
                <a href="#" class="btn btn-secondary">Batal</a>
                <a href="hapusspeda.php?id=<?= $row['id'] ?>" class="btn btn-danger">Hapus</a>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
        <?php if ($result->num_rows === 0): ?>
          <tr>
            <td colspan="6">Belum ada data</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</body>

</html>