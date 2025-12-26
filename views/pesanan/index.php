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

					<div class="d-sm-flex align-items-center justify-content-between mb-4">
						<h1 class="h3 mb-0 text-gray-800"><?= $judul ?></h1>
					</div>
					<hr>

					<div class="row">
						<div class="col-sm-4">
							<div class="card shadow mb-4">
								<div class="card-header py-3">
									<h6 class="m-0 font-weight-bold text-primary">Tambah Pesanan Manual</h6>
								</div>
								<div class="card-body">
									<form method="POST" action="<?= base_url('pesanan/tambah') ?>"
										enctype="multipart/form-data">
										<div class="form-group">
											<label for="id_pemesan">Nama Pemesan</label>
											<select name="id_pemesan" id="id_pemesan" class="form-control">
												<?php while ($pemesan = $data_pemesan->fetch_object()): ?>
													<option value="<?= $pemesan->id ?>"><?= $pemesan->nama ?></option>
												<?php endwhile; ?>
											</select>
										</div>

										<div class="form-group">
											<label for="id_mobil">Kendaraan</label>
											<select name="id_mobil" id="id_mobil" class="form-control">
												<?php while ($mobil = $data_mobil->fetch_object()): ?>
													<option value="<?= $mobil->id ?>"><?= $mobil->nama ?></option>
												<?php endwhile; ?>
											</select>
										</div>

										<div class="form-group">
											<label for="id_perjalanan">Perjalanan</label>
											<select name="id_perjalanan" id="id_perjalanan" class="form-control">
												<?php while ($perjalanan = $data_perjalanan->fetch_object()): ?>
													<option value="<?= $perjalanan->id ?>">
														<?= $perjalanan->asal ?> - <?= $perjalanan->tujuan ?>
														(<?= $perjalanan->jarak ?> KM)
													</option>
												<?php endwhile; ?>
											</select>
										</div>

										<div class="row">
											<div class="col-md-6">
												<div class="form-group">
													<label for="id_jenis_bayar">Jenis Bayar</label>
													<select name="id_jenis_bayar" id="id_jenis_bayar"
														class="form-control">
														<?php while ($jenis_bayar = $data_jenis_bayar->fetch_object()): ?>
															<option value="<?= $jenis_bayar->id ?>">
																<?= $jenis_bayar->jenis_bayar ?>
															</option>
														<?php endwhile; ?>
													</select>
												</div>
											</div>
											<div class="col-md-6">
												<div class="form-group">
													<label for="harga">Harga</label>
													<input type="number" name="harga" id="harga" placeholder="Rp"
														required="required" autocomplete="off" class="form-control">
												</div>
											</div>
										</div>

										<div class="row">
											<div class="col-md-6">
												<div class="form-group">
													<label for="tgl_pinjam">Tgl Pinjam</label>
													<input type="date" name="tgl_pinjam" id="tgl_pinjam"
														required="required" class="form-control">
												</div>
											</div>
											<div class="col-md-6">
												<div class="form-group">
													<label for="tgl_kembali">Tgl Kembali</label>
													<input type="date" name="tgl_kembali" id="tgl_kembali"
														required="required" class="form-control">
												</div>
											</div>
										</div>

										<div class="form-group mt-3">
											<button type="submit" class="btn btn-sm btn-success btn-block"
												name="tambah">
												<i class="fa fa-plus"></i> Simpan Pesanan
											</button>
											<button type="reset" class="btn btn-sm btn-danger btn-block">
												<i class="fa fa-times"></i> Batal
											</button>
										</div>
									</form>
								</div>
							</div>
						</div>

						<div class="col-sm-8">
							<div class="card shadow mb-4">
								<div class="card-header py-3">
									<h6 class="m-0 font-weight-bold text-primary">Daftar Pesanan Masuk</h6>
								</div>
								<div class="card-body">
									<?php if (checkSession('success')): ?>
										<div class="alert alert-success alert-dismissible fade show" role="alert">
											<?= getSession('success', true) ?>
											<button type="button" class="close" data-dismiss="alert" aria-label="Close">
												<span aria-hidden="true">&times;</span>
											</button>
										</div>
									<?php elseif (checkSession('error')): ?>
										<div class="alert alert-danger alert-dismissible fade show" role="alert">
											<?= getSession('error', true) ?>
											<button type="button" class="close" data-dismiss="alert" aria-label="Close">
												<span aria-hidden="true">&times;</span>
											</button>
										</div>
									<?php endif ?>

									<div class="table-responsive">
										<table class="table table-bordered table-striped" id="dataTable" width="100%"
											cellspacing="0">
											<thead class="thead-light">
												<tr>
													<th>No</th>
													<th>Pemesan</th>
													<th>Kendaraan</th>
													<th>Tanggal</th>
													<th>Total Harga</th>
													<th width="15%">Aksi</th>
												</tr>
											</thead>
											<tbody>
												<?php $no = 1;
												while ($pesanan = $data_pesanan->fetch_object()): ?>
													<tr>
														<td><?= $no++ ?></td>
														<td class="font-weight-bold text-dark"><?= $pesanan->nama_pemesan ?>
														</td>
														<td>
															<?= $pesanan->nama_mobil ?> <br>
															<?php if ($pesanan->status == 'pending'): ?>
																<span class="badge badge-warning">Menunggu Konfirmasi</span>
															<?php elseif ($pesanan->status == 'sewa'): ?>
																<span class="badge badge-primary">Sedang Dipinjam</span>
															<?php elseif ($pesanan->status == 'selesai'): ?>
																<span class="badge badge-success">Selesai</span>
															<?php else: ?>
																<span class="badge badge-danger">Dibatalkan</span>
															<?php endif; ?>
														</td>
														<td>
															<small class="text-primary">Pinjam:
																<?= date('d/m/Y', strtotime($pesanan->tgl_pinjam)) ?></small><br>
															<small class="text-danger">Kembali:
																<?= date('d/m/Y', strtotime($pesanan->tgl_kembali)) ?></small>
														</td>
														<td class="text-success font-weight-bold">
															Rp <?= number_format($pesanan->harga, 0, ',', '.') ?>
														</td>
														<td class="text-center">
															<?php if ($pesanan->status == 'pending'): ?>

																<a href="<?= base_url('pesanan/setujui/' . $pesanan->id) ?>"
																	class="btn btn-sm btn-success mb-1"
																	onclick="return confirm('Setujui pesanan ini?')"
																	title="Setujui / ACC">
																	<i class="fa fa-check"></i> ACC
																</a>
																<a href="<?= base_url('pesanan/tolak/' . $pesanan->id) ?>"
																	class="btn btn-sm btn-danger mb-1"
																	onclick="return confirm('Tolak pesanan ini?')"
																	title="Tolak">
																	<i class="fa fa-times"></i>
																</a>

															<?php elseif ($pesanan->status == 'sewa'): ?>

																<a href="<?= base_url('pesanan/selesai/' . $pesanan->id) ?>"
																	class="btn btn-sm btn-primary"
																	onclick="return confirm('Mobil sudah dikembalikan dan transaksi selesai?')"
																	title="Selesaikan Transaksi">
																	<i class="fa fa-flag-checkered"></i> Selesai
																</a>

															<?php else: ?>
																<a href="<?= base_url('pesanan/detail/' . $pesanan->id) ?>"
																	class="btn btn-sm btn-secondary btn-circle"
																	title="Detail"><i class="fa fa-eye"></i></a>
																<a href="<?= base_url('pesanan/hapus/' . $pesanan->id) ?>"
																	class="btn btn-sm btn-danger btn-circle"
																	onclick="return confirm('Hapus history ini?')"
																	title="Hapus"><i class="fa fa-trash"></i></a>
															<?php endif; ?>
														</td>
													</tr>
												<?php endwhile; ?>
											</tbody>
										</table>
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
	<script src="<?= base_url('sb-admin-2/') ?>/vendor/datatables/jquery.dataTables.min.js"></script>
	<script src="<?= base_url('sb-admin-2/') ?>/vendor/datatables/dataTables.bootstrap4.min.js"></script>
	<script src="<?= base_url('sb-admin-2/') ?>/js/demo/datatables-demo.js"></script>
</body>

</html>