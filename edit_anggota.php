<?php
require_once "koneksi.php";
require_once "auth.php";

$id = $_GET['id'];

// Mengambil data anggota berdasarkan id
$query = "SELECT * FROM anggota WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$baris = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Anggota</title>
    <style>
       body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }
        h1 {
            color: #1f3864;
        }
        label {
            display: block;
            margin-top: 12px;
            font-weight: bold;
        }
        label.pilihan {
            display: inline;
            font-weight: normal;
            margin-right: 16px;
        }
        input[type="text"], select, textarea {
            width: 320px;
            padding: 6px;
        }
        button {
            margin-top: 16px;
            padding: 8px 20px;
        }
    </style> 
</head>
<body>
    <h1>Edit Data Anggota</h1>
    <form action="proses_update.php" method="POST">
        <input type="hidden" name="id" value="<?= $baris['id']; ?>">

        <label>Nomor Anggota</label>
        <input type="text" name="no_anggota" value="<?= htmlspecialchars($baris['no_anggota']); ?>" required>

        <label>Nama Lengkap</label>
        <input type="text" name="nama_lengkap" value="<?= htmlspecialchars($baris['nama_lengkap']); ?>" required>

        <label>Email</label>
        <input type="text" name="email" value="<?= htmlspecialchars($baris['email']); ?>" required>

        <label>Nomor HP</label>
        <input type="text" name="no_hp" value="<?= htmlspecialchars($baris['no_hp']); ?>" required>

        <label>Jenis Anggota</label>
        <select name="jenis_anggota" required>
            <option value="Mahasiswa" <?= $baris['jenis_anggota'] == "Mahasiswa" ? "selected" : ""; ?>>
                Mahasiswa
            </option>
            <option value="Dosen" <?= $baris['jenis_anggota'] == "Dosen" ? "selected" : ""; ?>>
                Dosen
            </option>
            <option value="Tenaga Kependidikan" <?= $baris['jenis_anggota'] == "Tenaga Kependidikan" ? "selected" : ""; ?>>
                Tenaga Kependidikan
            </option>
        </select>
        <label>Alamat</label>
        <textarea id="alamat" name="alamat" rows="4" required><?= htmlspecialchars($baris['alamat'])?></textarea>
        <br>

        <button type="submit">Simpan</button>
    </form>
</body>
</html>