<?php
include 'db.php'; 

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['submit'])) {
    $name = trim($_POST['patient_name'] ?? '');

    if (empty($name) || strlen($name) < 2) {
        echo "<script>alert('Please enter a valid patient name.'); window.history.back();</script>";
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO appointments (name) VALUES (?)");
    $stmt->bind_param("s", $name);
    
    if ($stmt->execute()) {
        echo "<script>alert('Appointment Booked!'); window.location.href='../frontend/final project1.HTML';</script>";
    }
    $stmt->close();
}
$conn->close();
?>
