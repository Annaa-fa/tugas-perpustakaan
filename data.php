<?php
require_once "koneksi.php";
require_once "auth.php";

$status = isset($_GET["status"]) ? $_GET["status"] : "";

$sql = "SELECT id, no_anggota, nama_lengkap, email, no_hp, jenis_anggota, alamat FROM anggota ORDER BY id DESC"; 
$hasil = mysqli_query($koneksi, $sql);

$pesan_db = "";
$jumlah= 0;
if ($hasil) {
    $jumlah= mysqli_num_rows($hasil);
}else {
    $pesan_db = mysqli_error($koneksi);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anggota Perpustakaan</title>
    <style>
        .header {
            background: #1f3864;
            color: #ffffff;
            border-bottom: 4px solid #162a4d;
            margin-bottom: 20px;
            padding: 20px;
            font-family: Arial, sans-serif;
        }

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
    <div class="header">
        <h1>Halo, <?= htmlspecialchars($_SESSION['username']) ?></h1>
    </div>

    <h3>Data Anggota Perpustakaan</h3>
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
    <form action="form_anggota.php" method="GET" style="display:inline;">
        <button type="submit">Tambah Anggota</button>
    </form>
    <form action="logout.php" method="POST" style="display:inline;"
        onsubmit="return confirm('Yakin ingin Keluar?');">
        <button type="submit">Logout</button>
    </form>
</body>
</html>
<?php mysqli_close($koneksi); ?>