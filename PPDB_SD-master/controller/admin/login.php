<?php 
	
	require_once("../../config/session.php");
	include("../../config/connection.php");

	// Login Admin
	if (isset($_POST['loginData'])) {
		$username 	= mysqli_real_escape_string($conn, $_POST['username']); 
		$password 	= $_POST['password'];
		if (terkunci($conn, 'admin:' . $_POST['username'])) {
			$_SESSION['alert'] = pesan_terkunci();
			header('Location: ../../view/login/index.php');
			exit;
		}

		$query = mysqli_query($conn, "SELECT * FROM user WHERE username = '$username' AND status = 'aktif'") or die('Terjadi kesalahan database.');
		$row = mysqli_fetch_assoc($query);

		// password lama masih teks polos: tetap diterima, lalu langsung diganti ke hash
		$polos = $row && !password_get_info($row['password'])['algo'];
		if ($row && ($polos ? hash_equals($row['password'], $password) : password_verify($password, $row['password']))) {
			if ($polos) {
				$hash = password_hash($password, PASSWORD_DEFAULT);
				mysqli_query($conn, "UPDATE user SET password = '$hash' WHERE id = $row[id]");
			}
			hapus_gagal($conn, 'admin:' . $_POST['username']);
			session_regenerate_id(true);
			$_SESSION['idne'] = $row['id'];
			$_SESSION['nama'] = $row['nama'];
			$_SESSION['username'] = $row['username'];
			$_SESSION['hak'] = $row['hak'];
			header('Location: ../../view/home/index.php');
		} else {
			$_SESSION['alert'] = '<div class="alert alert-danger alert-has-icon" id="alert">
			                        <div class="alert-icon"><i class="far fa-lightbulb"></i></div>
			                        <div class="alert-body">
			                          <button class="close" data-dismiss="alert">
			                            <span>×</span>
			                          </button>
			                          <div class="alert-title">Login Gagal</div>
			                          Username dan Password anda tidak cocok.
			                        </div>
			                      </div>';
			header('Location: ../../view/login/index.php');
		}
	}

	// Logout
	if (isset($_GET['logout'])) {
		unset($_SESSION['idne'], $_SESSION['nama'], $_SESSION['username'], $_SESSION['hak']);
		header('Location: ../../view/login/index.php');
	}
?>