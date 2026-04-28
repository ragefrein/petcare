<?php
session_start();
if($_SESSION['status_login'] != true){
    echo '<script>alert("Anda Harus login terlebih dahulu!");</script>';
    echo '<script>window.location="login.php"</script>';
    exit();
}
// Database connection
$host = 'localhost';
$dbname = 'pet_care';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Retrieve and sanitize POST data
$customer_name = $_POST['customer_name'];
$pet_name = $_POST['pet_name'];
$no_whatsapp = $_POST['no_whatsapp'];
$address = $_POST['address'];
$services = isset($_POST['services']) ? $_POST['services'] : [];
$start_date = isset($_POST['start_date']) ? $_POST['start_date'] : null;
$end_date = isset($_POST['end_date']) ? $_POST['end_date'] : null;
$grooming_type = isset($_POST['grooming_type']) ? $_POST['grooming_type'] : null;
$clinic_services = isset($_POST['clinic_services']) ? $_POST['clinic_services'] : [];
$pickup_delivery = $_POST['pickup_delivery'];
$notes = $_POST['notes'];
$total_price = 0;

// Calculate total price
$prices = [
    'penitipan' => 100000,
    'grooming' => ['basic' => 70000, 'full' => 100000],
    'klinik' => ['vaksin' => 100000, 'checkup' => 70000, 'emergency' => 150000],
    'pickup' => 10000,
];

if (in_array('penitipan', $services) && $start_date && $end_date) {
    $days = ceil((strtotime($end_date) - strtotime($start_date)) / (60 * 60 * 24));
    $total_price += $days * $prices['penitipan'];
}

if (in_array('grooming', $services) && $grooming_type) {
    $total_price += $prices['grooming'][$grooming_type];
}

if (in_array('klinik', $services) && !empty($clinic_services)) {
    foreach ($clinic_services as $clinic_service) {
        $total_price += $prices['klinik'][$clinic_service];
    }
}

if ($pickup_delivery === 'yes') {
    $total_price += $prices['pickup'];
}

// Insert into database
try {
    $stmt = $pdo->prepare("
        INSERT INTO tb_booking (
            customer_name, 
            pet_name, 
            no_whatsapp,
            address, 
            services, 
            start_date, 
            end_date, 
            grooming_type, 
            clinic_services, 
            pickup_delivery, 
            notes, 
            total_price
        ) 
        VALUES (
            :customer_name, 
            :pet_name, 
            :no_whatsapp,
            :address, 
            :services, 
            :start_date, 
            :end_date, 
            :grooming_type, 
            :clinic_services, 
            :pickup_delivery,
            :notes,  
            :total_price
        )
    ");

    $stmt->execute([
        ':customer_name' => $customer_name,
        ':pet_name' => $pet_name,
        ':no_whatsapp' => $no_whatsapp,
        ':address' => $address,
        ':services' => json_encode($services),
        ':start_date' => in_array('penitipan', $services) ? $start_date : null, 
        ':end_date' => in_array('penitipan', $services) ? $end_date : null,     
        ':grooming_type' => in_array('grooming', $services) ? $grooming_type : null, 
        ':clinic_services' => in_array('klinik', $services) ? json_encode($clinic_services) : null, 
        ':pickup_delivery' => $pickup_delivery,
        ':notes' => $notes,
        ':total_price' => $total_price,
    ]);

    // Redirect to index.php with modal success message
    session_start();
    $_SESSION['success_message'] = "data berhasil di tambahkan";
    header("Location: data-booking.php");
    exit();
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
