<?php

class C_User extends Controller
{
    public function __construct()
    {
        $this->addFunction('url');
        $this->addFunction('session');
        $this->addFunction('web');

        // Cek sesi: Kalau belum login, lempar ke login
        if (!isset($_SESSION['login'])) {
            setSession('error', 'Silakan login terlebih dahulu!');
            redirect('login');
        }

        // Cek Role: Kalau dia admin, jangan biarkan masuk sini, lempar ke dashboard
        if ($_SESSION['login']['role'] == 'admin') {
            redirect('dashboard');
        }

        $this->mobil = $this->model('M_Mobil'); // Pastikan Anda punya M_Mobil

        $this->pemesan = $this->model('M_Pemesan');

        // LOGIKA BARU: Cek Kelengkapan Profil
        // Ambil ID Akun dari session
        $id_akun = $_SESSION['login']['id'];

        // Cek di database apakah ID ini sudah ada di tbl_pemesan?
        $cek = $this->pemesan->cek_profil($id_akun);

        // Ambil URL saat ini untuk mencegah infinite loop redirect
        $url_sekarang = isset($_GET['url']) ? $_GET['url'] : '';

        // Jika data kosong DAN user tidak sedang di halaman profil, paksa ke profil
        if ($cek->num_rows == 0 && $url_sekarang != 'user/profil' && $url_sekarang != 'user/proses_profil') {
            setSession('error', 'Halo! Mohon lengkapi data diri Anda sebelum menyewa mobil.');
            redirect('user/profil');
        }
    }

    public function index()
    {
        // Ambil data mobil untuk ditampilkan di katalog user
        // Asumsi M_Mobil punya method lihat()
        $data = [
            'judul' => 'Katalog Mobil',
            'data_mobil' => $this->mobil->lihat(),
            'aktif' => 'home'
        ];

        // Kita buat folder views baru khusus user agar tidak campur dengan admin
        $this->view('user/index', $data);
    }

    public function sewa($id_mobil = null)
    {
        // Pastikan ada ID mobil yang dipilih
        if (!isset($id_mobil)) {
            redirect('user');
        }

        // Ambil detail mobil berdasarkan ID (menggunakan method detail di M_Mobil)
        // Kita pakai method detail() yang sudah ada di M_Mobil
        $mobil = $this->mobil->detail($id_mobil)->fetch_object();

        $data = [
            'judul' => 'Formulir Sewa Mobil',
            'mobil' => $mobil,
            'aktif' => 'sewa'
        ];

        $this->view('user/sewa', $data);
    }

    public function proses_sewa()
    {
        // Cek data post
        if (!isset($_POST['tgl_pinjam'])) {
            redirect('user');
        }

        // 1. AMBIL DATA DARI FORM
        $id_mobil = $_POST['id_mobil'];
        $tgl_pinjam = $_POST['tgl_pinjam'];
        $tgl_kembali = $_POST['tgl_kembali'];
        $id_jenis_bayar = $_POST['id_jenis_bayar'];

        // 2. AMBIL ID PEMESAN YANG ASLI (SESUAI LOGIN) -- PERBAIKAN DISINI
        $id_akun = $_SESSION['login']['id'];

        // Cari data pemesan berdasarkan ID Akun yang sedang login
        $data_pemesan = $this->pemesan->cek_profil($id_akun);

        if ($data_pemesan->num_rows > 0) {
            // Kita ambil ID Pemesan milik user ini
            $id_pemesan = $data_pemesan->fetch_object()->id;
        } else {
            // Harusnya tidak mungkin masuk sini karena sudah dicegat di __construct
            setSession('error', 'Data profil tidak ditemukan.');
            redirect('user/profil');
        }

        // 3. AMBIL ID PERJALANAN (DEFAULT/DUMMY)
        // Karena di form sewa kita belum buat fitur pilih rute ("Mau kemana?"), 
        // kita ambil rute pertama yang ada di database sebagai default.
        $this->perjalanan = $this->model('M_Perjalanan');
        $data_perjalanan_dummy = $this->perjalanan->lihat();

        if ($data_perjalanan_dummy->num_rows > 0) {
            $id_perjalanan = $data_perjalanan_dummy->fetch_object()->id;
        } else {
            die("Error Fatal: Tabel tbl_perjalanan Kosong! Harap input minimal 1 data rute di Admin/Database.");
        }

        // 4. HITUNG DURASI & HARGA
        $tgl1 = new DateTime($tgl_pinjam);
        $tgl2 = new DateTime($tgl_kembali);
        $jarak = $tgl2->diff($tgl1);
        $durasi = $jarak->d + 1; // Minimal 1 hari

        // Panggil model mobil
        $this->mobil = $this->model('M_Mobil');
        // Ambil data mobil berdasarkan ID yang dipilih
        $data_mobil = $this->mobil->lihat_id($id_mobil)->fetch_object();

        // Ambil harga dari database
        $harga_per_hari = $data_mobil->harga;

        // Hitung total
        $total_harga = $durasi * $harga_per_hari;

        // 5. SUSUN DATA UNTUK DATABASE
        $data_pesanan = [
            'harga' => $total_harga,
            'tgl_pinjam' => $tgl_pinjam,
            'tgl_kembali' => $tgl_kembali,
            'id_pemesan' => $id_pemesan,    // INI SEKARANG SUDAH BENAR (ID USER ASLI)
            'id_mobil' => $id_mobil,
            'id_perjalanan' => $id_perjalanan,
            'id_jenis_bayar' => $id_jenis_bayar
        ];

        // 6. SIMPAN KE DATABASE
        $this->pesanan = $this->model('M_Pesanan');

        if ($this->pesanan->tambah($data_pesanan)) {
            setSession('success', "Pemesanan Berhasil! Total Biaya: Rp " . number_format($total_harga));
            redirect('user/riwayat'); // Redirect ke riwayat agar user langsung lihat statusnya
        } else {
            setSession('error', 'Gagal membuat pesanan.');
            redirect('user');
        }
    }

    public function riwayat()
    {
        // Panggil Model Pesanan
        $this->pesanan = $this->model('M_Pesanan');

        $data = [
            'judul' => 'Riwayat Pesanan Saya',
            'data_pesanan' => $this->pesanan->lihat(), // Ambil data dari model yang baru diedit
            'aktif' => 'riwayat'
        ];

        $this->view('user/riwayat', $data);
    }

    public function profil()
    {
        $data = [
            'judul' => 'Lengkapi Profil',
            'akun' => $_SESSION['login'] // Kirim data akun untuk auto-fill nama
        ];
        $this->view('user/profil', $data);
    }

    public function proses_profil()
    {
        if (!isset($_POST['simpan']))
            redirect('user/profil');

        $data = [
            'nama' => $_POST['nama'],
            'alamat' => $_POST['alamat'],
            'jenis_kelamin' => $_POST['jenis_kelamin'],
            'foto' => 'default.png', // Sementara default dulu
            'id_akun' => $_SESSION['login']['id'] // Sambungkan dengan akun login
        ];

        if ($this->pemesan->tambah($data)) {
            setSession('success', 'Profil berhasil disimpan! Silakan sewa mobil.');
            redirect('user');
        } else {
            setSession('error', 'Gagal menyimpan profil.');
            redirect('user/profil');
        }
    }
}