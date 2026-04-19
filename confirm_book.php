<?php
session_start();
include 'db_connect.php';

// 1. Sigurohon nga naka-login ang user
if(!isset($_SESSION['user_id'])){
    header("Location: user_login.php");
    exit();
}

if(isset($_GET['date']) && isset($_GET['cat'])){
    $user_id = $_SESSION['user_id'];
    $booking_date = $_GET['date'];
    $category = $_GET['cat'];
    
    // Dawaton ang shift ug duration gikan sa URL parameters
    $shift = isset($_GET['shift']) ? $_GET['shift'] : 'Day';
    $duration = isset($_GET['duration']) ? $_GET['duration'] : '';
    
    $status = 'Pending';
    $today = date('Y-m-d');

    // 2. Validation: Dili pwede karaan nga petsa
    if($booking_date < $today) {
        echo "<script>alert('Error: Dili ka ka-book sa karaan nga petsa!'); window.history.back();</script>";
        exit();
    }

    // 3. Double Check: Sigurohon nga wala pay naka-book sa mao nga shift sa mao nga adlaw
    $check = $conn->prepare("SELECT id FROM bookings WHERE booking_date = ? AND category = ? AND shift = ? AND status != 'Cancelled'");
    $check->bind_param("sss", $booking_date, $category, $shift);
    $check->execute();
    $res = $check->get_result();

    if($res->num_rows > 0){
        echo "<script>alert('Sorry, kani nga schedule ($shift) na-book na bag-o lang.'); window.location.href='user_dashboard.php?cat=$category';</script>";
    } else {
        // 4. Save the Booking
        // Karon, motugma na ni sa imong CREATE TABLE ug ALTER TABLE commands
        $stmt = $conn->prepare("INSERT INTO bookings (user_id, category, booking_date, shift, duration, status) VALUES (?, ?, ?, ?, ?, ?)");
        
        // "isssss" nagpasabut: i=integer (user_id), s=string para sa uban
        $stmt->bind_param("isssss", $user_id, $category, $booking_date, $shift, $duration, $status);

        if($stmt->execute()){
            echo "<script>alert('Booking Request Sent! Shift: $shift ($duration). Wait for admin confirmation.'); window.location.href='user_dashboard.php?cat=$category';</script>";
        } else {
            // Kung naay error, ipakita para ma-troubleshoot
            echo "Naay problema sa pag-save: " . $conn->error;
        }
    }
}
?>