<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) { 
    header("Location: admin_login.php"); 
    exit(); 
}

include 'db_connect.php';

// --- MULTIPLE ADD IMAGE LOGIC ---
if (isset($_POST['add_image'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $category = $_POST['category']; // 'rooms' or 'menu'
    $target_dir = "uploads/gallery/" . $category . "/";
    
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    foreach ($_FILES['images']['name'] as $key => $val) {
        if (!empty($_FILES['images']['name'][$key])) {
            $original_name = $_FILES['images']['name'][$key];
            $tmp_name = $_FILES['images']['tmp_name'][$key];
            
            // Unique name para dili mag-overwrite
            $new_image_name = time() . "_" . $key . "_" . basename($original_name);
            $full_path = $target_dir . $new_image_name;

            if (move_uploaded_file($tmp_name, $full_path)) {
                $stmt = $conn->prepare("INSERT INTO gallery (title, image, category) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $title, $new_image_name, $category);
                $stmt->execute();
            }
        }
    }
    header("Location: manage_gallery.php?msg=Bulk Upload Successful");
    exit();
}

// --- DELETE IMAGE ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $res = $conn->query("SELECT image, category FROM gallery WHERE id = $id");
    if($row = $res->fetch_assoc()) {
        $file_path = "uploads/gallery/" . $row['category'] . "/" . $row['image'];
        if(file_exists($file_path)) {
            unlink($file_path);
        }
    }
    $conn->query("DELETE FROM gallery WHERE id = $id");
    header("Location: manage_gallery.php?deleted=1");
    exit();
}

$gallery_items = $conn->query("SELECT * FROM gallery ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Gallery | Hotel Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root { --sidebar-width: 260px; --primary-dark: #111; --accent-gold: #d4af37; --bg-light: #f4f7f6; }
        body { font-family: 'Poppins', sans-serif; margin: 0; background-color: var(--bg-light); display: flex; }

        /* --- UNIFIED SIDEBAR --- */
        .sidebar { width: var(--sidebar-width); height: 100vh; background: var(--primary-dark); color: #fff; position: fixed; overflow-y: auto; z-index: 1000; }
        .sidebar-header { padding: 30px 20px; text-align: center; background: #000; }
        .sidebar-header img { width: 60px; margin-bottom: 10px; }
        .sidebar-header h2 { font-size: 1rem; color: var(--accent-gold); margin: 0; text-transform: uppercase; letter-spacing: 2px; }
        .sidebar hr { border: 0.5px solid #333; margin: 10px 20px; }
        .sidebar p { padding: 15px 25px 5px; font-size: 0.7rem; color: #999; text-transform: uppercase; margin: 0; }
        .sidebar a { display: flex; align-items: center; padding: 12px 25px; color: #ccc; text-decoration: none; font-size: 0.85rem; transition: 0.3s; }
        .sidebar a i { margin-right: 15px; }
        .sidebar a:hover { background: rgba(212, 175, 55, 0.1); color: var(--accent-gold); }
        .sidebar a.active { background: var(--accent-gold); color: #000; font-weight: 600; }
        .logout-btn { color: #ff4d4d !important; margin-top: 20px; }

        /* --- CONTENT AREA --- */
        .main-content { margin-left: var(--sidebar-width); width: calc(100% - var(--sidebar-width)); padding: 30px; }
        header { background: #fff; padding: 20px 30px; margin: -30px -30px 30px -30px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center; }
        header h1 { font-size: 1.5rem; margin: 0; color: var(--primary-dark); }
        .admin-status { padding: 8px 15px; border-radius: 8px; color: var(--accent-gold); background: #111; font-size: 0.85rem; }

        /* --- GALLERY GRID --- */
        .gallery-card { border: none; border-radius: 15px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.05); transition: 0.3s; }
        .gallery-card:hover { transform: translateY(-5px); }
        .gallery-img-container { height: 200px; background: #222; position: relative; overflow: hidden; }
        .gallery-img { width: 100%; height: 100%; object-fit: cover; }
        .category-badge { 
            position: absolute; top: 10px; right: 10px; 
            background: rgba(0,0,0,0.7); color: var(--accent-gold); 
            padding: 4px 12px; border-radius: 20px; font-size: 0.7rem; font-weight: 600; text-transform: uppercase;
        }
        .btn-bulk { background: var(--primary-dark); color: var(--accent-gold); border: 1px solid var(--accent-gold); padding: 10px 20px; font-weight: 600; border-radius: 8px; transition: 0.3s; }
        .btn-bulk:hover { background: var(--accent-gold); color: #000; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header">
        <img src="assets/LOGO.png" alt="Logo">
        <h2>Hotel Admin</h2>
    </div>
    <hr>
    <a href="admin_dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <p>Site Settings</p>
    <a href="manage_site.php"><i class="bi bi-gear"></i> Site Settings</a>
    <hr>
    <p>Manage Content</p>
    <a href="manage_menu.php"><i class="bi bi-egg-fried"></i> Menu Items</a>
    <a href="manage_services.php"><i class="bi bi-door-open"></i> Services/Rooms</a>
    <a href="manage_chefs.php"><i class="bi bi-person-badge"></i> Our Chefs</a>
    <a href="manage_gallery.php" class="active"><i class="bi bi-images"></i> Gallery</a>
    <hr>
    <a href="logout.php" class="logout-btn"><i class="bi bi-box-arrow-left"></i> Logout</a>
</div>

<div class="main-content">
    <header>
        <h1>Photo Gallery</h1>
        <button class="btn-bulk" data-bs-toggle="modal" data-bs-target="#bulkUploadModal">
            <i class="bi bi-cloud-arrow-up-fill me-2"></i> Bulk Upload
        </button>
    </header>

    <?php if(isset($_GET['msg'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> <?php echo $_GET['msg']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <?php while($row = $gallery_items->fetch_assoc()): ?>
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="card gallery-card">
                <div class="gallery-img-container">
                    <span class="category-badge"><?php echo $row['category']; ?></span>
                    <img src="uploads/gallery/<?php echo $row['category']; ?>/<?php echo $row['image']; ?>" class="gallery-img">
                </div>
                <div class="card-body p-3">
                    <p class="mb-2 fw-bold text-truncate" title="<?php echo $row['title']; ?>">
                        <?php echo $row['title']; ?>
                    </p>
                    <a href="manage_gallery.php?delete=<?php echo $row['id']; ?>" 
                       class="btn btn-outline-danger btn-sm w-100" 
                       onclick="return confirm('Sigurado ka nga papason ni nimo?')">
                        <i class="bi bi-trash me-1"></i> Delete Photo
                    </a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<div class="modal fade" id="bulkUploadModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form action="" method="POST" enctype="multipart/form-data" class="modal-content border-0 shadow">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title"><i class="bi bi-images me-2"></i>Multiple Upload</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-bold">Group Title</label>
                    <input type="text" name="title" class="form-control" placeholder="e.g. Deluxe Room Interior" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Category Folder</label>
                    <select name="category" class="form-select" required>
                        <option value="rooms">Rooms Gallery</option>
                        <option value="menu">Menu/Food Gallery</option>
                        <option value="events">Events/Hall Gallery</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold">Select Photos</label>
                    <input type="file" name="images[]" class="form-control" accept="image/*" multiple required>
                    <div class="form-text mt-2">Puhon, i-hold ang <b>Ctrl</b> para makapili og daghan images dungan.</div>
                </div>
                <button type="submit" name="add_image" class="btn btn-dark w-100 py-2 fw-bold" style="background: var(--accent-gold); color: #000; border:none;">
                    UPLOAD NOW
                </button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>