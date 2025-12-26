<?php

if (!defined('BASEPATH'))
	echo "Tidak bisa langsung mengakses halaman ini!";

class C_Auth extends Controller
{
	public function __construct()
	{
		$this->addFunction('url');
		if (isset($_SESSION['login'])) {
			if ($_SESSION['login']['role'] == 'admin') {
				header('Location: ' . base_url('dashboard'));
			} else {
				header('Location: ' . base_url('user'));
			}
		}


		$this->addFunction('web');
		$this->addFunction('session');
		$this->req = $this->library('Request');
		$this->akun = $this->model('M_Akun');
	}

	public function index()
	{
		$this->view('login');
	}

	public function login()
	{
		if (!isset($_POST['login']))
			redirect();
		else {
			$username = $this->req->post('username');
			$password = $this->req->post('password');

			$akun = $this->akun->cek_login($username);

			if ($akun->num_rows > 0) {
				$akun = $akun->fetch_object();

				if (password_verify($password, $akun->password)) {
					setSession('login', [
						'auth' => true,
						'id' => $akun->id,
						'nama' => $akun->nama,
						'username' => $akun->username,
						'foto' => $akun->foto,
						'role' => $akun->role,
						'waktu' => date('d M Y H:i:s')
					]);

					// ✅ REDIRECT BERDASARKAN ROLE
					if ($akun->role == 'admin') {
						redirect('dashboard');
					} else if ($akun->role == 'user') {
						redirect('user'); // nanti kita buat controller user
					} else {
						redirect();
					}

				} else {
					setSession('error', 'Password salah!');
					redirect();
				}
			} else {
				setSession('error', 'Username tidak ditemukan!');
				redirect();
			}
		}
	}


	public function logout()
	{
		unset($_SESSION['login']);
		redirect();
	}
}