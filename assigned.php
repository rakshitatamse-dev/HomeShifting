<?php
session_start();
include 'connects.php';

if (isset($_GET['Vid']) && isset($_GET['Vtype'])) {

    $_SESSION['Vid'] = $_GET['Vid']; // Store Vid in session
    $_SESSION['Vtype'] = $_GET['Vtype']; // Store Vtype in session
   

}

// Accept additional values via GET and store in session if provided

  


// Ensure all session variables exist
$BookId   = $_SESSION['BookId'] ?? null;
$serviceId = $_SESSION['serviceId'] ?? null;
$user_id    = $_SESSION['user_id'] ?? null;
$Vid       = $_SESSION['Vid'] ?? null;
$Vtype     = $_SESSION['Vtype'] ?? null;

if (!$Vid || !$BookId || !$serviceId || !$user_id || !$Vtype) {
    jsAlertAndRedirect("Missing required data. Please check session and URL parameters bookid=$BookId,userid=$user_id,serviceis=$serviceId,vtype=$Vtype,vid=$vid.", "viewvehicle.php");
    exit();
}

$mysqli = connectdb();

$stmt = $mysqli->prepare("INSERT INTO assigned (vid, BookId, serviceId, user_id, Vtype) VALUES (?, ?, ?, ?, ?)");
if (!$stmt) {
    log_error("Prepare failed: " . $mysqli->error);
    jsAlertAndRedirect("Internal error. Try again later.", "viewvehicle.php");
}

$stmt->bind_param("sssss", $Vid, $BookId, $serviceId, $user_id, $Vtype);

if ($stmt->execute()) {
    echo '<script>alert("Assigned vehicle"); window.location="AdminDash.php";</script>';
} else {
    log_error("Insert failed: " . $stmt->error);
    jsAlertAndGoBack("Failed to Add. Try again.");
}

$stmt->close();
$mysqli->close();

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
