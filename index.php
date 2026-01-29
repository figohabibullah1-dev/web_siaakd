<?php
ob_start();
session_start();
date_default_timezone_set("Asia/Jakarta");
$conn = mysqli_connect("localhost", "root", "", "db_siakad");

// 1. LOGOUT
if (isset($_GET['aksi']) && $_GET['aksi'] == 'logout') {
    session_destroy();
    header("Location: index.php");
    exit;
}

// 2. LOGIN
if (isset($_POST['login'])) {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);
    $q = mysqli_query($conn, "SELECT * FROM users WHERE username='$user' AND password='$pass'");
    if (mysqli_num_rows($q) > 0) {
        $d = mysqli_fetch_assoc($q);
        $_SESSION['status'] = 'login';
        $_SESSION['username'] = $d['username'];
        $_SESSION['role'] = $d['role'];
        header("Location: index.php?p=dashboard");
        exit;
    }
}

if (!isset($_SESSION['status'])) {
    include "views/login_page.php";
    exit;
}

$user_now = $_SESSION['username'];
$role_now = $_SESSION['role'];
$page = $_GET['p'] ?? 'dashboard';

// AMBIL DATA USER TERBARU
$user_query = mysqli_query($conn, "SELECT * FROM users WHERE username='$user_now'");
$user_data = mysqli_fetch_assoc($user_query);

