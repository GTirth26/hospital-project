<?php
include 'db.php'; 

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name'] ?? '');
    $person = trim($_POST['person'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $dob = trim($_POST['dob'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $history = trim($_POST['medical-history'] ?? '');
    $day = trim($_POST['appointment-day'] ?? '');
    $time = trim($_POST['appointment-time'] ?? '');
    $payment = trim($_POST['payment_method'] ?? '');

    // Server-side validation (prevent bypassing HTML/JS validation)
    if (empty($name) || strlen($name) < 2 || strlen($name) > 255) {
        http_response_code(400);
        echo "error: Invalid patient name.";
        exit;
    }
    if (!preg_match('/^[0-9+\-\s]{7,20}$/', $phone)) {
        http_response_code(400);
        echo "error: Invalid phone number.";
        exit;
    }
    if (empty($person) || empty($gender) || empty($dob) || empty($address) || empty($day) || empty($time) || empty($payment)) {
        http_response_code(400);
        echo "error: All required fields must be filled.";
        exit;
    }

    $sql = "INSERT INTO patient_registrations (full_name, register_as, gender, dob, phone, address, medical_history, appointment_day, appointment_time, payment_method) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssssss", $name, $person, $gender, $dob, $phone, $address, $history, $day, $time, $payment);

    if ($stmt->execute()) {
        echo "success"; 
    } else {
        http_response_code(500);
        echo "error: Could not complete registration.";
    }
    $stmt->close();
    $conn->close();
}
?>
