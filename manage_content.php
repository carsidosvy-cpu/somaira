<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['admin_logged_in'])) { header("Location: admin_login.php"); exit(); }

$type = $_GET['type'] ?? 'menu_items';
$title_display = ucfirst(str_replace('_', ' ', $type));

// --- 1. UPLOAD / ADD LOGIC ---
if (isset($_POST['add_item'])) {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $price = $_POST['price'] ?? 0;
    
    // File Upload Handling
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) { mkdir($target_dir, 0777, true); } // Create folder if not exists
    
    $file_name = time() . '_' . basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $file_name;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        $sql = "INSERT INTO site_contents (type, title, description, price, image_path) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $type, $title, $desc, $price, $target_file);
        $stmt->execute();
        $msg = "Item added successfully!";
    }
}

// --- 2. DELETE LOGIC ---
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    // Delete the file first
    $res = $conn->query("SELECT image_path FROM site_contents WHERE id = $id");
    $row = $res->fetch_assoc();
    if (file_exists($row['image_path'])) { unlink($row['image_path']); }
    
    $conn->query("DELETE FROM site_contents WHERE id = $id");
    header("Location: manage_content.php?type=$type");
}

// --- 3. FETCH DATA ---
$items = $conn->query("SELECT * FROM site_contents WHERE type = '$type' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage <?php echo $title_display; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow-sm p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Manage <?php echo $title_display; ?></h2>
            <div>
                <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#addModal">
                    <i class="bi bi-plus-circle"></i> Add New
                </button>
                <a href="admin_dashboard.php" class="btn btn-outline-secondary">Back</a>
            </div>
        </div>

        <?php if(isset($msg)) echo "<div class='alert alert-success'>$msg</div>"; ?>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Image</th>
                        <th>Details</th>
                        <th>Price/Info</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $items->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <img src="<?php echo $row['image_path']; ?>" style="width: 80px; height: 60px; object-fit: cover; border-radius: 5px;">
                        </td>
                        <td>
                            <strong><?php echo $row['title']; ?></strong><br>
                            <small class="text-muted"><?php echo substr($row['description'], 0, 50); ?>...</small>
                        </td>
                        <td>₱<?php echo number_format($row['price'], 2); ?></td>
                        <td>
                            <a href="manage_content.php?type=<?php echo $type; ?>&delete=<?php echo $row['id']; ?>" 
                               class="btn btn-sm btn-danger" onclick="return confirm('Sure na ka?')">
                               <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" enctype="multipart/form-data">
            <div class="modal-header">
                <h5 class="modal-title">Add New <?php echo $title_display; ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label>Title / Name</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>
                <?php if($type == 'menu_items' || $type == 'rooms'): ?>
                <div class="mb-3">
                    <label>Price (Optional)</label>
                    <input type="number" step="0.01" name="price" class="form-control">
                </div>
                <?php endif; ?>
                <div class="mb-3">
                    <label>Upload Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" name="add_item" class="btn btn-success w-100">Upload & Save</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>