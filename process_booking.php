<?php
session_start();
include 'config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = htmlspecialchars($_POST['fullname']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $service_id = $_POST['service'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $health_concerns = htmlspecialchars($_POST['health_concerns']);
    $health_promo = isset($_POST['health_promo']) ? 1 : 0;

    // Check if the time slot is already booked
    $check_sql = "SELECT id FROM bookings WHERE booking_date = '$date' AND booking_time = '$time'";
    $result = $conn->query($check_sql);

    if ($result->num_rows > 0) {
        $_SESSION['error'] = 'Sorry, that time slot is already booked. Please choose another time.';
        header("Location: index.php#booking");
        exit();
    } else {
        // Insert booking into database
        $stmt = $conn->prepare("INSERT INTO bookings (fullname, email, phone, service_id, booking_date, booking_time, health_concerns, health_promo) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssisssi", $fullname, $email, $phone, $service_id, $date, $time, $health_concerns, $health_promo);

        if ($stmt->execute()) {
            $_SESSION['success'] = 'Booking successful! A confirmation has been sent to your email.';
            
            // Get service details for email
            $service_sql = "SELECT name, price FROM services WHERE id = $service_id";
            $service_result = $conn->query($service_sql);
            $service = $service_result->fetch_assoc();
            
            // Send confirmation email (in a real application)
            // sendConfirmationEmail($email, $fullname, $service, $date, $time);
            
            header("Location: index.php");
            exit();
        } else {
            $_SESSION['error'] = 'Error: ' . $stmt->error;
            header("Location: index.php#booking");
            exit();
        }

        $stmt->close();
    }
}

$conn->close();
?>