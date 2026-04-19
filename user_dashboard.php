<?php
include 'db_connect.php';
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: user_login.php");
    exit();
}

$category = isset($_GET['cat']) ? $_GET['cat'] : 'Solo';
$today = date('Y-m-d');

$month = isset($_GET['month']) ? $_GET['month'] : date('m');
$year = isset($_GET['year']) ? $_GET['year'] : 2026; 

$current_shift = isset($_GET['shift']) ? $_GET['shift'] : 'Day';
$current_duration = isset($_GET['duration']) ? $_GET['duration'] : '1';

$booked_dates = [];
$stmt = $conn->prepare("SELECT booking_date FROM bookings WHERE category = ? AND status = 'Confirmed' AND MONTH(booking_date) = ? AND YEAR(booking_date) = ?");
$stmt->bind_param("ssi", $category, $month, $year);
$stmt->execute();
$res = $stmt->get_result();
while($row = $res->fetch_assoc()){
    $booked_dates[] = $row['booking_date'];
}

$monthName = date("F", mktime(0, 0, 0, $month, 10));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #0b0b0b; color: #fff; font-family: 'Poppins', sans-serif; }
        
        /* SIDEBAR CARD */
        .sidebar-card { background: #ffffff; border: none; border-radius: 20px; color: #333; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        
        /* CALENDAR CARD: Himoon natong Puti ang tibuok card */
        .calendar-card { background: #ffffff !important; border: none; border-radius: 20px; color: #333; box-shadow: 0 10px 30px rgba(0,0,0,0.5); overflow: hidden; }
        
        /* HEADER: Puti ang background, Itom ang text */
        .calendar-header-white { background: #ffffff !important; border-bottom: 1px solid #eee !important; } 

        /* TABLE HEADERS (Sun, Mon, etc.) */
        .calendar-table th { background: #f8f9fa; color: #333; border: none; padding: 15px; font-size: 0.8rem; text-transform: uppercase; }
        
        /* DAY CELLS */
        .day-cell { height: 110px; border: 1px solid #f0f0f0 !important; transition: transform 0.2s; position: relative; vertical-align: middle; }
        .date-num { font-weight: 700; font-size: 1.2rem; margin-bottom: 5px; }
        
        /* TEXT COLORS BASED ON DAYS (Mon-Fri White, Sat Blue, Sun Red) */
        /* Note: Tungod kay white na atong BG, dili pwede puti ang text sa Mon-Fri kay dili makita. 
           So, himoon nato silang Dark/Gray para makita sa white background. */
        .text-monday-friday { color: #333 !important; } 
        .text-saturday { color: #007bff !important; } 
        .text-sunday { color: #dc3545 !important; }   

        /* BOOKED & PAST CLASSES */
        .bg-booked { background: linear-gradient(145deg, #ff1f1f, #8b0000) !important; color: white !important; }
        .bg-available { background: #ffffff !important; } 
        .bg-past { background-color: #f1f1f1 !important; color: #bbb !important; }
        
        /* BUTTONS */
        .btn-book { font-size: 11px; padding: 5px 12px; border-radius: 30px; background: #000; color: #fff; font-weight: bold; border: none; }
        .btn-book:hover { background: #333; color: #fff; }
        .form-select-custom { background-color: #f8f9fa; color: #333; border: 1px solid #ddd; border-radius: 10px; }
        .status-tag { font-size: 9px; font-weight: 800; color: #fff; }
    </style>
</head>
<body>

<div class="container mt-5 pb-5">
    <div class="row g-4">
        <div class="col-md-3">
            <div class="sidebar-card p-4 shadow">
                <h5 class="fw-bold text-danger mb-1"><i class="bi bi-person-circle me-2"></i><?php echo $_SESSION['username']; ?></h5>
                <p class="text-secondary small">Category: <span class="badge bg-danger"><?php echo $category; ?></span></p>
                <hr>
                
                <form action="" method="GET" id="bookingForm">
                    <input type="hidden" name="cat" value="<?php echo $category; ?>">
                    <div class="mb-3">
                        <label class="small text-secondary fw-bold mb-1">SELECT YEAR</label>
                        <select name="year" class="form-select form-select-custom" onchange="this.form.submit()">
                            <?php for ($y = 2026; $y <= 2030; $y++) { $sel = ($y == $year) ? "selected" : ""; echo "<option value='$y' $sel>$y</option>"; } ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="small text-secondary fw-bold mb-1">SELECT MONTH</label>
                        <select name="month" class="form-select form-select-custom" onchange="this.form.submit()">
                            <?php for ($m = 1; $m <= 12; $m++) { $m_v = sprintf("%02d", $m); $m_n = date("F", mktime(0,0,0,$m,10)); $sel = ($m_v == $month) ? "selected" : ""; echo "<option value='$m_v' $sel>$m_n</option>"; } ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="small text-secondary fw-bold mb-1">SELECT SHIFT</label>
                        <select name="shift" id="shift" class="form-select form-select-custom" onchange="updateBookingLinks()">
                            <option value="Day" <?php echo ($current_shift == 'Day') ? 'selected' : '' ?>>Day (Whole Day)</option>
                            <option value="Day-Hours" <?php echo ($current_shift == 'Day-Hours') ? 'selected' : '' ?>>Day (Per Hour)</option>
                            <option value="Night" <?php echo ($current_shift == 'Night') ? 'selected' : '' ?>>Night (Whole Night)</option>
                            <option value="Night-Hours" <?php echo ($current_shift == 'Night-Hours') ? 'selected' : '' ?>>Night (Per Hour)</option>
                        </select>
                    </div>
                    <div id="hours_div" class="mb-4" style="display: none;">
                        <label class="small text-secondary fw-bold mb-1">NUMBER OF HOURS</label>
                        <select name="duration" id="duration" class="form-select form-select-custom" onchange="updateBookingLinks()">
                            <?php for($h=1; $h<=12; $h++): ?>
                                <option value="<?php echo $h; ?>" <?php echo ($current_duration == $h) ? 'selected' : '' ?>><?php echo $h; ?> Hours</option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </form>

                <div class="d-grid gap-2">
                    <a href="my_bookings.php" class="btn btn-dark btn-sm rounded-pill">Booking History</a>
                    <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill">Sign Out</a>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <div class="card calendar-card shadow">
                <div class="card-header calendar-header-white py-4 d-flex justify-content-between align-items-center">
                    <h3 class="fw-bold mb-0 text-dark"><?php echo $monthName . " " . $year; ?></h3>
                </div>
                
                <div class="card-body p-0"> <table class="table mb-0 calendar-table" style="table-layout: fixed;">
                        <thead class="text-center">
                            <tr>
                                <th class="text-sunday">Sun</th>
                                <th>Mon</th>
                                <th>Tue</th>
                                <th>Wed</th>
                                <th>Thu</th>
                                <th>Fri</th>
                                <th class="text-saturday">Sat</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $first_day = date('w', strtotime("$year-$month-01"));
                            $days_in_month = date('t', strtotime("$year-$month-01"));
                            
                            echo "<tr>";
                            for($x=0; $x<$first_day; $x++){ echo "<td class='bg-past'></td>"; }

                            for($d=1; $d<=$days_in_month; $d++){
                                $day_of_week = ($first_day + $d - 1) % 7;
                                if($day_of_week == 0 && $d > 1){ echo "</tr><tr>"; }
                                
                                $current_date = "$year-$month-" . sprintf("%02d", $d);
                                $is_booked = in_array($current_date, $booked_dates);
                                
                                // Color logic
                                if($day_of_week == 0) { $day_color = "text-sunday"; }
                                elseif($day_of_week == 6) { $day_color = "text-saturday"; }
                                else { $day_color = "text-monday-friday"; }

                                $class = ""; $content = "";
                                if($is_booked){
                                    $class = "bg-booked";
                                    $content = "<span class='status-tag'>OCCUPIED</span>";
                                } elseif ($current_date < $today) {
                                    $class = "bg-past";
                                } else {
                                    $class = "bg-available";
                                    $content = "<a href='#' data-date='$current_date' class='btn-book btn-book-link text-decoration-none'>BOOK</a>";
                                }

                                echo "<td class='day-cell text-center $class $day_color'>
                                        <div class='date-num'>$d</div>
                                        $content
                                      </td>";
                            }
                            
                            $last_cell_count = ($first_day + $days_in_month) % 7;
                            if($last_cell_count > 0){
                                for($i=0; $i<(7-$last_cell_count); $i++){ echo "<td class='bg-past'></td>"; }
                            }
                            echo "</tr>";
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function updateBookingLinks() {
    var shift = document.getElementById("shift").value;
    var duration = document.getElementById("duration").value;
    var hoursDiv = document.getElementById("hours_div");
    var category = "<?php echo $category; ?>";

    if (shift.includes("Hours")) {
        hoursDiv.style.display = "block";
    } else {
        hoursDiv.style.display = "none";
        duration = "Whole Session"; 
    }

    var bookButtons = document.querySelectorAll(".btn-book-link");
    bookButtons.forEach(function(btn) {
        var date = btn.getAttribute("data-date");
        btn.href = "confirm_book.php?date=" + date + "&cat=" + category + "&shift=" + shift + "&duration=" + duration;
    });
}
window.onload = updateBookingLinks;
</script>

</body>
</html>