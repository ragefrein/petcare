<?php 
session_start();
if ($_SESSION['status_login'] != true) {
    echo '<script>alert("Anda Harus login terlebih dahulu!");</script>';
    echo '<script>window.location="login.php"</script>';
    exit();
}

include 'db.php';



// Ambil data booking berdasarkan ID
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

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gio Pet Care | Edit Booking</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            font-family: 'Quicksand', sans-serif;
        }
        .container {
            margin-top: 50px;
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
    <div class="container">
        <h2 class="text-center">Update Data Booking</h2>
		<form method="POST" action="update_booking.php">
		<input type="hidden" class="form-control" id="id" name="id" value="<?= $data->id; ?>" required>
            <div class="form-group">
                <label for="customerName">Nama Pemesan</label>
                <input type="text" class="form-control" id="customerName" name="customer_name" value="<?= $data->customer_name; ?>" required>
            </div>

            <div class="form-group">
                <label for="petName">Nama Hewan (Jenis Hewan)</label>
                <input type="text" class="form-control" id="petName" name="pet_name" value="<?= $data->pet_name; ?>" required>
            </div>

            <div class="form-group">
                <label for="noWhatsapp">No Whatsapp</label>
                <input type="text" class="form-control" id="noWhatsapp" name="no_whatsapp" value="<?= $data->no_whatsapp; ?>" pattern="62[0-9]{8,13}" title="Nomor WhatsApp harus dimulai dengan 62 dan memiliki 10 hingga 14 digit angka." required>
            </div>

            <div class="form-group">
                <label for="address">Alamat</label>
                <textarea class="form-control" id="address" name="address" rows="3" required><?= $data->address; ?></textarea>
            </div>

            <div class="form-group">
                <label>Layanan yang Dipilih</label>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="services[]" value="penitipan" id="servicePenitipan" <?= strpos($data->services, 'penitipan') !== false ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="servicePenitipan">Penitipan Hewan</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="services[]" value="grooming" id="serviceGrooming" <?= strpos($data->services, 'grooming') !== false ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="serviceGrooming">Pet Grooming</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="services[]" value="klinik" id="serviceKlinik" <?= strpos($data->services, 'klinik') !== false ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="serviceKlinik">Klinik Hewan</label>
                </div>
            </div>

			 <!-- Penitipan Form -->
				<div id="formPenitipan" class="form-section">
					<h5>Detail Penitipan Hewan</h5>
					<div class="mb-3">
						<label for="startDate" class="form-label">Waktu Mulai</label>
						<input type="datetime-local" class="form-control" id="startDate" name="start_date" 
							value="<?= isset($data->start_date) ? date('Y-m-d\TH:i', strtotime($data->start_date)) : ''; ?>" 
							min="<?= date('Y-m-d\TH:i'); ?>">
					</div>
					<div class="mb-3">
						<label for="endDate" class="form-label">Waktu Berakhir</label>
						<input type="datetime-local" class="form-control" id="endDate" name="end_date" 
							value="<?= isset($data->end_date) ? date('Y-m-d\TH:i', strtotime($data->end_date)) : ''; ?>" 
							min="<?= date('Y-m-d\TH:i'); ?>">
					</div>
				</div>

                    <!-- Grooming Form -->
					<div id="formGrooming" class="form-section">
						<h5>Detail Pet Grooming</h5>
						<div class="mb-3">
							<label for="groomingType" class="form-label">Jenis Grooming</label>
							<select class="form-select" id="groomingType" name="grooming_type">
								<option selected disabled value="">Pilih Paket Grooming</option>
								<option value="basic" <?= isset($data->grooming_type) && $data->grooming_type == 'basic' ? 'selected' : ''; ?>>Basic Grooming - Rp 70.000</option>
								<option value="full" <?= isset($data->grooming_type) && $data->grooming_type == 'full' ? 'selected' : ''; ?>>Full Grooming - Rp 100.000</option>
							</select>
						</div>
					</div>


                    <!-- Klinik Form -->
                <div id="formKlinik" class="form-section">
					<h5>Detail Klinik Hewan</h5>
					<div class="mb-3">
						<label for="clinicService" class="form-label">Jenis Layanan</label>
						<div class="form-check">
							<input class="form-check-input clinic-service-check" type="checkbox" value="vaksin" id="clinicVaksin" name="clinic_services[]"
								<?= isset($data->clinic_services) && strpos($data->clinic_services, 'vaksin') !== false ? 'checked' : ''; ?>>
							<label class="form-check-label" for="clinicVaksin">Vaksinasi - Rp 100.000</label>
						</div>
						<div class="form-check">
							<input class="form-check-input clinic-service-check" type="checkbox" value="checkup" id="clinicCheckup" name="clinic_services[]"
								<?= isset($data->clinic_services) && strpos($data->clinic_services, 'checkup') !== false ? 'checked' : ''; ?>>
							<label class="form-check-label" for="clinicCheckup">Pemeriksaan Kesehatan - Rp 70.000</label>
						</div>
						<div class="form-check">
							<input class="form-check-input clinic-service-check" type="checkbox" value="emergency" id="clinicEmergency" name="clinic_services[]"
								<?= isset($data->clinic_services) && strpos($data->clinic_services, 'emergency') !== false ? 'checked' : ''; ?>>
							<label class="form-check-label" for="clinicEmergency">Perawatan Darurat - Rp 150.000</label>
						</div>
					</div>
				</div>

				<div class="mb-3">
					<label class="form-label">Pengantaran</label>
					<div class="form-check">
						<input class="form-check-input" type="radio" name="pickup_delivery" id="pickupYes" value="yes" 
							<?= isset($data->pickup_delivery) && $data->pickup_delivery == 'yes' ? 'checked' : ''; ?>>
						<label class="form-check-label" for="pickupYes">Dijemput dan Diantar (+Rp 10.000)</label>
					</div>
					<div class="form-check">
						<input class="form-check-input" type="radio" name="pickup_delivery" id="pickupNo" value="no" 
							<?= isset($data->pickup_delivery) && $data->pickup_delivery == 'no' ? 'checked' : ''; ?>>
						<label class="form-check-label" for="pickupNo">Tidak Perlu</label>
					</div>
				</div>
				<div id="status" class="form-section">
						<h5>Status</h5>
						<div class="mb-3">
							<label for="statusType" class="form-label">Status</label>
							<select class="form-select" id="statusType" name="status">
								<option selected disabled value="">Pilih Status</option>
								<option value="menunggu" <?= isset($data->status) && $data->status == 'menunggu' ? 'selected' : ''; ?>>Menunggu</option>
								<option value="konfirmasi" <?= isset($data->status) && $data->status == 'konfirmasi' ? 'selected' : ''; ?>>Konfirmasi</option>
								<option value="batal" <?= isset($data->status) && $data->status == 'batal' ? 'selected' : ''; ?>>Basic Grooming</option>
								<option value="proses" <?= isset($data->status) && $data->status == 'proses' ? 'selected' : ''; ?>>proses</option>
							</select>
						</div>
					</div>
            <div class="form-group">
                <label for="notes">Keterangan</label>
                <textarea class="form-control" id="notes" name="notes" rows="3"><?= $data->notes; ?></textarea>
            </div>

            <button type="submit" name="submit" class="btn btn-primary">Update Booking</button>
        </form>
    </div>
</body>
</html>
