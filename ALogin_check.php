<?php
session_start();
include 'connects.php';

if (isset($_POST['btndlogin'])) {
    $email = test_input($_POST['email']);
    $password = test_input($_POST['password']);

    $conn = connectdb();

    // Securely prepare and bind query
    $stmt = $conn->prepare("SELECT password, name FROM admin WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $admin = $result->fetch_assoc();

        // Verify password using password_verify
        if (password_verify($password, $admin['password'])) {
            // Successful login
            session_regenerate_id(true); // Prevent session fixation
            $_SESSION['email'] = $email;
           
            $_SESSION['name'] = $admin['name'];

            header("Location: admindashboard.php");
            exit();
        } else {
            echo '<script>alert("Incorrect Password!"); window.history.back();</script>';
        }
    } else {
        echo '<script>alert("Account not found!"); window.history.back();</script>';
    }

    $stmt->close();
    $conn->close();
}

// Sanitize input
function test_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}
?>
