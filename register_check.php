<?php
session_start();
include 'connects.php'; // Make sure this file connects to your DB

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // CSRF Token Validation
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
        echo '<script>alert("Invalid request. Please reload the page."); window.location="regist.php";</script>';
        exit();
    }

    // Sanitize inputs
    function test_input($data) {
        return htmlspecialchars(stripslashes(trim($data)));
    }

    $email = test_input($_POST['email'] ?? '');
    $name = test_input($_POST['name'] ?? '');
    $mobile = test_input($_POST['mobile'] ?? '');
    $address = test_input($_POST['address'] ?? '');
    $city = test_input($_POST['city'] ?? '');
    $password = $_POST['password'] ?? '';
    $repassword = $_POST['repassword'] ?? '';

    // Input Validation
    if (empty($name) || !preg_match("/^[A-Za-z\s]+$/", $name)) {
        showError("Name must contain only letters and spaces.");
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        showError("Invalid email address.");
    }

    if (empty($mobile) || !preg_match("/^\d{10}$/", $mobile)) {
        showError("Mobile number must be exactly 10 digits.");
    }

    if (empty($address)) {
        showError("Address is required.");
    }

    if (empty($city)) {
        showError("City selection is required.");
    }

    if (!preg_match("/^(?=.*[a-zA-Z])(?=.*\d)(?=.*[!@#$%^&*]).{6,}$/", $password)) {
        showError("Password must be at least 6 characters and include letters, numbers, and symbols.");
    }

    if ($password !== $repassword) {
        showError("Passwords do not match.");
    }

    // Database Operations
    $mysqli = connectdb(); // This should return a mysqli object

    // Check if email already exists
    $stmt = $mysqli->prepare("SELECT email FROM register WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        showError("Email already registered.");
    }
    $stmt->close();

    // Insert into DB
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $mysqli->prepare("INSERT INTO register (name, mobile, email, address, city, password) VALUES (?, ?, ?, ?, ?, ?)");
    if (!$stmt) {
        logError("Prepare failed: " . $mysqli->error);
        showRedirect("Internal error. Try again later.", "regist.php");
    }

    $stmt->bind_param("ssssss", $name, $mobile, $email, $address, $city, $hashed_password);
    if ($stmt->execute()) {
        unset($_SESSION['csrf_token']);
        echo '<script>alert("Welcome! Your registration is complete."); window.location="Login.php";</script>';
    } else {
        logError("Insert failed: " . $stmt->error);
        showError("Failed to register. Try again.");
    }

    $stmt->close();
    $mysqli->close();
}

// Utility functions
function showError($message) {
    echo "<script>alert('" . addslashes($message) . "'); window.history.back();</script>";
    exit();
}

function showRedirect($message, $location) {
    echo "<script>alert('" . addslashes($message) . "'); window.location='$location';</script>";
    exit();
}

function logError($message) {
    $logFile = __DIR__ . '/error_log.txt';
    error_log("[" . date('Y-m-d H:i:s') . "] " . $message . "\n", 3, $logFile);
}
?>
