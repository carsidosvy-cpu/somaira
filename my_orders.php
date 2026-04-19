<?php
session_start();
include 'db_connect.php'; 

// Proteksyon: Kung wala naka-login, dili pasudlon
if (!isset($_SESSION['food_user_id'])) {
    header("Location: login_food.php");
    exit();
}

$uid = $_SESSION['food_user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - Sembuen Dlepuyan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .order-container { background: white; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); overflow: hidden; }
        .table thead { background-color: #dc3545; color: white; }
        .status-badge { font-weight: 500; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px; }
        .btn-cancel { transition: 0.3s; }
        .btn-cancel:hover { background-color: #bb2d3b; color: white; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row mb-4 align-items-end">
        <div class="col">
            <h2 class="fw-bold mb-0 text-dark"><i class="bi bi-bag-check text-danger"></i> My Orders</h2>
            <p class="text-muted">Monitor and track your meal requests.</p>
        </div>
        <div class="col-auto">
            <a href="index.php" class="btn btn-outline-dark rounded-pill px-4 me-2">
                <i class="bi bi-arrow-left"></i> Menu
            </a>
            <a href="logout_food.php" class="btn btn-danger rounded-pill px-4 shadow-sm">
                Logout
            </a>
        </div>
    </div>

    <?php if(isset($_GET['msg'])): ?>
        <div class="alert alert-info alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-info-circle-fill me-2"></i> <?php echo htmlspecialchars($_GET['msg']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="order-container shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr class="text-center">
                        <th class="py-3">Order Details</th>
                        <th class="py-3">Food Item</th>
                        <th class="py-3">Qty</th>
                        <th class="py-3">Total Amount</th>
                        <th class="py-3">Status</th>
                        <th class="py-3">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC");
                    $stmt->bind_param("i", $uid);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    if ($result->num_rows > 0):
                        while($row = $result->fetch_assoc()):
                            $status = $row['status'];
                    ?>
                    <tr class="text-center">
                        <td class="text-start ps-4">
                            <span class="d-block fw-bold text-dark"><?php echo date('M d, Y', strtotime($row['order_date'])); ?></span>
                            <small class="text-muted"><?php echo date('h:i A', strtotime($row['order_date'])); ?></small>
                        </td>
                        <td class="fw-semibold text-dark"><?php echo htmlspecialchars($row['food_name']); ?></td>
                        <td><span class="badge bg-light text-dark border">x<?php echo $row['quantity']; ?></span></td>
                        <td class="text-danger fw-bold">₱<?php echo number_format($row['total_amount'], 2); ?></td>
                        <td>
                            <?php 
                            $badge_class = 'bg-secondary';
                            if($status == 'Pending') $badge_class = 'bg-warning text-dark';
                            elseif($status == 'Preparing') $badge_class = 'bg-info text-white';
                            elseif($status == 'Served') $badge_class = 'bg-success text-white';
                            elseif($status == 'Cancelled') $badge_class = 'bg-danger text-white';
                            ?>
                            <span class="badge <?php echo $badge_class; ?> rounded-pill status-badge py-2 px-3">
                                <?php echo $status; ?>
                            </span>
                        </td>
                        <td>
                            <?php if($status == 'Pending'): ?>
                                <a href="cancel_order.php?id=<?php echo $row['id']; ?>" 
                                   class="btn btn-sm btn-outline-danger btn-cancel rounded-pill px-3" 
                                   onclick="return confirm('Sigurado ka nga i-cancel kini nga order?')">
                                    <i class="bi bi-x-circle"></i> Cancel
                                </a>
                            <?php else: ?>
                                <span class="text-muted small italic text-decoration-line-through">Locked</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php 
                        endwhile; 
                    else: 
                    ?>
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="opacity-50">
                                <i class="bi bi-inbox" style="font-size: 4rem;"></i>
                                <h5 class="mt-3">Wala pay orders nakita.</h5>
                            </div>
                            <a href="index.php" class="btn btn-danger mt-3 rounded-pill px-4">Order Now</a>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>