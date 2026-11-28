<?php 
include 'connects.php';
session_start();

$mysqli = connectdb();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['rsubmit'])) {

    // Sanitize input
    $from_address = test_input($_POST['from_address'] ?? '');
    $to_address = test_input($_POST['to_address'] ?? '');
    $service_date = test_input($_POST['service_date'] ?? '');
    $btime = test_input($_POST['btime'] ?? '');
    $landmark = test_input($_POST['landmark'] ?? '');

    // Validate input
    if (empty($from_address) || empty($to_address) || empty($service_date) || empty($btime) || empty($landmark)) {
        echo '<script>alert("All fields are required."); window.history.back();</script>';
        exit();
    }

    // Retrieve session data
    $service_id = $_SESSION['serviceId'] ?? null;
    $user_id = $_SESSION['user_id'] ?? null;

    if (!$service_id || !$user_id) {
        echo '<script>alert("Session expired or not logged in. Please log in again."); window.location="Login.php";</script>';
        exit();
    }

    $price_stmt = $mysqli->prepare("SELECT Price FROM service WHERE serviceId = ?");
    $price_stmt->bind_param("i", $service_id);
    $price_stmt->execute();
    $price_stmt->bind_result($Price);
    $price_stmt->fetch();
    $price_stmt->close();

    // Check if price was retrieved
    if ($Price === null) {
        echo '<script>alert("Service price not found."); window.history.back();</script>';
        exit();
    }

    // Prepare and bind insert query
    $query = "INSERT INTO bookdetail (from_address, to_address, service_date, btime, landmark, service_id, user_id, Price) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $statement = $mysqli->prepare($query);

    if (!$statement) {
        die("Prepare failed: " . $mysqli->error);
    }

    $statement->bind_param("ssssssii", $from_address, $to_address, $service_date, $btime, $landmark, $service_id, $user_id, $Price);

    if ($statement->execute()) {
        echo '<script>alert("Booking successfully done!"); window.location="showbookedservice.php";</script>';
    } else {
        echo '<script>alert("Error in booking. Try again."); window.history.back();</script>';
    }

    $statement->close();
    $mysqli->close();
}

function test_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}
?>
