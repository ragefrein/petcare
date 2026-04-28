<?php
session_start();
if($_SESSION['status_login'] != true){
    echo '<script>alert("Anda Harus login terlebih dahulu!");</script>';
    echo '<script>window.location="login.php"</script>';
    exit();
}
include 'db.php';

// Pastikan method POST digunakan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']); // Ambil ID dari request

        $isSent = true; 
        if ($isSent) {
            // Update status di database
            $update = mysqli_query($conn, "UPDATE tb_booking SET status = 'konfirmasi' WHERE id = $id");
            if ($update) {
                echo json_encode(['status' => 'success']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Gagal mengupdate status di database.']);
            }
        } 
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Data booking tidak ditemukan.']);
    }

?>
