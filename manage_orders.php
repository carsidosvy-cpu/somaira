<?php
session_start();
// Siguruha nga naka-login ang admin
if (!isset($_SESSION['admin_logged_in'])) { 
    header("Location: admin_login.php"); 
    exit(); 
}

include 'db_connect.php';

// 1. HANDLE STATUS UPDATE
if (isset($_GET['complete'])) {
    $id = intval($_GET['complete']);
    // I-update ang status sa order
    $conn->query("UPDATE orders SET status = 'Completed' WHERE id = $id");
    header("Location: manage_orders.php"); 
    exit();
}

/** * 2. SQL QUERY (JOINING ORDERS AND MENU)
 * Gikuha nato ang image gikan sa 'menu' table pinaagi sa pag-match sa food_name.
 */
$query = "SELECT o.*, m.image 
          FROM orders o 
          LEFT JOIN menu m ON LOWER(TRIM(o.food_name)) = LOWER(TRIM(m.name)) 
          ORDER BY o.id DESC";

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders | Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background: #f4f7f6; font-family: 'Poppins', sans-serif; padding: 30px; }
        .order-card { background: #fff; border-radius: 15px; border-left: 5px solid #ce1212; padding: 25px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .price-tag { color: #ce1212; font-weight: 700; font-size: 1.2rem; }
        .room-badge { background: #111; color: #fff; padding: 5px 12px; border-radius: 6px; font-size: 0.85rem; }
        
        /* Image styling para dili ma-cut */
        .order-img-container { 
            width: 80px; 
            height: 80px; 
            overflow: hidden; 
            border-radius: 10px; 
            border: 2px solid #eee; 
            background: #fafafa;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .order-img { 
            max-width: 100%; 
            max-height: 100%; 
            object-fit: contain; /* Kini ang maseguro nga dili ma-cut ang image */
        }
        
        .table thead th { border: none; color: #888; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; }
        .btn-complete { background: #28a745; color: white; border: none; padding: 8px 16px; border-radius: 50px; text-decoration: none; font-size: 0.85rem; font-weight: 600; transition: 0.3s; }
        .btn-complete:hover { background: #218838; transform: translateY(-2px); color: white; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="order-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-0 text-dark fw-bold"><i class="bi bi-cart-check-fill text-danger"></i> Customer Orders</h4>
                <p class="text-muted small">Manage and track room service food orders</p>
            </div>
            <a href="admin_dashboard.php" class="btn btn-outline-dark btn-sm">Back to Dashboard</a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Food Image</th>
                        <th>Order Detail (Name & Amount)</th>
                        <th>Customer / Room</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($result && $result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <div class="order-img-container">
                                    <?php 
                                        $img_file = 'uploads/' . $row['image'];
                                        if (!empty($row['image']) && file_exists($img_file)) {
                                            $img_src = $img_file;
                                        } else {
                                            $img_src = 'assets/img/menu/default-food.png'; 
                                        }
                                    ?>
                                    <img src="<?php echo $img_src; ?>" class="order-img" alt="Food Item">
                                </div>
                            </td>

                            <td>
                                <div class="fw-bold text-dark fs-5"><?php echo htmlspecialchars($row['food_name']); ?></div>
                                <div class="price-tag">₱<?php echo number_format($row['price'], 2); ?></div>
                                <small class="text-muted"><i class="bi bi-clock"></i> <?php echo date('h:i A', strtotime($row['created_at'])); ?></small>
                            </td>

                            <td>
                                <div class="fw-bold text-secondary"><?php echo htmlspecialchars($row['customer_name']); ?></div>
                                <span class="room-badge mt-1 d-inline-block">
                                    <i class="bi bi-door-closed"></i> <?php echo htmlspecialchars($row['room_number']); ?>
                                </span>
                            </td>

                            <td>
                                <?php 
                                    $status = $row['status'];
                                    $badge = ($status == 'Pending') ? 'bg-warning text-dark' : 'bg-success';
                                ?>
                                <span class="badge <?php echo $badge; ?> p-2 px-3" style="border-radius: 50px;">
                                    <?php echo strtoupper($status); ?>
                                </span>
                            </td>

                            <td>
                                <?php if($status == 'Pending'): ?>
                                    <a href="?complete=<?php echo $row['id']; ?>" class="btn-complete" onclick="return confirm('Mark this order as served?')">
                                        <i class="bi bi-check2-circle"></i> Complete
                                    </a>
                                <?php else: ?>
                                    <span class="text-success fw-bold"><i class="bi bi-check-all"></i> Served</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="bi bi-inbox text-muted fs-1"></i>
                                <p class="text-muted">No orders found at the moment.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>