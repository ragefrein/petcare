<?php 
	
	include 'db.php';
	
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Gio Pet Care | Tambah USer</title>
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
	<link rel="stylesheet" type="text/css" href="css/style.css">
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
	<header class="py-3">
		<div class="container d-flex justify-content-between align-items-center">
			<h1><a href="index.php" class="text-white">Gio Pet Care</a></h1>
			<ul class="nav ml-auto">
				<li class="nav-item"><a href="produk.php" class="nav-link text-white">All Menu</a></li>				
					<li class="nav-item"><a href="login.php" class="nav-link text-white">Login</a></li>
					<li class="nav-item"><a href="register.php" class="nav-link text-white">Register</a></li>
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
						<input type="text" name="nama" placeholder="Nama Lengkap" class="form-control" required>
					</div>
					<div class="form-group">
						<input type="text" name="user" placeholder="Username" class="form-control" required>
					</div>
					<div class="form-group">
						<input type="text" name="hp" placeholder="No Hp" class="form-control" required>
					</div>
					<div class="form-group">
						<input type="email" name="email" placeholder="Email" class="form-control" required>
					</div>
					<div class="form-group">
						<input type="text" name="alamat" placeholder="Alamat" class="form-control" required>
					</div>
					<div class="form-group">
						<input type="password" name="password" placeholder="Password" class="form-control" required>
					</div>
					
					<input type="submit" name="submit" value="Tambah User" class="btn btn-primary">
				</form>
                <br>
                <br>
				<?php 
					if(isset($_POST['submit'])){
						$nama 	= ucwords($_POST['nama']);
						$user 	= $_POST['user'];
						$hp 	= $_POST['hp'];
						$email 	= $_POST['email'];
						$alamat = ucwords($_POST['alamat']);
						$password = md5($_POST['password']);
						

						$insert = mysqli_query($conn, "INSERT INTO tb_user (name, username, user_telp, user_email, user_address, password) VALUES (
										'".$nama."',
										'".$user."',
										'".$hp."',
										'".$email."',
										'".$alamat."',
										'".$password."')");
						if($insert){
							echo '<script>alert("anda berhasil register ")</script>';
							echo '<script>window.location="index.php"</script>';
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
			<small>Copyright &copy; 2025 - Gio Pet Care</small>
		</div>
	</footer>
	<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
