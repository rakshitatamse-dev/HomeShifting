<?php
session_start();


if (!isset($_SESSION['user_id'])) {
    header("Location: Login.php");
    exit();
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
                    <a href="userDashboard.php" class="nav-item nav-link">Home</a>


					
					<a href="showbookedservice.php" class="nav-item nav-link active">Booked Service<a>
                    
				
                    <a href="userfeedback.php" class="nav-item nav-link">Feedback</a>
					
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
            <h1 class="display-3 text-white mb-3 animated slideInDown">Show Booked Services</h1>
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

// Logged-in user's ID
$userId = $_SESSION['user_id'] ?? null;

if (!$userId) {
    echo "<p>User not logged in.</p>";
    exit;
}


$sql = "
SELECT 
    bookdetail.*, 
    service.*, 
    register.*, 
    a.Vtype 
FROM 
    bookdetail
JOIN 
    service ON service.serviceId = bookdetail.service_Id
JOIN 
    register ON register.UserId = bookdetail.user_id
LEFT JOIN (
    SELECT BookId, MIN(Vtype) AS Vtype
    FROM assigned
    GROUP BY BookId
) AS a ON a.BookId = bookdetail.Book_id
WHERE 
    bookdetail.user_id = '$userId'";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo ' 
        <div class="col-md-4 d-flex ftco-animate">
            <div class="blog-entry justify-content-end">
                <img class="img-fluid w-100 h-50" src="uploads/' . htmlspecialchars($row["image"]) . '" alt="">
                <div class="text pt-4">
                    <div class="meta mb-3">
                        <strong><div><a href="#">Service Id : </strong>' . htmlspecialchars($row["serviceId"]) . '</a></div>
                        <strong><div><a href="#">From Location : </strong>' . htmlspecialchars($row["from_address"]) . '</a></div>
                        <strong><div><a href="#">To Location : </strong>' . htmlspecialchars($row["to_address"]) . '</a></div>
                        <strong><div><a href="#">Pickup Date : </strong>' . htmlspecialchars($row["service_date"]) . '</a></div>
                        <strong><div><a href="#">Service Time : </strong>' . htmlspecialchars($row["btime"]) . '</a></div>
                        <strong><div><a href="#">Price : ₹ </strong>' . htmlspecialchars($row["price"]) . '</a></div>
                        <strong><div><a href="#">Status : </strong>' . htmlspecialchars($row["status"]) . '</a></div>
                        <strong><div><a href="#">Vehicle Type : </strong>' . (!empty($row["Vtype"]) ? htmlspecialchars($row["Vtype"]) : 'Not assigned') . '</a></div>
                        <br>
                        <a href="userDashboard.php?UserId=' . htmlspecialchars($row["UserId"]) . '" class="btn btn-primary">Back</a>
                    </div>
                </div>
            </div>
        </div>';
    }
} else {
    echo '<div class="text-center mt-4">
            <h5 class="text-muted">You have not booked any service yet.</h5>
          </div>';
}
?>











			   
				
				
				 
				 
				
                
                
            </div>
        </div>
    </div>
    <!-- Service End -->

    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-light footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">Address</h4>
                    <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>>Kodibag Karwar</p>
                    <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>+ +91 9740963203</p>
                    <p class="mb-2"><i class="fa fa-envelope me-3"></i>>homeshift@gmail.com</p>
                    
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
                    <a class="btn btn-link" href="show_Service">House Shifting</a>
                    <a class="btn btn-link" href="show_Service">Vehicle Shifting</a>
                    <a class="btn btn-link" href="show_Service">Furniture Moving</a>
                    <a class="btn btn-link" href="show_Service">Full Relocation</a>
                    <a class="btn btn-link" href="show_Service">1BHK Shifting</a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">Newsletter</h4>
                    <p>"Effortless shifting. Reliable service. Manzill at your doorstep."</p>
                    <div class="position-relative mx-auto" style="max-width: 400px;">
                        <input class="form-control border-0 w-100 py-3 ps-4 pe-5" type="text" placeholder="Your email">
                        <button type="button" class="btn btn-primary py-2 position-absolute top-0 end-0 mt-2 me-2">SignUp</button>
                    </div>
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