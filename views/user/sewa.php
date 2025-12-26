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
                <i class="fas fa-arrow-left"></i> Kembali ke Katalog
            </a>
        </div>
    </nav>

    <div class="container">
        <div class="row">
            <div class="col-md-5 mb-4">
                <div class="card shadow">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Mobil Pilihan Anda</h6>
                    </div>
                    <div class="card-body text-center">
                        <img src="<?= base_url('uploads/' . $data['mobil']->gambar) ?>" class="img-fluid rounded mb-3"
                            style="max-height: 250px;">
                        <h4 class="font-weight-bold text-dark"><?= $data['mobil']->nama ?></h4>
                        <hr>
                        <div class="row text-left">
                            <div class="col-6 mb-2">
                                <span class="text-xs font-weight-bold text-uppercase text-gray-500">No.
                                    Polisi</span><br>
                                <span class="font-weight-bold text-dark"><?= $data['mobil']->no_polisi ?></span>
                            </div>
                            <div class="col-6 mb-2">
                                <span class="text-xs font-weight-bold text-uppercase text-gray-500">Warna</span><br>
                                <span class="font-weight-bold text-dark"><?= $data['mobil']->warna ?></span>
                            </div>
                            <div class="col-6 mb-2">
                                <span class="text-xs font-weight-bold text-uppercase text-gray-500">Tahun</span><br>
                                <span class="font-weight-bold text-dark"><?= $data['mobil']->tahun_beli ?></span>
                            </div>
                            <div class="col-6 mb-2">
                                <span class="text-xs font-weight-bold text-uppercase text-gray-500">Kursi</span><br>
                                <span class="font-weight-bold text-dark"><?= $data['mobil']->jumlah_kursi ?>
                                    Penumpang</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-7">
                <div class="card shadow">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-success">Formulir Penyewaan</h6>
                    </div>
                    <div class="card-body">
                        <form action="<?= base_url('user/proses_sewa') ?>" method="post">

                            <input type="hidden" name="id_mobil" value="<?= $data['mobil']->id_mobil ?>">

                            <input type="hidden" id="harga_per_hari" value="<?= $data['mobil']->harga ?>">

                            <div class="form-group">
                                <label class="small mb-1">Nama Penyewa</label>
                                <input type="text" class="form-control bg-light"
                                    value="<?= $_SESSION['login']['nama'] ?>" readonly>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="small mb-1 font-weight-bold">Tanggal Mulai Sewa</label>
                                        <input type="date" name="tgl_pinjam" id="tgl_pinjam" class="form-control"
                                            required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="small mb-1 font-weight-bold">Tanggal Selesai</label>
                                        <input type="date" name="tgl_kembali" id="tgl_kembali" class="form-control"
                                            required>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="small mb-1 font-weight-bold">Metode Pembayaran</label>
                                <select name="id_jenis_bayar" class="form-control" required>
                                    <option value="3">Cash (Tunai)</option>
                                    <option value="4">Kredit / Transfer</option>
                                </select>
                            </div>

                            <div class="alert alert-info small">
                                <div class="row align-items-center">
                                    <div class="col-md-6">
                                        <i class="fas fa-tag"></i> Harga per hari:<br>
                                        <b class="text-lg">Rp
                                            <?= number_format($data['mobil']->harga, 0, ',', '.') ?></b>
                                    </div>
                                    <div class="col-md-6 text-right border-left">
                                        Total Estimasi:<br>
                                        <h3 class="font-weight-bold text-success" id="total_bayar_tampil">Rp 0</h3>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-success btn-block btn-lg">
                                <i class="fas fa-check-circle"></i> Konfirmasi Pesanan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Ambil elemen HTML
        const tglPinjam = document.getElementById('tgl_pinjam');
        const tglKembali = document.getElementById('tgl_kembali');
        const hargaPerHari = document.getElementById('harga_per_hari').value;
        const totalTampil = document.getElementById('total_bayar_tampil');

        // Fungsi Hitung
        function hitungHarga() {
            if (tglPinjam.value && tglKembali.value) {
                let d1 = new Date(tglPinjam.value);
                let d2 = new Date(tglKembali.value);

                // Hitung selisih waktu
                let selisihWaktu = d2.getTime() - d1.getTime();

                // Ubah ke hari (1000ms * 3600detik * 24jam)
                let durasi = selisihWaktu / (1000 * 3600 * 24);
                durasi = durasi + 1; // Hitungan sewa minimal 1 hari (hari pertama dihitung)

                if (durasi > 0) {
                    let total = durasi * hargaPerHari;
                    // Format Rupiah
                    let formatRupiah = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(total);
                    totalTampil.innerHTML = formatRupiah;
                } else {
                    totalTampil.innerHTML = "Tanggal Invalid";
                }
            }
        }

        // Jalankan fungsi saat tanggal berubah
        tglPinjam.addEventListener('change', hitungHarga);
        tglKembali.addEventListener('change', hitungHarga);
    </script>

</body>

</html>