// FIX PATH FOTO PROFIL
$path_asal = "assets/img/" . $user_data['foto'];
if (!empty($user_data['foto']) && file_exists($path_asal)) {
    $foto_path = $path_asal;
} else {
    $foto_path = "https://ui-avatars.com/api/?name=" . urlencode($user_data['nama_lengkap']) . "&background=be0000&color=fff&bold=true";
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAKAD PRO - Universitas Bung Karno</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            overflow-x: hidden;
        }

        #sidebar {
            min-width: 260px;
            max-width: 260px;
            min-height: 100vh;
            background: #be0000;
            transition: all 0.3s;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        #sidebar.toggled {
            margin-left: -260px;
        }

        #sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            border-radius: 12px;
            margin: 4px 15px;
            padding: 12px 15px;
            font-size: 14px;
            transition: 0.2s;
        }

        #sidebar .nav-link:hover {
            color: white;
            background: rgba(255, 255, 255, 0.1);
        }

        #sidebar .nav-link.active {
            color: white;
            background: rgba(0, 0, 0, 0.15);
            font-weight: 600;
        }

        #sidebar .menu-label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: rgba(255, 255, 255, 0.5);
            padding: 25px 25px 8px;
            font-weight: 800;
        }

        .main-content {
            width: 100%;
            background: #f8f9fa;
            min-height: 100vh;
        }

        #menu-toggle {
            background: transparent;
            border: none;
            color: #be0000;
            font-size: 24px;
        }

        .marquee-container {
            background: #f1f1f1;
            border-radius: 50px;
            flex-grow: 1;
            margin: 0 20px;
            overflow: hidden;
            padding: 8px 0;
        }

        .marquee-text {
            display: inline-block;
            white-space: nowrap;
            animation: scrollText 25s linear infinite;
            color: #444;
            font-size: 13px;
        }

        @keyframes scrollText {
            0% {
                transform: translateX(100%);
            }

            100% {
                transform: translateX(-100%);
            }
        }

        .profile-img-nav {
            width: 38px;
            height: 38px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid #fff;
        }

        .dropend .dropdown-menu {
            margin-left: 10px !important;
            border: none;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            border-radius: 12px;
            padding: 8px;
            min-width: 200px;
        }

        .dropend .dropdown-item {
            border-radius: 8px;
            padding: 10px 15px;
            font-size: 13px;
        }

        .dropend .dropdown-item:hover {
            background-color: #be0000;
            color: white;
        }

        @media (max-width: 768px) {
            #sidebar {
                margin-left: -260px;
                position: fixed;
            }

            #sidebar.toggled {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>
    <div class="d-flex" id="wrapper">
        <nav id="sidebar" class="no-print shadow">
            <div class="fw-bold fs-5 py-4 text-center text-white border-bottom border-danger border-opacity-25" style="letter-spacing: 2px;">
                <i class="bi bi-mortarboard-fill me-2"></i>UBK SIAKAD
            </div>

            <div class="nav flex-column mt-2">
                <a href="index.php?p=dashboard" class="nav-link <?= $page == 'dashboard' ? 'active' : '' ?>">
                    <i class="bi bi-grid-1x2-fill me-2"></i> Dashboard
                </a>

                <?php if ($role_now == 'admin'): ?>
                    <div class="menu-label">Administrator</div>
                    <a href="index.php?p=p_users" class="nav-link <?= $page == 'p_users' ? 'active' : '' ?>">
                        <i class="bi bi-people-fill me-2"></i> Kelola User
                    </a>
                    <a href="index.php?p=p_jadwal" class="nav-link <?= $page == 'p_jadwal' ? 'active' : '' ?>">
                        <i class="bi bi-calendar-range me-2"></i> Plotting Jadwal
                    </a>
                    <a href="index.php?p=input_tagihan" class="nav-link <?= $page == 'input_tagihan' ? 'active' : '' ?>">
                        <i class="bi bi-cash-stack me-2"></i> Input Tagihan
                    </a>

                <?php elseif ($role_now == 'dosen'): ?>
                    <div class="menu-label">Layanan Dosen</div>
                    <a href="index.php?p=jadwal_dosen" class="nav-link <?= $page == 'jadwal_dosen' ? 'active' : '' ?>">
                        <i class="bi bi-journal-text me-2"></i> Jadwal Mengajar
                    </a>
                    <a href="index.php?p=input_nilai" class="nav-link <?= $page == 'input_nilai' ? 'active' : '' ?>">
                        <i class="bi bi-pencil-square me-2"></i> Input Nilai
                    </a>
                    <a href="index.php?p=rekap_tugas" class="nav-link <?= $page == 'rekap_tugas' ? 'active' : '' ?>">
                        <i class="bi bi-folder-check me-2"></i> Rekap Jawaban
                    </a>

                <?php else: ?>
                    <div class="menu-label">Layanan Mahasiswa</div>
                    <a href="index.php?p=jadwal" class="nav-link <?= $page == 'jadwal' ? 'active' : '' ?>">
                        <i class="bi bi-book me-2"></i> Jadwal & Tugas
                    </a>

                    <div class="dropend">
                        <a class="nav-link dropdown-toggle <?= ($page == 'absensi_mhs') ? 'active' : '' ?>" data-bs-toggle="dropdown">
                            <i class="bi bi-calendar-check me-2"></i> Absensi
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <h6 class="dropdown-header">Pilih Semester</h6>
                            </li>
                            <?php for ($i = 1; $i <= 8; $i++): ?>
                                <li><a class="dropdown-item" href="index.php?p=absensi_mhs&smt=<?= $i ?>">Semester <?= $i ?></a></li>
                            <?php endfor; ?>
                        </ul>
                    </div>

                    <a href="index.php?p=krs" class="nav-link <?= $page == 'krs' ? 'active' : '' ?>">
                        <i class="bi bi-file-earmark-text me-2"></i> KHS
                    </a>
                    <a href="index.php?p=ipk" class="nav-link <?= $page == 'ipk' ? 'active' : '' ?>">
                        <i class="bi bi-award-fill me-2"></i> IPK
                    </a>
                    <a href="index.php?p=tagihan_mahasiswa" class="nav-link <?= $page == 'tagihan_mahasiswa' ? 'active' : '' ?>">
                        <i class="bi bi-wallet2 me-2"></i> Tagihan Pembayaran
                    </a>
                <?php endif; ?>
            </div>
        </nav>

        <div class="main-content">
            <header class="bg-white p-2 border-bottom d-flex align-items-center shadow-sm sticky-top no-print">
                <button id="menu-toggle" class="ms-2"><i class="bi bi-list"></i></button>
                <div class="marquee-container d-none d-lg-block">
                    <div class="marquee-text">
                        🚀 <b>SIAKAD UBK:</b> Selamat datang, <?= htmlspecialchars($user_data['nama_lengkap']) ?>! | 📅 <?= date('d M Y') ?>
                    </div>
                </div>
                <div class="dropdown ms-auto me-3">
                    <div class="d-flex align-items-center dropdown-toggle" data-bs-toggle="dropdown" style="cursor:pointer">
                        <div class="me-2 text-end d-none d-sm-block">
                            <div class="fw-bold small" style="font-size: 13px;"><?= htmlspecialchars($user_data['nama_lengkap']) ?></div>
                            <div class="text-muted" style="font-size: 10px;"><?= strtoupper($role_now) ?></div>
                        </div>
                        <img src="<?= $foto_path ?>" class="profile-img-nav">
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-3 p-2">
                        <li><a class="dropdown-item py-2" href="index.php?p=profil"><i class="bi bi-person me-2"></i>Profil</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item text-danger py-2" href="index.php?aksi=logout"><i class="bi bi-power me-2"></i>Keluar</a></li>
                    </ul>
                </div>
            </header>

            <main class="p-4">
                <?php
                $file = "views/" . $page . ".php";
                if (file_exists($file)) {
                    include $file;
                } else {
                    echo "<div class='alert alert-danger'>Halaman <b>$page</b> tidak ditemukan!</div>";
                }
                ?>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('menu-toggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('toggled');
        });
    </script>
</body>

</html>