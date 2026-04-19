<?php
session_start();
include 'db_connect.php'; // Siguroha nga sakto ang path sa imong connection

// 1. Siguraduhon nga naka-login ang user
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Palihog login una!'); window.location.href='user_login.php';</script>";
    exit();
}

// 2. I-check kung gikan ba sa POST ang request (inig click sa button)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Kuhaon ang data gikan sa Form ug Session
    $user_id = $_SESSION['user_id']; 
    $category = $_POST['category']; // Siguroha nga naay name="category" sa imong input
    $date = $_POST['booking_date']; // Siguroha nga naay name="booking_date" sa imong input
    $status = "Pending";

    // 3. I-prepare ang SQL
    $stmt = $conn->prepare("INSERT INTO bookings (user_id, category, booking_date, status) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $user_id, $category, $date, $status);

    // 4. I-execute ug i-check kung malampuson ba
    if ($stmt->execute()) {
        echo "<script>alert('Booking Successful!'); window.location.href='my_bookings.php';</script>";
        exit();
    } else {
        echo "<script>alert('Naay error sa pag-book: " . $conn->error . "'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
} else {
    // Kung gi-access ang file nga wala nag-submit og form, i-balik sa index
    header("Location: index.php");
    exit();
}
?>