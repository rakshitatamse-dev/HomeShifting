<?php
session_start();
if (isset($_GET['Vid'])) {
	include 'connects.php';
    $_SESSION['vid'] = $_GET['Vid'];
}

  if ($_SERVER["REQUEST_METHOD"] === "POST") {
	$Book_id=$_SESSION['BookId'];
	$serviceId=$_SESSION['serviceId'];
	$UserId=$_SESSION['user_id'];

    $mysqli = connectdb();
	
    // Hash and insert
    $stmt = $mysqli->prepare("INSERT INTO assigned ( vid, BookId, serviceId, user_id) VALUES ( ?, ?, ?, ? )");
    if (!$stmt) {
        log_error("Prepare failed: " . $mysqli->error);
        jsAlertAndRedirect("Internal error. Try again later.", "viewvehicle.php");
    }

    $stmt->bind_param("ssss", $vid, $BookId, $serviceId, $user_id);

	if ($stmt->execute()) {
        echo '<script>alert("Assigned vehicle"); window.location="admindashboard.php";</script>';
    } else {
        log_error("Insert failed: " . $stmt->error);
        jsAlertAndGoBack("Failed to Add. Try again.");
    }

    $stmt->close();
    $mysqli->close();
	
}

function test_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

function log_error($message) {
    $logFile = __DIR__ . '/error_log.txt';
    error_log("[" . date('Y-m-d H:i:s') . "] " . $message . "\n", 3, $logFile);
}

function jsAlertAndGoBack($message) {
    echo "<script>alert('" . addslashes($message) . "'); window.history.back();</script>";
    exit();
}

function jsAlertAndRedirect($message, $location) {
    echo "<script>alert('" . addslashes($message) . "'); window.location='$location';</script>";
    exit();
}
?>