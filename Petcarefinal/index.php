<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Gio Petcare</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Bootstrap JS Bundle (termasuk Popper.js) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans&family=Nunito:wght@600;700;800&display=swap" rel="stylesheet"> 

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Flaticon Font -->
    <link href="lib/flaticon/font/flaticon.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
    <?php
session_start();
if (isset($_SESSION['success_message'])): ?>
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


    <!-- Topbar Start -->
    <div class="container-fluid">
        
        <div class="row py-3 px-lg-5">
            <div class="col-lg-4">
                <a href="" class="navbar-brand d-none d-lg-block">
                    <h1 class="m-0 display-5 text-capitalize"><span class="text-primary">Gio</span> PetCare</h1>
                </a>
            </div>
            
        </div>
    </div>
    <!-- Topbar End -->


    <!-- Navbar Start -->
    <div class="container-fluid p-0">
        <nav class="navbar navbar-expand-lg bg-dark navbar-dark py-3 py-lg-0 px-lg-5">
            <a href="" class="navbar-brand d-block d-lg-none">
            <h1 class="m-0 display-5 text-capitalize font-italic text-white"><span class="text-primary">Gio</span> PetCare</h1>
            </a>
            <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-between px-3" id="navbarCollapse">
                <div class="navbar-nav mr-auto py-0">
                    <a href="index.php" class="nav-item nav-link active">Home</a>
                    <a href="price.php" class="nav-item nav-link">Paket</a>
                    <a href="about.php" class="nav-item nav-link ">Tentang</a>
                </div>
                <a href="booking.php" class="btn btn-lg btn-primary px-3 d-none d-lg-block">Booking sekarang</a>
            </div>
        </nav>
    </div>
    <!-- Navbar End -->


    <!-- Carousel Start -->
    <div class="container-fluid p-0">
        <div id="header-carousel" class="carousel slide" data-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img class="w-100" src="img/carousel-1.jpg" alt="Image">
                    <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                        <div class="p-3" style="max-width: 900px;">
                            <h3 class="text-white mb-3 d-none d-sm-block">Pelayanan Pet Care Terbaik</h3>
                            <h1 class="display-3 text-white mb-3">Rawat Hewan Kesayanan Anda</h1>
                            <h5 class="text-white mb-3 d-none d-sm-block">Merawat dengan Hati, Melayani dengan Kasih.</h5>
                            <a href="" class="btn btn-lg btn-primary mt-3 mt-md-4 px-4">Booking Sekarang </a>
                            
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <img class="w-100" src="img/carousel-2.jpg" alt="Image">
                    <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                        <div class="p-3" style="max-width: 900px;">
                            <h3 class="text-white mb-3 d-none d-sm-block">Menyediakan berbagai jenis layanan</h3>
                            <h1 class="display-3 text-white mb-3">Penitipan Hewan, Grooming & Klinik untuk hewan</h1>
                            <h5 class="text-white mb-3 d-none d-sm-block">Merawat dengan Hati, Melayani dengan Kasih.</h5>
                            <a href="" class="btn btn-lg btn-primary mt-3 mt-md-4 px-4">Booking Sekarang</a>
                            
                        </div>
                    </div>
                </div>
            </div>
            <a class="carousel-control-prev" href="#header-carousel" data-slide="prev">
                <div class="btn btn-primary rounded" style="width: 45px; height: 45px;">
                    <span class="carousel-control-prev-icon mb-n2"></span>
                </div>
            </a>
            <a class="carousel-control-next" href="#header-carousel" data-slide="next">
                <div class="btn btn-primary rounded" style="width: 45px; height: 45px;">
                    <span class="carousel-control-next-icon mb-n2"></span>
                </div>
            </a>
        </div>
    </div>
    <!-- Carousel End -->

<!-- Services Start -->
<div class="container-fluid bg-light pt-5">
        <div class="container py-5">
            <div class="d-flex flex-column text-center mb-5">
                <h4 class="text-secondary mb-3">Pelayanan Kami</h4>
                <h1 class="display-4 m-0"> Layanan Hewan Peliharaan<span class="text-primary"> Premium</span></h1>
            </div>
            <div class="row pb-2">
                <div class="col-md-6 col-lg-12 mb-6">
                    <div class="d-flex flex-column text-center bg-white mb-4 p-3 p-sm-5">
                        <h3 class="flaticon-house display-3 font-weight-normal text-secondary mb-3"></h3>
                        <h3 class="mb-3">Penitipan Hewan</h3>
                        <p>Fasilitas: Ruang yang bersih, nyaman, dan aman dengan pengawasan penuh selama 24 jam.
