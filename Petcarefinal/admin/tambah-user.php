<?php 
	session_start();
	if($_SESSION['status_login'] != true){
		echo '<script>alert("Anda Harus login terlebih dahulu!");</script>';
		echo '<script>window.location="login.php"</script>';
		exit();
	}
	include 'db.php';
	
	if($_SESSION['a_global']->role != 'admin'){
		echo '<script>alert("Akses terbatas! hanya admin yang bisa akses.");</script>';
		echo '<script>window.location="index.php"</script>';
		exit();
	}
?>
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Gio Pet Care | Tambah User</title>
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
			<h3>Tambah User Baru</h3>
			<div class="box">
				<form action="" method="POST">
					<div class="form-group">
						<input type="text" name="name" placeholder="Nama Lengkap" class="form-control" required>
					</div>
					<div class="form-group">
						<input type="text" name="username" placeholder="Username" class="form-control" required>
					</div>
					<div class="form-group">
						<input type="password" name="password" placeholder="Password" class="form-control" required>
					</div>
					<div class="form-group">
						<select name="role" class="form-control" required>
							<option value="">Pilih Role</option>
							<option value="admin">Admin</option>
							<option value="staff">Staff</option>
						</select>
					</div>
					<div class="form-group">
						<input type="text" name="user_telp" placeholder="No Hp" class="form-control" required>
					</div>
					<div class="form-group">
						<input type="email" name="user_email" placeholder="Email" class="form-control" required>
					</div>
					<div class="form-group">
						<input type="text" name="user_address" placeholder="Alamat" class="form-control" required>
					</div>
					
					
					<input type="submit" name="submit" value="Tambah User" class="btn btn-primary">
				</form>
				<?php 
					if(isset($_POST['submit'])){
						$name 	= ucwords($_POST['name']);
						$username 	= $_POST['username'];
						$user_telp 	= $_POST['user_telp'];
						$user_email 	= $_POST['user_email'];
						$user_address = ucwords($_POST['user_address']);
						$password = md5($_POST['password']);
						$role = $_POST['role'];

						$insert = mysqli_query($conn, "INSERT INTO tb_user (name, username, user_telp, user_email, user_address, password, role) VALUES (
										'".$name."',
										'".$username."',
										'".$user_telp."',
										'".$user_email."',
										'".$user_address."',
										'".$password."',
										'".$role."')");
						if($insert){
							echo '<script>alert("Tambah user berhasil")</script>';
							echo '<script>window.location="data-user.php"</script>';
						}else{
							echo 'gagal '.mysqli_error($conn);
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
