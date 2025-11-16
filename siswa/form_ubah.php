<?php
require_once __DIR__ . "/../module/dbconnect.php";

// Pastikan NIS ada di URL
if (!isset($_GET['nis'])) {
    header("Location: index.php");
    exit;
}

$nis = mysqli_real_escape_string($koneksi, $_GET['nis']);
$q   = mysqli_query($koneksi, "SELECT * FROM tbl_siswa WHERE nis='$nis'") or die(mysqli_error($koneksi));
$d   = mysqli_fetch_assoc($q);
?>

<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0">
    <title>Ubah Data Siswa</title>

    <!-- Favicon dan Stylesheets -->
    <link rel="icon" type="image/x-icon" href="sneat/assets/img/favicon/favicon.ico" />
    <link rel="stylesheet" href="sneat/assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="sneat/assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="sneat/assets/css/demo.css" />
</head>
<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">

            <!-- Sidebar -->
            <?php include "../sidebar.php"; ?>

            <!-- Layout Page -->
            <div class="layout-page">
                <!-- Navbar -->
                <?php include "../navbar.php"; ?>

                <!-- Content Wrapper -->
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <div class="card shadow p-4">
                            <h4 class="mb-3">✏️ Ubah Data Siswa</h4>
                            <hr>

                            <form action="proses_ubah.php" method="post" enctype="multipart/form-data">
                                <input type="hidden" name="nis" value="<?= $d['nis']; ?>">
                                <input type="hidden" name="foto_lama" value="<?= $d['foto']; ?>">

                                <div class="row">
                                    <!-- Kolom 1 -->
                                    <div class="col-md-4">
                                        <div class="form-group mb-3">
                                            <label class="fw-bold">NIS</label>
                                            <input type="text" class="form-control" value="<?= $d['nis']; ?>" readonly>
                                        </div>

                                        <div class="form-group mb-3">
                                            <label class="fw-bold">Nama</label>
                                            <input type="text" class="form-control" name="nama" value="<?= $d['nama']; ?>" required>
                                        </div>

                                        <div class="form-group mb-3">
                                            <label class="fw-bold">Jenis Kelamin</label><br>
                                            <label class="me-3">
                                                <input type="radio" name="jenis_kelamin" value="Laki-laki" <?= $d['jenis_kelamin'] == 'Laki-laki' ? 'checked' : ''; ?>>
                                                Laki-laki
                                            </label>

                                            <label>
                                                <input type="radio" name="jenis_kelamin" value="Perempuan" <?= $d['jenis_kelamin'] == 'Perempuan' ? 'checked' : ''; ?>>
                                                Perempuan
                                            </label>
                                        </div>

                                        <div class="form-group mb-3">
                                            <label class="fw-bold">Agama</label>
                                            <select name="agama" class="form-control">
                                                <option><?= $d['agama']; ?></option>
                                                <option>Islam</option>
                                                <option>Kristen Protestan</option>
                                                <option>Kristen Katolik</option>
                                                <option>Hindu</option>
                                                <option>Buddha</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Kolom 2 -->
                                    <div class="col-md-4">
                                        <div class="form-group mb-3">
                                            <label class="fw-bold">Tempat Lahir</label>
                                            <input type="text" class="form-control" name="tempat_lahir" value="<?= $d['tempat_lahir']; ?>">
                                        </div>

                                        <div class="form-group mb-3">
                                            <label class="fw-bold">Tanggal Lahir</label>
                                            <input type="date" class="form-control" name="tanggal_lahir" value="<?= $d['tanggal_lahir']; ?>">
                                        </div>

                                        <div class="form-group mb-3">
                                            <label class="fw-bold">No. HP</label>
                                            <input type="text" class="form-control" name="no_hp" value="<?= $d['no_hp']; ?>">
                                        </div>
                                    </div>

                                    <!-- Kolom 3 -->
                                    <div class="col-md-4">
                                        <div class="form-group mb-3">
                                            <label class="fw-bold">Alamat</label>
                                            <textarea class="form-control" name="alamat" rows="6"><?= $d['alamat']; ?></textarea>
                                        </div>

                                        <div class="form-group mb-3">
                                            <label class="fw-bold">Foto Siswa</label>
                                            <input type="file" class="form-control" name="foto" accept=".jpg,.jpeg,.png">
                                            <div class="mt-3">
                                                <img src="foto/<?= $d['foto']; ?>" width="120" class="rounded shadow">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <hr>
                                <button class="btn btn-primary" type="submit" name="ubah">💾 Simpan</button>
                                <a href="index.php" class="btn btn-secondary">Batal</a>
                            </form>
                        </div>
                    </div> <!-- container end -->
                </div> <!-- content-wrapper end -->
            </div>
        </div>
    </div>

    <!-- JavaScript files -->
    <script src="sneat/assets/vendor/libs/jquery/jquery.js"></script>
    <script src="sneat/assets/vendor/libs/popper/popper.js"></script>
    <script src="sneat/assets/vendor/js/bootstrap.js"></script>
    <script src="sneat/assets/js/menu.js"></script>
</body>
</html>