Layanan Tambahan: Memberikan makanan berkualitas sesuai kebutuhan hewan, waktu bermain yang terjadwal, dan aktivitas harian untuk menjaga kebugaran fisik dan mental.
Keamanan: Sistem pengawasan CCTV dan tim profesional yang berpengalaman dalam merawat berbagai jenis hewan seperti anjing, kucing, burung, hingga kelinci.
Penyesuaian Khusus: Perhatian khusus untuk hewan dengan kebutuhan medis atau diet tertentu.</p>
                        
                    </div>
                </div>
                <div class="col-md-6 col-lg-12 mb-6">
                    <div class="d-flex flex-column text-center bg-white mb-4 p-3 p-sm-5">
                        <h3 class="flaticon-grooming display-3 font-weight-normal text-secondary mb-3"></h3>
                        <h3 class="mb-3">Salon Hewan</h3>
                        <p>Paket Layanan:
Basic Grooming: Mandi, pengeringan bulu, dan pembersihan telinga.
Full Grooming: Termasuk pemotongan kuku, cukur atau perapian bulu, serta perawatan tambahan seperti spa.
Keamanan dan Kebersihan: Menggunakan produk yang ramah untuk kulit hewan serta teknik grooming yang aman dan minim stres.
Groomer Profesional: Ditangani oleh tenaga ahli yang memiliki pengalaman dalam berbagai ras dan jenis hewan.
Custom Service: Melayani permintaan khusus, seperti gaya cukur tertentu atau perawatan untuk hewan dengan kondisi kulit sensitif.</p>
                        
                    </div>
                </div>
                <div class="col-md-6 col-lg-12 mb-6">
                    <div class="d-flex flex-column text-center bg-white mb-4 p-3 p-sm-5">
                        <h3 class="flaticon-vaccine display-3 font-weight-normal text-secondary mb-3"></h3>
                        <h3 class="mb-3">Klinik Hewan</h3>
                        <p>Layanan Medis:
Pemeriksaan kesehatan rutin.
Vaksinasi lengkap sesuai kebutuhan hewan.
Diagnosa dan pengobatan penyakit.
Operasi ringan dan perawatan darurat.
Tim Profesional: Dokter hewan berpengalaman dengan keahlian dalam menangani berbagai kondisi medis hewan.
Peralatan Modern: Menggunakan teknologi terkini untuk diagnosa akurat dan perawatan optimal.
Konsultasi: Memberikan edukasi kepada pemilik hewan tentang perawatan, diet, dan kebiasaan sehat untuk hewan peliharaan.
Apotek Hewan: Menyediakan obat-obatan, vitamin, dan suplemen sesuai resep dokter.</p>
                        
                    </div>
                </div>
               
        
            </div>
        </div>
    </div>
    <!-- Services End -->


    <!-- Testimonial Start -->
    <!-- <div class="container-fluid p-0 py-5">
        <div class="container p-0 pt-5">
            <div class="d-flex flex-column text-center mb-5">
                <h4 class="text-secondary mb-3">Testimonial</h4>
                <h1 class="display-4 m-0">Our Client <span class="text-primary">Says</span></h1>
            </div>
            <div class="owl-carousel testimonial-carousel">
                <div class="bg-light mx-3 p-4">
                    <div class="d-flex align-items-end mb-3 mt-n4 ml-n4">
                        <img class="img-fluid" src="img/testimonial-1.jpg" style="width: 80px; height: 80px;" alt="">
                        <div class="ml-3">
                            <h5>Client Name</h5>
                            <i>Profession</i>
                        </div>
                    </div>
                    <p class="m-0">Sed ea amet kasd elitr stet, stet rebum et ipsum est duo elitr eirmod clita lorem. Dolor tempor ipsum sanct clita</p>
                </div>
                <div class="bg-light mx-3 p-4">
                    <div class="d-flex align-items-end mb-3 mt-n4 ml-n4">
                        <img class="img-fluid" src="img/testimonial-2.jpg" style="width: 80px; height: 80px;" alt="">
                        <div class="ml-3">
                            <h5>Client Name</h5>
                            <i>Profession</i>
                        </div>
                    </div>
                    <p class="m-0">Sed ea amet kasd elitr stet, stet rebum et ipsum est duo elitr eirmod clita lorem. Dolor tempor ipsum sanct clita</p>
                </div>
                <div class="bg-light mx-3 p-4">
                    <div class="d-flex align-items-end mb-3 mt-n4 ml-n4">
                        <img class="img-fluid" src="img/testimonial-3.jpg" style="width: 80px; height: 80px;" alt="">
                        <div class="ml-3">
                            <h5>Client Name</h5>
                            <i>Profession</i>
                        </div>
                    </div>
                    <p class="m-0">Sed ea amet kasd elitr stet, stet rebum et ipsum est duo elitr eirmod clita lorem. Dolor tempor ipsum sanct clita</p>
                </div>
                <div class="bg-light mx-3 p-4">
                    <div class="d-flex align-items-end mb-3 mt-n4 ml-n4">
                        <img class="img-fluid" src="img/testimonial-4.jpg" style="width: 80px; height: 80px;" alt="">
                        <div class="ml-3">
                            <h5>Client Name</h5>
                            <i>Profession</i>
                        </div>
                    </div>
                    <p class="m-0">Sed ea amet kasd elitr stet, stet rebum et ipsum est duo elitr eirmod clita lorem. Dolor tempor ipsum sanct clita</p>
                </div>
            </div>
        </div>
    </div> -->
    <!-- Testimonial End -->

   
   <!-- Footer Start -->
   <div class="container-fluid bg-dark text-white mt-5 py-5 px-sm-3 px-md-5">
        <div class="row pt-5">
            <div class="col-lg-6 col-md-3 mb-5">
                <h1 class="mb-3 display-5 text-capitalize text-white"><span class="text-primary">Gio</span> PetCare</h1>
                <p class="m-0">Solusi Terbaik untuk Hewan Kesayangan Anda

