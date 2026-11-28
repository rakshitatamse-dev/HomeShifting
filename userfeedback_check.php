<?php
session_start();
require_once 'connects.php'; // Your DB connection file

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // CSRF Protection
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
        showRedirect("Invalid request. Please reload the page.", "userfeedback.php");
    }

    // Input Sanitization
    function test_input($data) {
        return htmlspecialchars(stripslashes(trim($data)));
    }

    $name = test_input($_POST['name'] ?? '');
    $email = test_input($_POST['email'] ?? '');
    $feedback = test_input($_POST['feedback'] ?? '');

    // Input Validation
    if (empty($name) || !preg_match("/^[A-Za-z\s]+$/", $name)) {
        showError("Name must contain only letters and spaces.");
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        showError("Invalid email address.");
    }

    if (empty($feedback)) {
        showError("Feedback cannot be empty.");
    }

    // Database Insertion
    $mysqli = connectdb();
    if ($mysqli->connect_error) {
        logError("Connection error: " . $mysqli->connect_error);
        showRedirect("Database error. Try again.", "userfeedback.php");
    }

    $stmt = $mysqli->prepare("INSERT INTO feedback (name, email, feedback) VALUES (?, ?, ?)");
    if (!$stmt) {
        logError("Prepare failed: " . $mysqli->error);
        showRedirect("Internal error. Try again later.", "userfeedback.php");
    }

    $stmt->bind_param("sss", $name, $email, $feedback);
    if ($stmt->execute()) {
        unset($_SESSION['csrf_token']);
        echo '<script>alert("Thank you for your feedback!"); window.location="userfeedback.php";</script>';
    } else {
        logError("Insert failed: " . $stmt->error);
        showError("Failed to submit feedback. Please try again.");
    }

    $stmt->close();
    $mysqli->close();
}

// Helper functions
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
