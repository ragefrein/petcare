<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Gio Pet Care | Login</title>
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
	<link href="https://fonts.googleapis.com/css2?family=Quicksand&display=swap" rel="stylesheet">
	<style>
		body {
			font-family: 'Quicksand', sans-serif;
			background-color: #f8f9fa;
			display: flex;
			justify-content: center;
			align-items: center;
			height: 100vh;
		}
		.box-login {
			background-color: #ffffff;
			padding: 30px;
			border-radius: 10px;
			box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
			width: 100%;
			max-width: 400px;
		}
		.box-login h2 {
			margin-bottom: 20px;
		}
		.input-control {
			margin-bottom: 20px;
		}
		.btn {
			width: 100%;
		}
	</style>
</head>
<body id="bg-login">
	<div class="box-login">
		<h2>Login Admin</h2>
		<form action="" method="POST">
			<div class="form-group">
				<input type="text" name="user" placeholder="Username" class="form-control input-control" required>
			</div>
			<div class="form-group">
				<input type="password" name="pass" placeholder="Password" class="form-control input-control" required>
			</div>
			<button type="submit" name="submit" class="btn btn-primary">Login</button>
		</form>
		<?php 
			if(isset($_POST['submit'])){
				session_start();
				include 'db.php';

				$user = mysqli_real_escape_string($conn, $_POST['user']);
				$pass = mysqli_real_escape_string($conn, $_POST['pass']);

				$cek = mysqli_query($conn, "SELECT * FROM tb_user WHERE username = '".$user."' AND password = '".MD5($pass)."'");
				if(mysqli_num_rows($cek) > 0){
					$d = mysqli_fetch_object($cek);
					$_SESSION['status_login'] = true;
					$_SESSION['a_global'] = $d;
					$_SESSION['id'] = $d->user_id;
					
					if($d->role == 'admin'){
						echo '<script>alert("Selamat datang,admin!")</script>';
						echo '<script>window.location="dashboard.php"</script>';
					}else{
						echo '<script>alert("Selamat datang, user!")</script>';
						echo '<script>window.location="dashboard.php"</script>';
					}
				}else{
					echo '<script>alert("Username atau password Anda salah!")</script>';
				}
			}
		?>
	</div>

	<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
