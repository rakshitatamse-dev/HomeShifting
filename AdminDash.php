<?php
include 'connects.php';
 session_start();

 if(!isset($_SESSION['admin_email'])) {
    header("location:Admin_login.php");
    exit;
 }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Manzill</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
	<style>
        body {
            background-color: #f8f9fa;
        }

        .card-hover-pop {
            transition: transform 0.15s ease, box-shadow 0.15s ease;
            cursor: pointer;
        }

        .card-hover-pop:active {
            transform: scale(0.97);
            box-shadow: 0 0 0.5rem rgba(0, 0, 0, 0.2);
        }

        .icon-circle {
            width: 100px;
            height: 100px;
            border-radius: 24px;
        }

        .left-banner {
            height: 420px;
        }
    </style>
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->


    <!-- Topbar Start -->
    <div class="container-fluid bg-light d-none d-lg-block">
        <div class="row align-items-center top-bar">
            <div class="col-lg-3 col-md-12 text-center text-lg-start">
                <a href="" class="navbar-brand m-0 p-0">
                    <h1 class="text-primary m-0">Manzill</h1>
                </a>
            </div>
            <div class="col-lg-9 col-md-12 text-end">
                <div class="h-100 d-inline-flex align-items-center me-4">
                    <i class="fa fa-map-marker-alt text-primary me-2"></i>
                    <p class="m-0">kodibag karwar 581303</p>
                </div>
                <div class="h-100 d-inline-flex align-items-center me-4">
                    <i class="far fa-envelope-open text-primary me-2"></i>
                    <p class="m-0">homeshift@gmail.com</p>
                </div>
                
            </div>
        </div>
    </div>
    <!-- Topbar End -->


    <!-- Navbar Start -->
    <div class="container-fluid nav-bar bg-light">
        <nav class="navbar navbar-expand-lg navbar-light bg-white p-3 py-lg-0 px-lg-4">
            <a href="" class="navbar-brand d-flex align-items-center m-0 p-0 d-lg-none">
                <h1 class="text-primary m-0">Manzill</h1>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="fa fa-bars"></span>

            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav me-auto">
				
					<a href="AdminDash.php" class="nav-item nav-link">Home</a>
                    
					<a href="admin_logout.php" class="nav-item nav-link">Logout</a>
                    
					
                </div>
                <div class="mt-4 mt-lg-0 me-lg-n4 py-3 px-4 bg-primary d-flex align-items-center">
                    <div class="d-flex flex-shrink-0 align-items-center justify-content-center bg-white" style="width: 45px; height: 45px;">
                        <i class="fa fa-phone-alt text-primary"></i>
                    </div>
                    <div class="ms-3">
                        <p class="mb-1 text-white">Emergency 24/7</p>
                        <h5 class="m-0 text-white">+91 9740963203</h5>
                    </div>
                </div>
            </div>
        </nav>
    </div>
    <!-- Navbar End -->


    <!-- Page Header Start -->
    <div class="container-fluid page-header mb-5 py-5">
        <div class="container">
            <h1 class="display-3 text-white mb-3 animated slideInDown">ADMIN DASHBAORD</h1>
            
        </div>
    </div>
    <!-- Page Header End -->


    <!-- Service Start -->
	


            
			
