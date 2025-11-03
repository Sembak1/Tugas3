<?php

require_once __DIR__ . '/koneksi.php';

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $nim  = trim($_POST['nim'] ?? '');
  $nama = trim($_POST['nama'] ?? '');
  $jk   = trim($_POST['jenis_kelamin'] ?? '');


  if ($nim === '' || $nama === '' || $jk === '') {
    $err = 'Semua field wajib diisi.';
  } else {

    $stmt = $connection->prepare("INSERT INTO mahasiswa (nim, nama, jenis_kelamin) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nim, $nama, $jk);
    if ($stmt->execute()) {
      header("Location: speda.php");
      exit;
    } else {
      $err = "Gagal menyimpan: " . $connection->error;
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Speda - Tambah Mahasiswa</title>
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
      width: 100%;
      max-width: 1000px;
      margin: 20px auto;
      background: white;
      padding: 20px;
      border-radius: 6px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
    }

    h3 {
      margin-bottom: 15px;
    }

    label {
      display: block;
      margin-top: 10px;
      font-weight: normal;
    }

    input[type="text"] {
      width: 100%;
      padding: 8px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    .form-check {
      display: flex;
      align-items: center;
      margin-top: 5px;
    }

    .form-check input[type="radio"] {
      margin-right: 8px;
    }

    .btn {
      display: inline-block;
      margin-top: 15px;
      padding: 8px 14px;
      font-size: 14px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      text-decoration: none;
      text-align: center;
    }

    .btn-primary {
      background: #007bff;
      color: white;
      font-size: 16px;
    }

    .alert {
      margin-top: 10px;
      color: #a00;
    }
  </style>
</head>

<body>

  <nav>
    <div>
      <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQfPNOFdIQDNIZIHFVFdWlZoZAKg_W-3PdP-g&s" width="40" height="40" style="vertical-align:middle; margin-right:8px;">
      <b>Speda</b>
    </div>
    <div>
      <a href="speda.php">Home</a>
      <a href="tambahspeda.php">Tambah Mahasiswa</a>
    </div>
  </nav>

  <div class="container">
    <h3>Tambah Mahasiswa</h3>

    <?php if ($err): ?>
      <div class="alert"><?php echo htmlspecialchars($err); ?></div>
    <?php endif; ?>

    <form method="post" autocomplete="off">
      <label for="nim">NIM</label>
      <input type="text" id="nim" name="nim" placeholder="Masukkan NIM" required>

      <label for="nama">Nama</label>
      <input type="text" id="nama" name="nama" placeholder="Masukkan Nama" required>

      <label>Jenis Kelamin</label>
      <div class="form-check">
        <input type="radio" name="jenis_kelamin" id="radioLaki" value="Laki-Laki" required>
        <label for="radioLaki">Laki-Laki</label>
      </div>
      <div class="form-check">
        <input type="radio" name="jenis_kelamin" id="radioPerempuan" value="Perempuan">
        <label for="radioPerempuan">Perempuan</label>
      </div>

      <button type="submit" class="btn btn-primary">Submit</button>
    </form>
  </div>
</body>

</html>