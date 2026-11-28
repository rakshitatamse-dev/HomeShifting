<?php
// Service_check.php
session_start();
include 'connects.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // CSRF token check
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
        echo '<script>alert("Invalid request. Please reload the page."); window.location="service.php";</script>';
        exit();
    }

    // Sanitize inputs
    $service_name = test_input($_POST['service_name'] ?? '');
    $price = test_input($_POST['price'] ?? '');
    $description = test_input($_POST['description'] ?? '');
	 $from_address = test_input($_POST['from_address'] ?? '');
    $to_address = test_input($_POST['to_address'] ?? '');
    $service_date = test_input($_POST['service_date'] ?? '');

    // Basic validation
    if (empty($service_name)) {
        jsAlertAndGoBack("All fields are required.");
    }

    if (!is_numeric($price) || $price < 0) {
        jsAlertAndGoBack("Invalid price.");
    }

    // Database insert
    $mysqli = connectdb();
    $stmt = $mysqli->prepare("INSERT INTO service (service_name, price, description) VALUES (?, ?, ?)");
    if (!$stmt) {
        log_error("Prepare failed: " . $mysqli->error);
        jsAlertAndGoBack("Internal server error.");
    }

    $stmt->bind_param("sds", $service_name, $price, $description);
    if ($stmt->execute()) {
        unset($_SESSION['csrf_token']); // Invalidate token after successful use
        echo '<script>alert("Selection confirmed!"); window.location="service.php";</script>';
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
