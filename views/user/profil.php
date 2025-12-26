<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Lengkapi Profil</title>
    <link href="<?= base_url('sb-admin-2/vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('sb-admin-2/css/sb-admin-2.min.css') ?>" rel="stylesheet">
</head>

<body class="bg-gradient-warning">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 mt-5">
                <div class="card shadow-lg border-0 rounded-lg">
                    <div class="card-header">
                        <h3 class="text-center font-weight-light my-2">Lengkapi Data Diri</h3>
                    </div>
                    <div class="card-body">
                        <?php if (isset($_SESSION['error'])): ?>
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-circle"></i> <?= $_SESSION['error'] ?>
                                <?php unset($_SESSION['error']); ?>
                            </div>
                        <?php endif; ?>

                        <form action="<?= base_url('user/proses_profil') ?>" method="post">
                            <div class="form-group">
                                <label class="small mb-1">Nama Lengkap (Sesuai KTP)</label>
                                <input class="form-control py-4" name="nama" type="text"
                                    value="<?= $data['akun']['nama'] ?>" required />
                            </div>

                            <div class="form-group">
                                <label class="small mb-1">Alamat Lengkap</label>
                                <textarea class="form-control" name="alamat" rows="3" required
                                    placeholder="Contoh: Jl. Merdeka No. 45, Jakarta"></textarea>
                            </div>

                            <div class="form-group">
                                <label class="small mb-1">Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="form-control">
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>

                            <div class="form-group mt-4 mb-0">
                                <button type="submit" name="simpan"
                                    class="btn btn-warning btn-block text-white font-weight-bold">
                                    Simpan & Lanjutkan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>