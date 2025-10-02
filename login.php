<?php
session_start();
include('db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT id, username, email, phone, password FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        if (password_verify($password, $user['password'])) {
            $_SESSION['id'] = $user['id'];
            $_SESSION['username'] = htmlspecialchars($user['username']);
            $_SESSION['email'] = htmlspecialchars($user['email']);
            $_SESSION['phone'] = htmlspecialchars($user['phone']); // เพิ่ม Phone ลงใน Session

            header('Location: dashboard.php');
            exit();
        } else {
            echo "<div class='alert alert-danger'>Invalid password!</div>";
        }
    } else {
        echo "<div class='alert alert-warning'>User not found!</div>";
    }

    $stmt->close();
    $conn->close();
}
?>
