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
                        <a class="nav-link text-white" href="<?= base_url('user') ?>">Katalog Mobil</a>
                    </li>
                    <li class="nav-item active font-weight-bold">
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
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> <?= $_SESSION['success'] ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Data Riwayat Transaksi</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="dataTable" width="100%" cellspacing="0">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th width="5%">No</th>
                                <th>Mobil</th>
                                <th>Tanggal Sewa</th>
                                <th>Total Biaya</th>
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

                                        <td class="font-weight-bold"><?= $p->nama_mobil ?></td>

                                        <td>
                                            <small class="text-muted">Pinjam:</small>
                                            <?= date('d/m/Y', strtotime($p->tgl_pinjam)) ?><br>
                                            <small class="text-muted">Kembali:</small>
                                            <?= date('d/m/Y', strtotime($p->tgl_kembali)) ?>
                                        </td>

                                        <td class="text-success font-weight-bold">
                                            Rp <?= number_format($p->harga, 0, ',', '.') ?>
                                        </td>

                                        <td>
                                            <span class="badge badge-light border"><?= $p->jenis_bayar ?></span>
                                        </td>

                                        <td>
                                            <?php if ($p->status == 'pending'): ?>
                                                <span class="badge badge-warning">Menunggu Konfirmasi</span>
                                            <?php elseif ($p->status == 'sewa'): ?>
                                                <span class="badge badge-primary">Sedang Dipinjam</span>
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
                                    <td colspan="6" class="text-center">Belum ada riwayat penyewaan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="<?= base_url('sb-admin-2/vendor/jquery/jquery.min.js') ?>"></script>
    <script src="<?= base_url('sb-admin-2/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
    <script src="<?= base_url('sb-admin-2/vendor/datatables/jquery.dataTables.min.js') ?>"></script>
    <script src="<?= base_url('sb-admin-2/vendor/datatables/dataTables.bootstrap4.min.js') ?>"></script>
    <script>
        $(document).ready(function () {
            $('#dataTable').DataTable({
                "order": [[0, "desc"]] // Urutkan nomor dari yang terbaru (opsional)
            });
        });
    </script>

</body>

</html>