Gio Petcare hadir sebagai layanan petcare terpercaya yang menawarkan perawatan terbaik untuk hewan kesayangan Anda. Kami menyediakan tiga layanan unggulan: penitipan hewan, pet grooming, dan klinik hewan, yang dirancang untuk memastikan kenyamanan, kesehatan, dan kebahagiaan hewan peliharaan Anda.

Dengan fasilitas modern, tim profesional berpengalaman, serta pelayanan yang penuh kasih, Gio Petcare siap menjadi rumah kedua bagi hewan kesayangan Anda. Karena di Gio Petcare, kebahagiaan mereka adalah prioritas kami!</p>
            </div>
            <div class="col-lg-6 col-md-10">
                <div class="row">
                    <div class="col-md-5 mb-5">
                        <h5 class="text-primary mb-4">Kontak Kami</h5>
                        <p><i class="fa fa-map-marker-alt mr-2"></i>Jalan Raya Kemanggisan No. 32 Jakarta Selatan</p>
                        <p><i class="fa fa-phone-alt mr-2"></i>+021 345 67890</p>
                        <p><i class="fa fa-envelope mr-2"></i>Giopetcare@gmail.com</p>
                        <div class="d-flex justify-content-start mt-4">
                            <a class="btn btn-outline-light rounded-circle text-center mr-2 px-0" style="width: 36px; height: 36px;" href="#"><i class="fab fa-twitter"></i></a>
                            <a class="btn btn-outline-light rounded-circle text-center mr-2 px-0" style="width: 36px; height: 36px;" href="#"><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-outline-light rounded-circle text-center mr-2 px-0" style="width: 36px; height: 36px;" href="#"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                    <div class="col-md-5 mb-5">
                        <h5 class="text-primary mb-4">Link Terkait</h5>
                        <div class="d-flex flex-column justify-content-start">
                            <a class="text-white mb-2" href="index.php"><i class="fa fa-angle-right mr-2"></i>Home</a>
                            <a class="text-white mb-2" href="price.php"><i class="fa fa-angle-right mr-2"></i>Paket</a>
                            <a class="text-white" href="about.php"><i class="fa fa-angle-right mr-2"></i>Tentang Kami</a>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
    
    
    <!-- Footer End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary back-to-top"><i class="fa fa-angle-double-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Contact Javascript File -->
    <script src="mail/jqBootstrapValidation.min.js"></script>
    <script src="mail/contact.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>