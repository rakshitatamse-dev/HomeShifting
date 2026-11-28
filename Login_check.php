<?php
session_start();
include 'connects.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {



    // CSRF protection
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
        jsAlertAndRedirect("Invalid request. Please reload the page.", "Login.php");
    }

    $email = test_input($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        jsAlertAndGoBack("Please enter a valid email.");
    }

    if (empty($password)) {
        jsAlertAndGoBack("Please enter your password.");
    }

    $mysqli = connectdb();
    $stmt = $mysqli->prepare("SELECT UserId, password, name FROM register WHERE email = ?");
    if (!$stmt) {
        jsAlertAndGoBack("Database error. Try again later.");
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($UserId, $hashedPassword, $name);
        $stmt->fetch();

        if (password_verify($password, $hashedPassword)) {
            unset($_SESSION['csrf_token']);
            $_SESSION['email'] = $email;
            $_SESSION['name'] = $name;
            $_SESSION['user_id'] = $UserId;

            echo '<script>window.location="userDashboard.php";</script>';
        } else {
            jsAlertAndGoBack("Incorrect password.");
        }
    } else {
        jsAlertAndGoBack("Account not found.");
    }

    $stmt->close();
    $mysqli->close();
}

function test_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

function jsAlertAndGoBack($msg) {
    echo "<script>alert('" . addslashes($msg) . "'); window.history.back();</script>";
    exit();
}
?>
