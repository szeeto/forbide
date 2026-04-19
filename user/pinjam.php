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

$buku = mysqli_query($babi, "SELECT id, judul FROM buku WHERE stock > 0");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tombol'])) {
    $id_buku = $_POST['id_buku'];
    $tanggal_pinjam = $_POST['tanggal_pinjam'];
    $tanggal_kembali = !empty($_POST['tanggal_kembali']) ? "'" . $_POST['tanggal_kembali'] . "'" : "NULL";

    $insert = "INSERT INTO transaksi (id_buku, id_user, tanggal_pinjam, tanggal_kembali, status) VALUES ('$id_buku', '{$user['id']}', '$tanggal_pinjam', $tanggal_kembali, 'Dipinjam')";
    if (mysqli_query($babi, $insert)) {
        mysqli_query($babi, "UPDATE buku SET stock = stock - 1 WHERE id='$id_buku'");
        header('Location: pinjam.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinjam Page</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-4">
        <h4>📁 Pinjam Buku</h4>
        <form method="post" class="mt-3">
            <input type="text" class="form-control mb-2" value="<?= htmlspecialchars($user['username']); ?>" disabled>
            <input type="hidden" name="id_user" value="<?= $user['id']; ?>">
            <select name="id_buku" required class="form-control mb-2">
                <option value="">=== Pilih Buku ===</option>
                <?php while ($data = mysqli_fetch_assoc($buku)): ?>
                    <option value="<?= $data['id']; ?>"><?= htmlspecialchars($data['judul']); ?></option>
                <?php endwhile; ?>
            </select>
            <input type="datetime-local" name="tanggal_pinjam" required class="form-control mb-2">
            <input type="datetime-local" name="tanggal_kembali" class="form-control mb-2" placeholder="Opsional: Tanggal Kembali">
            <button type="submit" class="btn btn-primary mt-2" name="tombol">Simpan</button>
        </form>
        <a href="dashboard.php" class="btn btn-info mt-2">⬅️kembali</a>
    </div>
</body>

</html>