<?php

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
</head>

<body>
    <!-- Spinner Start -->
    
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
                    <a href="showallbooking.php" class="nav-item nav-link active">Show Booked Service</a>
                   
                    
                    
					
					
					
					<a href="logout.php" class="nav-item nav-link">Logout</a>
                    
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
            <h1 class="display-3 text-white mb-3 animated slideInDown">Book Services</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb text-uppercase">
                    <li class="breadcrumb-item"><a class="text-white" href="#">Home</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">Booking</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->


    <!-- Service Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-4">
               

<?php
include 'connects.php';
$conn = connectdb();

$sql = "SELECT * FROM bookdetail, service WHERE service.serviceId = bookdetail.service_Id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo ' 
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <img class="img-fluid w-100 h-50" src="uploads/' . $row["image"] . '" alt="">         
                <div class="text pt-4">
                    <div class="meta mb-3">
                        <div><a href="#">Service Id : ' . $row["serviceId"] . '</a></div>
                        <div><a href="#">From Location : ' . $row["from_address"] . '</a></div>
                        <div><a href="#">To Location : ' . $row["to_address"] . '</a></div>
                        <div><a href="#">Pickup Date : ' . $row["service_date"] . '</a></div>
                        <div><a href="#">User Id : ' . $row["user_id"] . '</a></div>
                        <div><a href="#">Service Time : ' . $row["btime"] . '</a></div>
                        <div><a href="#">Price : ₹' . $row["Price"] . '</a></div>
                        <div><a href="#">Status : ' . $row["status"] . '</a></div><br>';
        
   
        if ($row["status"] == "Pending") {
            echo '
                    <form method="post" action="updatestatus.php" style="display:inline;">
                        <input type="hidden" name="Book_id" value="' . $row["Book_id"] . '">
                        <input type="hidden" name="action" value="Approve">
                        <button type="submit" class="btn btn-success btn-sm">Approve</button>
                    </form>

                    <form method="post" action="updatestatus.php" style="display:inline; margin-left:10px;">
                        <input type="hidden" name="Book_id" value="' . $row["Book_id"] . '">
                        <input type="hidden" name="action" value="Reject">
                        <button type="submit" class="btn btn-danger btn-sm">Reject</button>
                    </form>';
        }

        echo '</div>';

        $checkVehicle = $conn->query("SELECT Vtype FROM assigned WHERE BookId = " . $row["Book_id"]);

        echo '<div>';
        if ($checkVehicle && $checkVehicle->num_rows > 0) {
            $vehicle = $checkVehicle->fetch_assoc();
            echo '<div style="text-align: center;"><strong>Vehicle Assigned: ' . htmlspecialchars($vehicle['Vtype']) . '</strong></div>';



        } else {
            echo '<a href="viewvehicle.php?user_id=' . $row["user_id"] . '&serviceId=' . $row["serviceId"] . '&Book_id=' . $row["Book_id"] . '" class="btn btn-primary">Assign</a>';
        }
        echo '</div>';

        echo '
                </div> <!-- end text -->
            </div> <!-- end card -->
        </div> <!-- end col -->';
    }
} else {
    echo "<p>No bookings found.</p>";
}
?>












			   
				
				
				 
				 
				
                
                
            </div>
        </div>
    </div>
    <!-- Service End -->


    <!-- About Start -->
    


    <!-- Fact Start -->
    <div class="container-fluid fact bg-dark my-5 py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6 col-lg-3 text-center wow fadeIn" data-wow-delay="0.1s">
                    <i class="fa fa-check fa-2x text-white mb-3"></i>
                    <h2 class="text-white mb-2" data-toggle="counter-up">1234</h2>
                    <p class="text-white mb-0">Years Experience</p>
                </div>
                <div class="col-md-6 col-lg-3 text-center wow fadeIn" data-wow-delay="0.3s">
                    <i class="fa fa-users-cog fa-2x text-white mb-3"></i>
                    <h2 class="text-white mb-2" data-toggle="counter-up">1234</h2>
                    <p class="text-white mb-0">Expert Technicians</p>
                </div>
                <div class="col-md-6 col-lg-3 text-center wow fadeIn" data-wow-delay="0.5s">
                    <i class="fa fa-users fa-2x text-white mb-3"></i>
                    <h2 class="text-white mb-2" data-toggle="counter-up">1234</h2>
                    <p class="text-white mb-0">Satisfied Clients</p>
                </div>
                <div class="col-md-6 col-lg-3 text-center wow fadeIn" data-wow-delay="0.7s">
                    <i class="fa fa-wrench fa-2x text-white mb-3"></i>
                    <h2 class="text-white mb-2" data-toggle="counter-up">1234</h2>
                    <p class="text-white mb-0">Compleate Projects</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Fact End -->



        

    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-light footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">Address</h4>
                    <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>kodibag karwar 581303</p>
                    <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>+ 9873216541</p>
                    <p class="mb-2"><i class="fa fa-envelope me-3"></i>>homeshift@gmail.com</p>
                    <div class="d-flex pt-2">
                        <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-twitter"></i></a>
                        <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-youtube"></i></a>
                        <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-linkedin-in"></i></a>
                    </div>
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
                    <a class="btn btn-link" href="">Vehicle Shifting</a>
                    <a class="btn btn-link" href="">Furniture Moving</a>
                    <a class="btn btn-link" href="">Full Relocation</a>
                    <a class="btn btn-link" href="">1BHK Shifting</a>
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