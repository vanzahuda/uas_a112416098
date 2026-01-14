<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #2d3748;
        }

        /* Navbar Styling - Logo Removed, Center/Right Aligned Links */
        .navbar {
            background: #fff !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 15px 0;
        }

        .nav-link {
            color: #4a5568 !important;
            font-weight: 600;
            font-size: 0.9rem;
            margin: 0 15px;
            transition: all 0.3s;
            position: relative;
        }

        .nav-link:hover {
            color: #667eea !important;
        }

        /* Welcome Section */
        .jumbotron {
            background: #fff;
            border: none;
            border-radius: 24px;
            padding: 60px 50px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
            margin-top: 40px;
        }

        .jumbotron h1 {
            font-weight: 800;
            letter-spacing: -1px;
            color: #1a202c;
            margin-bottom: 15px;
        }

        /* Card Menu Styling */
        .card-link {
            text-decoration: none; 
            display: block;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .card-menu {
            border: none;
            border-radius: 20px;
            padding: 40px;
            color: white;
            position: relative;
            overflow: hidden;
            z-index: 1;
            height: 100%;
        }

        .bg-gallery {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .bg-user {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        }

        .card-link:hover {
            transform: translateY(-10px);
        }

        .card-menu h3 {
            font-weight: 700;
            margin-bottom: 12px;
        }

        .card-menu p {
            opacity: 0.9;
            font-size: 0.95rem;
            margin-bottom: 25px;
        }

        .btn-action {
            background: rgba(255,255,255,0.2);
            padding: 8px 20px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: inline-block;
            backdrop-filter: blur(5px);
        }

        .text-dark-custom { color: #1a4731 !important; }
        .bg-dark-custom { background: rgba(0,0,0,0.08) !important; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg">
        <div class="container justify-content-center">
            <div class="navbar-nav">
                <a class="nav-link" href="index.php">Dashboard</a>
                <a class="nav-link" href="gallery.php">Management Gallery</a>
                <a class="nav-link" href="user.php">Management User</a>
                <a class="nav-link text-danger fw-bold" href="logout.php">Sign Out</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="jumbotron text-center">
            <h1>Selamat Datang, Admin!</h1>
            <p class="lead text-muted mx-auto" style="max-width: 600px;">
                Panel kontrol terpadu untuk mengelola seluruh konten visual dan hak akses pengguna Journal harian Anda.
            </p>
            
            <div class="row mt-5">
                <div class="col-md-6 mb-4 text-start">
                    <a href="gallery.php" class="card-link">
                        <div class="card-menu bg-gallery shadow-lg">
                            <h3>Gallery Content</h3>
                            <p>Kelola, unggah, dan modifikasi koleksi foto dalam sistem.</p>
                            <span class="btn-action">Buka Folder →</span>
                        </div>
                    </a>
                </div>

                <div class="col-md-6 mb-4 text-start">
                    <a href="user.php" class="card-link">
                        <div class="card-menu bg-user shadow-lg">
                            <h3 class="text-dark-custom">User Security</h3>
                            <p class="text-dark-custom">Kelola kredensial login dan pengaturan profil administrator.</p>
                            <span class="btn-action text-dark-custom bg-dark-custom">Atur Akun →</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>