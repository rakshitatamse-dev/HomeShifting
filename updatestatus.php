<?php
session_start();
include 'connects.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $Book_id = $_POST['Book_id'];
    $action = $_POST['action'];

    $status = ($action == 'Approve') ? 'Approved' : 'Rejected';

    $conn = connectdb();
    $query = "UPDATE bookdetail SET status=? WHERE Book_id=?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("si", $status, $Book_id);
    
    if ($stmt->execute()) {
        echo "<script>alert('Request $status successfully'); window.history.back();</script>";
    } else {
        echo "<script>alert('Error updating status'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
}
?>