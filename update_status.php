<?php
session_start();
include 'connects.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $request_id = $_POST['request_id'];
    $action = $_POST['action'];

    $status = ($action == 'Approve') ? 'Approved' : 'Rejected';

    $conn = connectdb();
    $query = "UPDATE adoption SET status=? WHERE request_id=?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("si", $status, $request_id);
    
    if ($stmt->execute()) {
        echo "<script>alert('Request $status successfully'); window.history.back();</script>";
    } else {
        echo "<script>alert('Error updating status'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
}
?>