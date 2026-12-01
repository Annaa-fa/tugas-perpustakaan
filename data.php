<?php
require_once "koneksi.php";

$sql = "SELECT * FROM anggota";
$hasil = mysqli_query($koneksi, $sql);
$jumlah = mysqli_num_rows($hasil);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anggota Perpustakaan</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h1>Data Anggota Perpustakaan</h1>
    <table>
        <tr>
            <th>No</th><th>Nomor Anggota</th><th>Nama Lengkap</th><th>Email</th><th>No hp</th><th>Jenis Anggota</th><th>Alamat</th><th>Aksi</th>
        </tr>
        <?php $no = 1; while ($baris = mysqli_fetch_assoc($hasil)){ ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars($baris["no_anggota"]); ?></td>
                <td><?php echo htmlspecialchars($baris["nama_lengkap"]); ?></td>
                <td><?php echo htmlspecialchars($baris["email"]); ?></td>
                <td><?php echo htmlspecialchars($baris["no_hp"]); ?></td>
                <td><?php echo htmlspecialchars($baris["jenis_anggota"]); ?></td>
                <td><?php echo htmlspecialchars($baris["alamat"]); ?></td>
                <td>
                    <a href ="edit_anggota.php?id=<?= $baris['id']; ?>">
                        Edit </a>
                    <a href="detail.php?id=<?php echo (int) $baris["id"]; ?>">Detail</a>
                    <form action="hapus_anggota.php" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                        <input type="hidden" name="id" value="<?=$baris['id']; ?>">
                        <button type="submit">Hapus</button>
                    </form>
</td>
</tr>
<?php } ?>
</table>
<?php mysqli_free_result($hasil); ?>
<br>
<a href="form_anggota.php">Tambah Data</a>
</body>
</html>