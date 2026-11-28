<?php
session_start();
include 'connects.php';

// CSRF token validation
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
        echo '<script>alert("Invalid request. Please reload the page."); window.location="addService.php";</script>';
        exit();
    }

    // Sanitize inputs
    $serviceId = test_input($_POST['serviceId'] ?? '');
    $sname = test_input($_POST['sname'] ?? '');
    $Price = test_input($_POST['Price'] ?? '');
    $description = test_input($_POST['description'] ?? '');
    $_SESSION['Price'] = $Price;
	$_SESSION['serviceId']=$serviceId;

    // Basic validation
    if (empty($serviceId) || empty($sname) || empty($description)) {
        jsAlertAndGoBack("All fields are required.");
    }

    if (!is_numeric($Price) || $Price < 0) {
        jsAlertAndGoBack("Invalid price.");
    }

    // Check image file upload
    if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        jsAlertAndGoBack("Image upload failed. Error code: " . $_FILES['image']['error']);
    }

    // Allowed MIME types
    $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
    $fileType = mime_content_type($_FILES['image']['tmp_name']);
    if (!in_array($fileType, $allowedTypes)) {
        jsAlertAndGoBack("Only JPG and PNG images are allowed.");
    }

    // Validate file extension
    $fileExt = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    $validExt = ['jpg', 'jpeg', 'png'];
    if (!in_array($fileExt, $validExt)) {
        jsAlertAndGoBack("Invalid image extension.");
    }

    // Handle image upload
    $uploadDir = "uploads/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $imageName = uniqid("service_", true) . "." . $fileExt;
    $imagePath = $uploadDir . $imageName;

    if (!move_uploaded_file($_FILES['image']['tmp_name'], $imagePath)) {
        jsAlertAndGoBack("Failed to save uploaded image.");
    }

    // Insert into database
    $mysqli = connectdb();
    $stmt = $mysqli->prepare("INSERT INTO service (serviceId, sname, Price, description, image) VALUES (?, ?, ?, ?, ?)");
    if (!$stmt) {
        log_error("Prepare failed: " . $mysqli->error);
        jsAlertAndGoBack("Internal server error.");
    }

    // Corrected here: use $Price (uppercase P)
    $stmt->bind_param("ssdss", $serviceId, $sname, $Price, $description, $imageName);

    if ($stmt->execute()) {
        unset($_SESSION['csrf_token']); // Regenerate token on success
        echo '<script>alert("Service Added Successfully!"); window.location="addService.php";</script>';
    } else {
        log_error("Insert failed: " . $stmt->error);
        jsAlertAndGoBack("Failed to add service. Try again.");
    }

    $stmt->close();
    $mysqli->close();
}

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
