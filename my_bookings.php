<?php
include 'db_connect.php';
session_start();

// 1. Siguraduhon nga naka-login
if(!isset($_SESSION['user_id'])){
    header("Location: user_login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username']; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #080808; 
            background-image: radial-gradient(circle at 50% 50%, #1a0505 0%, #000000 100%);
            font-family: 'Poppins', sans-serif;
            color: white;
            min-height: 100vh;
        }
        .booking-card {
            border: 1px solid rgba(220, 53, 69, 0.3);
            border-radius: 25px;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
        }
        .card-header-red {
            background: linear-gradient(45deg, #dc3545, #8a1622);
            color: white;
            padding: 25px;
            border-bottom: none;
        }
        .table { color: #e0e0e0 !important; margin-bottom: 0; }
        .table thead th {
            background-color: rgba(220, 53, 69, 0.1);
            color: #ff4d5e;
            font-weight: 700;
            text-transform: uppercase;
            border: none;
            padding: 15px;
            font-size: 0.85rem;
        }
        .table tbody tr { border-bottom: 1px solid rgba(255, 255, 255, 0.05); transition: 0.3s; }
        .table tbody tr:hover { background-color: rgba(220, 53, 69, 0.05) !important; }
        .status-badge { font-weight: 700; border-radius: 12px; padding: 8px 15px !important; font-size: 0.75rem; }
        
        /* Custom Colors for Shift */
        .text-day { color: #ffc107; } /* Gold/Yellow */
        .text-night { color: #0dcaf0; } /* Cyan/Blue */
        
        .duration-info { font-size: 0.8rem; color: #aaa; }
        .btn-red {
            background: #dc3545; color: white; border-radius: 15px;
            font-weight: 700; padding: 12px 25px; border: none; transition: 0.4s;
        }
        .btn-red:hover { background: #ff2e43; box-shadow: 0 0 20px rgba(220, 53, 69, 0.6); transform: translateY(-2px); }
        .btn-logout { border: 2px solid #444; color: #bbb; border-radius: 15px; font-weight: 600; padding: 12px 25px; transition: 0.3s; }
        .btn-logout:hover { border-color: #dc3545; color: #dc3545; background: transparent; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="user-welcome d-flex justify-content-between align-items-end mb-4">
        <div>
            <span class="badge bg-danger mb-2">My Personal Dashboard</span>
            <h3 class="fw-bold">Kumusta, <?php echo htmlspecialchars($username); ?>!</h3>
            <p class="text-secondary mb-0">Ania ang imong kaugalingong mga booking records.</p>
        </div>
        <div class="text-end">
            <i class="fas fa-user-shield fa-3x text-danger opacity-50"></i>
        </div>
    </div>

    <div class="card booking-card">
        <div class="card-header-red d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold"><i class="fas fa-fingerprint me-2"></i> PRIVATE BOOKING LOGS</h5>
            <div class="small opacity-75">User: <?php echo htmlspecialchars($username); ?></div>
        </div>
        
        <div class="card-body p-0"> 
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4">Date</th>
                            <th>Category</th>
                            <th>Shift & Duration</th> 
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // SQL query to fetch booking details
                        $query = "SELECT b.booking_date, b.category, b.status, b.shift, b.duration 
                                  FROM bookings b
                                  WHERE b.user_id = ? 
                                  ORDER BY b.booking_date DESC";

                        $stmt = $conn->prepare($query);
                        $stmt->bind_param("i", $user_id);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        if($result->num_rows > 0):
                            while($row = $result->fetch_assoc()):
                                $st = $row['status'];
                                $shift = $row['shift'];
                                
                                // Logic for Shift Icon (Day vs Night)
                                $is_night = (stripos($shift, 'Night') !== false);
                                $shift_icon = $is_night ? 'fa-moon text-night' : 'fa-sun text-day';
                                
                                // Badge Logic
                                $badge_class = 'bg-secondary'; 
                                $status_icon = 'fa-clock';
                                if($st == 'Confirmed') { $badge_class = 'bg-success'; $status_icon = 'fa-check-double'; }
                                if($st == 'Pending') { $badge_class = 'bg-warning text-dark'; $status_icon = 'fa-hourglass-half'; }
                                if($st == 'Cancelled') { $badge_class = 'bg-danger'; $status_icon = 'fa-ban'; }
                        ?>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-white"><?php echo date('M d, Y', strtotime($row['booking_date'])); ?></div>
                                <div class="small text-muted"><?php echo date('h:i A', strtotime($row['booking_date'])); ?></div>
                            </td>
                            <td>
                                <span class="text-info"><i class="fas fa-bookmark me-2 small"></i><?php echo htmlspecialchars($row['category']); ?></span>
                            </td>
                            <td>
                                <div class="fw-bold">
                                    <i class="fas <?php echo $shift_icon; ?> me-1"></i> 
                                    <?php echo htmlspecialchars($shift); ?>
                                </div>
                                <div class="duration-info">
                                    <i class="fas fa-history me-1"></i> 
                                    <?php echo ($row['duration'] == 'Whole Session') ? 'Full Day' : $row['duration'] . ' Hours Stay'; ?>
                                </div>
                            </td>
                            <td class="text-center pe-4">
                                <span class="badge <?php echo $badge_class; ?> status-badge shadow-sm">
                                    <i class="fas <?php echo $status_icon; ?> me-2"></i><?php echo strtoupper($st); ?>
                                </span>
                            </td>
                        </tr>
                        <?php 
                            endwhile;
                        else:
                            echo "<tr><td colspan='4' class='text-center py-5 text-muted'>Wala pa kay gi-book niini nga account.</td></tr>";
                        endif;
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer bg-transparent border-0 p-4 d-flex justify-content-between">
            <a href="index.php" class="btn btn-red shadow-sm">
                <i class="fas fa-plus me-2"></i> NEW BOOKING
            </a>
            <a href="logout.php" class="btn btn-logout">
                <i class="fas fa-power-off me-2"></i> SIGNOUT
            </a>
        </div>
    </div>
</div>

</body>
</html>