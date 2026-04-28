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

	if(isset($_GET['idk'])){
		$delete = mysqli_query($conn, "DELETE FROM tb_booking WHERE id = '".$_GET['idk']."' ");
		echo '<script>window.location="data-booking.php"</script>';
	}

	if(isset($_GET['idp'])){
		$produk = mysqli_query($conn, "SELECT product_image FROM tb_product WHERE product_id = '".$_GET['idp']."' ");
		$p = mysqli_fetch_object($produk);

		unlink('./produk/'.$p->product_image);

		$delete = mysqli_query($conn, "DELETE FROM tb_product WHERE product_id = '".$_GET['idp']."' ");
		echo '<script>window.location="data-produk.php"</script>';
	}

	if(isset($_GET['idc'])){
		$delete = mysqli_query($conn, "DELETE FROM tb_cart WHERE cart_id = '".$_GET['idc']."' ");
		echo '<script>window.location="data-order.php"</script>';
	}
	if(isset($_GET['ids'])){
		$delete = mysqli_query($conn, "DELETE FROM tb_user WHERE user_id = '".$_GET['ids']."' ");
		echo '<script>window.location="data-user.php"</script>';
	}

?>