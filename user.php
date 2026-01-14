<?php
include 'config.php';

// Logika Paginasi
$limit = 5;
$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$mulai = ($halaman > 1) ? ($halaman * $limit) - $limit : 0;

$result_total = mysqli_query($conn, "SELECT * FROM user");
$total_data = mysqli_num_rows($result_total);
$total_halaman = ceil($total_data / $limit);

$query = mysqli_query($conn, "SELECT * FROM user ORDER BY id DESC LIMIT $mulai, $limit");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - Daily Journal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #2d3748;
            padding-bottom: 50px;
        }

        .main-card {
            background: #fff;
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
            padding: 30px;
            margin-top: 40px;
        }

        .header-flex {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .page-title {
            font-weight: 800;
            letter-spacing: -1px;
            margin: 0;
            color: #1a202c;
        }

        /* Table Styling */
        .table {
            border-collapse: separate;
            border-spacing: 0 8px;
        }

        .table thead th {
            background-color: transparent;
            border: none;
            color: #94a3b8;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 1px;
            font-weight: 700;
            padding: 15px 20px;
        }

        .table tbody tr {
            background-color: #fff;
            transition: all 0.2s;
        }

        .table tbody tr:hover {
            background-color: #f8fafc;
        }

        .table tbody td {
            border: none;
            padding: 15px 20px;
            vertical-align: middle;
            border-top: 1px solid #f1f5f9;
            border-bottom: 1px solid #f1f5f9;
        }

        .table tbody td:first-child { 
            border-left: 1px solid #f1f5f9;
            border-top-left-radius: 12px; 
            border-bottom-left-radius: 12px; 
        }

        .table tbody td:last-child { 
            border-right: 1px solid #f1f5f9;
            border-top-right-radius: 12px; 
            border-bottom-right-radius: 12px; 
        }

        /* User Avatar */
        .user-avatar {
            width: 45px;
            height: 45px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid #fff;
            box-shadow: 0 0 0 2px #43e97b;
        }

        /* Buttons */
        .btn-add {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            border: none;
            border-radius: 12px;
            padding: 10px 20px;
            color: #1a4731;
            font-weight: 700;
            box-shadow: 0 4px 15px rgba(67, 233, 123, 0.2);
            transition: all 0.3s;
        }

        .btn-add:hover {
            transform: translateY(-2px);
            opacity: 0.9;
            color: #1a4731;
        }

        /* Pagination */
        .page-link {
            border: none;
            border-radius: 8px !important;
            color: #64748b;
            font-weight: 600;
            padding: 8px 16px;
            margin: 0 3px;
        }

        .page-item.active .page-link {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            color: #1a4731;
            box-shadow: 0 4px 10px rgba(67, 233, 123, 0.2);
        }

        .btn-back {
            background: transparent;
            color: #94a3b8;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 8px 15px;
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.3s;
        }

        .btn-back:hover {
            background: #f1f5f9;
            color: #64748b;
        }

        .username-text {
            font-weight: 700;
            color: #2d3748;
        }
    </style>
</head>
<body class="container">

    <div class="main-card">
        <div class="header-flex">
            <div>
                <a href="index.php" class="btn-back">← Dashboard</a>
                <h2 class="page-title mt-3">User Management</h2>
            </div>
            <a href="tambah_user.php" class="btn btn-add">+ New Account</a>
        </div>
        
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>PROFILE</th>
                        <th>USERNAME</th>
                        <th class="text-center">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($u = mysqli_fetch_assoc($query)) : ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="img/<?= $u['foto']; ?>" class="user-avatar me-3">
                                <span class="text-muted small">ID: #<?= $u['id']; ?></span>
                            </div>
                        </td>
                        <td>
                            <span class="username-text"><?= $u['username']; ?></span>
                        </td>
                        <td class="text-center">
                            <a href="edit_user.php?id=<?= $u['id']; ?>" class="btn btn-sm btn-outline-warning rounded-pill px-3 me-1">Edit</a>
                            <a href="hapus_user.php?id=<?= $u['id']; ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Yakin ingin menghapus user ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-4">
            <p class="text-muted small mb-0">Total: <?= $total_data ?> registered users</p>
            
            <nav>
                <ul class="pagination mb-0">
                    <?php for($i=1; $i<=$total_halaman; $i++): ?>
                        <li class="page-item <?= ($i == $halaman) ? 'active' : ''; ?>">
                            <a class="page-link" href="?halaman=<?= $i; ?>"><?= $i; ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>