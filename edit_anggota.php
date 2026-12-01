<?php
require_once "koneksi.php";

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
</head>
<body>
    <h2>Edit Data Anggota</h2>
    <form action="proses_update.php" method="POST">

        <input type="hidden" name="id"
            value="<?= $baris['id']; ?>">
        <label>Nomor Anggota</label><br>
        <input type="text" name="no_anggota"
            value="<?= htmlspecialchars($baris['no_anggota']); ?>"
            required>
        <br><br>
        <label>Nama Lengkap</label><br>
        <input type="text" name="nama_lengkap"
            value="<?= htmlspecialchars($baris['nama_lengkap']); ?>"
            required>
        <br><br>
        <label>Email</label><br>
        <input type="text" name="email"
            value="<?= htmlspecialchars($baris['email']); ?>"
            required>
        <br><br>
        <label>Nomor HP</label><br>
        <input type="text" name="no_hp"
            value="<?= htmlspecialchars($baris['no_hp']); ?>"
            required>
        <br><br>
        <label>Jenis Anggota</label><br>
        <select name="jenis_anggota" required>
            <option value="Mahasiswa"
                <?= $baris['jenis_anggota'] == "Mahasiswa" ? "selected" : ""; ?>>
                Mahasiswa
            </option>
            <option value="Dosen"
                <?= $baris['jenis_anggota'] == "Dosen" ? "selected" : ""; ?>>
                Dosen
            </option>
            <option value="Tenaga Kependidikan"
                <?= $baris['jenis_anggota'] == "Tenaga Kependidikan" ? "selected" : ""; ?>>
                Tenaga Kependidikan
            </option>
        </select>
        <br><br>
        <label>Alamat</label><br>
        <textarea id="alamat" name="alamat" rows="4" required><?= htmlspecialchars($baris['alamat'])?></textarea>
        <button type="submit">Simpan</button>
    </form>
</body>
</html>