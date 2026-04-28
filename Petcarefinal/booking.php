<meta charset="utf-8">
    <title>Gio Petcare</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            background-color: #f9f9f9;
            color: #333;
        }
        .form-section { 
            display: none; 
        }
        .service-icons i { 
            font-size: 1.5rem; 
            margin-right: 10px; 
            color: #f39c12;
        }
        .order-summary { 
            background-color: #f8f9fa; 
            padding: 15px; 
            border-radius: 5px; 
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        input.form-control, textarea.form-control {
            background-color: #fffaf0;
            border: 1px solid #ffd700;
        }
        input.form-control:focus, textarea.form-control:focus {
            background-color: #fffacd;
            border-color: #ffa500;
            box-shadow: 0 0 5px rgba(255, 165, 0, 0.5);
        }
        .form-check-input {
            width: 1.5rem;
            height: 1.5rem;
        }
        .form-check-label {
            font-size: 1.1rem;
            margin-left: 10px;
        }
        .btn-primary {
            background-color: #ffa500;
            border-color: #ff8c00;
        }
        .btn-primary:hover {
            background-color: #ff8c00;
            border-color: #ff7f50;
        }
        h2 {
            color: #ff4500;
        }
        h5 {
            color: #ff6347;
        }
        .text-primary{
            color : #ed6436 ;
        }
    </style>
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
                    <a href="index.php" class="nav-item nav-link ">Home</a>
                    <a href="price.php" class="nav-item nav-link">Paket</a>
                    <a href="about.php" class="nav-item nav-link ">Tentang</a>
                </div>
               
            </div>
        </nav>
    </div>
    <!-- Navbar End -->
<div class="container mt-5">
        <h2 class="text-center mb-4">Gio Petcare Booking Form</h2>
        <form id="bookingForm" method="POST" action="process_booking.php">
            <div class="row">
                <!-- Left Section: Booking Form -->
                <div class="col-md-7">
                    <div class="mb-3">
                        <label for="customerName" class="form-label">Nama Pemesan</label>
                        <input type="text" class="form-control" id="customerName" name="customer_name" placeholder="Masukkan nama pemesan" required>
                    </div>
                    <div class="mb-3">
                        <label for="petName" class="form-label">Nama Hewan (Jenis Hewan)</label>
                        <input type="text" class="form-control" id="petName" name="pet_name" placeholder="Masukkan nama hewan(jenis hewan)" required>
                    </div>
                    <div class="mb-3">
                    <label for="noWhatsapp" class="form-label">No Whatsapp</label>
                    <input type="text" 
                        class="form-control" 
                        id="noWhatsapp" 
                        name="no_whatsapp" 
                        placeholder="Masukkan No Whatsapp (62813*******)" 
                        pattern="62[0-9]{8,13}" 
                        title="Nomor WhatsApp harus dimulai dengan 62 dan memiliki 10 hingga 14 digit angka." 
                        maxlength="14" 
                        required>
                </div>
                    <div class="mb-3">
                        <label for="address" class="form-label">Alamat</label>
                        <textarea class="form-control" id="address" name="address" rows="3" placeholder="Masukkan alamat lengkap" required></textarea>
                    </div>

                    <div class="mb-3" id="servicesGroup">
                        <label class="form-label">Pilih Layanan</label>
                        <div class="form-check service-icons">
                            <input class="form-check-input service-check" type="checkbox" value="penitipan" id="servicePenitipan" name="services[]">
                            <label class="form-check-label" for="servicePenitipan"><i class="fas fa-home"></i> Penitipan Hewan</label>
                        </div>
                        <div class="form-check service-icons">
                            <input class="form-check-input service-check" type="checkbox" value="grooming" id="serviceGrooming" name="services[]">
                            <label class="form-check-label" for="serviceGrooming"><i class="fas fa-paw"></i> Pet Grooming</label>
                        </div>
                        <div class="form-check service-icons">
                            <input class="form-check-input service-check" type="checkbox" value="klinik" id="serviceKlinik" name="services[]">
                            <label class="form-check-label" for="serviceKlinik"><i class="fas fa-clinic-medical"></i> Klinik Hewan</label>
                        </div>
                    </div>

                    <!-- Penitipan Form -->
                    <div id="formPenitipan" class="form-section">
                        <h5>Detail Penitipan Hewan</h5>
                        <div class="mb-3">
                            <label for="startDate" class="form-label">Waktu Mulai</label>
                            <input type="datetime-local" class="form-control" id="startDate" name="start_date" min="<?php echo date('Y-m-d\TH:i'); ?>">
                        </div>
                        <div class="mb-3">
                            <label for="endDate" class="form-label">Waktu Berakhir</label>
                            <input type="datetime-local" class="form-control" id="endDate" name="end_date" min="<?php echo date('Y-m-d\TH:i'); ?>">
                        </div>
                    </div>

                    <!-- Grooming Form -->
                    <div id="formGrooming" class="form-section">
                        <h5>Detail Pet Grooming</h5>
                        <div class="mb-3">
                            <label for="groomingType" class="form-label">Jenis Grooming</label>
                            <select class="form-select" id="groomingType" name="grooming_type">
                            <option selected disabled value="">pilih paket grooming</option>   
                            <option value="basic">Basic Grooming - Rp 70.000</option>
                                <option value="full">Full Grooming - Rp 100.000</option>
                            </select>
                        </div>
                    </div>

                    <!-- Klinik Form -->
                    <div id="formKlinik" class="form-section">
                        <h5>Detail Klinik Hewan</h5>
                        <div class="mb-3">
                            <label for="clinicService" class="form-label">Jenis Layanan</label>
                            <div class="form-check">
                                <input class="form-check-input clinic-service-check" type="checkbox" value="vaksin" id="clinicVaksin" name="clinic_services[]">
                                <label class="form-check-label" for="clinicVaksin">Vaksinasi - Rp 100.000</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input clinic-service-check" type="checkbox" value="checkup" id="clinicCheckup" name="clinic_services[]">
                                <label class="form-check-label" for="clinicCheckup">Pemeriksaan Kesehatan - Rp 70.000</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input clinic-service-check" type="checkbox" value="emergency" id="clinicEmergency" name="clinic_services[]">
                                <label class="form-check-label" for="clinicEmergency">Perawatan Darurat - Rp 150.000</label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Pengantaran</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="pickup_delivery" id="pickupYes" value="yes">
                            <label class="form-check-label" for="pickupYes">Dijemput dan Diantar (+Rp 10.000)</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="pickup_delivery" id="pickupNo" value="no" checked>
                            <label class="form-check-label" for="pickupNo">Tidak Perlu</label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea class="form-control" id="keterangan" name="notes" rows="3" placeholder="Masukkan keterangan " ></textarea>
                    </div>
                </div>

<!-- Modal Konfirmasi -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmModalLabel">Konfirmasi Pengisian Data</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Apakah Anda sudah yakin dengan data yang diisi?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kembali</button>
                <button type="button" id="confirmSubmit" class="btn btn-primary">Ya, Simpan</button>
            </div>
        </div>
    </div>
</div>

                <!-- Right Section: Order Summary -->
                <div class="col-md-5">
                    <div class="order-summary">
                        <h4>Detail Pesanan</h4>
                        <ul id="orderSummary" class="list-group mb-3">
                            <li class="list-group-item">Tidak ada layanan yang dipilih.</li>
                        </ul>
                        <h5>Total Harga: <span id="totalPrice">Rp 0</span></h5>
                    </div>
                    <button type="submit" class="btn btn-primary mt-3 w-100">Pesan Sekarang</button>
                </div>
            </div>
        </form>
    </div>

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
                        <p><i class="fa fa-map-marker-alt mr-2"></i>123 Street, New York, USA</p>
                        <p><i class="fa fa-phone-alt mr-2"></i>+012 345 67890</p>
                        <p><i class="fa fa-envelope mr-2"></i>info@example.com</p>
                        <div class="d-flex justify-content-start mt-4">
                            <a class="btn btn-outline-light rounded-circle text-center mr-2 px-0" style="width: 36px; height: 36px;" href="#"><i class="fab fa-twitter"></i></a>
                            <a class="btn btn-outline-light rounded-circle text-center mr-2 px-0" style="width: 36px; height: 36px;" href="#"><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-outline-light rounded-circle text-center mr-2 px-0" style="width: 36px; height: 36px;" href="#"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                    <div class="col-md-5 mb-5">
                        <h5 class="text-primary mb-4">Popular Links</h5>
                        <div class="d-flex flex-column justify-content-start">
                        <a href="index.php" class="nav-item nav-link ">Home</a>
                        <a href="price.php" class="nav-item nav-link">Paket</a>
                        <a href="about.php" class="nav-item nav-link active">Tentang</a>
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
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        let startDateInput = document.getElementById("startDate");
        let endDateInput = document.getElementById("endDate");

        function updateStartDate() {
            let today = new Date();
            let todayFormatted = today.toISOString().slice(0, 16);
            startDateInput.setAttribute("min", todayFormatted);
        }

        function updateEndDateMin() {
            if (startDateInput.value) {
                let startDate = new Date(startDateInput.value);
                startDate.setDate(startDate.getDate() + 1);
                let minEndDate = startDate.toISOString().slice(0, 16);
                endDateInput.setAttribute("min", minEndDate);
            }
        }

        startDateInput.addEventListener("change", updateEndDateMin);

        updateStartDate();
    });
