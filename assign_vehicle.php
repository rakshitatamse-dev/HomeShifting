<?php
include_once 'connects.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $Vid = isset($_POST['Vid']) ? intval($_POST['Vid']) : null;
    $Book_id = isset($_POST['Book_id']) ? intval($_POST['Book_id']) : null;

    if ($Vid && $Book_id) {
        $mysqli = connectdb();

        // Check if booking exists
        $check = $mysqli->prepare("SELECT * FROM bookdetail WHERE Book_id = ?");
        $check->bind_param("i", $Book_id);
        $check->execute();
        $res = $check->get_result();

        if ($res->num_rows === 0) {
            $check->close();
            $mysqli->close();
            echo "<script>alert('Booking ID does not exist.'); window.location.href='assign_vehicle.php';</script>";
            exit;
        }
        $check->close();

        // Assign vehicle and update status
        $stmt = $mysqli->prepare("UPDATE bookdetail SET Vid = ?, status = 'Accepted' WHERE Book_id = ?");
        $stmt->bind_param("ii", $Vid, $Book_id);

        if ($stmt->execute()) {
            $stmt->close();
            $mysqli->close();
            echo "<script>alert('Vehicle Assigned Successfully!'); window.location.href='showallbooking.php';</script>";
            exit;
        } else {
            $stmt->close();
            $mysqli->close();
            echo "<script>alert('Failed to assign vehicle.'); window.location.href='assign_vehicle.php';</script>";
            exit;
        }

    } else {
        echo "<script>alert('Missing vehicle or booking ID.'); window.location.href='assign_vehicle.php';</script>";
        exit;
    }

} else {
    echo "<script>alert('Invalid request method.'); window.location.href='showallbooking.php';</script>";
    exit;
}
?>
