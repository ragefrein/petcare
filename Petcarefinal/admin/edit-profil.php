<?php 
		session_start();
		include 'db.php';
		if($_SESSION['status_login'] != true){
			echo '<script>window.location="login.php"</script>';
		}
	
		// Ambil user_id dari parameter GET jika ada, jika tidak, gunakan user_id dari session
		$id = isset($_GET['id']) ? $_GET['id'] : $_SESSION['id'];
	
		$query = mysqli_query($conn, "SELECT * FROM tb_user WHERE user_id = '$id'");
		if (mysqli_num_rows($query) == 0) {
			echo '<script>alert("User tidak ditemukan");</script>';
			echo '<script>window.location="data-user.php"</script>';
			exit();
		}
	
		$d = mysqli_fetch_object($query);
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Gio Pet Care | Edit Profile</title>
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
	<link href="https://fonts.googleapis.com/css2?family=Quicksand&display=swap" rel="stylesheet">
	<style>
		body {
			font-family: 'Quicksand', sans-serif;
		}
		.header, .footer {
			margin-bottom: 30px;
		}
		.section {
			margin-top: 30px;
		}
		.form-control, .input-control {
			width: 100%;
			margin-bottom: 10px;
		}
		.btn {
			width: 100%;
		}
	</style>
</head>
<body>
	
	<!-- header -->
	<header class="bg-dark text-white py-3 header">
        <div class="container">
            <h1><a href="dashboard.php" class="text-white">Gio Pet Care</a></h1>
            <ul class="nav">
                <li class="nav-item"><a href="dashboard.php" class="nav-link text-white">Dashboard</a></li>
				<?php if($_SESSION['a_global']->role == 'admin'):?>
                <li class="nav-item"><a href="data-user.php" class="nav-link text-white">User</a></li>
				<li class="nav-item"><a href="laporan.php" class="nav-link text-white">Laporan</a></li><?php endif; ?>
                <li class="nav-item"><a href="data-booking.php" class="nav-link text-white">Data Booking</a></li>
                <li class="nav-item"><a href="data-transaction.php" class="nav-link text-white">Data Transaksi</a></li>
                <li class="nav-item"><a  href="edit-profil.php" class="nav-link text-white">Edit Profil</a></li>
                <li class="nav-item"><a href="keluar.php" class="nav-link text-white">Keluar</a></li>
            </ul>
        </div>
    </header>

	<!-- content -->
	<div class="section">
		<div class="container">
			<h3>Edit Profil</h3>
			<div class="box">
				<form action="" method="POST">
					<div class="form-group">
						<label>Nama Lengkap</label>
						<input type="text" name="name" placeholder="Nama Lengkap" class="form-control" value="<?php echo $d->name ?>"  disabled required>
					</div>
					<div class="form-group">
						<label>Username</label>
						<input type="text" name="username" placeholder="Username" class="form-control" value="<?php echo $d->username ?>" disabled required>
					</div>
					<div class="form-group">
						<label>No Hp</label>
						<input type="text" name="user_telp" placeholder="No Hp" class="form-control" value="<?php echo $d->user_telp ?>" disabled required>
					</div>
					<div class="form-group">
						<label>Email</label>
						<input type="email" name="user_email" placeholder="Email" class="form-control" value="<?php echo $d->user_email ?>" disabled required>
					</div>
					<div class="form-group">
						<label>Alamat</label>
						<input type="text" name="user_address" placeholder="Alamat" class="form-control" value="<?php echo $d->user_address ?>" disabled required>
					</div>
					<?php if($d->role == 'admin'): ?>
					<div class="form-group">
						<label>Role</label>
						<select name="role" class="form-control" required>
							<option disabled value="staff" <?php echo ($d->role == 'staff') ? 'selected' : ''; ?>>staff</option>
							<option disabled  value="admin" <?php echo ($d->role == 'admin') ? 'selected' : ''; ?>>Admin</option>
						</select>
					</div>
					<?php endif; ?>
					
				</form>
				<?php 
					if(isset($_POST['submit'])) {
						$name  = ucwords($_POST['name']);
						$username  = $_POST['username'];
						$user_telp = $_POST['user_telp'];
						$user_email = $_POST['user_email'];
						$user_address = ucwords($_POST['user_address']);
						$password = !empty($_POST['password']) ? md5($_POST['password']) : $d->password;
						$role = isset($_POST['role']) ? $_POST['role'] : $d->role;
					
						$update = mysqli_query($conn, "UPDATE tb_user SET 
							name = '".$name."',
							username = '".$username."',
							user_telp = '".$user_telp."',
							user_email = '".$user_email."',
							user_address = '".$user_address."',
							password = '".$password."',
							role = '".$role."'
							WHERE user_id = '".$d->user_id."' ");
					
						if($update) {
							$_SESSION['a_global'] = (object) array(
								'user_id' => $d->user_id,
								'name' => $name,
								'username' => $username,
								'user_telp' => $user_telp,
								'user_email' => $user_email,
								'user_address' => $user_address,
								'role' => $role
							);
					
							echo '<script>alert("Ubah data berhasil")</script>';
							echo '<script>window.location="data-user.php"</script>';
						} else {
							echo 'Gagal: '.mysqli_error($conn);
						}
					}
					
				?>
			</div>

			<h3>Ubah Password</h3>
			<div class="box">
				<form action="" method="POST">
					<div class="form-group">
						<label>Password Baru</label>
						<input type="password" name="pass1" placeholder="Password Baru" class="form-control" required>
					</div>
					<div class="form-group">
						<label>Konfirmasi Password Baru</label>
						<input type="password" name="pass2" placeholder="Konfirmasi Password Baru" class="form-control" required>
					</div>
					<input type="submit" name="ubah_password" value="Ubah Password" class="btn btn-primary">
				</form>
				<?php 
					if(isset($_POST['ubah_password'])){
						$pass1 	= $_POST['pass1'];
						$pass2 	= $_POST['pass2'];

						if($pass2 != $pass1){
							echo '<script>alert("Konfirmasi Password Baru tidak sesuai")</script>';
						}else{
							$u_pass = mysqli_query($conn, "UPDATE tb_user SET 
										password = '".MD5($pass1)."'
										WHERE user_id = '".$d->user_id."' ");
							if($u_pass){
								echo '<script>alert("Ubah data berhasil")</script>';
								echo '<script>window.location="dashboard.php"</script>';
							}else{
								echo 'gagal '.mysqli_error($conn);
							}
						}
					}
				?>
			</div>
		</div>
	</div>

	<!-- footer -->
	<footer class="bg-dark text-white py-3 footer">
		<div class="container">
			<small>Copyright &copy; 2025 - Gio Pet Care.</small>
		</div>
	</footer>
	<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
