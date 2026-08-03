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

// Default halaman aktif diubah menjadi 'data_desa' jika parameter page belum ada
$page = isset($_GET['page']) ? $_GET['page'] : 'data_desa';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <title>Admin - Data Desa</title>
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

        /* Layout Wrapper untuk Sidebar & Konten */
        .wrapper {
            display: flex;
            width: 100%;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Sidebar Tetap (Fixed) */
        #sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            min-width: 260px;
            max-width: 260px;
            background: #2147b5;
            color: #fff;
            display: flex;
            flex-direction: column;
            z-index: 1000;
            overflow-y: auto;
        }

        #sidebar .sidebar-header {
            padding: 20px;
            background: #17368d;
            font-size: 1.2rem;
            font-weight: bold;
        }

        #sidebar ul.components {
            padding: 20px 0;
            list-style: none;
            margin: 0;
        }

        #sidebar ul li a {
            padding: 12px 20px;
            font-size: 1rem;
            display: block;
            color: white;
            text-decoration: none;
            transition: 0.2s;
        }

        #sidebar ul li a:hover, 
        #sidebar ul li.active > a {
            background: #17368d;
            color: #fff;
        }

        #sidebar ul li a i {
            margin-right: 10px;
        }

        /* Area Konten Utama di Kanan */
        #content {
            margin-left: 260px;
            width: calc(100% - 260px);
            padding: 20px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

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

        .title {
            width: 100%;
            text-align: center;
            margin: 25px 0;
            font-weight: bold;
            font-size: 25px;
            color: #2147b5;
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
            justify-content: space-between;
            margin-bottom: 15px;
            flex-wrap: wrap;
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
            margin-top: 10px;
            margin-left: -20px;
            margin-right: -20px;
            margin-bottom: -20px;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <nav id="sidebar">
            <div class="sidebar-header">
                <a class="text-white text-decoration-none" href="?page=data_desa">
                    <i class="fa-solid fa-globe"></i> Website Desa
                </a>
            </div>

            <ul class="list-unstyled components">
                <li class="<?= $page == 'data_desa' ? 'active' : '' ?>">
                    <a href="?page=data_desa"><i class="fa-solid fa-building-user"></i> Data Desa</a>
                </li>
                <li class="<?= $page == 'riwayat' ? 'active' : '' ?>">
                    <a href="?page=riwayat"><i class="fa-solid fa-clock-rotate-left"></i> Rekaman Aktivitas</a>
                </li>
            </ul>

            <!-- Info User & Logout di Bagian Bawah Sidebar -->
            <div class="p-3 mt-auto border-top border-secondary text-center">
                <p class="mb-2 text-white-50 small">Halo, <strong><?= htmlspecialchars($_SESSION['username']); ?></strong></p>
                <a href="logout.php" class="btn btn-danger btn-sm w-100" onclick="return confirm('Keluar?')">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
            </div>
        </nav>

        <!-- Konten Utama di Sebelah Kanan -->
        <div id="content">
            <main class="flex-grow-1">
                <?php if ($page === 'data_desa'): ?>
                    
                    <!-- Tabel Verifikasi Pengajuan (Pending) -->
                    <?php 
                    $result_pending = mysqli_query($conn, "SELECT * FROM pengajuan_desa WHERE status = 'pending'");
                    ?>
                    <div class="table-card mb-4">
                        <h6 class="mb-3"><i class="fa-solid fa-file-circle-exclamation me-1 text-warning"></i> Daftar Pengajuan Domain Menunggu Persetujuan (Pending)</h6>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID Desa</th>
                                        <th>Nama Desa</th>
                                        <th>Kecamatan</th>
                                        <th>Domain</th>
                                        <th>Berkas Persyaratan</th>
                                        <th>Aksi Admin</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (mysqli_num_rows($result_pending) > 0) { ?>
                                        <?php while ($row_p = mysqli_fetch_assoc($result_pending)) { ?>
                                        <tr>
                                            <td><?= htmlspecialchars($row_p['id']) ?></td>
                                            <td><?= htmlspecialchars($row_p['nama_desa']) ?></td>
                                            <td><?= htmlspecialchars($row_p['kecamatan']) ?></td>
                                            <td><?= htmlspecialchars($row_p['domain']) ?></td>
                                            <td>
                                                <?php if(!empty($row_p['surat_permohonan'])) { ?><a href="files/surat_permohonan/<?= $row_p['surat_permohonan'] ?>" target="_blank" class="btn btn-sm btn-info text-white mb-1">Permohonan</a><?php } ?>
                                                <?php if(!empty($row_p['surat_keputusan'])) { ?><a href="files/surat_keputusan/<?= $row_p['surat_keputusan'] ?>" target="_blank" class="btn btn-sm btn-info text-white mb-1">SK Kades</a><?php } ?>
                                                <?php if(!empty($row_p['surat_kuasa'])) { ?><a href="files/surat_kuasa/<?= $row_p['surat_kuasa'] ?>" target="_blank" class="btn btn-sm btn-info text-white mb-1">Kuasa</a><?php } ?>
                                                <?php if(!empty($row_p['surat_penunjukan'])) { ?><a href="files/surat_penunjukan/<?= $row_p['surat_penunjukan'] ?>" target="_blank" class="btn btn-sm btn-info text-white mb-1">Admin</a><?php } ?>
                                            </td>
                                            <td>
                                                <a href="aksi_admin.php?action=acc&id=<?= $row_p['id'] ?>" class="btn btn-sm btn-success mb-1" onclick="return confirm('Setujui pengajuan desa ini?')"><i class="fa-solid fa-check"></i> Acc</a>
                                                <a href="aksi_admin.php?action=tolak&id=<?= $row_p['id'] ?>" class="btn btn-sm btn-danger mb-1" onclick="return confirm('Tolak pengajuan ini?')"><i class="fa-solid fa-xmark"></i> Tolak</a>
                                            </td>
                                        </tr>
                                        <?php } ?>
                                    <?php } else { ?>
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-3">Tidak ada pengajuan baru yang pending.</td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="collapse mb-3" id="collapseFormDesa">
                        <div class="card card-body shadow-sm">
                            <h5 class="card-title border-bottom pb-2 mb-3" id="formTitle">FORM DATA DESA</h5>
                            <form id="formMasterDesa">
                                <input type="hidden" id="form_mode" name="form_mode" value="tambah">
                                <input type="hidden" id="id_lama" name="id_lama" value="">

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
                                <div class="mb-3"><label class="form-label">Domain</label><input type="text" name="domain" id="domain" class="form-control" placeholder="Domain" required></div>
                                <div class="row">
                                    <div class="col-md-6 mb-3"><label class="form-label">Tanggal Aktif</label><input type="date" name="tanggal_aktif" id="tanggal_aktif" class="form-control" required></div>
                                    <div class="col-md-6 mb-3"><label class="form-label">Tanggal Kedaluwarsa</label><input type="date" name="tanggal_kedaluwarsa" id="tanggal_kedaluwarsa" class="form-control" required></div>
                                </div>
                                <div class="d-flex gap-2 justify-content-end mt-2">
                                    <button type="button" class="btn btn-secondary text-white rounded-3 px-4" data-bs-toggle="collapse" data-bs-target="#collapseFormDesa">Tutup</button>
                                    <button type="submit" class="btn btn-primary rounded-3 px-4" id="btnSimpanForm">Simpan Data</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Wrapper Tabel dan Chart Data Desa Utama -->
                    <div class="d-flex gap-3 flex-wrap flex-lg-nowrap align-items-stretch mb-3">
                        <div class="table-card flex-grow-1 d-flex flex-column" style="flex-basis: 75%; min-width: 0;">
                            <div class="btn-container d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <div class="d-flex gap-2">
                                    <a href="export.php" class="btn2"><i class="fa-solid fa-file-export"></i> EXPORT KE EXCEL</a>
                                    <button type="button" class="btn1" onclick="bukaFormTambah()"><i class="fa-solid fa-plus"></i> TAMBAH DESA</button>
                                </div>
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
                                                    <button type="button" class="btn btn-sm btn-warning text-white me-1" onclick="openEdit('<?= $row['id'] ?>')" style="padding: 2px 6px; font-size: 11px;">
                                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-danger" onclick="hapusDataLangsung('<?= $row['id'] ?>')" style="padding: 2px 6px; font-size: 11px;">
                                                        <i class="fa-solid fa-trash"></i> Hapus
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Pembungkus Chart dengan tinggi proporsional sejajar tabel -->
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

                <!-- riwayat aktivitas (Halaman Tersendiri) -->
                <?php elseif ($page === 'riwayat'): ?>
                    <div class="table-card mb-3">
                        <h6 class="mb-3"><i class="fa-solid fa-clock-rotate-left me-1 text-primary"></i> Log Rekaman Aktivitas Perubahan Data</h6>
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
            </main>

            <footer class="footer">
                © <?= date('Y') ?> Website Desa | Diskominfotik Kabupaten Bandung Barat
            </footer>
        </div>
    </div>

    <!-- script js -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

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
            // Targetkan secara spesifik tabel utama data desa (bukan tabel pending di atas)
            var table = document.querySelector("#content .table-scroll table");
            if (!table) return;

            var rows = Array.from(table.querySelectorAll("tbody tr.row-desa"));
            var isAscending = currentSortDirection[columnIndex] === 'asc';
            var direction = isAscending ? 'desc' : 'asc';
            currentSortDirection[columnIndex] = direction;

            rows.sort(function (rowA, rowB) {
                var cellA = rowA.cells[columnIndex] ? rowA.cells[columnIndex].innerText.trim().toLowerCase() : '';
                var cellB = rowB.cells[columnIndex] ? rowB.cells[columnIndex].innerText.trim().toLowerCase() : '';

                // Kolom Tanggal Aktif (index 5) & Tanggal Kedaluwarsa (index 6)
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
                row.cells[0].innerText = index + 1; // Perbarui nomor urut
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
    <?php endif; ?>
</body>

</html>