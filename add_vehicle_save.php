<?php
// Service_check.php
session_start();
include 'connects.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // CSRF token check
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
        echo '<script>alert("Invalid request. Please reload the page."); window.location="addVehicle.php";</script>';
        exit();
    }

    // Sanitize inputs
	$Vid = test_input($_POST['Vid'] ?? '');
    $Vname = test_input($_POST['Vname'] ?? '');
	$Vtype = test_input($_POST['Vtype'] ?? '');
    $model = test_input($_POST['model'] ?? '');
    $capacity = test_input($_POST['capacity'] ?? '');
	$_SESSION['Vid']=$Vid;
	$_SESSION['Vname'] = $Vname;
	$_SESSION['Vtype'] = $Vtype;
	$_SESSION['capacity'] = $capacity;
	

    // Basic validation
	if (empty($Vid)) {
        jsAlertAndGoBack("All fields are required.");
    }
	
	if (empty($Vname)) {
        jsAlertAndGoBack("All fields are required.");
    }
	
	if (empty($Vtype)) {
        jsAlertAndGoBack("All fields are required.");
    }
	
	
    if (empty($model)) {
        jsAlertAndGoBack("All fields are required.");
    }

    if (empty($capacity)) {
        jsAlertAndGoBack("All fields are required.");
    }

    // Database insert
    $mysqli = connectdb();
	$_SESSION['vehicle_id'] = $Vid;
    $stmt = $mysqli->prepare("INSERT INTO vehicle (Vid,Vname,Vtype, model, capacity) VALUES (?, ?, ?, ?, ?)");
    if (!$stmt) {
        log_error("Prepare failed: " . $mysqli->error);
        jsAlertAndGoBack("Internal server error.");
    }

    $stmt->bind_param("sssss", $Vid,$Vname,$Vtype, $model, $capacity);
    if ($stmt->execute()) {
        unset($_SESSION['csrf_token']); // Invalidate token after successful use
        echo '<script>alert("Vehicle Added!"); window.location="addVehicle.php";</script>';
    } else {
        log_error("Booking insert failed: " . $stmt->error);
        jsAlertAndGoBack("Failed to book. Try again.");
    }

    $stmt->close();
    $mysqli->close();
}

// Utility functions

function test_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

function jsAlertAndGoBack($message) {
    echo "<script>alert('" . addslashes($message) . "'); window.history.back();</script>";
    exit();
}

function log_error($message) {
    $logFile = __DIR__ . '/error_log.txt';
    error_log("[" . date('Y-m-d H:i:s') . "] " . $message . "\n", 3, $logFile);
}
?>
