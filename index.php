<?php
//login session
session_start();


include "koneksi.php";

$data = mysqli_query($conn, "SELECT * FROM desa");

$aktif = 0;
$hampir = 0;
$kedaluwarsa = 0;
$today = date("Y-m-d");
$warning = date("Y-m-d", strtotime("+30 days"));

while ($row = mysqli_fetch_assoc($data)) {
    if ($row['tanggal_kedaluwarsa'] < $today) {
        $kedaluwarsa++;
    } elseif ($row['tanggal_kedaluwarsa'] <= $warning) {
        $hampir++;
    } else {
        $aktif++;
    }
}

$kecamatanData = mysqli_query($conn, "SELECT kecamatan, COUNT(*) as jumlah FROM desa GROUP BY kecamatan");

$labels = [];
$jumlah = [];

while ($row = mysqli_fetch_assoc($kecamatanData)) {
    $labels[] = $row['kecamatan'];
    $jumlah[] = $row['jumlah'];
}

// Default halaman aktif diubah menjadi 'data_desa' jika parameter page belum ada
$page = isset($_GET['page']) ? $_GET['page'] : 'data_desa';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <title>Data Desa</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * {
            box-sizing: border-box;
        }

        html,
        body {
            height: 100%;
            margin: 0;
            overflow-x: hidden;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: #f5f6fa;
            font-family: 'Segoe UI', sans-serif;
        }

        /* Navbar Header di Atas Menggantikan Sidebar */
        .top-navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background: #ffffff;
            color: #17203a;
            padding: 14px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            gap: 20px;
        }

        .navbar-brand-custom {
            font-size: 1.15rem;
            font-weight: 800;
            color: #17203a;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }

        .navbar-brand-custom i {
            color: #2147b5;
            font-size: 1.3rem;
        }

        .navbar-nav-custom {
            list-style: none;
            display: flex;
            gap: 8px;
            margin: 0 0 0 auto;
            padding: 0;
            align-items: center;
            flex-wrap: wrap;
        }

        .navbar-nav-custom li a {
            color: #333c4d;
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 600;
            padding: 8px 14px;
            border-radius: 6px;
            transition: 0.2s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .navbar-nav-custom li a:hover,
        .navbar-nav-custom li.active > a {
            color: #2147b5;
        }

        .navbar-nav-custom li.active > a {
            border-bottom: 3px solid #2147b5;
            border-radius: 6px 6px 0 0;
        }

        .navbar-search-btn {
            background: transparent;
            border: none;
            color: #333c4d;
            font-size: 1.05rem;
            padding: 8px 10px;
            cursor: pointer;
        }

        .navbar-cta-btn {
            background: #2147b5;
            color: #fff !important;
            font-weight: 700;
            padding: 10px 22px !important;
            border-radius: 30px !important;
            white-space: nowrap;
        }

        .navbar-cta-btn:hover {
            background: #17368d;
            color: #fff !important;
        }

        /* Area Konten Utama di Bawah Navbar */
        #content {
            width: 100%;
            padding: 20px;
            padding-top: 85px; /* Memberikan ruang agar konten tidak tertutup fixed navbar */
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
            overflow-y: scroll;
        }

        /* Homepage Banner */
        .hero-banner {
            background: #2147b5;
            border-radius: 0;
            color: white;
            padding: 70px 40px 120px 40px;
            margin-bottom: 25px;
            margin-left: -20px;
            margin-right: -20px;
            margin-top: -20px;
            position: relative;
            overflow: hidden;
            
            min-height: 90vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        /* Pola titik-titik dekoratif pojok kiri atas */
        .hero-banner::before {
            content: "";
            position: absolute;
            top: 20px;
            left: 20px;
            width: 150px;
            height: 150px;
            background-image: radial-gradient(rgba(255,255,255,0.35) 2.5px, transparent 2.5px);
            background-size: 20px 20px;
            pointer-events: none;
            z-index: 0;
        }

        /* Lingkaran samar dekoratif kanan atas */
        .hero-banner::after {
            content: "";
            position: absolute;
            top: -120px;
            right: 5%;
            width: 480px;
            height: 480px;
            border: 2px solid rgba(255,255,255,0.08);
            border-radius: 50%;
            box-shadow: 0 0 0 60px rgba(255,255,255,0.04);
            pointer-events: none;
            z-index: 0;
        }

        .hero-wave {
            position: absolute;
            left: 0;
            bottom: -2px;
            width: 100%;
            line-height: 0;
            z-index: 1;
        }

        .hero-wave svg {
            display: block;
            width: 100%;
            height: auto;
        }

        .hero-banner .row {
            position: relative;
            z-index: 2;
        }

        /* Ruang Kosong untuk Gambar */
        .hero-illustration {
            position: relative;
            width: 100%;
            max-width: 420px;
            height: 380px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        
        .hero-illustration img {
            max-width: 120%;
            max-height: 120%;
            object-fit: contain;
        }

        .hero-banner h1 {
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 15px;
        }

        .hero-banner p {
            font-size: 1.05rem;
            opacity: 0.9;
            max-width: 650px;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .hero-btn-group {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .hero-btn-primary {
            background: #ffffff;
            color: #2147b5;
            font-weight: 600;
            padding: 12px 30px;
            border-radius: 30px;
            text-decoration: none;
            transition: 0.3s;
            box-shadow: 0 2px 6px rgba(0,0,0,0.15);
        }

        .hero-btn-primary:hover {
            background: #f0f0f0;
            color: #17368d;
        }

        .hero-btn-outline {
            background: transparent;
            color: #ffffff;
            font-weight: 600;
            padding: 12px 30px;
            border-radius: 30px;
            border: 2px solid rgba(255,255,255,0.7);
            text-decoration: none;
            transition: 0.3s;
        }

        .hero-btn-outline:hover {
            background: rgba(255,255,255,0.1);
            color: #ffffff;
            border-color: #ffffff;
        }

        /* Chart & Table Styles */
        .chart-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            margin-bottom: 0px;
        }

        .chart-card h6 {
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 10px;
            color: #333;
            text-align: center;
        }

        .table-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            margin: 0;
            width: 100%;
            overflow-x: hidden;
        }

        .btn-container {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }

        .table-scroll {
            max-height: 625px;
            overflow-y: auto;
            overflow-x: auto;
            border: 1px solid #dee2e6;
            border-radius: 10px;
            width: 100%;
        }

        .table-scroll table {
            margin-bottom: 0;
            width: 100%;
            font-size: 0.9rem;
        }

        .table-scroll thead th {
            position: sticky;
            top: 0;
            z-index: 100;
            background: #212529;
            color: white;
            white-space: nowrap;
        }

        th.sortable {
            cursor: pointer;
            position: relative;
        }

        th.sortable:hover {
            background-color: #34495e !important;
        }

        th.sortable::after {
            content: ' ⇅';
            font-size: 0.8rem;
            color: #bdc3c7;
        }

        .upload-box {
            display: flex;
            align-items: center;
            width: 100%;
            border: 1px solid #d9d9d9;
            border-radius: 3px;
            overflow: hidden;
            background: #fff;
        }

        .upload-btn {
            background: #2147b5;
            color: white;
            font-size: 12px;
            font-weight: bold;
            padding: 11px 22px;
            cursor: pointer;
            margin: 0;
            transition: .3s;
        }

        .upload-btn:hover {
            background: #17368d;
        }

        .upload-btn input {
            display: none;
        }

        .file-name {
            flex: 1;
            padding: 0 15px;
            color: #777;
            font-size: 14px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .form-label {
            font-weight: 600;
            margin-bottom: 6px;
        }

        .footer-custom {
            background-color: #1a38b1;
            color: #ffffff;
            padding: 50px 40px 20px 40px;
            margin-top: auto;
            margin-left: -20px;
            margin-right: -20px;
            margin-bottom: -20px;
            position: relative;
            background-image: radial-gradient(rgba(255, 255, 255, 0.08) 1.5px, transparent 1.5px);
            background-size: 16px 16px;
        }

        .footer-custom h5 {
            font-size: 1.15rem;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .footer-custom p, .footer-custom a {
            font-size: 0.9rem;
            color: #e0e0e0;
            text-decoration: none;
            line-height: 1.6;
        }

        .footer-custom a:hover {
            color: #ffffff;
            text-decoration: underline;
        }

        .footer-social-icons {
            display: flex;
            gap: 12px;
            margin-top: 20px;
        }

        .footer-social-icons a {
            width: 36px;
            height: 36px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            transition: 0.2s;
        }

        .footer-social-icons a:hover {
            background: rgba(255, 255, 255, 0.25);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.15);
            margin-top: 40px;
            padding-top: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            font-size: 0.85rem;
            color: #cfd8dc;
        }
    </style>
</head>

<body>
    <!-- Navbar Header di Atas (Menggantikan Sidebar) -->
    <nav class="top-navbar">
        <a class="navbar-brand-custom" href="#dashboard">
            <i class="fa-solid fa-gear"></i> Domain Desa
        </a>
        <ul class="navbar-nav-custom">
            <li class="active">
                <a href="#dashboard" onclick="scrollToSection('dashboard', event)">Dashboard</a>
            </li>
            <li>
                <a href="#tabel-data-section" onclick="scrollToSection('tabel-data-section', event)">Status Desa</a>
            </li>
            <li>
                <a href="#footer-section" onclick="scrollToSection('footer-section', event)">Kontak</a>
            </li>
            
        </ul>
        <button class="navbar-search-btn" type="button" aria-label="Cari">
            <i class="fa-solid fa-magnifying-glass"></i>
        </button>
        <a href="login.php" class="navbar-cta-btn text-decoration-none">
            Login
        </a>
    </nav>

    <!-- Konten Utama -->
    <div id="content">
        <main class="flex-grow-1">
            <!-- Halaman Dashboard -->
            <div id="dashboard" class="page-content">
                
                <!-- Homepage Banner -->
                <div class="hero-banner">
                    <div class="row align-items-center">
                        <div class="col-lg-7 ps-lg-5">
                            <h1>Domain Desa</h1>
                            <p>Layanan terpadu untuk pengajuan, pengelolaan, dan pemantauan status domain desa (.desa.id) serta penanganan aduan masyarakat secara cepat, transparan, dan efisien.</p>
                            <div class="hero-btn-group">
                                <button type="button" class="hero-btn-primary border-0" data-bs-toggle="modal" data-bs-target="#modalAjukanDomain">
                                    Pengajuan Domain
                                </button>
                                
                            </div>
                        </div>
                        <div class="col-lg-5 d-none d-lg-flex justify-content-center">
                            <div class="hero-illustration">
                                
                                <img src="images/hero.png" alt="Ilustrasi Service Desk">
                            </div>
                        </div>
                    </div>

                    <!-- Gelombang dekoratif di bawah banner -->
                    <div class="hero-wave">
                        <svg viewBox="0 0 1440 150" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill="#f5f6fa" d="M0,80 C240,150 480,0 720,40 C960,80 1200,150 1440,90 L1440,150 L0,150 Z"></path>
                        </svg>
                    </div>
                </div>

                <!-- Modal Popup Form Pengajuan Domain -->
                <div class="modal fade" id="modalAjukanDomain" tabindex="-1" aria-labelledby="modalAjukanDomainLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title" id="modalAjukanDomainLabel"><i class="fa-solid fa-file-circle-plus me-2"></i> Form Pengajuan Domain & Upload Berkas Persyaratan</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form id="formAjukanDomainMaster" action="proses_pengajuan.php" method="POST" enctype="multipart/form-data">
                                    <input type="hidden" id="form_mode" name="form_mode" value="tambah">
                                    <input type="hidden" id="id_lama" name="id_lama" value="">

                                    <!-- Bagian 1: Data Desa -->
                                    <h6 class="text-primary fw-bold mb-3"><i class="fa-solid fa-building-user me-1"></i> 1. Informasi Data Desa</h6>
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label font-weight-bold text-secondary">ID Desa</label>
                                            <input type="text" name="id" id="desa_id" class="form-control" placeholder="Contoh: 32170060" required>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Nama Desa</label>
                                            <input type="text" name="nama_desa" id="nama_desa" class="form-control" placeholder="Nama Desa" required>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Nama Kecamatan</label>
                                            <input type="text" name="kecamatan" id="kecamatan" class="form-control" placeholder="Nama Kecamatan" required>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label">Domain yang Diajukan</label>
                                            <input type="text" name="domain" id="domain" class="form-control" placeholder="Contoh: namadesa.desa.id" required>
                                        </div>
                                    </div>
                                    

                                    <hr class="my-4">

                                    <!-- Bagian 2: Upload Berkas Persyaratan -->
                                    <h6 class="text-primary fw-bold mb-3"><i class="fa-solid fa-cloud-arrow-up me-1"></i> 2. Upload Dokumen Persyaratan</h6>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">
                                                Surat Permohonan Fasilitasi Domain desa.id <span class="text-danger">*</span>
                                            </label>
                                            <div class="upload-box">
                                                <label class="upload-btn">
                                                    CHOOSE FILE
                                                    <input type="file" name="surat_permohonan" required hidden>
                                                </label>
                                                <span class="file-name">Upload Dokumen.pdf</span>
                                            </div>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">
                                                Surat Keputusan Pengangkatan Kepala Desa <span class="text-danger">*</span>
                                            </label>
                                            <div class="upload-box">
                                                <label class="upload-btn">
                                                    CHOOSE FILE
                                                    <input type="file" name="surat_keputusan" required hidden>
                                                </label>
                                                <span class="file-name">Upload Dokumen.pdf</span>
                                            </div>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">
                                                Surat Kuasa <span class="text-danger">*</span>
                                            </label>
                                            <div class="upload-box">
                                                <label class="upload-btn">
                                                    CHOOSE FILE
                                                    <input type="file" name="surat_kuasa" required hidden>
                                                </label>
                                                <span class="file-name">Upload Dokumen.pdf</span>
                                            </div>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">
                                                Surat Penunjukan Admin Website desa.id <span class="text-danger">*</span>
                                            </label>
                                            <div class="upload-box">
                                                <label class="upload-btn">
                                                    CHOOSE FILE
                                                    <input type="file" name="surat_penunjukan" required hidden>
                                                </label>
                                                <span class="file-name">Upload Dokumen.pdf</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex gap-2 justify-content-end mt-4">
                                        <button type="button" class="btn btn-secondary rounded-3 px-4" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary rounded-3 px-4" id="btnSimpanForm">Kirim Pengajuan Domain</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Wrapper Tabel dan Chart Status Desa -->
                <div id="tabel-data-section" class="d-flex gap-3 flex-wrap flex-lg-nowrap align-items-stretch mb-3 pt-3">
                    <div class="table-card flex-grow-1 d-flex flex-column" style="flex-basis: 75%; min-width: 0;">
                        <div class="btn-container d-flex justify-content-end align-items-center flex-wrap gap-2">
                            <div class="search-box">
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                                    <input type="text" id="searchDesa" class="form-control border-start-0" placeholder="Cari nama desa/kecamatan..." style="max-width: 250px; font-size: 13px;">
                                </div>
                            </div>
                        </div>

                        <div class="table-scroll flex-grow-1">
                                <table class="table table-bordered table-striped mt-2 mb-0">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>No</th>
                                            <th class="sortable" onclick="sortTable(1)">ID Desa</th>
                                            <th class="sortable" onclick="sortTable(2)">Nama Desa</th>
                                            <th class="sortable" onclick="sortTable(3)">Kecamatan</th>
                                            <th class="sortable" onclick="sortTable(4)">Domain</th>
                                            <th class="sortable" onclick="sortTable(5)">Tgl Aktif</th>
                                            <th class="sortable" onclick="sortTable(6)">Tgl Kedaluwarsa</th>
                                            <th class="sortable" onclick="sortTable(7)">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $dataTable = mysqli_query($conn, "SELECT * FROM desa");
                                        $no = 1;
                                        while ($row = mysqli_fetch_assoc($dataTable)) {
                                            if ($row['tanggal_kedaluwarsa'] < $today) {
                                                $status = "Kedaluwarsa";
                                                $badge = "danger";
                                            } elseif ($row['tanggal_kedaluwarsa'] <= $warning) {
                                                $status = "Hampir";
                                                $badge = "warning";
                                            } else {
                                                $status = "Aktif";
                                                $badge = "success";
                                            }
                                            ?>
                                            <tr class="row-desa">
                                                <td><?= $no++ ?></td>
                                                <td><strong><?= htmlspecialchars($row['id']) ?></strong></td>
                                                <td><?= htmlspecialchars($row['nama_desa']) ?></td>
                                                <td><?= htmlspecialchars($row['kecamatan']) ?></td>
                                                <td><?= htmlspecialchars($row['domain']) ?></td>
                                                <td><?= date('d/m/Y', strtotime($row['tanggal_aktif'])) ?></td>
                                                <td><?= date('d/m/Y', strtotime($row['tanggal_kedaluwarsa'])) ?></td>
                                                <td><span class="badge bg-<?= $badge ?>"><?= $status ?></span></td>
                                        
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                    </div>

                    <!-- Pembungkus Chart Status Desa -->
                    <div style="flex-basis: 25%; min-width: 250px; display: flex; flex-direction: column; gap: 15px;">
                            <div class="chart-card flex-fill d-flex flex-column justify-content-between">
                                <h6>Statistik per Kecamatan</h6>
                                <div style="position: relative; height: 180px; width: 100%; margin: auto;">
                                    <canvas id="chartKecamatanDesa"></canvas>
                                </div>
                            </div>
                            <div class="chart-card flex-fill d-flex flex-column justify-content-between">
                                <h6>Status Domain</h6>
                                <div style="position: relative; height: 180px; width: 100%; margin: auto;">
                                    <canvas id="chartStatusDesa"></canvas>
                                </div>
                            </div>
                        </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer id="footer-section" class="footer-custom">
            <div class="container-fluid px-0">
                <div class="row">
                    <div class="col-lg-6 mb-4 mb-lg-0">
                        <h5>Get In Touch</h5>
                        <p class="mb-2"><i class="fa-solid fa-location-dot me-2"></i> Gedung A Lantai 4 Komplek Perkantoran Pemerintah Kabupaten Bandung Barat Jl. Raya Padalarang-Cisarua Km.2 Ngamprah</p>
                        <p class="mb-2"><i class="fa-solid fa-globe me-2"></i> diskominfotik.bandungbaratkab.go.id/</p>
                        <p class="mb-3"><i class="fa-solid fa-envelope me-2"></i> diskominfotik@bandungbaratkab.go.id</p>
                        <div class="footer-social-icons">
                            <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                            <a href="#"><i class="fa-brands fa-youtube"></i></a>
                            <a href="#"><i class="fa-brands fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
                <div class="footer-bottom">
                    <span>PLASTIK © 2019, Service Desk © 2026, All Right Reserved.</span>
                    <span>Designed By <a href="#" class="text-white text-decoration-underline">Diskominfotik KBB</a></span>
                </div>
            </div>
        </footer>
    </div>

    <!-- script js -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const inputs = document.querySelectorAll(".upload-btn input[type='file']");
            inputs.forEach(function (input) {
                input.addEventListener("change", function () {
                    const fileNameSpan = this.closest(".upload-box").querySelector(".file-name");
                    if (this.files.length > 0) {
                        fileNameSpan.textContent = this.files[0].name;
                    } else {
                        fileNameSpan.textContent = "Upload Dokumen.pdf";
                    }
                });
            });
        });
    </script>
    <script>
        var formElement = document.getElementById('collapseFormDesa');
        var formTrigger = formElement ? new bootstrap.Collapse(formElement, { toggle: false }) : null;

        function bukaFormTambah() {
            if (!formTrigger) return;
            $('#formMasterDesa')[0].reset();
            $('#form_mode').val('tambah');
            $('#id_lama').val('');
            $('#desa_id').val('').prop('readonly', false).removeClass('bg-light');
            $('#btnSimpanForm').text('Simpan Baru');
            $('#formTitle').text('FORM TAMBAH DATA DESA BARU');
            formTrigger.show();
            $('html, body').animate({ scrollTop: $("#collapseFormDesa").offset().top - 20 }, 300);
        }

        function openEdit(id) {
            if (!formTrigger) return;
            $('#formMasterDesa')[0].reset();
            $.ajax({
                url: 'proses_desa.php?action=get_data',
                type: 'POST',
                data: { id: id },
                dataType: 'json',
                success: function (data) {
                    if (data) {
                        $('#form_mode').val('edit');
                        $('#id_lama').val(data.id);
                        $('#desa_id').val(data.id).prop('readonly', false).removeClass('bg-light');
                        $('#nama_desa').val(data.nama_desa);
                        $('#kecamatan').val(data.kecamatan);
                        $('#domain').val(data.domain);
                        $('#tanggal_aktif').val(data.tanggal_aktif);
                        $('#tanggal_kedaluwarsa').val(data.tanggal_kedaluwarsa);
                        $('#btnSimpanForm').text('Simpan Perubahan (Edit)');
                        $('#formTitle').text('FORM EDIT DATA DESA: ' + data.nama_desa.toUpperCase());
                        formTrigger.show();
                        $('html, body').animate({ scrollTop: $("#collapseFormDesa").offset().top - 20 }, 300);
                    } else {
                        alert('Gagal mengambil data desa!');
                    }
                },
                error: function () {
                    alert('Terjadi kesalahan saat mengambil data!');
                }
            });
        }

        $('#formMasterDesa').on('submit', function (e) {
            e.preventDefault();
            $.ajax({
                url: 'proses_desa.php?action=simpan',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function (res) {
                    alert(res.message);
                    if (res.status === 'success') { location.reload(); }
                },
                error: function () {
                    alert('Gagal mengirim data ke server!');
                }
            });
        });

        function hapusDataLangsung(id) {
            if (confirm('Apakah Anda yakin ingin menghapus data desa ini?')) {
                $.ajax({
                    url: 'proses_desa.php?action=hapus',
                    type: 'POST',
                    data: { id: id },
                    dataType: 'json',
                    success: function (res) {
                        alert(res.message);
                        if (res.status === 'success') { location.reload(); }
                    },
                    error: function () {
                        alert('Gagal menghapus data!');
                    }
                });
            }
        }

        $('#searchDesa').on('keyup', function () {
            var value = $(this).val().toLowerCase();
            $(".row-desa").filter(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
            });
        });

        var currentSortDirection = {};

        function sortTable(columnIndex) {
            var table = document.querySelector(".table");
            var rows = Array.from(table.querySelectorAll("tbody tr.row-desa"));
            var isAscending = currentSortDirection[columnIndex] === 'asc';
            var direction = isAscending ? 'desc' : 'asc';
            currentSortDirection[columnIndex] = direction;

            rows.sort(function (rowA, rowB) {
                var cellA = rowA.cells[columnIndex].innerText.trim().toLowerCase();
                var cellB = rowB.cells[columnIndex].innerText.trim().toLowerCase();

                if (columnIndex === 5 || columnIndex === 6) {
                    var dateA = cellA.split('/').reverse().join('-');
                    var dateB = cellB.split('/').reverse().join('-');
                    return isAscending ? dateB.localeCompare(dateA) : dateA.localeCompare(dateB);
                }

                return isAscending ? cellB.localeCompare(cellA) : cellA.localeCompare(cellB);
            });

            var tbody = table.querySelector("tbody");
            tbody.innerHTML = "";
            rows.forEach(function (row, index) {
                row.cells[0].innerText = index + 1;
                tbody.appendChild(row);
            });
        }
    </script>

    <!-- Chart.js Render Engine untuk Data Desa -->
    <?php if ($page === 'data_desa'): ?>
        <script>
            new Chart(document.getElementById('chartKecamatanDesa'), {
                type: 'pie',
                data: {
                    labels: <?= json_encode($labels) ?>,
                    datasets: [{
                        data: <?= json_encode($jumlah) ?>,
                        backgroundColor: <?= json_encode(array_map(function ($l) {
                            return '#' . substr(md5($l), 0, 6);
                        }, $labels)) ?>
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { boxWidth: 10, font: { size: 10 } }
                        }
                    }
                }
            });

            new Chart(document.getElementById('chartStatusDesa'), {
                type: 'pie',
                data: {
                    labels: ['Aktif', 'Hampir', 'Kedaluwarsa'],
                    datasets: [{
                        data: [<?= $aktif ?>, <?= $hampir ?>, <?= $kedaluwarsa ?>],
                        backgroundColor: [
                            '#28a745',
                            '#ffc107',
                            '#dc3545'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { boxWidth: 10, font: { size: 10 } }
                        }
                    }
                }
            });
        </script>
        <script>
            document.getElementById("formUpload")?.addEventListener("submit", function(e) {
                const suratPermohonan = document.querySelector('input[name="surat_permohonan"]');
                const suratKeputusan = document.querySelector('input[name="surat_keputusan"]');
                const suratKuasa = document.querySelector('input[name="surat_kuasa"]');
                const suratPenunjukan = document.querySelector('input[name="surat_penunjukan"]');

                if (
                    suratPermohonan.files.length === 0 ||
                    suratKeputusan.files.length === 0 ||
                    suratKuasa.files.length === 0 ||
                    suratPenunjukan.files.length === 0
                ) {
                    alert("Semua berkas wajib diupload.");
                    e.preventDefault();
                    return;
                }
            });
        </script>
    <?php endif; ?>
</body>

</html>