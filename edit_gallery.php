<?php
include 'config.php';
$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM gallery WHERE id=$id");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    $keterangan = $_POST['keterangan'];
    $gambar_baru = $_FILES['gambar']['name'];
    $tmp_name = $_FILES['gambar']['tmp_name'];

    if ($gambar_baru != "") {
        unlink("img/" . $row['gambar']);
        move_uploaded_file($tmp_name, "img/" . $gambar_baru);
        $query = "UPDATE gallery SET gambar='$gambar_baru', keterangan='$keterangan' WHERE id=$id";
    } else {
        $query = "UPDATE gallery SET keterangan='$keterangan' WHERE id=$id";
    }

    mysqli_query($conn, $query);
    header("location: gallery.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Gallery - Admin</title>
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
            padding: 40px 0;
        }

        .edit-container {
            width: 100%;
            max-width: 600px;
            padding: 20px;
        }

        .card {
            border: none;
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            background: #ffffff;
            overflow: hidden;
        }

        .card-header {
            background: #fff;
            border-bottom: 1px solid #f1f5f9;
            padding: 30px 40px 10px;
            text-align: center;
        }

        .card-header h3 {
            font-weight: 800;
            color: #1a202c;
            letter-spacing: -1px;
        }

        .card-body {
            padding: 30px 40px 40px;
        }

        .form-label {
            font-weight: 600;
            color: #4a5568;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 10px;
        }

        .current-img-container {
            background: #f8fafc;
            padding: 20px;
            border-radius: 16px;
            text-align: center;
            margin-bottom: 20px;
            border: 2px dashed #e2e8f0;
        }

        .img-thumbnail-custom {
            max-height: 200px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .form-control {
            border-radius: 12px;
            padding: 12px 15px;
            border: 2px solid #edf2f7;
            background: #f8fafc;
            transition: all 0.3s;
        }

        .form-control:focus {
            background: #fff;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }

        .btn-update {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 12px;
            padding: 12px 25px;
            font-weight: 700;
            color: white;
            transition: all 0.3s;
        }

        .btn-update:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            opacity: 0.9;
        }

        .btn-cancel {
            background: #f1f5f9;
            color: #64748b;
            border: none;
            border-radius: 12px;
            padding: 12px 25px;
            font-weight: 600;
            margin-left: 10px;
            transition: all 0.3s;
        }

        .btn-cancel:hover {
            background: #e2e8f0;
            color: #475569;
        }

        .file-hint {
            font-size: 0.75rem;
            color: #94a3b8;
            font-style: italic;
            margin-top: 8px;
            display: block;
        }
    </style>
</head>
<body>

    <div class="edit-container">
        <div class="card">
            <div class="card-header">
                <h3>Edit Gallery Item</h3>
                <p class="text-muted small">Perbarui gambar atau deskripsi konten Anda</p>
            </div>
            
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-4">
                        <label class="form-label d-block">Media saat ini</label>
                        <div class="current-img-container">
                            <img src="img/<?= $row['gambar']; ?>" class="img-thumbnail-custom mb-3" alt="Preview">
                            <input type="file" name="gambar" class="form-control">
                            <span class="file-hint">*Biarkan kosong jika tidak ingin mengganti gambar</span>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Keterangan / Deskripsi</label>
                        <textarea name="keterangan" rows="4" class="form-control" placeholder="Tulis deskripsi gambar di sini..." required><?= $row['keterangan']; ?></textarea>
                    </div>

                    <div class="d-flex justify-content-end align-items-center mt-5">
                        <a href="gallery.php" class="btn btn-cancel">Batal</a>
                        <button type="submit" name="update" class="btn btn-update">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>