<div class="container-fluid py-5 px-4 px-lg-0">
    <div class="row g-0 align-items-center">

        <!-- Left Banner -->
        <div class="col-lg-3 d-none d-lg-flex">
            <div class="bg-primary w-100 d-flex align-items-center justify-content-center left-banner">
                <h2 class="text-white text-center m-0" style="white-space: nowrap;">
                     DASHBOARD
                </h2>
            </div>
        </div>

        <!-- Right Content -->
        <div class="col-lg-9 col-md-12">
            <div class="px-4 px-lg-5">
                <!-- Welcome Text -->
                <div class="mb-5">
                    <h6 class="text-secondary text-uppercase">DASHBOARD</h6>
                    
                </div>

                <!-- Cards Section -->
                <div class="row g-4">
                    <!-- Card 1 -->
                    <div class="col-md-5 col-lg-4">
                        <div class="bg-light p-5 rounded shadow card-hover-pop h-100">
                            <div class="d-flex align-items-center mb-4">
                                <div class="d-flex justify-content-center align-items-center bg-white shadow-sm icon-circle">
                                    <i class="fa fa-th-large fa-2x text-primary"></i>
                                </div>
                                <h4 class="ms-4 mb-0 fw-semibold fs-5">ACCEPT BOOKING</h4>
                            </div>
                            <p class="fs-6">Allows the admin to view and accept relocation, packing, and transport service bookings requested by users.</p>
                            <a href="showallbooking.php" class="btn btn-primary px-4 py-2 fs-6 rounded-pill">
                                Book Now <i class="fa fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="col-md-5 col-lg-4">
                        <div class="bg-light p-5 rounded shadow card-hover-pop h-100">
                            <div class="d-flex align-items-center mb-4">
                                <div class="d-flex justify-content-center align-items-center bg-white shadow-sm icon-circle">
                                    <i class="fa fa-user-cog fa-2x text-info"></i>
                                </div>
                                <h4 class="ms-4 mb-0 fw-semibold fs-5">MANAGE USERS</h4>
                            </div>
                            <p class="fs-6">Provides access to manage registered users. Admin can view user details and delete accounts if needed.</p>
                            <a href="manageuser.php" class="btn btn-success px-4 py-2 fs-6 rounded-pill">
                                Manage User<i class="fa fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="col-md-5 col-lg-4">
                        <div class="bg-light p-5 rounded shadow card-hover-pop h-100">
                            <div class="d-flex align-items-center mb-4">
                                <div class="d-flex justify-content-center align-items-center bg-white shadow-sm icon-circle">
                                    <i class="fa fa-tools fa-2x text-success"></i>
                                </div>
                                <h4 class="ms-4 mb-0 fw-semibold fs-5">ADD SERVICE</h4>
                            </div>
                            <p class="fs-6">Enables the admin to add new shifting or moving services with relevant details for users to select and book.</p>
                            <a href="addService.php" class="btn btn-info text-white px-4 py-2 fs-6 rounded-pill">
                               service <i class="fa fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Card 4 -->
                    <div class="col-md-5 col-lg-4">
                        <div class="bg-light p-5 rounded shadow card-hover-pop h-100">
                            <div class="d-flex align-items-center mb-4">
                                <div class="d-flex justify-content-center align-items-center bg-white shadow-sm icon-circle">
                                    <i class="fa fa-comments fa-2x text-warning"></i>
                                </div>
                                <h4 class="ms-4 mb-0 fw-semibold fs-5">MANAGE FEEDBACK</h4>
                            </div>
                            <p class="fs-6">Displays feedback submitted by users. Admin can review feedback and can also delete the feedback</p>
                            <a href="ufeedback_check.php" class="btn btn-warning text-dark px-4 py-2 fs-6 rounded-pill">
                               Feedback <i class="fa fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
					
					<div class="col-md-5 col-lg-4">
                        <div class="bg-light p-5 rounded shadow card-hover-pop h-100">
                            <div class="d-flex align-items-center mb-4">
                                <div class="d-flex justify-content-center align-items-center bg-white shadow-sm icon-circle">
                                    <i class="fa fa-calendar-check fa-2x text-success"></i>
                                </div>
                                <h4 class="ms-4 mb-0 fw-semibold fs-5">MANAGE SERVICE</h4>
                            </div>
                            <p class="fs-6">Lets the admin manage the list of services or removing existing service options.</p>
                            <a href="manageservice.php" class="btn btn-success px-4 py-2 fs-6 rounded-pill">
                                Manage <i class="fa fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
					
					<div class="col-md-5 col-lg-4">
    <div class="bg-light p-5 rounded shadow card-hover-pop h-100">
        <div class="d-flex align-items-center mb-4">
            <div class="d-flex justify-content-center align-items-center bg-white shadow-sm icon-circle">
                <i class="fa fa-truck-moving fa-2x text-success bounce"></i>
            </div>
            <h4 class="ms-4 mb-0 fw-semibold fs-5">ADD VEHICLE</h4>
        </div>
        <p class="fs-6">Lets the admin add the vehicles so that it will easy to</p>
        <a href="addVehicle.php" class="btn px-4 py-2 fs-6 rounded-pill" style="background-color: #ff5722; color: white;">
            Manage <i class="fa fa-arrow-right ms-2"></i>
        </a>
    </div>
</div>


                    <div class="col-md-5 col-lg-4">
    <div class="bg-light p-5 rounded shadow card-hover-pop h-100">
        <div class="d-flex align-items-center mb-4">
            <div class="d-flex justify-content-center align-items-center bg-white shadow-sm icon-circle">
                <i class="fa fa-truck-pickup fa-2x text-success bounce"></i>
            </div>
            <h4 class="ms-4 mb-0 fw-semibold fs-5">MANAGE VEHICLE</h4>
        </div>
        <p class="fs-6">Lets the admin aremove the vehicles</p>
        <a href="manage_vehicle.php" class="btn btn-success px-4 py-2 fs-6 rounded-pill">
            <i class="fa fa-car me-2"></i> Manage <i class="fa fa-arrow-right ms-2"></i>
        </a>
    </div>
</div>

					
                </div>
                <!-- End Cards Row -->

            </div>
        </div>
    </div>
</div> <!-- /.container-fluid -->


			
			
			
            
    <!-- Service End -->


    <!-- Booking Start -->
    <div class="container-fluid my-5 px-0">
        <div class="video wow fadeInUp" data-wow-delay="0.1s">
           
           
            <h1 class="text-white mb-4">Shifting Service</h1>
            <h3 class="text-white mb-0">24 Hours 7 Days a Week</h3>
        </div>
      
	
    

    <!-- Testimonial Start -->
    
    <!-- Testimonial End -->
        

    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-light footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.2s">
        <div class="container py-5">
            <div class="row g-6">
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">Address</h4>
                    <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>Kodibag Karwar</p>
                    <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>+ 9740963203</p>
                    <p class="mb-2"><i class="fa fa-envelope me-3"></i>houseshifting@gmail.com</p>
                    
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">Opening Hours</h4>
                    <h6 class="text-light">Monday - Friday:</h6>
                    <p class="mb-4">09.00 AM - 09.00 PM</p>
                    <h6 class="text-light">Saturday - Sunday:</h6>
                    <p class="mb-0">09.00 AM - 12.00 PM</p>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">Services</h4>
                    <a class="btn btn-link" href="">House Shifting</a>
                    <a class="btn btn-link" href="">Vehicle Moving</a>
                    <a class="btn btn-link" href="">Box Moving</a>
                    <a class="btn btn-link" href="">Full Realocation</a>
                    <a class="btn btn-link" href="">Furniture Moving</a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">Newsletter</h4>
                    <p>"Effortless shifting. Reliable service. Manzill at your doorstep."</p>
                    
                </div>
            </div>
        </div>
        
    </div>
    <!-- Footer End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded-0 back-to-top"><i class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>