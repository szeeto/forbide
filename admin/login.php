<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Aplikasi | Peminjaman Buku Digital</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">

    <style>
        * {
            overflow: hidden;
        }
    </style>
</head>

<body>
    <div class="vh-100 row justify-content-center align-items-center">
        <div class="col-md-3 card">
            <form method="post">
                <h4 class="text-center mb-2 mt-2 p-2">Login Aplikasi Peminjaman Buku Digital</h4>
                <input type="text" name="username" class="form-control mb-3" placeholder="Masukan Username Anda" required>
                <input type="password" name="password" class="form-control mb-3" placeholder="Masukan Password Anda" required>
                <button type="submit" name="login" class="w-100 btn btn-success">Login</button>
            </form>
            <?php
            session_start();
            include "../koneksi.php";
            if (isset($_POST["login"])) {
                $username = $_POST["username"];
                $password = $_POST["password"];
                $role = $_POST["role"];
                $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
                $data = mysqli_query($babi, $query);
                if ($data && mysqli_num_rows($data) > 0) {
                    $data = mysqli_fetch_array($data);
                    $_SESSION["username"] = $data["username"];
                    $_SESSION["password"] = $data["password"];
                    $_SESSION["role"] = $data["role"];
                    if ($data['role'] == 'Admin') {
                        header("location:dashboard.php");
                    } else {
                        header("location:../user/dashboard.php");
                    }
                } else {
                    echo "<div class='alert alert-danger'>username atau password yang anda masukan salah</div>";
                }
            }
            ?>
        </div>
    </div>
</body>

</html>