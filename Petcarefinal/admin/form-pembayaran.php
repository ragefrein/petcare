<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);
	session_start();
	if($_SESSION['status_login'] != true){
		echo '<script>alert("Anda Harus login terlebih dahulu!");</script>';
		echo '<script>window.location="login.php"</script>';
		exit();
	}
	include 'db.php';
	


    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $query = mysqli_query($conn, "SELECT * FROM tb_booking WHERE id = '$id'");
        $data = mysqli_fetch_object($query);
    
        if (!$data) {
            echo '<script>alert("Data tidak ditemukan!");</script>';
            echo '<script>window.location="data-booking.php"</script>';
            exit();
        }
    } else {
        echo '<script>alert("ID booking tidak valid!");</script>';
        echo '<script>window.location="data-booking.php"</script>';
        exit();
    } 
    // Jika form disubmit

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id_booking =$data->id;
        $customer_name =$data->customer_name;
        $no_whatsapp =$data->no_whatsapp;
        $address = $data->address;
        $services =  $data->services;
        $start_date = !empty($data->start_date) ? $data->start_date : null;
        $end_date = !empty($data->end_date) ? $data->end_date : null;
        $grooming_type = !empty($data->grooming_type) ? $data->grooming_type : null;
        $clinic_services = !empty($data->clinic_services) ? $data->clinic_services : null;
        $pickup_delivery = $data->pickup_delivery;
        $total_price = $_POST['total_price'];
        $metode_pembayaran = $_POST['metode_pembayaran'];
        
        // Simpan ke tb_transaksi
        $insert = mysqli_query($conn, "INSERT INTO tb_transaction (id_booking,customer_name, no_whatsapp, address, services, start_date, end_date,grooming_type, clinic_services,pickup_delivery,  total_price, metode_pembayaran) 
                                       VALUES ('$id_booking','$customer_name', '$no_whatsapp', '$address','$services', " . ($start_date ? "'$start_date'" : "NULL") . ", " . ($end_date ? "'$end_date'" : "NULL") . ", '$grooming_type', '$clinic_services', '$pickup_delivery', '$total_price', '$metode_pembayaran')");
        
        if ($insert) {
            // Hapus data dari tb_booking
            mysqli_query($conn, "DELETE FROM tb_booking WHERE id = $id");
    
            echo '<script>alert("Pembayaran berhasil!"); window.location="data-transaction.php";</script>';
        } else {
            echo '<script>alert("Gagal menambahkan pembayaran!");</script>';
        }
    }
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Gio Pet care | Pembayaran </title>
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
		.table {
			width: 100%;
			margin: auto;
		}
        .card {
            margin-bottom: 1rem;
        }
        .card-deck {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .card-body p {
            margin: 0;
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
<body>
<div class="container mt-5">
    <h3>Form Tambah Pembayaran</h3>
    <form method="POST">
        <div class="form-group">
            <label>Nama User</label>
            <input type="text" name="customer_name" class="form-control" value="<?php echo $data->customer_name; ?>" readonly>
        </div>
        <div class="form-group">
            <label>No WhatsApp</label>
            <input type="text" name="no_whatsapp" class="form-control" value="<?php echo $data->no_whatsapp; ?>" readonly>
        </div>
        <input type="hidden" name="address" class="form-control" value="<?php echo $data->address; ?>" >
        <input type="hidden" name="services" value="<?php echo  $data->services;  ?>">

        <!-- services Detail -->
        <div class="form-group">
            <label>Detail Layanan</label>
            <div class="card-deck">
                <?php if (!empty($data->start_date) && !empty($data->end_date)) {    $start = strtotime($data->start_date);
    $end = strtotime($data->end_date);
    $days = max(ceil(($end - $start) / (60 * 60 * 24)), 0); // Menghitung jumlah hari?>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Penitipan Hewan</h5>
                            <p class="card-text">Durasi: <?php echo date('H:i d-m-Y', strtotime($data->start_date)); ?> s/d <?php echo date('H:i d-m-Y', strtotime($data->end_date)); ?></p>
                            <p class="card-text">Harga: Rp <?php echo number_format($days * 100000, 0, ',', '.'); ?></p>
                            
                        </div>
                    </div>
                <?php } ?>

                <?php if (!empty($data->grooming_type)) { ?>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Pet Grooming</h5>
                            <p class="card-text">Paket: <?php echo ucfirst($data->grooming_type); ?></p>
                            <p class="card-text">Harga: Rp <?php echo number_format($data->grooming_type === 'basic' ? 70000 : 100000, 0, ',', '.'); ?></p>
                            <input type="hidden" name="grooming_type" value="<?php echo $data->grooming_type; ?>">
                        </div>
                    </div>
                <?php } ?>

                <?php if (!empty($data->clinic_services)) { ?>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Klinik Hewan</h5>
                            <p class="card-text">
                                Layanan: 
                                <?php 
                                // Pastikan nilai clinic_services diproses dengan benar
                                $clinic_services = json_decode($data->clinic_services, true) ?: explode(',', $data->clinic_services);
                                if ($clinic_services && is_array($clinic_services)) {
                                    echo implode(', ', array_map('ucfirst', $clinic_services));
                                } else {
                                    echo 'Tidak ada layanan';
                                }
                                ?>
                            </p>
                            <p class="card-text">
                                Harga: Rp 
                                <?php 
                                // Hitung harga berdasarkan layanan
                                $price = 0;
                                foreach ($clinic_services as $service) {
                                    $service = trim(strtolower($service));
                                    if ($service === 'vaksin') $price += 100000;
                                    if ($service === 'checkup') $price += 70000;
                                    if ($service === 'emergency') $price += 150000;
                                }
                                echo number_format($price, 0, ',', '.');
                                ?>
                            </p>
                            <input type="hidden" name="clinic_services" value="<?php echo htmlspecialchars($data->clinic_services); ?>">
                        </div>
                    </div>
                <?php } ?>

                <?php if ($data->pickup_delivery === 'yes') { ?>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Pickup & Delivery</h5>
                            <p class="card-text">Dijemput dan Diantar</p>
                            <p class="card-text">Harga: Rp 10.000</p>
                            <input type="hidden" name="pickup_delivery" value="<?php echo $data->pickup_delivery; ?>">
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>

        <div class="form-group">
            <label>Total Harga</label>
            <input type="text" id="total_price" name="total_price" class="form-control"  value="<?php echo $data->total_price; ?>"  readonly>
        </div>

        <div class="form-group">
            <label>Metode Pembayaran</label>
            <select name="metode_pembayaran" class="form-control" required>
                <option selected disabled value="">Pilih Metode</option>
                <option value="qris">QRIS</option>
                <option value="cash">Cash</option>
                <option value="transfer">Transfer</option>
            </select>
        </div>
        
        <button type="submit" class="btn btn-success">Simpan Pembayaran</button>
        <a href="data-booking.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>


<!-- footer -->
<footer class="bg-dark text-white py-3 footer">
		<div class="container">
			<small>Copyright &copy; 2025 - Gio Pet Care.</small>
		</div>
	</footer>
	</footer>
    
	<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>