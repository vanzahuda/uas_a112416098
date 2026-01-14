<?php
include 'config.php';
$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM user WHERE id=$id");
$u = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    $username = $_POST['username'];
    $foto_baru = $_FILES['foto']['name'];
    $tmp_name = $_FILES['foto']['tmp_name'];

    // Cek apakah password diganti
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        mysqli_query($conn, "UPDATE user SET password='$password' WHERE id=$id");
    }

    if ($foto_baru != "") {
        // Hapus foto lama jika ada
        if(file_exists("img/".$u['foto'])) { unlink("img/" . $u['foto']); }
        move_uploaded_file($tmp_name, "img/" . $foto_baru);
        mysqli_query($conn, "UPDATE user SET username='$username', foto='$foto_baru' WHERE id=$id");
    } else {
        mysqli_query($conn, "UPDATE user SET username='$username' WHERE id=$id");
    }

    header("location: user.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <div class="card p-4 shadow-sm border-warning">
        <h3>Edit Profil User</h3>
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" value="<?= $u['username']; ?>" required>
            </div>
            <div class="mb-3">
                <label>Password Baru</label>
                <input type="password" name="password" class="form-control">
                <small class="text-danger">*Isi hanya jika ingin mengganti password</small>
            </div>
            <div class="mb-3">
                <label>Foto Saat Ini:</label><br>
                <img src="img/<?= $u['foto']; ?>" width="80" class="rounded-circle mb-2">
                <input type="file" name="foto" class="form-control">
            </div>
            <button type="submit" name="update" class="btn btn-warning">Update User</button>
            <a href="user.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</body>
</html>