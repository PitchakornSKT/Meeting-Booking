<?php
session_start();
include('db.php');

if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['id'];
$user_name = $_SESSION['username'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $room_name = $_POST['room_name'];
    $booking_date = $_POST['booking_date'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];
    $status = 'Booked';

    $check_sql = "SELECT * FROM bookings WHERE room_name = ? AND booking_date = ? AND ((start_time <= ? AND end_time >= ?) OR (start_time <= ? AND end_time >= ?))";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("ssssss", $room_name, $booking_date, $start_time, $start_time, $end_time, $end_time);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows > 0) {
        $message = "The room is already booked at this time.";
        $isError = true;
    } else {
        $stmt = $conn->prepare("INSERT INTO bookings (id, room_name, booking_date, start_time, end_time, status) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssss", $user_id, $room_name, $booking_date, $start_time, $end_time, $status);

        if ($stmt->execute()) {
            $message = "Room booked successfully!";
            $isError = false;
        } else {
            $message = "Error: " . $stmt->error;
            $isError = true;
        }

        $stmt->close();
    }

    $check_stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book a Meeting Room</title>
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
                    <h2>Book a Meeting Room</h2>
                </div>
                <div class="card-body">
                    <form action="booking.php" method="POST">
                        <div class="mb-3">
                            <label for="room_name" class="form-label">Room Name</label>
                            <select class="form-select" id="room_name" name="room_name" required>
                                <option value="Innovation Park A">Innovation Park A</option>
                                <option value="Innovation Park B">Innovation Park B</option>
                                <option value="Innovation Park C">Innovation Park C</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="booking_date" class="form-label">Booking Date</label>
                            <input type="date" class="form-control" id="booking_date" name="booking_date" required>
                        </div>
                        <div class="mb-3">
                            <label for="start_time" class="form-label">Start Time</label>
                            <input type="time" class="form-control" id="start_time" name="start_time" required>
                        </div>
                        <div class="mb-3">
                            <label for="end_time" class="form-label">End Time</label>
                            <input type="time" class="form-control" id="end_time" name="end_time" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Book Room</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="bookingModal" tabindex="-1" aria-labelledby="bookingModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="bookingModalLabel">Booking Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="modalBody">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
    <script src="/static/script/script.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const message = "<?php echo $message; ?>"; 
            const isError = <?php echo $isError ? 'true' : 'false'; ?>; 

            if (message) {
                const modalBody = document.getElementById('modalBody');
                modalBody.textContent = message;

                if (isError) {
                    modalBody.classList.add('text-danger'); 
                } else {
                    modalBody.classList.add('text-success'); 
                }

                const bookingModal = new bootstrap.Modal(document.getElementById('bookingModal'));
                bookingModal.show();
            }
        });
    </script>
</body>
</html>

<?php
$conn->close();
?>