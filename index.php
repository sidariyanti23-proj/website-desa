<?php
//login session
session_start();

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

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

// halaman aktif berdasarkan parameter URL
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <title>Dashboard Desa</title>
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
}

body {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    background: #f5f6fa;
    font-family: 'Segoe UI', sans-serif;
}
        
    
        .topbar {
            background: white;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 24px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            font-size: 1.1rem;
        }

        .stats-row {
            display: flex;
            gap: 20px;
            margin-bottom: 24px;
        }

        .stat-card {
            flex: 1;
            border-radius: 12px;
            padding: 20px;
            color: white;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
            MARGIN: 25px 10px;
        }

        .stat-card h6 {
            margin-bottom: 8px;
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .stat-card h3 {
            margin: 0;
            font-size: 2rem;
            font-weight: 700;
        }

        .bg-total {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
        }

        .bg-aktif {
            background: linear-gradient(135deg, #11998e, #38ef7d);
        }

        .bg-warning {
            background: linear-gradient(135deg, #f39c12, #f1c40f);
        }

        .bg-expired {
            background: linear-gradient(135deg, #c0392b, #e74c3c);
        }

        .chart-row {
            display: flex;
            gap: 10px;
            margin-bottom: 12px;
        }

        .chart-card {
            flex: 1;
            background: white;
            border-radius: 12px;
            margin: 20px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .chart-card h6 {
            font-weight: 600;
            margin-bottom: 16px;
            color: #333;
        }

        canvas {
            max-height: 240px;
        }

        .title {
            width: 100%;
            text-align: center;
            margin: 25px 0;
            font-weight: bold;
            font-size: 25px;
            color: #2147b5;
        }


        /*field upload*/
        .table-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            margin: 10px;
        }

        .btn-container {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
        }

        .btn1,
        .btn2 {
            font-size: 13px;
            font-weight: 500;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            padding: 10px 20px;
            transition: 0.3s;
            border: none;
        }

        .btn1 {
            background: #2147b5;
        }

        .btn2 {
            background: #26df45;
        }

        .btn1:hover {
            background: #275fad;
        }

        .btn2:hover {
            background: #1db036;
        }

        .table-scroll {
            max-height: 625px;
            /* Tinggi maksimal tabel */
            overflow-y: auto;
            /* Scroll vertikal */
            overflow-x: auto;
            /* Scroll horizontal */
            border: 1px solid #dee2e6;
            border-radius: 10px;
        }

        .table-scroll table {
            margin-bottom: 0;
        }

        /* Header tetap di atas ketika scroll */
        .table-scroll thead th {
            position: sticky;
            top: 0;
            z-index: 100;
            background: #212529;
            color: white;
        }

        /* CSS Fitur Sortir */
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


        .footer {
    background: #ffffff;
    border-top: 1px solid #ddd;
    padding: 15px 20px;
    text-align: center;
    color: #666;
    font-size: 14px;
    margin-top: auto;
  font-size: 14px;
}   
    </style>
</head>



<body>
    <main>
    <nav class="navbar navbar-expand-lg navbar-dark shadow" style="background:#2147b5">
        <div class="container-fluid px-4">

        <a class="navbar-brand fw-bold" href="?page=dashboard">
            <i class="fa-solid fa-globe"></i>
            Website Desa
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav mx-auto">

                <li class="nav-item">
                    <a class="nav-link <?= $page == 'dashboard' ? 'active' : '' ?>" href="?page=dashboard">
                        Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $page == 'data_desa' ? 'active' : '' ?>" href="?page=data_desa">
                        Data Desa
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $page == 'riwayat' ? 'active' : '' ?>" href="?page=riwayat">
                        Rekaman Aktivitas
                    </a>
                </li>

            </ul>

            <div class="d-flex align-items-center">

                <span class="text-white me-3">
                    Halo,
                    <strong><?= $_SESSION['username']; ?></strong>
                </span>

                <a href="logout.php" class="btn btn-danger btn-sm" onclick="return confirm('Keluar?')">
                    Logout
                </a>

            </div>

        </div>

        </div>
    </nav>

    </nav>

<?php if (isset($_SESSION['success'])): ?>
<div class="alert alert-success alert-dismissible fade show m-3" id="loginAlert">
    <i class="fa-solid fa-circle-check"></i>
    <?= $_SESSION['success']; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>

<?php unset($_SESSION['success']); ?>
<?php endif; ?>

    <?php if ($page === 'dashboard'): ?>
        <!-- dashboard  -->
        <div class="stats-row">
            <div class="stat-card bg-total">
                <h6>Total Data</h6>
                <h3><?= $aktif + $hampir + $kedaluwarsa ?></h3>
            </div>
            <div class="stat-card bg-aktif">
                <h6>Aktif</h6>
                <h3><?= $aktif ?></h3>
            </div>
            <div class="stat-card bg-warning text-white">
                <h6>Hampir Kedaluwarsa</h6>
                <h3><?= $hampir ?></h3>
            </div>
            <div class="stat-card bg-expired">
                <h6>Kedaluwarsa</h6>
                <h3><?= $kedaluwarsa ?></h3>
            </div>
        </div>
        <div class="chart-row">
            <div class="chart-card">
                <h6>Statistik Status</h6><canvas id="chartStatus"></canvas>
            </div>
            <div class="chart-card">
                <h6>Statistik per Kecamatan</h6><canvas id="chartKecamatan"></canvas>
            </div>
        </div>

    <?php elseif ($page === 'data_desa'): ?>
        <?php if (isset($_GET['upload']) && $_GET['upload'] == "success"): ?>

            <div class="alert alert-success alert-dismissible fade show mb-3">
                <strong>Berhasil!</strong> Berkas berhasil diupload.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>

        <?php endif; ?>

        <!-- data desa -->

        <!-- field upload berkas -->
        <div class="title">PERSYARATAN<br>PENGAJUAN SIDEKA-NG</div>
        <div class="table-card">

            <form id="formUpload" action="upload_berkas.php" method="POST" enctype="multipart/form-data">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Surat Permohonan Fasilitasi Domain desa.id <span class="text-danger">*</span>
                        </label>

                        <div class="upload-box">
                            <label class="upload-btn">
                                CHOOSE FILE
                                <input type="file" name="surat_permohonan" hidden >
                            </label>

                            <span class="file-name">
                                Upload Dokumen.pdf
                            </span>
                        </div>
                    </div>


                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Surat Keputusan Pengangkatan Kepala Desa <span class="text-danger">*</span>
                        </label>

                        <div class="upload-box">
                            <label class="upload-btn">
                                CHOOSE FILE
                                <input type="file" name="surat_keputusan" hidden >
                            </label>

                            <span class="file-name">
                                Upload Dokumen.pdf
                            </span>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Surat Kuasa <span class="text-danger">*</span>
                        </label>

                        <div class="upload-box">
                            <label class="upload-btn">
                                CHOOSE FILE
                                <input type="file" name="surat_kuasa" hidden >
                            </label>

                            <span class="file-name">
                                Upload Dokumen.pdf
                            </span>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Surat Penunjukan Admin Website desa.id <span class="text-danger">*</span>
                        </label>

                        <div class="upload-box">
                            <label class="upload-btn">
                                CHOOSE FILE
                                <input type="file" name="surat_penunjukan" hidden >
                            </label>

                            <span class="file-name">
                                Upload Dokumen.pdf
                            </span>
                        </div>
                    </div>

                </div>

                <div class="text-end mt-3">
                    <button class="btn btn-primary">
                        UPLOAD BERKAS
                    </button>
                </div>

            </form>
        </div>

        <div class="collapse mb-4" id="collapseFormDesa">
            <div class="card card-body shadow-sm">
                <h5 class="card-title border-bottom pb-2 mb-3" id="formTitle">FORM DATA DESA</h5>
                <form id="formMasterDesa">
                    <input type="hidden" id="form_mode" name="form_mode" value="tambah">
                    <input type="hidden" id="id_lama" name="id_lama" value="">

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label font-weight-bold text-secondary">ID Desa</label>
                            <input type="text" name="id" id="desa_id" class="form-control"
                                placeholder="Contoh: 32170060" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Nama Desa</label>
                            <input type="text" name="nama_desa" id="nama_desa" class="form-control" placeholder="Nama Desa"
                                required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Nama Kecamatan</label>
                            <input type="text" name="kecamatan" id="kecamatan" class="form-control"
                                placeholder="Nama Kecamatan" required>
                        </div>
                    </div>
                    <div class="mb-3"><label class="form-label">Domain</label><input type="text" name="domain" id="domain"
                            class="form-control" placeholder="Domain" required></div>
                    <div class="row">
                        <div class="col-md-6 mb-3"><label class="form-label">Tanggal Aktif</label><input type="date"
                                name="tanggal_aktif" id="tanggal_aktif" class="form-control" required></div>
                        <div class="col-md-6 mb-3"><label class="form-label">Tanggal Kedaluwarsa</label><input type="date"
                                name="tanggal_kedaluwarsa" id="tanggal_kedaluwarsa" class="form-control" required></div>
                    </div>
                    <div class="d-flex gap-2 justify-content-end mt-2">
                        <button type="button" class="btn btn-secondary text-white rounded-3 px-4" data-bs-toggle="collapse"
                            data-bs-target="#collapseFormDesa">Tutup</button>
                        <button type="submit" class="btn btn-primary rounded-3 px-4" id="btnSimpanForm">Simpan
                            Data</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="d-flex gap-3 flex-wrap flex-lg-nowrap align-items-start">
            <div class="table-card flex-grow-1" style="flex-basis: 70%;">
                <div class="btn-container d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div class="d-flex gap-2">
                        <a href="export.php" class="btn2"><i class="fa-solid fa-file-export"></i> EXPORT KE EXCEL</a>
                        <button type="button" class="btn1" onclick="bukaFormTambah()"><i class="fa-solid fa-plus"></i>
                            TAMBAH DESA</button>
                    </div>
                    <div class="search-box">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i
                                    class="fa-solid fa-magnifying-glass text-muted"></i></span>
                            <input type="text" id="searchDesa" class="form-control border-start-0"
                                placeholder="Cari nama desa/kecamatan..." style="max-width: 250px; font-size: 13px;">
                        </div>
                    </div>
                </div>

                <div class="table-scroll">
                    <table class="table table-bordered table-striped mt-2 mb-0">
                        <!-- fungsi sortir -->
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
                                <th>Aksi</th>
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
                                    <td>
                                        <button type="button" class="btn btn-sm btn-warning text-white me-1"
                                            onclick="openEdit('<?= $row['id'] ?>')" style="padding: 2px 8px; font-size: 11px;">
                                            <i class="fa-solid fa-pen-to-square"></i> Edit
                                        </button>
                                        <button type="button" class="btn btn-sm btn-danger"
                                            onclick="hapusDataLangsung('<?= $row['id'] ?>')"
                                            style="padding: 2px 8px; font-size: 11px;">
                                            <i class="fa-solid fa-trash"></i> Hapus
                                        </button>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- chart -->
            <div style="flex-basis:30%; min-width:260px; display:flex; flex-direction:column; gap:20px;">

                <div class="chart-card">
                    <h6>Statistik per Kecamatan</h6>
                    <canvas id="chartKecamatanDesa"></canvas>
                </div>

                <div class="chart-card">
                    <h6>Status Domain</h6>
                    <canvas id="chartStatusDesa"></canvas>
                </div>

            </div>

            <!-- riwayat aktivitas -->
        <?php elseif ($page === 'riwayat'): ?>
            <div class="table-card">
                <h6 class="mb-3"><i class="fa-solid fa-clock-rotate-left me-1 text-primary"></i> Log Rekaman Aktivitas
                    Perubahan Data</h6>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-secondary">
                            <tr>
                                <th width="5%">No</th>
                                <th width="20%">Waktu Kejadian</th>
                                <th width="15%">Oleh Pengguna</th>
                                <th width="15%">Aksi Sistem</th>
                                <th width="45%">Detail Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $riwayatData = mysqli_query($conn, "SELECT * FROM riwayat ORDER BY waktu DESC");
                            $noRiwayat = 1;

                            if ($riwayatData && mysqli_num_rows($riwayatData) > 0) {
                                while ($r = mysqli_fetch_assoc($riwayatData)) {
                                    if ($r['aksi'] == 'TAMBAH') {
                                        $badgeAksi = 'success';
                                    } elseif ($r['aksi'] == 'EDIT') {
                                        $badgeAksi = 'warning text-white';
                                    } else {
                                        $badgeAksi = 'danger';
                                    }
                                    ?>
                                    <tr>
                                        <td><?= $noRiwayat++ ?></td>
                                        <td><?= date('d/m/Y H:i:s', strtotime($r['waktu'])) ?> WIB</td>
                                        <td><strong><?= htmlspecialchars($r['username']) ?></strong></td>
                                        <td><span class="badge bg-<?= $badgeAksi ?> d-block py-2"><?= $r['aksi'] ?></span></td>
                                        <td><?= htmlspecialchars($r['detail']) ?></td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo "<tr><td colspan='5' class='text-center text-muted py-3'>Belum ada rekaman aktivitas perubahan data.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

    </div>
    </main>
    <footer class="footer">
        © <?= date('Y') ?> Website Desa |
        Diskominfotik Kabupaten Bandung Barat
    </footer>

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

        // fitur search tabel
        $('#searchDesa').on('keyup', function () {
            var value = $(this).val().toLowerCase();
            $(".row-desa").filter(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
            });
        });
        //end

        // fitur sortir tabel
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

                // Urutkan khusus kolom Tanggal (Indeks 5 & 6)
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
                row.cells[0].innerText = index + 1; // Atur ulang penomoran baris 'No'
                tbody.appendChild(row);
            });
            // end
        }
    </script>

    <!-- Chart.js Render Engine -->
    <?php if ($page === 'dashboard'): ?>
        <script>
            new Chart(document.getElementById('chartStatus'), {
                type: 'pie',
                data: {
                    labels: ['Aktif', 'Hampir', 'Kedaluwarsa'],
                    datasets: [{
                        data: [<?= $aktif ?>, <?= $hampir ?>, <?= $kedaluwarsa ?>],
                        backgroundColor: ['#38ef7d', '#f1c40f', '#e74c3c']
                    }]
                },
                options: { plugins: { legend: { position: 'bottom' } } }
            });

            new Chart(document.getElementById('chartKecamatan'), {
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
                options: { plugins: { legend: { position: 'bottom' } } }
            });

        </script>
    <?php elseif ($page === 'data_desa'): ?>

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
                    plugins: {
                        legend: {
                            position: 'bottom'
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
                    plugins: {
                        legend: {
                            position: 'bottom'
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