<?php
include("../koneksi.php");

if (isset($_GET['hapus'])) {
    $hapus_id = intval($_GET['hapus']);
    $cek = mysqli_query($babi, "SELECT id_buku FROM transaksi WHERE id='$hapus_id'");
    if ($cek && mysqli_num_rows($cek) > 0) {
        $row = mysqli_fetch_assoc($cek);
        mysqli_query($babi, "DELETE FROM transaksi WHERE id='$hapus_id'");
        mysqli_query($babi, "UPDATE buku SET stock = stock + 1 WHERE id='{$row['id_buku']}'");
    }
    header('Location: transaksi.php');
    exit;
}

if (isset($_GET['kembali'])) {
    $transaksiId = intval($_GET['kembali']);
    $cek = mysqli_query($babi, "SELECT id_buku, status FROM transaksi WHERE id='$transaksiId'");
    if ($cek && mysqli_num_rows($cek) > 0) {
        $row = mysqli_fetch_assoc($cek);
        if ($row['status'] === 'Dipinjam') {
            mysqli_query($babi, "UPDATE transaksi SET status='Dikembalikan', tanggal_kembali=NOW() WHERE id='$transaksiId'");
            mysqli_query($babi, "UPDATE buku SET stock = stock + 1 WHERE id='{$row['id_buku']}'");
        }
    }
    header('Location: transaksi.php');
    exit;
}

function showData()
{
    global $babi;
    return mysqli_query($babi, "SELECT t.*, u.username, b.judul FROM transaksi t INNER JOIN users u ON t.id_user = u.id INNER JOIN buku b ON t.id_buku = b.id ORDER BY t.id DESC");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi | Page</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-4">
        <h4>📁Data Transaksi</h4>
        <table class="table table-bordered mt-4">
            <tr class="table table-primary fw-bold text-center">
                <td>No</td>
                <td>Nama</td>
                <td>Judul Buku</td>
                <td>Tanggal Pinjam</td>
                <td>Tanggal Kembali</td>
                <td>Status</td>
                <td>Aksi</td>
            </tr>
            <?php
            $result = showData();
            if ($result && mysqli_num_rows($result) > 0) {
                $no = 1;
                while ($row = mysqli_fetch_assoc($result)) {
                    $tanggal_kembali = !empty($row['tanggal_kembali']) ? $row['tanggal_kembali'] : '-';
                    $statusLabel = ($row['status'] === 'Dipinjam') ? 'Dipinjam' : 'Dikembalikan';
            ?>
                    <tr class="text-center">
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($row['username']); ?></td>
                        <td><?= htmlspecialchars($row['judul']); ?></td>
                        <td><?= htmlspecialchars($row['tanggal_pinjam']); ?></td>
                        <td><?= htmlspecialchars($tanggal_kembali); ?></td>
                        <td><?= htmlspecialchars($statusLabel); ?></td>
                        <td class="text-center">
                            <?php if ($row['status'] === 'Dipinjam'): ?>
                                <a href="transaksi.php?kembali=<?= $row['id']; ?>" class="btn btn-sm btn-success" onclick="return confirm('Konfirmasi pengembalian buku?');">Kembalikan</a>
                            <?php else: ?>
                                <span class="badge bg-secondary">Dikembalikan</span>
                            <?php endif; ?>
                            <a href="transaksi.php?hapus=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus transaksi ini?');">Hapus</a>
                        </td>
                    </tr>
            <?php
                }
            } else {
                echo '<tr><td colspan="7" class="text-center">Tidak ada data transaksi.</td></tr>';
            }
            ?>
        </table>
        <a href="dashboard.php" class="btn btn-info mt-4">⬅️kembali</a>
    </div>
</body>

</html>