<?php
// 1. Kausa ra gyud dapat ni sa pinakataas nga bahin
session_start();

if (!isset($_SESSION['admin_logged_in'])) { 
    header("Location: admin_login.php"); 
    exit(); 
}

include 'db_connect.php'; 

// Fetch stats safely
$count_bookings = 0;
$res_b = $conn->query("SHOW TABLES LIKE 'bookings'");
if ($res_b && $res_b->num_rows > 0) {
    $count_bookings = $conn->query("SELECT COUNT(*) as total FROM bookings")->fetch_assoc()['total'] ?? 0;
}

$count_orders = 0;
$res_o = $conn->query("SHOW TABLES LIKE 'orders'");
if ($res_o && $res_o->num_rows > 0) {
    $count_orders = $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc()['total'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Admin</title>
    <link href="assets\LOGO.png" rel="icon">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
       
        
    <style>
        :root {
            --sidebar-width: 260px;
            --primary-dark: #111;
            --accent-gold: #d4af37;
            --text-gray: #999;
            --bg-light: #f4f7f6;
        }

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            background-color: var(--bg-light);
            display: flex;
        }

        /* --- SIDEBAR --- */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--primary-dark);
            color: #fff;
            position: fixed;
            padding: 0;
            transition: all 0.3s;
            overflow-y: auto;
        }

        .sidebar-header {
            padding: 30px 20px;
            text-align: center;
            background: #000;
        }

        .sidebar-header img { width: 60px; height: auto; margin-bottom: 5px; }
        .sidebar-header h2 { font-size: 1rem; color: var(--accent-gold); margin: 0; text-transform: uppercase; letter-spacing: 2px; }

        .sidebar hr { border: 0.5px solid #333; margin: 10px 20px; }

        .sidebar p {
            padding: 15px 25px 5px;
            font-size: 0.7rem;
            color: var(--text-gray);
            text-transform: uppercase;
            margin: 0;
            letter-spacing: 1px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            padding: 12px 25px;
            color: #ccc;
            text-decoration: none;
            transition: 0.3s;
            font-size: 0.85rem;
            width: 100%;
            box-sizing: border-box;
        }

        .sidebar a i { margin-right: 15px; font-size: 1.1rem; }
        .sidebar a:hover { background: rgba(212, 175, 55, 0.1); color: var(--accent-gold); border-left: 4px solid var(--accent-gold); }
        .sidebar a.active { background: var(--accent-gold); color: #000; font-weight: 600; }

        /* --- MAIN CONTENT --- */
        .main-content {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            min-height: 100vh;
            padding: 30px;
        }

        header {
            background: #fff;
            padding: 20px 30px;
            margin: -30px -30px 30px -30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 25px; }
        .card { background: #fff; padding: 25px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); border-bottom: 5px solid var(--accent-gold); }
        .btn { display: inline-block; margin-top: 15px; padding: 10px 20px; background: var(--primary-dark); color: var(--accent-gold); text-decoration: none; border-radius: 8px; font-size: 0.85rem; font-weight: 500; }
        .logout-btn { color: #ff4d4d !important; border-top: 1px solid #333; margin-top: 20px; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header">
        <img src="assets/LOGO.png" alt="Logo">
        <h2>Hotel Admin</h2>
    </div>
    <hr>
    
    <a href="admin_dashboard.php" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a>
    
    <p>Site Settings</p>
    <a href="manage_site.php"><i class="bi bi-gear"></i> Site Settings</a>

    <hr>

    <p>Manage Content</p>
    <a href="manage_menu.php"><i class="bi bi-egg-fried"></i> Menu Items</a>
    <a href="manage_services.php"><i class="bi bi-door-open"></i> Services/Rooms</a>
    <a href="manage_chefs.php"><i class="bi bi-person-badge"></i> Our Chefs</a>
    <a href="manage_gallery.php"><i class="bi bi-images"></i> Gallery</a>
    
    <hr>
    
    <p>Reports</p>
    <a href="view_bookings.php"><i class="bi bi-calendar-check"></i> Bookings</a>
    <a href="view_orders.php"><i class="bi bi-cart"></i> Orders</a>

    <hr>
    <a href="logout.php" class="logout-btn"><i class="bi bi-box-arrow-left"></i> Logout</a>
</div>
<div class="main-content">
    <header>
        <h1>Welcome, Admin!</h1>
        <div class="admin-info">
            <span style="padding: 10px; border-radius: 8px; color: #d4af37; background: #111;">
                <i class="bi bi-person-circle"></i> Online
            </span>
        </div>
    </header>

    <div class="stats-grid">
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h3>Hotel Bookings</h3>
                <h2 style="margin:0;"><?php echo $count_bookings; ?></h2>
            </div>
            <p>Manage room reservations and guest status.</p>
            <a href="view_bookings.php" class="btn">View Bookings</a>
        </div>

        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h3>Menu Orders</h3>
                <h2 style="margin:0;"><?php echo $count_orders; ?></h2>
            </div>
            <p>Monitor real-time food orders and transactions.</p>
            <a href="view_orders.php" class="btn">View Orders</a>
        </div>
    </div>
</div>

</body>
</html>