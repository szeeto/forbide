<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION["username"])) {
    header("Location: ../admin/login.php");
    exit;
}

$username = mysqli_real_escape_string($babi, $_SESSION["username"]);
$user = mysqli_fetch_assoc(mysqli_query($babi, "SELECT id, username FROM users WHERE username='$username'"));
if (!$user) {
    header("Location: ../admin/login.php");
    exit;
}

if (isset($_GET['kembali'])) {
    $transaksiId = intval($_GET['kembali']);
    $cek = mysqli_query($babi, "SELECT id_buku, status FROM transaksi WHERE id='$transaksiId' AND id_user='{$user['id']}'");
    if ($cek && mysqli_num_rows($cek) > 0) {
        $row = mysqli_fetch_assoc($cek);
        if ($row['status'] === 'Dipinjam') {
            mysqli_query($babi, "UPDATE transaksi SET status='Dikembalikan', tanggal_kembali=NOW() WHERE id='$transaksiId'");
            mysqli_query($babi, "UPDATE buku SET stock = stock + 1 WHERE id='{$row['id_buku']}'");
        }
    }
    header('Location: kembali.php');
    exit;
}

$result = mysqli_query($babi, "SELECT t.*, b.judul FROM transaksi t INNER JOIN buku b ON t.id_buku = b.id WHERE t.id_user='{$user['id']}' ORDER BY t.id DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengembalian Buku</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-4">
        <h4>📁 Pengembalian Buku</h4>
        <table class="table table-bordered mt-4">
            <tr class="table table-primary fw-bold text-center">
                <td>No</td>
                <td>Judul Buku</td>
                <td>Tanggal Pinjam</td>
                <td>Tanggal Kembali</td>
                <td>Status</td>
                <td>Aksi</td>
            </tr>
            <?php
            if ($result && mysqli_num_rows($result) > 0) {
                $no = 1;
                while ($row = mysqli_fetch_assoc($result)) {
                    $tanggal_kembali = !empty($row['tanggal_kembali']) ? $row['tanggal_kembali'] : '-';
                    $statusLabel = ($row['status'] === 'Dipinjam') ? 'Dipinjam' : 'Dikembalikan';
            ?>
                    <tr class="text-center">
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($row['judul']); ?></td>
                        <td><?= htmlspecialchars($row['tanggal_pinjam']); ?></td>
                        <td><?= htmlspecialchars($tanggal_kembali); ?></td>
                        <td><?= htmlspecialchars($statusLabel); ?></td>
                        <td>
                            <?php if ($row['status'] === 'Dipinjam'): ?>
                                <a href="kembali.php?kembali=<?= $row['id']; ?>" class="btn btn-sm btn-success" onclick="return confirm('Konfirmasi pengembalian buku?');">Kembalikan</a>
                            <?php else: ?>
                                <span class="badge bg-secondary">Sudah Dikembalikan</span>
                            <?php endif; ?>
                        </td>
                    </tr>
            <?php
                }
            } else {
                echo '<tr><td colspan="6" class="text-center">Tidak ada transaksi pinjaman.</td></tr>';
            }
            ?>
        </table>
        <a href="dashboard.php" class="btn btn-info mt-4">⬅️ Kembali</a>
    </div>
</body>

</html>