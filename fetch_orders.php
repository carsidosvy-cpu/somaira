<?php
include 'db_connect.php'; 

$query = "SELECT o.*, u.fullname, u.user_type, m.image, m.category 
          FROM orders o 
          LEFT JOIN food_users u ON o.user_id = u.id 
          LEFT JOIN menu m ON o.food_name = m.name
          ORDER BY o.order_date DESC";

$all_orders = $conn->query($query);

if ($all_orders && $all_orders->num_rows > 0) {
    while($row = $all_orders->fetch_assoc()): 
        $img_src = (!empty($row['image']) && file_exists('uploads/'.$row['image'])) ? 'uploads/'.$row['image'] : 'assets/img/menu/default.png';
        
        // Logic para Food ug Drinks lang
        $cat = strtolower($row['category'] ?? '');
        $display_cat = (strpos($cat, 'drink') !== false || strpos($cat, 'beverage') !== false) ? 'Drinks' : 'Food';

        $s = $row['status'];
        $badge_class = 'bg-secondary';
        if($s == 'Pending') $badge_class = 'bg-warning text-dark';
        if($s == 'Confirmed') $badge_class = 'bg-success';
        if($s == 'Cancelled') $badge_class = 'bg-danger';
    ?>
    <tr>
        <td>
            <img src="<?php echo $img_src; ?>" class="order-img" alt="food">
        </td>
        <td>
            <div class="fw-bold"><?php echo htmlspecialchars($row['food_name']); ?></div>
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
            <span class="badge <?php echo $badge_class; ?> rounded-pill status-badge"><?php echo $s; ?></span>
        </td>
        <td class="text-center">
            <div class="d-flex gap-1 justify-content-center">
                <?php if($row['status'] == 'Pending'): ?>
                    <a href="?action=confirm&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-success" title="Confirm Order">
                        <i class="bi bi-check-circle"></i>
                    </a>
                    <a href="?action=cancel&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning text-white" title="Cancel Order">
                        <i class="bi bi-dash-circle"></i>
                    </a>
                <?php endif; ?>
                <a href="?action=delete&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Siguro ka paphaon ni?')" title="Delete">
                    <i class="bi bi-trash3"></i>
                </a>
            </div>
        </td>
    </tr>
    <?php endwhile; 
} else {
    echo "<tr><td colspan='7' class='text-center py-5 text-muted'>No orders found today.</td></tr>";
}
?>