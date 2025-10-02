<?php
session_start();
include('db.php');

if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['id'];
$user_name = $_SESSION['username'];

$sql = "SELECT * FROM bookings WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/static/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
</head>
<body>
    <div class="sidebar">
        <a href="dashboard.php">Dashboard</a>
        <a href="booking.php">Book a Room</a>
        <a href="logout.php" class="logout">Logout</a>
    </div>

    <div class="main-content">
        <div class="container mt-5">
            <div class="card">
                <div class="card-header">
                    <h2>Welcome, <?php echo htmlspecialchars($user_name); ?>!</h2>  
                </div>
                <div class="card-body">
                    <h5>Your Booking History</h5>
                    <?php
                    if ($result->num_rows > 0) {
                        echo "<table class='table table-striped'>
                                <thead>
                                    <tr>
                                        <th>Room Name</th>
                                        <th>Booking Date</th>
                                        <th>Start Time</th>
                                        <th>End Time</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>";
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                                    <td>" . htmlspecialchars($row['room_name']) . "</td>
                                    <td>" . htmlspecialchars($row['booking_date']) . "</td>
                                    <td>" . htmlspecialchars($row['start_time']) . "</td>
                                    <td>" . htmlspecialchars($row['end_time']) . "</td>
                                    <td>" . htmlspecialchars($row['status']) . "</td>
                                </tr>";
                        }
                        echo "</tbody></table>";
                    } else {
                        echo "<div class='alert alert-info'>You haven't booked any rooms yet.</div>";
                    }
                    ?>
                    <a href="booking.php" class="btn btn-primary mt-3">Book a Meeting Room</a>
                </div>
            </div>

            <div class="card mt-5">
                <div class="card-header">
                    <h2>Booking Calendar</h2>
                </div>
                <div class="card-body">
                    <div id="calendar"></div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
    <script src="/static/script/script.js"></script>
</body>
</html>

<?php
$conn->close();
?>