<?php
session_start();
include 'db_connect.php';

if (isset($_POST['confirm_order'])) {
    if (!isset($_SESSION['food_user_id'])) {
        header("Location: login_food.php");
        exit();
    }

    $user_id   = $_SESSION['food_user_id'];
    $food_name = isset($_POST['food_name']) ? $_POST['food_name'] : '';
    $price     = isset($_POST['price']) ? floatval($_POST['price']) : 0;
    $qty       = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
    $loc       = isset($_POST['room_or_table']) ? $_POST['room_or_table'] : 'N/A';
    $total     = $price * $qty;

    if (!empty($food_name)) {
        /**
         * FIXED: Gi-match nako ang Table Name ngadto sa 'orders'
         * ug ang Column Name ngadto sa 'user_id'
         */
        $stmt = $conn->prepare("INSERT INTO orders 
            (user_id, food_name, price, quantity, total_amount, room_or_table, status) 
            VALUES (?, ?, ?, ?, ?, ?, 'Pending')
            ON DUPLICATE KEY UPDATE 
            quantity = quantity + VALUES(quantity), 
            total_amount = total_amount + VALUES(total_amount)");
        
        // Ang sequence sa "issisd" dapat mo-match sa VALUES(?, ?, ?, ?, ?, ?)
        // user_id(i), food_name(s), price(d), quantity(i), total_amount(d), room_or_table(s)
        $stmt->bind_param("isdids", $user_id, $food_name, $price, $qty, $total, $loc);

        if ($stmt->execute()) {
            echo "<script>alert('Order placed successfully!'); window.location.href='my_orders.php';</script>";
            exit();
        } else {
            echo "Error: " . $stmt->error;
        }
    } else {
        echo "<script>alert('Missing data.'); window.history.back();</script>";
    }
}
?>