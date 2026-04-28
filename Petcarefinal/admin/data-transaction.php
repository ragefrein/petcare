<?php 
	session_start();
	if($_SESSION['status_login'] != true){
		echo '<script>alert("Anda Harus login terlebih dahulu!");</script>';
		echo '<script>window.location="login.php"</script>';
		exit();
	}
	include 'db.php';
	

?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Gio Petcare | Data Transaksi</title>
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
			<h3>Data Transaksi Hari ini </h3>
			<div class="box">
			<table id="transactionTable" class="table table-bordered table-striped">
			<thead class="thead-dark">
						<tr>
						<th width="60px">Waktu</th>
                            <th>Nama Pelanggan</th>
                            <th>Whatsapp</th>
                            <th>Layanan</th>
                            <th>Total Harga</th>
							<th>Metode Pembayaran</th>
							<th>Aksi</th>
						</tr>
					</thead>
					<tbody>
						<?php
							$no = 1;
							$transaction = mysqli_query($conn, "SELECT * FROM tb_transaction WHERE DATE(created_at) = CURDATE() ORDER BY id ASC");
							if(mysqli_num_rows($transaction) > 0){
							while($row = mysqli_fetch_array($transaction)){
								$services = trim($row['services'], '[]');
                                $services = str_replace('"', '', $services);
								$formattedDate = date('H:i', strtotime($row['created_at']));
						?>
						<tr>
							<td><?php echo $formattedDate; ?></td>
                            <td><?php echo $row['customer_name'] ?></td>
							<td><?php echo $row['no_whatsapp'] ?></td>
							<td><?php echo $services; ?></td>
							<td><?php echo $row['total_price'] ?></td>
							<td><?php echo $row['metode_pembayaran'] ?></td>
							<td><a href="nota.php?id=<?php echo $row['id_booking'] ?>" class="btn btn-secondary btn-sm"><i class="fas fa-print"></i> Print</a></td>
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
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
    <script>
       

		$(document).ready(function () {
    if ($('#transactionTable tbody tr').length > 1) { // Jika ada data lebih dari baris kosong
        $('#transactionTable').DataTable({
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
    }
});


       
    </script>						
	</body>
</html>
