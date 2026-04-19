<?php
include '../koneksi.php';

if (isset($_POST['simpan'])) {
    if ($_POST['id'] == "") {
        mysqli_query($babi, "INSERT INTO users VALUES ('','$_POST[nama]', '$_POST[username]', '$_POST[password]', 'User')");
    } else {
        mysqli_query($babi, "UPDATE users SET 
            nama = '$_POST[nama]',
            username = '$_POST[username]',
            password = '$_POST[password]'
            WHERE id = '$_POST[id]'");
    }
    header("location:user.php");
}

if (isset($_GET['hapus'])) {
    mysqli_query($babi, "DELETE FROM users WHERE id = '$_GET[hapus]'");
    header("location:user.php");
}
$edit = ['id' => '', 'nama' => '', 'username' => '', 'password' => ''];
if (isset($_GET['edit'])) {
    $q = mysqli_query($babi, "SELECT * FROM users WHERE id = '$_GET[edit]'");
    $edit = mysqli_fetch_array($q);
}
?>
<title>User | Page</title>
<link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
<div class="container mt-4 ">
    <h4>TAMBAH USERS</h4>
    <form method="post" class="row g-2 mb-3 p-3">
        <input type="hidden" name="id" value="<?= $edit['id'] ?>">
        <div class="col-md-3">
            <input type="text" name="nama" class="form-control" placeholder="Nama" value="<?= $edit['nama'] ?>" required>
        </div>
        <div class="col-md-3">
            <input type="text" name="username" class="form-control" placeholder="Username" value="<?= $edit['username'] ?>" required>
        </div>
        <div class="col-md-2">
            <input type="text" name="password" class="form-control" placeholder="Password" value="<?= $edit['password'] ?>" required>
        </div>
        <div class=" col-md-2">
            <button type="submit" name="simpan" class="btn btn-primary w-100">Simpan</button>
        </div>
    </form>
    <!-- Tabel Data Buku -->
    <table class="table table-bordered mt-3">
        <tr class="table-primary text-center">
            <th>No</th>
            <th>Nama</th>
            <th>Username</th>
            <th>Password</th>
            <th>Aksi</th>
        </tr>
        <?php
        $q = mysqli_query($babi, "SELECT * FROM users ORDER BY id DESC");
        $no = 1;
        while ($d = mysqli_fetch_array($q)) {
        ?>
            <tr class="text-center">
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($d['nama']) ?></td>
                <td><?= htmlspecialchars($d['username']) ?></td>
                <td><?= htmlspecialchars($d['password']) ?></td>
                <td>
                    <a href="?edit=<?= $d['id'] ?>" class="btn btn-warning btn-sm">✏️Edit</a>
                    <a href="?hapus=<?= $d['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data?')">🗑️Hapus</a>
                </td>
            </tr>
        <?php } ?>
    </table>
    <a href="dashboard.php" class="btn btn-info">⬅️ kembali</a>
</div>