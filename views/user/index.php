<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?= $data['judul'] ?></title>
    <link href="<?= base_url('sb-admin-2/vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet" type="text/css">
    <link href="<?= base_url('sb-admin-2/css/sb-admin-2.min.css') ?>" rel="stylesheet">
</head>

<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 shadow">
        <div class="container">
            <a class="navbar-brand font-weight-bold" href="<?= base_url('user') ?>">
                <i class="fas fa-car-side"></i> Rental Mobil
            </a>

            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item active font-weight-bold">
                        <a class="nav-link text-white" href="<?= base_url('user') ?>">Katalog Mobil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="<?= base_url('user/riwayat') ?>">Riwayat Pesanan</a>
                    </li>
                </ul>

                <div class="ml-auto">
                    <span class="text-white mr-3 small">Halo, <b><?= $_SESSION['login']['nama'] ?></b></span>
                    <a href="<?= base_url('auth/logout') ?>" class="btn btn-danger btn-sm">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container">

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                <i class="fas fa-check-circle"></i> <strong>Berhasil!</strong> <?= $_SESSION['success'] ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                <i class="fas fa-exclamation-triangle"></i> <strong>Gagal!</strong> <?= $_SESSION['error'] ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <h2 class="mb-4 text-gray-800 border-bottom pb-2">Daftar Mobil Tersedia</h2>

        <div class="row">
            <?php if (isset($data['data_mobil']) && $data['data_mobil']->num_rows > 0): ?>

                <?php while ($m = $data['data_mobil']->fetch_object()): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card shadow h-100 border-left-primary">
                            <div class="card-img-wrapper" style="height: 200px; overflow: hidden;">
                                <img src="<?= base_url('uploads/' . $m->gambar) ?>" class="card-img-top" alt="<?= $m->nama ?>"
                                    style="width: 100%; height: 100%; object-fit: cover;">
                            </div>

                            <div class="card-body">
                                <div class="mb-2">
                                    <span
                                        class="text-xs font-weight-bold text-primary text-uppercase mb-1"><?= $m->merk ?></span>
                                </div>
                                <h5 class="card-title font-weight-bold text-dark"><?= $m->nama ?></h5>

                                <p class="card-text">
                                    <span class="badge badge-info p-2"><i class="fas fa-id-card"></i>
                                        <?= $m->no_polisi ?></span>
                                    <span class="badge badge-warning p-2"><i class="fas fa-palette"></i> <?= $m->warna ?></span>
                                </p>

                                <hr>

                                <div class="d-flex justify-content-between small text-secondary">
                                    <span><i class="fas fa-calendar"></i> Thn: <?= $m->tahun_beli ?></span>
                                    <span><i class="fas fa-chair"></i> <?= $m->jumlah_kursi ?> Kursi</span>
                                </div>
                            </div>

                            <div class="card-footer bg-white border-top-0 pb-3">
                                <a href="<?= base_url('user/sewa/' . $m->id) ?>" class="btn btn-primary btn-block">
                                    <i class="fas fa-key"></i> Sewa Sekarang
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>

            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-warning text-center">
                        <i class="fas fa-info-circle"></i> Belum ada data mobil yang tersedia saat ini.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="<?= base_url('sb-admin-2/vendor/jquery/jquery.min.js') ?>"></script>
    <script src="<?= base_url('sb-admin-2/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

</body>

</html>