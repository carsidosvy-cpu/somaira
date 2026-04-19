<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) { 
    header("Location: admin_login.php"); 
    exit(); 
}

include 'db_connect.php';

// --- HANDLE ADD CHEF ---
if (isset($_POST['add_chef'])) {
    $name = $_POST['name'];
    $position = $_POST['position'];
    
    // Image Upload Logic
    $target_dir = "uploads/";
    $image_name = time() . "_" . basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $image_name;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        $conn->query("INSERT INTO chefs (name, position, image) VALUES ('$name', '$position', '$image_name')");
        header("Location: manage_chefs.php?success=Chef Added");
    }
}

// --- HANDLE DELETE CHEF ---
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    // Delete image file first
    $res = $conn->query("SELECT image FROM chefs WHERE id = $id");
    $row = $res->fetch_assoc();
    unlink("uploads/" . $row['image']);
    
    $conn->query("DELETE FROM chefs WHERE id = $id");
    header("Location: manage_chefs.php?success=Chef Deleted");
}

$chefs = $conn->query("SELECT * FROM chefs ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Chefs | Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root { --sidebar-width: 260px; --accent-gold: #d4af37; --primary-dark: #111; }
        body { font-family: 'Poppins', sans-serif; background: #f4f7f6; display: flex; }
        
        /* Sidebar Styles (Parehas sa imong Dashboard) */
        .sidebar { width: var(--sidebar-width); height: 100vh; background: var(--primary-dark); color: #fff; position: fixed; padding: 0; }
        .sidebar-header { padding: 30px 20px; text-align: center; background: #000; }
        .sidebar a { display: flex; align-items: center; padding: 12px 25px; color: #ccc; text-decoration: none; transition: 0.3s; font-size: 0.85rem; }
        .sidebar a:hover { color: var(--accent-gold); background: rgba(212, 175, 55, 0.1); }
        .sidebar a.active { background: var(--accent-gold); color: #000; font-weight: 600; }
        .sidebar p { padding: 15px 25px 5px; font-size: 0.7rem; color: #999; text-transform: uppercase; margin: 0; }

        .main-content { margin-left: var(--sidebar-width); width: calc(100% - var(--sidebar-width)); padding: 40px; }
        .chef-card { background: white; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); overflow: hidden; height: 100%; }
        .chef-img { width: 100%; height: 200px; object-fit: cover; }
        .btn-gold { background: var(--accent-gold); color: black; font-weight: 600; border: none; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header">
        <h2 style="font-size: 1rem; color: var(--accent-gold); letter-spacing: 2px;">HOTEL ADMIN</h2>
    </div>
    <p>Main</p>
    <a href="admin_dashboard.php"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
    <p>Manage Content</p>
    <a href="manage_menu.php"><i class="bi bi-egg-fried me-2"></i> Menu Items</a>
    <a href="manage_chefs.php" class="active"><i class="bi bi-person-badge me-2"></i> Our Chefs</a>
    <a href="logout.php" style="color: #ff4d4d;"><i class="bi bi-box-arrow-left me-2"></i> Logout</a>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-person-badge"></i> Manage Culinary Team</h2>
        <button class="btn btn-gold" data-bs-toggle="modal" data-bs-target="#addChefModal">
            <i class="bi bi-plus-lg"></i> Add New Chef
        </button>
    </div>

    <?php if(isset($_GET['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo $_GET['success']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <?php while($row = $chefs->fetch_assoc()): ?>
        <div class="col-md-3">
            <div class="chef-card">
                <img src="uploads/<?php echo $row['image']; ?>" class="chef-img" alt="Chef">
                <div class="p-3 text-center">
                    <h5 class="mb-0 fw-bold"><?php echo $row['name']; ?></h5>
                    <p class="text-muted small"><?php echo $row['position']; ?></p>
                    <a href="manage_chefs.php?delete=<?php echo $row['id']; ?>" 
                       class="btn btn-sm btn-outline-danger w-100" 
                       onclick="return confirm('Sigurado ka i-remove ni nimo nga chef?')">
                        <i class="bi bi-trash"></i> Remove Chef
                    </a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<div class="modal fade" id="addChefModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Professional Chef</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" required placeholder="e.g. Chef Radjie Ventura">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Position</label>
                        <input type="text" name="position" class="form-control" required placeholder="e.g. Executive Chef">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Chef Image</label>
                        <input type="file" name="image" class="form-control" required accept="image/*">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="add_chef" class="btn btn-gold w-100">Save Chef Profile</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>