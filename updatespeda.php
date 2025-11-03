<?php
require_once __DIR__ . '/koneksi.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) die("ID tidak valid. <a href='speda.php'>Kembali</a>");

$stmt = $connection->prepare("SELECT * FROM mahasiswa WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
if (!$data) die("Data tidak ditemukan. <a href='speda.php'>Kembali</a>");

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim  = trim($_POST['nim'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $jk   = trim($_POST['jenis_kelamin'] ?? '');

    if ($nim === '' || $nama === '' || $jk === '') {
        $err = 'Semua field wajib diisi.';
    } else {
        $upd = $connection->prepare("UPDATE mahasiswa SET nim=?, nama=?, jenis_kelamin=? WHERE id=?");
        $upd->bind_param("sssi", $nim, $nama, $jk, $id);
        if ($upd->execute()) {
            header("Location: speda.php");
            exit;
        } else {
            $err = "Gagal memperbarui data: " . $connection->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Speda - Update Mahasiswa</title>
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

        .btn-secondary {
            background: #6c757d;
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
        <h3>Update Mahasiswa</h3>

        <?php if ($err): ?>
            <div class="alert"><?php echo htmlspecialchars($err); ?></div>
        <?php endif; ?>

        <form method="post">
            <label for="nim">NIM</label>
            <input type="text" id="nim" name="nim" value="<?= htmlspecialchars($data['nim']) ?>" required>

            <label for="nama">Nama</label>
            <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" required>

            <label>Jenis Kelamin</label>
            <div class="form-check">
                <input type="radio" name="jenis_kelamin" id="radioLaki" value="Laki-Laki"
                    <?= $data['jenis_kelamin'] === 'Laki-Laki' ? 'checked' : '' ?> required>
                <label for="radioLaki">Laki-Laki</label>
            </div>
            <div class="form-check">
                <input type="radio" name="jenis_kelamin" id="radioPerempuan" value="Perempuan"
                    <?= $data['jenis_kelamin'] === 'Perempuan' ? 'checked' : '' ?>>
                <label for="radioPerempuan">Perempuan</label>
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="speda.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</body>

</html>