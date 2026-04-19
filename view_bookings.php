<?php
include 'db_connect.php';
session_start();

// 1. HANDLE STATUS UPDATE (Confirm)
if(isset($_GET['action']) && $_GET['action'] == 'confirm'){
    $id = intval($_GET['id']);
    $update = $conn->query("UPDATE bookings SET status = 'Confirmed' WHERE id = $id");
    if($update){
        echo "<script>alert('Booking has been Confirmed!'); window.location.href='view_bookings.php';</script>";
    }
}

// 2. HANDLE DELETE
if(isset($_GET['action']) && $_GET['action'] == 'delete'){
    $id = intval($_GET['id']);
    $delete = $conn->query("DELETE FROM bookings WHERE id = $id");
    if($delete){
        echo "<script>alert('Booking Deleted.'); window.location.href='view_bookings.php';</script>";
    }
}

// --- CATEGORY COUNTERS ---
$cat_counts = [];
$categories = ['Solo', 'Double', 'Family', 'Barkadahan', 'Convention Hall'];

foreach ($categories as $cat) {
    $res = $conn->query("SELECT COUNT(id) as total FROM bookings WHERE category = '$cat'");
    $row = $res->fetch_assoc();
    $cat_counts[$cat] = $row['total'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Bookings | Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background: #f8f9fa; color: #333; font-family: 'Poppins', sans-serif; padding: 20px; }
        .cat-card { background: #1a1a1a; border: none; border-radius: 15px; padding: 20px; transition: 0.3s; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .cat-card:hover { transform: translateY(-5px); background: #000; }
        .cat-num { font-size: 1.8rem; font-weight: 800; color: #ffc107; }
        .cat-label { font-size: 0.75rem; text-transform: uppercase; color: #aaa; letter-spacing: 1px; font-weight: 600; }
        .main-card { background: #fff; border-radius: 20px; color: #333; padding: 30px; box-shadow: 0 10px 40px rgba(0,0,0,0.05); border: 1px solid #eee; }
        .table thead th { background: #1a1a1a; color: #ffc107; border: none; text-transform: uppercase; font-size: 0.75rem; padding: 18px; letter-spacing: 1px; }
        .shift-badge { font-size: 0.7rem; font-weight: 700; padding: 5px 10px; border-radius: 8px; text-transform: uppercase; }
        .day-bg { background: rgba(255, 193, 7, 0.15); color: #856404; }
        .night-bg { background: rgba(13, 110, 253, 0.15); color: #084298; }
        .btn-confirm { background-color: #ffc107; color: #000; border: none; padding: 8px 18px; border-radius: 10px; font-weight: 700; text-decoration: none; font-size: 0.8rem; transition: 0.3s; }
        .btn-confirm:hover { background-color: #000; color: #ffc107; }
        .btn-delete { color: #dc3545; background: rgba(220, 53, 69, 0.08); padding: 10px 14px; border-radius: 10px; text-decoration: none; transition: 0.3s; }
        .btn-delete:hover { background: #dc3545; color: #fff; }
    </style>
</head>
<body>

<div class="container-fluid">
    
    <div class="row g-3 mb-5">
        <div class="col-12">
            <h5 class="fw-bold text-dark mb-3"><i class="bi bi-pie-chart-fill me-2 text-warning"></i> Booking Statistics</h5>
        </div>
        <?php foreach ($cat_counts as $name => $count): ?>
        <div class="col">
            <div class="cat-card text-center">
                <div class="cat-label"><?php echo $name; ?></div>
                <div class="cat-num"><?php echo $count; ?></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="main-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="mb-1 fw-bold text-dark">Customer Reservation List</h3>
                <p class="text-muted small mb-0">Monitor schedules, shifts, and duration.</p>
            </div>
            <a href="admin_dashboard.php" class="btn btn-dark rounded-pill px-4 fw-bold shadow-sm">
                <i class="bi bi-arrow-left-short me-1"></i> Back
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th class="text-center" style="border-top-left-radius: 15px;">#</th>
                        <th>Customer Details</th>
                        <th>Category</th>
                        <th>Shift & Duration</th> <th>Target Date</th>
                        <th>Status</th>
                        <th class="text-center" style="border-top-right-radius: 15px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    $sql = "SELECT b.*, u.fullname FROM bookings b 
                            INNER JOIN users u ON b.user_id = u.id 
                            ORDER BY b.booking_date DESC";
                    $res = $conn->query($sql);
                    
                    if($res && $res->num_rows > 0):
                        while($row = $res->fetch_assoc()):
                            $is_night = (strpos($row['shift'], 'Night') !== false);
                            $shift_class = $is_night ? 'night-bg' : 'day-bg';
                            $shift_icon = $is_night ? 'bi-moon-stars-fill' : 'bi-sun-fill';
                    ?>
                    <tr>
                        <td class="text-center fw-bold text-muted"><?php echo $i++; ?></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-dark text-warning d-flex justify-content-center align-items-center me-3" style="width: 35px; height: 35px; font-weight: bold; font-size: 0.8rem;">
                                    <?php echo strtoupper(substr($row['fullname'], 0, 1)); ?>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark" style="font-size: 0.9rem;"><?php echo htmlspecialchars($row['fullname']); ?></div>
                                    <small class="text-muted" style="font-size: 0.7rem;">ID: #<?php echo $row['user_id']; ?></small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border shadow-sm" style="font-size: 0.65rem;">
                                <?php echo $row['category']; ?>
                            </span>
                        </td>
                        
                        <td>
                            <div class="shift-badge <?php echo $shift_class; ?> d-inline-block mb-1">
                                <i class="bi <?php echo $shift_icon; ?> me-1"></i> <?php echo $row['shift']; ?>
                            </div>
                            <div class="small fw-bold text-muted">
                                <i class="bi bi-clock me-1"></i> <?php echo ($row['duration'] == 'Whole Session') ? 'Full' : $row['duration'] . ' hrs'; ?>
                            </div>
                        </td>

                        <td>
                            <div class="fw-bold text-dark" style="font-size: 0.85rem;">
                                <?php echo date('M d, Y', strtotime($row['booking_date'])); ?>
                            </div>
                        </td>
                        <td>
                            <?php if($row['status'] == 'Confirmed'): ?>
                                <span class="badge bg-success rounded-pill px-2 py-1 shadow-sm" style="font-size: 0.65rem;">Confirmed</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark rounded-pill px-2 py-1 shadow-sm" style="font-size: 0.65rem;">Pending</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <?php if($row['status'] == 'Pending'): ?>
                                    <a href="view_bookings.php?action=confirm&id=<?php echo $row['id']; ?>" 
                                       class="btn-confirm shadow-sm" onclick="return confirm('Confirm ni nimo?')">
                                        Confirm
                                    </a>
                                <?php endif; ?>
                                <a href="view_bookings.php?action=delete&id=<?php echo $row['id']; ?>" 
                                   class="btn-delete shadow-sm" onclick="return confirm('Delete ni nimo?')">
                                    <i class="bi bi-trash3-fill"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; else: ?>
                    <tr><td colspan="7" class="text-center py-5 text-muted">No reservations found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>