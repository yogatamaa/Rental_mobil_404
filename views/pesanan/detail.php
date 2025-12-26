<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="description" content="">
	<meta name="author" content="">
	<title><?= APP_NAME ?> - <?= $judul ?></title>
	<link href="<?= base_url('sb-admin-2/') ?>/vendor/fontawesome-free/css/all.min.css" rel="stylesheet"
		type="text/css">
	<link
		href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
		rel="stylesheet">
	<link href="<?= base_url('sb-admin-2/') ?>/css/sb-admin-2.min.css" rel="stylesheet">
	<link href="<?= base_url('sb-admin-2/') ?>/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
</head>

<body id="page-top">
	<div id="wrapper">
		<?php partial('navbar', $aktif) ?>
		<div id="content-wrapper" class="d-flex flex-column">
			<div id="content">
				<?php partial('topbar') ?>
				<div class="container-fluid">

					<div class="row">
						<div class="col-sm-12">
							<h1 class="h3 mb-4 text-gray-800"><?= $judul ?></h1>
							<hr>
						</div>
					</div>

					<div class="row justify-content-center">
						<div class="col-md-8">
							<div class="card shadow mb-4">
								<div
									class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
									<h6 class="m-0 font-weight-bold text-primary">Detail Transaksi:
										<?= $pesanan->nama_pemesan ?></h6>
									<span class="badge badge-info"><?= $pesanan->jenis_bayar ?></span>
								</div>
								<div class="card-body">
									<div class="row">
										<div class="col-sm-4 text-gray-600">
											Nama Pemesan <br>
											Tanggal Pinjam <br>
											Tanggal Kembali <br>
											Kendaraan <br>
											Rute Perjalanan <br>
											Total Harga <br>
											Jenis Pembayaran <br>
										</div>
										<div class="col-sm-1 d-none d-sm-block">
											: <br> : <br> : <br> : <br> : <br> : <br> : <br>
										</div>
										<div class="col-sm-7 font-weight-bold text-dark">
											<?= $pesanan->nama_pemesan ?><br>
											<?= date('d F Y', strtotime($pesanan->tgl_pinjam)) ?><br>
											<?= date('d F Y', strtotime($pesanan->tgl_kembali)) ?><br>
											<?= $pesanan->nama_mobil ?><br>
											<?= $pesanan->asal ?> - <?= $pesanan->tujuan ?> <small
												class="text-muted">(<?= $pesanan->jarak ?> KM)</small><br>
											<span class="text-success">Rp
												<?= number_format($pesanan->harga, 0, ',', '.') ?></span><br>
											<?= $pesanan->jenis_bayar ?><br>
										</div>
									</div>
									<hr>
									<div class="row">
										<div class="col text-right">
											<a href="<?= base_url('pesanan/ubah/' . $pesanan->id) ?>"
												class="btn btn-sm btn-info shadow-sm"><i class="fa fa-pen"></i> Ubah</a>
											<a href="<?= base_url('pesanan/hapus/' . $pesanan->id) ?>"
												class="btn btn-sm btn-danger shadow-sm"
												onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')"><i
													class="fa fa-trash"></i> Hapus</a>
											<a href="<?= base_url('pesanan') ?>"
												class="btn btn-sm btn-secondary shadow-sm"><i class="fa fa-reply"></i>
												Kembali</a>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<?php partial('footer') ?>
		</div>
	</div>

	<a class="scroll-to-top rounded" href="#page-top">
		<i class="fas fa-angle-up"></i>
	</a>

	<script src="<?= base_url('sb-admin-2/') ?>/vendor/jquery/jquery.min.js"></script>
	<script src="<?= base_url('sb-admin-2/') ?>/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
	<script src="<?= base_url('sb-admin-2/') ?>/vendor/jquery-easing/jquery.easing.min.js"></script>
	<script src="<?= base_url('sb-admin-2/') ?>/js/sb-admin-2.min.js"></script>
</body>

</html>