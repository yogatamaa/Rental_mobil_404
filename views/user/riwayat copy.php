<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?= $data['judul'] ?></title>
    <link href="<?= base_url('sb-admin-2/vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet" type="text/css">
    <link href="<?= base_url('sb-admin-2/css/sb-admin-2.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('sb-admin-2/vendor/datatables/dataTables.bootstrap4.min.css') ?>" rel="stylesheet">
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
                    <li class="nav-item">
                        <a class="nav-link text-white" href="<?= base_url('user') ?>">Katalog</a>
                    </li>
                    <li class="nav-item active font-weight-bold">
                        <a class="nav-link text-white" href="<?= base_url('user/riwayat') ?>">Riwayat Pesanan</a>
                    </li>
                </ul>
                <div class="ml-auto">
                    <span class="text-white mr-3 small">Halo, <b><?= $_SESSION['login']['nama'] ?></b></span>
                    <a href="<?= base_url('auth/logout') ?>" class="btn btn-danger btn-sm">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Data Riwayat Transaksi</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th>No</th>
                                <th>Nama Mobil</th>
                                <th>Tgl Pinjam</th>
                                <th>Tgl Kembali</th>
                                <th>Total Harga</th>
                                <th>Pembayaran</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            if ($data['data_pesanan']->num_rows > 0):
                                while ($p = $data['data_pesanan']->fetch_object()):
                                    ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td>
                                            <b><?= $p->nama_mobil ?></b><br>
                                            <small><?= $p->jenis_bayar ?></small>
                                        </td>
                                        <td>
                                            <?= date('d M Y', strtotime($p->tgl_pinjam)) ?> s/d <br>
                                            <?= date('d M Y', strtotime($p->tgl_kembali)) ?>
                                        </td>
                                        <td>Rp <?= number_format($p->harga, 0, ',', '.') ?></td>
                                        <td>
                                            <?php if ($p->status == 'pending'): ?>
                                                <span class="badge badge-warning">Menunggu Konfirmasi</span>
                                            <?php elseif ($p->status == 'sewa'): ?>
                                                <span class="badge badge-primary">Sedang Dipinjam</span>
                                                <small class="d-block text-muted">Harap kembalikan tepat waktu</small>
                                            <?php elseif ($p->status == 'selesai'): ?>
                                                <span class="badge badge-success">Selesai</span>
                                            <?php else: ?>
                                                <span class="badge badge-danger">Dibatalkan</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php
                                endwhile;
                            else:
                                ?>
                                <tr>
                                    <td colspan="5" class="text-center">Belum ada riwayat penyewaan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</body>

</html>