<?php 
session_start();
if ($_SESSION['status_login'] != true) {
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
    <title>Gio Petcare | Data Booking</title>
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
    </style>

<?php if (isset($_SESSION['success_message'])): ?>
    <!-- Modal -->
    <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="successModalLabel">Booking Berhasil</h5>
                </div>
                <div class="modal-body text-center">
                    <p><?= $_SESSION['success_message']; ?></p>
                    <p>Pesan ini akan tertutup dalam <span id="countdown">5</span> detik.</p>
                </div>
            </div>
        </div>
    </div>
    <style>
    .modal-content {
        border: 3px solidrgb(142, 167, 40);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }
    .modal-header {
        background-color:rgb(217, 232, 220);
        color: #fff;
    }
    .modal-body {
        background: linear-gradient(135deg,rgb(121, 125, 122),rgb(121, 125, 122));
        color: #fff;
        border-radius: 10px;
    }
    .modal-title i {
        font-size: 1.5rem;
        color: #ffc107;
    }
    .rounded-circle {
        border: 2px solid #ffc107;
    }
</style>

    <script>
        
        // Show the modal
        var successModal = new bootstrap.Modal(document.getElementById('successModal'));
        successModal.show();

        // Countdown timer
        var countdownElement = document.getElementById('countdown');
        var countdownTime = 5;

        var countdownInterval = setInterval(() => {
            countdownTime--;
            countdownElement.textContent = countdownTime;

            if (countdownTime <= 0) {
                clearInterval(countdownInterval);
                successModal.hide(); // Hide modal
            }
        }, 1000);

    </script>
    <?php unset($_SESSION['success_message']); ?>
<?php endif; ?>
</head>
<body>


    <!-- Header -->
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

    <!-- Content -->
    <div class="section">
        <div class="container">
            <h3>Data Booking</h3>
            <div class="box">
                <!-- <p><a href="tambah-booking.php" class="btn btn-primary mb-3">Tambah Data</a></p> -->
                <table id="bookingTable" class="table table-bordered table-striped">
                    <thead class="thead-dark">
                        <tr>
                            <th width="60px">No</th>
                            <th>Tanggal</th>
                            <th>Nama Pemesan</th>
                            <th>Nama Hewan</th>
                            <th>Whatsapp</th>
                            <th>Layanan</th>
                           
                            <th width="150px">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $booking = mysqli_query($conn, "SELECT * FROM tb_booking ORDER BY id DESC");
                        if (mysqli_num_rows($booking) > 0) {
                            while ($row = mysqli_fetch_array($booking)) {
                                // Format created_at
                                $formattedDate = date('H:i, d/m', strtotime($row['created_at']));
                                
                                // Format services
                                $services = trim($row['services'], '[]');
                                $services = str_replace('"', '', $services);
                        ?>
                        <tr>
                            <td><?php echo $no++ ?></td>
							<td><?php echo $formattedDate ?></td>
                            <td><?php echo $row['customer_name'] ?></td>
                            <td><?php echo $row['pet_name'] ?></td>
                            <td><a href="https://api.whatsapp.com/send?phone=<?php echo $row['no_whatsapp']; ?>&text=<?php echo urlencode('Halo ' . $row['customer_name'] . '  ,kami dari gio pet care ingin konfirmasi booking anda, berikut adalah detail booking Anda :  Tanggal: ' . $formattedDate . '  Layanan:  ' . $services . '   Total Harga:   ' . $row['total_price']); ?>" target="_blank" class="btn btn-success btn-sm"><i class="fas fa-paper-plane"></i> Kirim WhatsApp</a></td>
							<td><?php echo $services ?></td>
                            <td>  
                            <a href="proses-hapus.php?idk=<?php echo $row['id'] ?>" onclick="return confirm('Yakin ingin hapus ?')" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Batal</a>
                            <?php if ($row['status']== 'menunggu'): ?>
                            <a href="javascript:void(0)" onclick="confirmBooking(<?php echo $row['id'] ?>)" class="btn btn-secondary btn-sm"><i class="fas fa-check"></i>  Konfirmasi</a></td>
                            <?php endif; ?>
                            <?php if ($row['status']== 'konfirmasi'): ?>
                                <a href="form-pembayaran.php?id=<?php echo $row['id'] ?>"  class="btn btn-info btn-sm"><i class="fas fa-money-check"></i>  Bayar</a>
                            
                            <?php endif; ?>
                            </td>
                          
                        </tr>
                        <?php }
                        } else { ?>
                        <tr>
                            <td colspan="8">Tidak ada data</td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    

    <!-- Footer -->
    <footer class="bg-dark text-white py-3 footer">
        <div class="container">
            <small>Copyright &copy; 2025 - Gio Pet Care.</small>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#bookingTable').DataTable({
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

        function confirmBooking(id) {
    if (confirm('Apakah Anda yakin ingin mengonfirmasi booking ini?')) {
        // Kirim permintaan ke server
        $.ajax({
            url: 'proses-konfirmasi.php',
            type: 'POST',
            data: { id: id },
            success: function (response) {
                const result = JSON.parse(response);
                if (result.status === 'success') {
                    alert('Booking berhasil dikonfirmasi!');
                    location.reload(); // Refresh halaman untuk melihat perubahan
                } else {
                    alert('Terjadi kesalahan: ' + result.message);
                }
            },
            error: function () {
                alert('Terjadi kesalahan saat mengonfirmasi booking.');
            }
        });
    }
}




    </script>
</body>
</html>
