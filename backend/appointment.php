<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['submit'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $date = trim($_POST['date'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Server-side validation
    if (empty($name) || !filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/^[0-9+\-\s]{7,20}$/', $phone) || empty($date)) {
        echo "<script>alert('Please fill in valid appointment details.'); window.history.back();</script>";
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO appointments (name, email, phone, appointment_date, message) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $email, $phone, $date, $message);

    if ($stmt->execute()) {
        echo "<script>
                alert('Success! Your appointment has been booked.');
                window.location.href='../frontend/final project1.HTML'; 
              </script>";
    } else {
        echo "<script>alert('Error booking appointment. Please try again.'); window.history.back();</script>";
    }
    $stmt->close();
}

$conn->close();
?>
