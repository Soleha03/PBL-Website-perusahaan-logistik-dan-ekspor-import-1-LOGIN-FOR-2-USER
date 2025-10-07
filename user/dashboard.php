<?php
session_start();
require('../admin/koneksi.php');

// Cek login
if (!isset($_SESSION['role']) || $_SESSION['role'] != "user") {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Get user data
$user_query = mysqli_query($koneksi, "SELECT * FROM users WHERE id = $user_id");
$user = mysqli_fetch_assoc($user_query);

// Get career applications count (jika ada)
$career_count = 0;
$career_result = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM lamaran WHERE email = '{$user['email']}'");
if ($career_result) {
    $career_data = mysqli_fetch_assoc($career_result);
    $career_count = $career_data['total'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?= $username ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">Great Group Indonesia - User Panel</a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">Halo, <?= $username ?>!</span>
                <a class="nav-link" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <!-- Welcome Card -->
            <div class="col-12">
                <div class="card mb-4">
                    <div class="card-body text-center">
                        <h2>Selamat Datang, <?= $username ?>!</h2>
                        <p class="text-muted">Dashboard pribadi Anda di Great Group Indonesia</p>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="col-md-4">
                <div class="card text-white bg-info mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5>Lamaran Kerja</h5>
                                <h3><?= $career_count ?></h3>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-briefcase fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card text-white bg-success mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5>Profile Status</h5>
                                <h6><?= empty($user['alamat']) ? 'Belum Lengkap' : 'Lengkap' ?></h6>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-user fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card text-white bg-warning mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5>Member Since</h5>
                                <h6><?= date('M Y', strtotime($user['created_at'])) ?></h6>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-calendar fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-tools"></i> Menu Utama</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <a href="profile.php" class="btn btn-outline-primary w-100">
                                    <i class="fas fa-user-edit"></i><br>
                                    Edit Profile
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="../index.php?open_modal=career#career" class="btn btn-outline-success w-100">
                                    <i class="fas fa-briefcase"></i><br>
                                    Lamar Kerja
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="../index.php#address" class="btn btn-outline-info w-100">
                                    <i class="fas fa-envelope"></i><br>
                                    Hubungi Kami
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="../index.php" class="btn btn-outline-secondary w-100">
                                    <i class="fas fa-home"></i><br>
                                    Homepage
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status Lamaran Kerja -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-briefcase"></i> Status Lamaran Kerja Saya</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        // Get career applications details
                        $career_detail = mysqli_query($koneksi, "SELECT * FROM lamaran WHERE email = '{$user['email']}' ORDER BY created_at DESC");
                        if (mysqli_num_rows($career_detail) > 0) {
                            echo '<div class="table-responsive">';
                            echo '<table class="table table-striped">';
                            echo '<thead><tr><th>Nama</th><th>Posisi</th><th>Tanggal Lamar</th><th>Status</th></tr></thead>';
                            echo '<tbody>';
                            while ($career = mysqli_fetch_assoc($career_detail)) {
                            // di dalam while ($career = mysqli_fetch_assoc($career_detail)) { ... }

                            $status = $career['status'];

                            // kasih warna badge sesuai status
                            $badgeClass = 'badge-secondary';
                            if ($status == 'Pending') {
                                $badgeClass = 'badge-warning';
                            } elseif ($status == 'Approved') {
                                $badgeClass = 'badge-success';
                            } elseif ($status == 'Rejected') {
                                $badgeClass = 'badge-danger';
                            }

                            echo '<tr>';
                            echo '<td>' . htmlspecialchars($career['nama_lengkap']) . '</td>';
                            echo '<td>' . htmlspecialchars($career['jurusan']) . '</td>';
                            echo '<td>' . date('d M Y', strtotime($career['created_at'])) . '</td>';
                            echo '<td>' . $career['status'] . '</td>';
                            echo '</tr>';

                            }
                            echo '</tbody></table>';
                            echo '</div>';
                        } else {
                            echo '<p class="text-muted">Belum ada lamaran kerja yang dikirim.</p>';
                            echo '<a href="../index.php#career" class="btn btn-success">Lamar Sekarang</a>';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Info -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-info-circle"></i> Informasi Terbaru</h5>
                    </div>
                    <div class="card-body">
                        <p>Selamat datang di portal user Great Group Indonesia. Dari sini Anda dapat:</p>
                        <ul>
                            <li>Mengelola profile pribadi Anda</li>
                            <li>Melihat status lamaran kerja</li>
                            <li>Mengajukan pertanyaan atau request layanan</li>
                            <li>Mendapatkan informasi terbaru perusahaan</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>