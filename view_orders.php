<?php
session_start();

// 1. Siguradua nga admin lang ang maka-access
if (!isset($_SESSION['admin_logged_in'])) { 
    header("Location: admin_login.php"); 
    exit(); 
}

include 'db_connect.php'; 

// 2. HANDLE ACTIONS (Confirm, Cancel, Delete)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];

    if ($action == 'confirm') {
        $conn->query("UPDATE orders SET status = 'Confirmed' WHERE id = $id");
    } elseif ($action == 'cancel') {
        $conn->query("UPDATE orders SET status = 'Cancelled' WHERE id = $id");
    } elseif ($action == 'delete') {
        $conn->query("DELETE FROM orders WHERE id = $id");
    }
    header("Location: view_orders.php");
    exit();
}

// 3. STATS QUERIES (With Error Checking)
$today_orders_res = $conn->query("SELECT COUNT(id) as total FROM orders WHERE DATE(order_date) = CURDATE()");
$today_orders = ($today_orders_res) ? $today_orders_res->fetch_assoc() : ['total' => 0];

$today_income_res = $conn->query("SELECT SUM(total_amount) as income FROM orders WHERE DATE(order_date) = CURDATE() AND status = 'Confirmed'");
$today_income = ($today_income_res) ? $today_income_res->fetch_assoc() : ['income' => 0];

// 4. MAIN ORDER QUERY (Para sa initial load)
$query = "SELECT o.*, u.fullname, u.user_type, m.image, m.category 
          FROM orders o 
          LEFT JOIN food_users u ON o.user_id = u.id 
          LEFT JOIN menu m ON o.food_name = m.name
          ORDER BY o.order_date DESC";

$all_orders = $conn->query($query);

if (!$all_orders) {
    die("<div class='alert alert-danger'>Database Error: " . $conn->error . "</div>");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Food Order Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background: #f8f9fa; font-family: 'Inter', sans-serif; padding: 20px; }
        .stat-card { background: #fff; border-radius: 12px; padding: 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); border: none; transition: 0.3s; }
        .stat-card:hover { transform: translateY(-5px); }
        .order-card { background: #fff; border-radius: 15px; padding: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); border: none; }
        .order-img { width: 50px; height: 50px; object-fit: cover; border-radius: 8px; border: 1px solid #eee; }
        .status-badge { font-size: 0.75rem; padding: 6px 12px; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row mb-4 g-3 text-dark">
        <div class="col-md-6">
            <div class="stat-card d-flex align-items-center" style="border-left: 5px solid #0d6efd;">
                <div class="rounded-circle bg-primary bg-opacity-10 p-3 me-3 text-primary"><i class="bi bi-cart-check fs-3"></i></div>
                <div>
                    <h6 class="text-muted mb-0 small text-uppercase">Today's Orders</h6>
                    <h2 class="fw-bold mb-0"><?php echo $today_orders['total']; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="stat-card d-flex align-items-center" style="border-left: 5px solid #198754;">
                <div class="rounded-circle bg-success bg-opacity-10 p-3 me-3 text-success"><i class="bi bi-wallet2 fs-3"></i></div>
                <div>
                    <h6 class="text-muted mb-0 small text-uppercase">Today's Income</h6>
                    <h2 class="fw-bold mb-0">₱<?php echo number_format($today_income['income'] ?? 0, 2); ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="order-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0 text-danger"><i class="bi bi-list-ul"></i> Sembuen Dlepuyan Orders</h4>
            <a href="admin_dashboard.php" class="btn btn-outline-dark btn-sm rounded-pill px-4">Dashboard</a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Item</th>
                        <th>Order Details</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody id="order-table-body">
                    <?php while($row = $all_orders->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <?php $img_src = (!empty($row['image']) && file_exists('uploads/'.$row['image'])) ? 'uploads/'.$row['image'] : 'assets/img/menu/default.png'; ?>
                            <img src="<?php echo $img_src; ?>" class="order-img" alt="food">
                        </td>
                        <td>
                            <div class="fw-bold"><?php echo htmlspecialchars($row['food_name']); ?></div>
                            <?php 
                                $cat = strtolower($row['category'] ?? '');
                                $display_cat = (strpos($cat, 'drink') !== false || strpos($cat, 'beverage') !== false) ? 'Drinks' : 'Food';
                            ?>
                            <small class="text-muted">Qty: <?php echo $row['quantity']; ?> | <?php echo $display_cat; ?></small>
                        </td>
                        <td>
                            <div class="fw-bold small"><?php echo htmlspecialchars($row['fullname'] ?? 'Guest'); ?></div>
                            <span class="badge bg-info-subtle text-info border border-info-subtle" style="font-size: 0.65rem;"><?php echo $row['user_type'] ?? 'Walk-in'; ?></span>
                        </td>
                        <td class="fw-bold text-danger">₱<?php echo number_format($row['total_amount'], 2); ?></td>
                        <td>
                            <div class="small fw-semibold"><i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($row['room_or_table']); ?></div>
                            <div class="text-muted" style="font-size: 0.7rem;"><?php echo date('h:i A', strtotime($row['order_date'])); ?></div>
                        </td>
                        <td>
                            <?php 
                                $s = $row['status'];
                                $badge_class = ($s == 'Pending') ? 'bg-warning text-dark' : (($s == 'Confirmed') ? 'bg-success' : 'bg-danger');
                            ?>
                            <span class="badge <?php echo $badge_class; ?> rounded-pill status-badge"><?php echo $s; ?></span>
                        </td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <?php if($row['status'] == 'Pending'): ?>
                                    <a href="?action=confirm&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-success"><i class="bi bi-check-circle"></i></a>
                                    <a href="?action=cancel&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning text-white"><i class="bi bi-dash-circle"></i></a>
                                <?php endif; ?>
                                <a href="?action=delete&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Siguro ka?')"><i class="bi bi-trash3"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Mao ni ang mokuha sa data gikan sa fetch_orders.php nga walay refresh ang browser
function loadOrders() {
    fetch('fetch_orders.php')
        .then(response => response.text())
        .then(data => {
            document.getElementById('order-table-body').innerHTML = data;
        })
        .catch(error => console.log('Error:', error));
}
// Refresh kada 3 segundos
setInterval(loadOrders, 3000);
</script>

</body>
</html>