<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
	if($_SESSION['status_login'] != true){
		echo '<script>alert("Anda Harus login terlebih dahulu!");</script>';
		echo '<script>window.location="login.php"</script>';
		exit();
	}
require('fpdf/fpdf.php');  // Memuat library FPDF
include 'db.php';      // Pastikan koneksi database sudah terhubung

// Ambil ID transaksi dari URL
$id_booking = $_GET['id'] ?? null;

// Validasi ID transaksi
if (!$id_booking) {
    echo '<script>alert("ID transaksi tidak valid!"); window.location="data-booking.php";</script>';
    exit();
}

// Ambil data transaksi dari database berdasarkan ID
$query = mysqli_query($conn, "SELECT * FROM tb_transaction WHERE id_booking = '$id_booking'");
$data = mysqli_fetch_object($query);
$services = trim($data->services, '[]');
$services = str_replace('"', '', $services);

// Validasi data transaksi
if (!$data) {
    echo '<script>alert("Data transaksi tidak ditemukan!"); window.location="data-booking.php";</script>';
    exit();
}



// Buat instance FPDF
$pdf = new FPDF('P', 'mm', 'A5');
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 14);

// Header
$pdf->Cell(0, 10, 'Nota Pembayaran - Gio Pet Care', 0, 1, 'C');
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 10, 'Tanggal: ' . date('d-m-Y H:i:s'), 0, 1, 'C');
$pdf->Ln(10);

// Data pelanggan
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'Informasi Pelanggan', 0, 1);
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(50, 10, 'Nama Pelanggan', 0, 0);
$pdf->Cell(5, 10, ':', 0, 0);
$pdf->Cell(100, 10, $data->customer_name, 0, 1);

$pdf->Cell(50, 10, 'No WhatsApp', 0, 0);
$pdf->Cell(5, 10, ':', 0, 0);
$pdf->Cell(100, 10, $data->no_whatsapp, 0, 1);

$pdf->Cell(50, 10, 'Alamat', 0, 0);
$pdf->Cell(5, 10, ':', 0, 0);
$pdf->MultiCell(0, 10, $data->address, 0);

// Detail layanan
$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'Detail Layanan', 0, 1);

$pdf->SetFont('Arial', '', 12);
$pdf->Cell(50, 10, 'Layanan', 0, 0);
$pdf->Cell(5, 10, ':', 0, 0);
$pdf->Cell(100, 10, $services, 0, 1);

if ($data->start_date && $data->end_date) {
    $pdf->Cell(50, 10, 'Durasi Penitipan', 0, 0);
    $pdf->Cell(5, 10, ':', 0, 0);
    $pdf->Cell(100, 10, date('d-m-Y', strtotime($data->start_date)) . ' s/d ' . date('d-m-Y', strtotime($data->end_date)), 0, 1);
}

if ($data->grooming_type) {
    $pdf->Cell(50, 10, 'Grooming', 0, 0);
    $pdf->Cell(5, 10, ':', 0, 0);
    $pdf->Cell(100, 10, ucfirst($data->grooming_type), 0, 1);
}

if ($data->clinic_services) {
    $clinic_services = json_decode($data->clinic_services, true) ?: explode(',', $data->clinic_services);
    $pdf->Cell(50, 10, 'Layanan Klinik', 0, 0);
    $pdf->Cell(5, 10, ':', 0, 0);
    $pdf->Cell(100, 10, implode(', ', array_map('ucfirst', $clinic_services)), 0, 1);
}

if ($data->pickup_delivery === 'yes') {
    $pdf->Cell(50, 10, 'Pickup & Delivery', 0, 0);
    $pdf->Cell(5, 10, ':', 0, 0);
    $pdf->Cell(100, 10, 'Ya', 0, 1);
}

// Total harga
$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'Pembayaran', 0, 1);

$pdf->SetFont('Arial', '', 12);
$pdf->Cell(50, 10, 'Total Harga', 0, 0);
$pdf->Cell(5, 10, ':', 0, 0);
$pdf->Cell(100, 10, 'Rp ' . number_format($data->total_price, 0, ',', '.'), 0, 1);

$pdf->Cell(50, 10, 'Metode Pembayaran', 0, 0);
$pdf->Cell(5, 10, ':', 0, 0);
$pdf->Cell(100, 10, ucfirst($data->metode_pembayaran), 0, 1);

// Footer
$pdf->Ln(20);
$pdf->SetFont('Arial', 'I', 10);
$pdf->Cell(0, 10, 'Terima kasih telah menggunakan layanan kami.', 0, 1, 'C');

// Output PDF
$pdf->Output('I', 'Nota-Pembayaran-' . $id_booking . '.pdf');
?>