</script>
    <script>
        document.getElementById('bookingForm').addEventListener('submit', function (event) {
        const services = document.querySelectorAll('.service-check');
        let isSelected = false;

        // Periksa apakah ada layanan yang dipilih
        services.forEach(function (service) {
            if (service.checked) {
                isSelected = true;
            }
        });

        // Jika tidak ada layanan yang dipilih, cegah pengiriman formulir
        if (!isSelected) {
            event.preventDefault();
            alert('Harap pilih setidaknya satu layanan sebelum melanjutkan.');
        }
    });
        $(document).ready(function() {
            let prices = {
                penitipan: 100000,
                grooming: {
                    basic: 70000,
                    full: 100000
                },
                klinik: {
                    vaksin: 100000,
                    checkup: 70000,
                    emergency: 150000
                },
                pickup: 10000
            };

            $(".service-check").change(function() {
                toggleSections();
                calculateTotal();
            });

            $("#groomingType, .clinic-service-check, #startDate, #endDate, input[name='pickup_delivery']").change(function() {
                calculateTotal();
            });

            function toggleSections() {
                $(".service-check").each(function() {
                    let service = $(this).val();
                    if ($(this).is(":checked")) {
                        $("#form" + capitalize(service)).show();
                    } else {
                        $("#form" + capitalize(service)).hide();
                    }
                });
            }

            function calculateTotal() {
                let total = 0;
                let summary = "";

                if ($("#servicePenitipan").is(":checked")) {
                    let startDate = new Date($("#startDate").val());
                    let endDate = new Date($("#endDate").val());
                    let days = Math.ceil((endDate - startDate) / (1000 * 60 * 60 * 24));
                    if (days > 0) {
                        total += days * prices.penitipan;
                        summary += `<li class='list-group-item'>Penitipan (${days} hari): Rp ${(days * prices.penitipan).toLocaleString()}</li>`;
                    }
                }

                if ($("#serviceGrooming").is(":checked")) {
                    let groomingType = $("#groomingType").val();
                    total += prices.grooming[groomingType];
                    summary += `<li class='list-group-item'>Grooming (${capitalize(groomingType)}): Rp ${prices.grooming[groomingType].toLocaleString()}</li>`;
                }

                if ($("#serviceKlinik").is(":checked")) {
                    $(".clinic-service-check:checked").each(function() {
                        let service = $(this).val();
                        total += prices.klinik[service];
                        summary += `<li class='list-group-item'>Klinik (${capitalize(service)}): Rp ${prices.klinik[service].toLocaleString()}</li>`;
                    });
                }

                if ($("input[name='pickup_delivery']:checked").val() === "yes") {
                    total += prices.pickup;
                    summary += `<li class='list-group-item'>Dijemput dan Diantar: Rp ${prices.pickup.toLocaleString()}</li>`;
                }

                if (summary === "") {
                    summary = "<li class='list-group-item'>Tidak ada layanan yang dipilih.</li>";
                }

                $("#orderSummary").html(summary);
                $("#totalPrice").text("Rp " + total.toLocaleString());
            }

            function capitalize(str) {
                return str.charAt(0).toUpperCase() + str.slice(1);
            }
        });

        document.getElementById('bookingForm').addEventListener('submit', function (event) {
    event.preventDefault(); // Mencegah form terkirim langsung
    
    const services = document.querySelectorAll('.service-check');
    let isSelected = false;

    // Periksa apakah ada layanan yang dipilih
    services.forEach(function (service) {
        if (service.checked) {
            isSelected = true;
        }
    });

    if (!isSelected) {
        alert('Harap pilih setidaknya satu layanan sebelum melanjutkan.');
        return;
    }

    // Tampilkan modal konfirmasi
    const confirmModal = new bootstrap.Modal(document.getElementById('confirmModal'));
    confirmModal.show();
});

// Tangani tombol "Ya, Simpan" di modal
document.getElementById('confirmSubmit').addEventListener('click', function () {
    // Kirim form ke server
    document.getElementById('bookingForm').submit();
});

    </script>
</body>
</html>
