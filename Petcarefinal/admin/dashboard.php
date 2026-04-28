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
    <title>Gio Petcare | Dashboard</title>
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
        .box {
            padding: 20px;
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .stats {
            margin-top: 20px;
        }
        .stats .card {
            margin-bottom: 20px;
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
            <h3>Dashboard</h3>
            <div class="box">
                <h4>Welcome <?php echo $_SESSION['a_global']->name ?></h4>
            </div>
            <div class="stats">
                <div class="row">
                    <?php
                    // Query untuk menghitung jumlah penjualan
                    $sales = mysqli_query($conn, "SELECT COUNT(id) AS total_booking FROM tb_booking  ");
                    $sales_data = mysqli_fetch_assoc($sales);

                    // Query untuk menghitung total pendapatan
                    $revenue = mysqli_query($conn, "SELECT SUM(total_price) AS total_revenue FROM tb_transaction WHERE DATE(created_at) = CURDATE()");
                    $revenue_data = mysqli_fetch_assoc($revenue);
                    ?>
                     <?php if($_SESSION['a_global']->role == 'admin'):?>
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5 class="card-title">Total Booking hari ini </h5>
                                <p class="card-text"><?php echo $sales_data['total_booking']; ?> Booking</p>
                            </div>
                        </div>
                    </div>
                   
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5 class="card-title">Total Pendapatan Hari ini</h5>
                                <p class="card-text">Rp. <?php echo number_format($revenue_data['total_revenue'], 0, ',', '.'); ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php if($_SESSION['a_global']->role !='admin'):?>
                    <div class="col-md-12">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5 class="card-title">Total Booking hari ini</h5>
                                <p class="card-text"><?php echo $sales_data['total_booking']; ?> Booking</p>
                            </div>
                        </div>
                    </div>
                   
                
                    <?php endif; ?>
                </div>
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
    <script>
        $(document).ready(function(){
            $('.nav-link').on('click', function(){
                $('.nav-link').removeClass('active');
                $(this).addClass('active');
            });
        });
    </script>
</body>
</html>
