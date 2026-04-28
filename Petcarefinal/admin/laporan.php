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
	<title>Gio Petcare | Laporan</title>
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
	<link href="https://fonts.googleapis.com/css2?family=Quicksand&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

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
        <?php
        $start= date('d-m-y',strtotime($_GET['start_date']));
        $end= date('d-m-y',strtotime($_GET['end_date']));
        ?>
	<!-- content -->
	<div class="section">
		<div class="container">
			<h3>Laporan Transaksi <?php if(isset($_GET['start_date']) && isset($_GET['end_date'])){ echo "dari tanggal  " .$start. "   sampai tanggal   ".$end;}?> </h3>
			<div class="box">
            <?php if(empty($_GET['start_date']) && empty($_GET['end_date'])):?>
				<form id="reportForm" method="GET" action="">
                    <div class="form-group row">
                        <label for="start_date" class="col-sm-2 col-form-label">Tanggal Mulai</label>
                        <div class="col-sm-4">
                            <input type="date" name="start_date" id="start_date" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="end_date" class="col-sm-2 col-form-label">Tanggal Selesai</label>
                        <div class="col-sm-4">
                            <input type="date" name="end_date" id="end_date" class="form-control" required>
                        </div>
                    </div>
                    <p id="dateError" class="text-danger" style="display: none;">Tanggal selesai tidak boleh kurang dari tanggal mulai atau melebihi hari ini.</p>
                    <button type="submit" class="btn btn-primary">Cari</button>
                </form>
			</div>
            <?php endif; ?>
            <?php if(isset($_GET['start_date']) && isset($_GET['end_date'])):?>
                <?php
                    $start_date = $_GET['start_date'];
                    $end_date = $_GET['end_date'];
                    $query = "SELECT * FROM tb_transaction WHERE DATE(created_at) BETWEEN '$start_date' AND '$end_date' ORDER BY created_at ASC";
                    $result = mysqli_query($conn, $query);
                    $totalPendapatan = 0;
                    ?>
                    <button id="printReport" class="btn btn-success mb-3"><i class="fas fa-print"></i> Print Laporan</button>

<div class="box mt-4">
    <table id="reportTable" class="table table-bordered table-striped">
        <thead class="thead-dark">
            <tr>
                <th>Tanggal</th>
                <th>Nama Pelanggan</th>
                <th>WhatsApp</th>
                <th>Layanan</th>
                <th>Total Harga</th>
                <th>Metode Pembayaran</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_array($result)): ?>
                    <?php
                        $services = trim($row['services'], '[]');
                        $services = str_replace('"', '', $services);
                        $formattedDate = date('d-m-Y H:i', strtotime($row['created_at']));
                        $totalPendapatan += $row['total_price'];
                    ?>
                    <tr>
                        <td><?= $formattedDate ?></td>
                        <td><?= $row['customer_name'] ?></td>
                        <td><?= $row['no_whatsapp'] ?></td>
                        <td><?= $services ?></td>
                        <td>Rp <?= number_format($row['total_price'], 0, ',', '.') ?></td>
                        <td><?= $row['metode_pembayaran'] ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">Tidak ada data pada rentang tanggal tersebut</td>
                </tr>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" class="text-right"><strong>Total Pendapatan:</strong></td>
                <td colspan="2">Rp <?= number_format($totalPendapatan, 0, ',', '.') ?></td>
            </tr>
        </tfoot>
    </table>
</div>
            <?php endif; ?>
		</div>
	</div>

	<!-- footer -->
	<footer class="bg-dark text-white py-3 footer">
		<div class="container">
			<small>Copyright &copy; 2025 - Gio Pet Care.</small>
		</div>
	</footer>
   
    <script> 
document.getElementById('printReport').addEventListener('click', function () {
    var reportContent = document.querySelector('.box.mt-4').innerHTML;
    var printWindow = window.open('', '', 'width=800,height=600');
    printWindow.document.write(`
        <html>
            <head>
                <title>Laporan Transaksi</title>
                <style>
                    body {
                        font-family: 'Arial', sans-serif;
                        margin: 20px;
                    }
                    table {
                        width: 100%;
                        border-collapse: collapse;
                    }
                    th, td {
                        border: 1px solid black;
                        padding: 8px;
                        text-align: left;
                    }
                    th {
                        background-color: #f2f2f2;
                    }
                    tfoot td {
                        font-weight: bold;
                    }
                </style>
            </head>
            <body>
                <h2 style="text-align: center;">Laporan Transaksi</h2>
                ${reportContent}
            </body>
        </html>
    `);
    printWindow.document.close();
    printWindow.focus();
    printWindow.print();
    printWindow.close();
});

    </script>

    <script>
           const today = new Date().toISOString().split('T')[0];
    document.getElementById('start_date').setAttribute('max', today);
    document.getElementById('end_date').setAttribute('max', today);

    document.getElementById('reportForm').addEventListener('submit', function (event) {
        const startDate = new Date(document.getElementById('start_date').value);
        const endDate = new Date(document.getElementById('end_date').value);
        const errorElement = document.getElementById('dateError');

        // Validasi tanggal
        if (endDate < startDate || endDate > new Date(today)) {
            event.preventDefault(); // Cegah pengiriman form
            errorElement.style.display = 'block'; // Tampilkan pesan error
        } else {
            errorElement.style.display = 'none'; // Sembunyikan pesan error
        }
    });
    </script>

   
</body>
</html>
