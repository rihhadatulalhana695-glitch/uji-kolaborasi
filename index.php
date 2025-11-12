<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'config.php';



// Fetch summary data
$sql_summary = "SELECT
    COUNT(*) as total_absensi,
    SUM(CASE WHEN status_absen = 'Hadir' THEN 1 ELSE 0 END) AS jumlah_hadir,
    SUM(CASE WHEN status_absen = 'Tidak Hadir' THEN 1 ELSE 0 END) AS jumlah_tidak_hadir
FROM absensi";
$result_summary = $conn->query($sql_summary);
$summary = $result_summary->fetch_assoc();

// Fetch all absensi data
$sql = "SELECT * FROM absensi ORDER BY tanggal_absensi DESC, created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi Guru - Admin Panel</title>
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
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,.08);
            transition: all 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,.15);
        }
        .summary-card {
            background: linear-gradient(135deg, #2196F3 0%, #21CBF3 100%);
            color: white;
        }
        .summary-card .card-body {
            padding: 2rem;
        }
        .summary-card i {
            font-size: 3rem;
            opacity: 0.8;
        }
        .summary-card h3 {
            font-size: 2.5rem;
            font-weight: 700;
            margin: 0.5rem 0;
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
        .table {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,.08);
        }
        .table thead th {
            background: linear-gradient(135deg, #2196F3 0%, #21CBF3 100%);
            color: white;
            border: none;
            font-weight: 600;
        }
        .badge {
            font-size: 0.8em;
            padding: 0.5em 0.75em;
        }
        .form-control, .form-select {
            border-radius: 8px;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
        }
        .form-control:focus, .form-select:focus {
            border-color: #2196F3;
            box-shadow: 0 0 0 0.2rem rgba(33, 150, 243, 0.25);
        }
        .card-header {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-bottom: none;
            font-weight: 600;
            color: #495057;
        }
        .dashboard-header {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 5px 15px rgba(0,0,0,.08);
        }
        .stats-number {
            font-size: 2rem;
            font-weight: bold;
            color: #495057;
        }
        .emoji-icon {
            font-size: 4rem;
            animation: bounce 2s infinite;
        }
        .emoji-small {
            font-size: 1.5rem;
            vertical-align: middle;
        }
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-10px);
            }
            60% {
                transform: translateY(-5px);
            }
        }
        .card:hover .emoji-icon {
            animation: none;
            transform: scale(1.1);
        }
        .welcome-message {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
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
                            <a class="nav-link active" href="index.php">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="tambah.php">
                                <i class="fas fa-plus-circle me-2"></i>Tambah Absensi
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#view-section">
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
                    <h1 class="h2">Dashboard Absensi Guru</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <a href="tambah.php" class="btn btn-custom me-2">
                            <i class="fas fa-plus me-1"></i>Tambah Absensi
                        </a>
                        <button class="btn btn-sm btn-outline-secondary" onclick="window.print()">
                            <i class="fas fa-print me-1"></i>Cetak Laporan
                        </button>
                    </div>
                </div>

                <!-- Summary Cards -->
                <div class="row mb-4">
                    <div class="col-md-4 mb-4">
                        <div class="card summary-card text-center">
                            <div class="card-body">
                                <div class="emoji-icon mb-3">📊</div>
                                <i class="fas fa-users mb-2"></i>
                                <h5 class="card-title">Total Absensi</h5>
                                <h3><?php echo $summary['total_absensi'] ?? 0; ?> <span class="emoji-small">📈</span></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card summary-card text-center">
                            <div class="card-body">
                                <div class="emoji-icon mb-3">✅</div>
                                <i class="fas fa-check-circle mb-2"></i>
                                <h5 class="card-title">Jumlah Hadir</h5>
                                <h3><?php echo $summary['jumlah_hadir'] ?? 0; ?> <span class="emoji-small">😊</span></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card summary-card text-center">
                            <div class="card-body">
                                <div class="emoji-icon mb-3">❌</div>
                                <i class="fas fa-times-circle mb-2"></i>
                                <h5 class="card-title">Jumlah Tidak Hadir</h5>
                                <h3><?php echo $summary['jumlah_tidak_hadir'] ?? 0; ?> <span class="emoji-small">😴</span></h3>
                            </div>
                        </div>
                    </div>
                </div>



                <!-- View Attendance Section -->
                <div id="view-section">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-list me-2"></i>Data Absensi</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Nama Guru</th>
                                            <th>Status Absen</th>
                                            <th>Tanggal Absensi</th>
                                            <th>Waktu Dibuat</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if ($result->num_rows > 0) {
                                            while($row = $result->fetch_assoc()) {
                                                $statusClass = $row["status_absen"] == "Hadir" ? "text-success" : "text-danger";
                                                echo "<tr>
                                                        <td>" . $row["id"]. "</td>
                                                        <td>" . htmlspecialchars($row["nama_guru"]). "</td>
                                                        <td><span class='badge bg-" . ($row["status_absen"] == "Hadir" ? "success" : "danger") . "'>" . $row["status_absen"]. "</span></td>
                                                        <td>" . $row["tanggal_absensi"]. "</td>
                                                        <td>" . $row["created_at"]. "</td>
                                                      </tr>";
                                            }
                                        } else {
                                            echo "<tr><td colspan='5' class='text-center text-muted'>Belum ada data absensi</td></tr>";
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    <?php $conn->close(); ?>
</body>
</html>
