<?php
session_start();
include 'db_connect.php';

// Check kon logged in ba para dili ma-error ang query
if (!isset($_SESSION['food_user_id'])) {
    header("Location: login_food.php");
    exit();
}

if (isset($_GET['id'])) {
    $order_id = $_GET['id'];
    $user_id = $_SESSION['food_user_id'];

    // Siguraduhon nga PENDING ang order ug IYAHANG order
    $stmt = $conn->prepare("UPDATE orders SET status = 'Cancelled' WHERE id = ? AND user_id = ? AND status = 'Pending'");
    $stmt->bind_param("ii", $order_id, $user_id);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            $msg = "Order cancelled successfully.";
        } else {
            $msg = "Dili na pwede ma-cancel kini nga order.";
        }
    } else {
        $msg = "Naay sayup sa pag-cancel.";
    }
    
    $stmt->close();
    
    // IMPORTANTE: Dinhi nimo isulti kon asa siya mobalik. 
    // Gamita ang saktong file name (my_orders.php o dashboard.php)
    header("Location: my_orders.php?msg=" . urlencode($msg));
    exit();
} else {
    header("Location: my_orders.php");
    exit();
}