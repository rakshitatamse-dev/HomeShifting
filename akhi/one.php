<?php
session_start();

// Replace with your DB settings
$host = "localhost";
$user = "root";
$password = "";
$database = "akhidb";

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Time slot generator (returns in H:i:s format)
function getAvailableSlots($duration = 30) {
    $start = strtotime("09:00");
    $end = strtotime("17:00");
    $slots = [];

    while ($start < $end) {
        $slots[] = date("H:i:s", $start);
        $start = strtotime("+$duration minutes", $start);
    }

    return $slots;
}

// Fetch how many bookings exist per time slot
function getSlotCapacities($conn, $date) {
    $slotCounts = [];

    $stmt = $conn->prepare("
        SELECT appointment_time, COUNT(*) as total 
        FROM appointments 
        WHERE appointment_date = ? 
        GROUP BY appointment_time
    ");
    $stmt->bind_param("s", $date);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $slotCounts[$row['appointment_time']] = $row['total'];
    }

    return $slotCounts;
}

// Book appointment if slot capacity is not full
function bookAppointment($conn, $userId, $date, $time, $maxBookings = 4) {
    $stmt = $conn->prepare("SELECT COUNT(*) FROM appointments WHERE appointment_date = ? AND appointment_time = ?");
    $stmt->bind_param("ss", $date, $time);
    $stmt->execute();
    $stmt->bind_result($count);
    $stmt->fetch();
    $stmt->close();

    if ($count >= $maxBookings) {
        return "This slot is fully booked. Please choose another.";
    }

    $stmt = $conn->prepare("INSERT INTO appointments (user_id, appointment_date, appointment_time) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $userId, $date, $time);
    if ($stmt->execute()) {
        return "Appointment booked successfully!";
    } else {
        return "Error booking appointment.";
    }
}

// Simulate logged-in user
$userId = $_SESSION['user_id'] ?? 1;

$message = "";
$today = date("Y-m-d");
$slots = getAvailableSlots();
$slotCounts = getSlotCapacities($conn, $today);
$maxBookings = 4;

// Handle booking form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = $_POST['date'];
    $time = $_POST['time'];
    $message = bookAppointment($conn, $userId, $date, $time, $maxBookings);

    // Refresh counts after booking
    $slotCounts = getSlotCapacities($conn, $date);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>AI Optimized Appointment Scheduler</title>
</head>
<body>
    <h2>Book Your Appointment</h2>
    <?php if ($message) echo "<p><strong>$message</strong></p>"; ?>

    <form method="post">
        <label for="date">Appointment Date:</label>
        <input type="date" name="date" value="<?php echo $today; ?>" required><br><br>

        <label for="time">Select Time Slot:</label>
        <select name="time" required>
            <?php foreach ($slots as $slot): ?>
                <?php
                    $count = $slotCounts[$slot] ?? 0;
                    $remaining = $maxBookings - $count;

                    if ($remaining <= 0) {
                        $label = date("H:i", strtotime($slot)) . " (Full)";
                        $disabled = 'disabled';
                    } else {
                        $label = date("H:i", strtotime($slot)) . " ($remaining spot" . ($remaining > 1 ? 's' : '') . " left)";
                        $disabled = '';
                    }
                ?>
                <option value="<?php echo $slot; ?>" <?php echo $disabled; ?>>
                    <?php echo $label; ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <button type="submit">Book Appointment</button>
    </form>
</body>
</html>
