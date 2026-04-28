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
		echo '<script>window.location="dashboard.php"</script>';
		exit();
	}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Gio Pet Care | Data User</title>
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
	<link href="https://fonts.googleapis.com/css2?family=Quicksand&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
	<!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
	<style>
		body {
			font-family: 'Quicksand', sans-serif;
		}
		.header {
			margin-bottom: 30px;
		}
		.footer {
			margin-top: 30px;
		}
		.table {
			width: 100%;
			margin: auto;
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
			<h3>Data User</h3>
			<p><a href="tambah-user.php" class="btn btn-primary mb-3">Tambah User</a></p>
			<div class="box">
			<table id="userTable" class="table table-bordered table-striped">
					<thead class="thead-dark">
						<tr>
							<th>ID</th>
							<th>Nama</th>
							<th>Username </th>
							<th>Role</th>
							<th>No hp</th>
							<th>email</th>
							<th>Aksi</th>
						</tr>
					</thead>
					<tbody>
						<?php
							
							$user = mysqli_query($conn, "SELECT * FROM tb_user  ORDER BY user_id ASC");
							if(mysqli_num_rows($user) > 0){
							while($row = mysqli_fetch_array($user)){
						?>
						<tr>
							<td><?php echo $row['user_id'] ?></td>
							<td><?php echo $row['name'] ?></td>
							<td><?php echo $row['username'] ?></td>
							<td><?php echo $row['role'] ?></td>
							<td><?php echo $row['user_telp'] ?></td>
							<td><?php echo $row['user_email'] ?></td>
							<td>
							<a href="edit-profil.php?id=<?php echo $row['user_id'] ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i> Edit</a>
								<a href="proses-hapus.php?ids=<?php echo $row['user_id'] ?>" onclick="return confirm('Yakin ingin hapus ?')" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Hapus</a>
							</td>
						</tr>
						<?php }}else{ ?>
							<tr>
								<td colspan="7">Tidak ada data</td>
							</tr>
						<?php } ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>

	<!-- footer -->
	<footer class="bg-dark text-white py-3 footer">
		<div class="container">
			<small>Copyright &copy; 2025 - Gio Pet Care.</small>
		</div>
	</footer>
	</footer>

	<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

    <script>
       $(document).ready(function () {
    $('#userTable').DataTable({
        "paging": true,
        "lengthChange": true,
        "searching": true,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "responsive": true,
        "language": {
            "url": "https://cdn.datatables.net/plug-ins/1.13.6/i18n/id.json"
        }
    });
});

		</script>
</body>
</html>
