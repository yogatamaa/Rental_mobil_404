<?php

class C_Register extends Controller
{
    public function __construct()
    {
        $this->addFunction('url');
        $this->addFunction('session');
        $this->addFunction('web');

        // Jika sudah login, tidak boleh masuk halaman daftar
        if (isset($_SESSION['login'])) {
            if ($_SESSION['login']['role'] == 'admin') {
                redirect('dashboard');
            } else {
                redirect('user');
            }
        }

        $this->akun = $this->model('M_Akun'); // Kita pakai Model Akun yang sudah ada
    }

    public function index()
    {
        $data = [
            'judul' => 'Daftar Akun Baru'
        ];
        $this->view('register', $data); // Nanti kita buat view ini
    }

    public function proses()
    {
        if (!isset($_POST['daftar'])) {
            redirect('register');
        }

        $nama = $_POST['nama'];
        $username = $_POST['username'];
        $password = $_POST['password'];
        $pass_konf = $_POST['password_konfirmasi'];

        // 1. Validasi Password
        if ($password !== $pass_konf) {
            setSession('error', 'Konfirmasi password tidak cocok!');
            redirect('register');
        }

        // 2. Cek Username (Apakah sudah dipakai?)
        // Kita perlu tambah fungsi cek_username di M_Akun nanti, 
        // tapi untuk sekarang kita langsung coba insert saja.

        // 3. Siapkan Data
        $data = [
            'nama' => $nama,
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT), // Enkripsi password
            'foto' => 'default.png', // Foto default
            'role' => 'user' // Role otomatis jadi USER
        ];

        // 4. Simpan ke Database
        if ($this->akun->tambah($data)) {
            setSession('success', 'Pendaftaran berhasil! Silakan login.');
            redirect('auth'); // Arahkan ke halaman login (bukan auth/index, sesuaikan routing Anda)
        } else {
            setSession('error', 'Gagal mendaftar. Username mungkin sudah dipakai.');
            redirect('register');
        }
    }
}