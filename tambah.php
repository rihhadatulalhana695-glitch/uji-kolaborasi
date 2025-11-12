<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'config.php';

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_guru = $_POST['nama_guru'];
    $status_absen = $_POST['status_absen'];
    $tanggal_absensi = $_POST['tanggal_absensi'];

    $sql = "INSERT INTO absensi (nama_guru, status_absen, tanggal_absensi) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $nama_guru, $status_absen, $tanggal_absensi);

    if ($stmt->execute()) {
        echo "<script>alert('Absensi berhasil ditambahkan!'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Error: " . $stmt->error . "');</script>";
    }
    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Absensi - Absensi Guru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #2196F3 0%, #21CBF3 100%);
            color: white;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,.75);
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }
        .sidebar .nav-link:hover {
            color: white;
            background-color: rgba(255,255,255,.1);
            transform: translateX(5px);
        }
        .sidebar .nav-link.active {
            color: white;
            background-color: rgba(255,255,255,.2);
            border-left: 4px solid white;
        }
        .main-content {
            padding: 20px;
            background: #f8f9fa;
            min-height: 100vh;
        }
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,.1);
            transition: all 0.3s ease;
            background: linear-gradient(135deg, rgba(255,255,255,0.95) 0%, rgba(248,250,255,0.95) 100%);
            backdrop-filter: blur(10px);
        }
        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,.2);
        }
        .form-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 20px;
            overflow: hidden;
        }
        .form-card .card-body {
            background: rgba(255,255,255,0.95);
            color: #333;
            margin: 3px;
            border-radius: 17px;
        }
        .btn-custom {
            background: linear-gradient(135deg, #2196F3 0%, #21CBF3 100%);
            border: none;
            color: white;
            border-radius: 8px;
            padding: 12px 24px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            background: linear-gradient(135deg, #1976D2 0%, #00BCD4 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(33, 150, 243, 0.4);
        }
        .form-control, .form-select {
            border-radius: 12px;
            border: 2px solid #e9ecef;
            background: linear-gradient(135deg, rgba(255,255,255,0.8) 0%, rgba(248,250,255,0.8) 100%);
            transition: all 0.3s ease;
            font-weight: 500;
        }
        .form-control:focus, .form-select:focus {
            border-color: #2196F3;
            box-shadow: 0 0 0 0.3rem rgba(33, 150, 243, 0.15);
            background: white;
            transform: translateY(-2px);
        }
        .form-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 0.5rem;
        }
        .input-group-text {
            background: linear-gradient(135deg, #2196F3 0%, #21CBF3 100%);
            color: white;
            border: none;
            border-radius: 12px 0 0 12px;
        }
        .form-floating > label {
            color: #666;
        }
        .card-header {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-bottom: none;
            font-weight: 600;
            color: #495057;
        }
        .welcome-message {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .welcome-message h1 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }
        .welcome-message p {
            font-size: 1.2rem;
            opacity: 0.9;
            margin: 0;
        }
        .emoji-title {
            font-size: 1.8rem;
            margin-right: 0.5rem;
        }
        .sidebar h5 {
            font-weight: 700;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }
        .btn-custom {
            position: relative;
            overflow: hidden;
        }
        .btn-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        .btn-custom:hover::before {
            left: 100%;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-2 d-none d-md-block sidebar">
                <div class="position-sticky pt-3">
                    <h5 class="px-3 mb-3">
                        <i class="fas fa-school me-2"></i>Absensi Guru
                    </h5>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="tambah.php">
                                <i class="fas fa-plus-circle me-2"></i>Tambah Absensi
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php#view-attendance">
                                <i class="fas fa-list me-2"></i>Lihat Absensi
                            </a>
                        </li>
                        <li class="nav-item mt-3">
                            <a class="nav-link" href="logout.php">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a>
                        </li>
                    </ul>
                    <div class="px-3 mt-3">
                        <small>Selamat datang,<br><strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></small>
                    </div>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-10 ms-sm-auto px-md-4 main-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2"><span class="emoji-title">📝</span> Tambah Absensi</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <a href="index.php" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Kembali ke Dashboard
                        </a>
                    </div>
                </div>

                <!-- Welcome Message -->
                <div class="welcome-message mb-4">
                    <h1>✨ Selamat Datang di Form Tambah Absensi! ✨</h1>
                    <p>Silakan isi data absensi guru dengan lengkap dan akurat 📋</p>
                </div>

                <!-- Add Attendance Form -->
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="card form-card">
                            <div class="card-header text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i>📝 Form Tambah Absensi</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="">
                                    <div class="row">
                                        <div class="col-md-6 mb-4">
                                            <label for="nama_guru" class="form-label">
                                                <i class="fas fa-user-graduate me-1 text-primary"></i>👨‍🏫 Nama Guru
                                            </label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                                <input type="text" class="form-control" id="nama_guru" name="nama_guru" placeholder="Masukkan nama guru lengkap" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-4">
                                            <label for="status_absen" class="form-label">
                                                <i class="fas fa-clipboard-check me-1 text-success"></i>📊 Status Absen
                                            </label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-info-circle"></i></span>
                                                <select class="form-select" id="status_absen" name="status_absen" required>
                                                    <option value="">Pilih status kehadiran</option>
                                                    <option value="Hadir">✅ Hadir</option>
                                                    <option value="Tidak Hadir">❌ Tidak Hadir</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mb-4">
                                        <label for="tanggal_absensi" class="form-label">
                                            <i class="fas fa-calendar-alt me-1 text-info"></i>📅 Tanggal Absensi
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                            <input type="date" class="form-control" id="tanggal_absensi" name="tanggal_absensi" required>
                                        </div>
                                    </div>
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                        <a href="index.php" class="btn btn-outline-secondary me-md-2">
                                            <i class="fas fa-times me-1"></i>❌ Batal
                                        </a>
                                        <button type="submit" class="btn btn-custom">
                                            <i class="fas fa-save me-2"></i>💾 Tambah Absensi
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
