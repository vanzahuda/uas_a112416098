<?php
include 'config.php';
if (isset($_POST['simpan'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $foto = $_FILES['foto']['name'];
    $tmp_name = $_FILES['foto']['tmp_name'];

    move_uploaded_file($tmp_name, "img/" . $foto);
    mysqli_query($conn, "INSERT INTO user (username, password, foto) VALUES ('$username', '$password', '$foto')");
    header("location: user.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah User - Daily Journal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .form-container {
            width: 100%;
            max-width: 500px;
        }

        .card {
            border: none;
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            background: #ffffff;
            overflow: hidden;
        }

        .card-header {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            padding: 40px 30px;
            text-align: center;
            border: none;
        }

        .card-header h3 {
            font-weight: 800;
            color: #1a4731;
            margin: 0;
            letter-spacing: -1px;
        }

        .card-header p {
            color: #1a4731;
            opacity: 0.8;
            margin-top: 5px;
            font-size: 0.9rem;
        }

        .card-body {
            padding: 40px;
        }

        .form-label {
            font-weight: 700;
            color: #4a5568;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px 15px;
            border: 2px solid #f1f5f9;
            background: #f8fafc;
            font-size: 0.95rem;
            transition: all 0.3s;
        }

        .form-control:focus {
            background: #fff;
            border-color: #43e97b;
            box-shadow: 0 0 0 4px rgba(67, 233, 123, 0.1);
            outline: none;
        }

        .btn-save {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 700;
            color: #1a4731;
            width: 100%;
            margin-top: 10px;
            box-shadow: 0 4px 15px rgba(67, 233, 123, 0.3);
            transition: all 0.3s;
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(67, 233, 123, 0.4);
            opacity: 0.9;
        }

        .btn-cancel {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #94a3b8;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: color 0.3s;
        }

        .btn-cancel:hover {
            color: #64748b;
        }

        /* Custom file upload styling */
        input[type="file"]::file-selector-button {
            background: #e2e8f0;
            border: none;
            padding: 5px 15px;
            border-radius: 8px;
            margin-right: 15px;
            font-weight: 600;
            cursor: pointer;
        }
    </style>
</head>
<body>

    <div class="form-container">
        <div class="card">
            <div class="card-header">
                <h3>Create Account</h3>
                <p>Tambahkan administrator baru ke sistem</p>
            </div>
            
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Masukkan username baru" required autofocus>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Foto Profil</label>
                        <input type="file" name="foto" class="form-control" required>
                    </div>
                    
                    <button type="submit" name="simpan" class="btn btn-save">SIMPAN USER</button>
                    <a href="user.php" class="btn btn-cancel">Batal dan Kembali</a>
                </form>
            </div>
        </div>
    </div>

</body>
</html>