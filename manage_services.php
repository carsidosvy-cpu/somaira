<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) { 
    header("Location: admin_login.php"); 
    exit(); 
}

include 'db_connect.php'; 

// --- HANDLING ACTIONS ---

// 1. Delete Service
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $res = $conn->query("SELECT image FROM services WHERE id = $id");
    $row = $res->fetch_assoc();
    if ($row && !empty($row['image'])) {
        @unlink("uploads/services/" . $row['image']);
    }
    $conn->query("DELETE FROM services WHERE id = $id");
    header("Location: manage_services.php");
    exit();
}

// 2. Add or Update Service
if (isset($_POST['save_service'])) {
    $id = $_POST['service_id'];
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $category = $_POST['category'];
    $price = $_POST['price'];
    $extend_price = $_POST['extend_price'];
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $target_dir = "uploads/services/";
    if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }

    $image = "";
    if (!empty($_FILES["image"]["name"])) {
        $image = time() . "_" . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_dir . $image);
    }

    if ($id == "") {
        // INSERT NEW
        $stmt = $conn->prepare("INSERT INTO services (title, category, price, extend_price, description, image) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssddss", $title, $category, $price, $extend_price, $description, $image);
    } else {
        // UPDATE EXISTING
        if (!empty($image)) {
            $stmt = $conn->prepare("UPDATE services SET title=?, category=?, price=?, extend_price=?, description=?, image=? WHERE id=?");
            $stmt->bind_param("ssddssi", $title, $category, $price, $extend_price, $description, $image, $id);
        } else {
            $stmt = $conn->prepare("UPDATE services SET title=?, category=?, price=?, extend_price=?, description=? WHERE id=?");
            $stmt->bind_param("ssddsi", $title, $category, $price, $extend_price, $description, $id);
        }
    }
    
    $stmt->execute();
    header("Location: manage_services.php?msg=success");
    exit();
}

$services = $conn->query("SELECT * FROM services ORDER BY category ASC, title ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Services | Hotel Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        :root { --sidebar-width: 260px; --primary-dark: #111; --accent-gold: #d4af37; --bg-light: #f4f7f6; }
        body { font-family: 'Poppins', sans-serif; margin: 0; background-color: var(--bg-light); display: flex; }

        /* --- UNIFIED SIDEBAR --- */
        .sidebar { width: var(--sidebar-width); height: 100vh; background: var(--primary-dark); color: #fff; position: fixed; overflow-y: auto; }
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

        /* --- UNIFIED HEADER --- */
        .main-content { margin-left: var(--sidebar-width); width: calc(100% - var(--sidebar-width)); padding: 30px; }
        header { background: #fff; padding: 20px 30px; margin: -30px -30px 30px -30px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center; }
        header h1 { font-size: 1.5rem; margin: 0; color: var(--primary-dark); }
        .admin-status { padding: 8px 15px; border-radius: 8px; color: var(--accent-gold); background: #111; font-size: 0.85rem; }

        /* --- CARDS & FORMS --- */
        .card { background: #fff; padding: 25px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); margin-bottom: 30px; }
        .card h3 { margin-top: 0; color: var(--primary-dark); border-bottom: 2px solid var(--accent-gold); display: inline-block; padding-bottom: 5px; margin-bottom: 20px; }
        
        form { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; }
        input, select, textarea { padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-family: 'Poppins'; }
        .btn-gold { background: var(--primary-dark); color: var(--accent-gold); border: none; padding: 12px; cursor: pointer; border-radius: 8px; font-weight: 600; transition: 0.3s; }
        .btn-gold:hover { background: #000; transform: translateY(-2px); }
        
        /* --- TABLE --- */
        table { width: 100%; border-collapse: collapse; }
        table th { background: #f8f9fa; padding: 15px; text-align: left; color: #555; font-size: 0.9rem; }
        table td { padding: 15px; border-bottom: 1px solid #eee; vertical-align: middle; }
        .img-preview { width: 70px; height: 50px; object-fit: cover; border-radius: 8px; background: #eee; }
        .action-btns i { font-size: 1.2rem; cursor: pointer; margin: 0 5px; }
        .btn-edit { color: #2196F3; }
        .btn-delete { color: #ff4d4d; }

        /* --- MODAL --- */
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); backdrop-filter: blur(3px); }
        .modal-content { background: #fff; margin: 5% auto; padding: 30px; width: 45%; border-radius: 15px; animation: slideDown 0.3s ease; }
        @keyframes slideDown { from { transform: translateY(-50px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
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
    <a href="manage_services.php" class="active"><i class="bi bi-door-open"></i> Services/Rooms</a>
    <a href="manage_chefs.php"><i class="bi bi-person-badge"></i> Our Chefs</a>
    <a href="manage_gallery.php"><i class="bi bi-images"></i> Gallery</a>
    
    <hr>
    
    <p>Reports</p>
    <a href="view_bookings.php"><i class="bi bi-calendar-check"></i> Bookings</a>
    <a href="view_orders.php"><i class="bi bi-cart"></i> Orders</a>

    <hr>
    <a href="logout.php" class="logout-btn"><i class="bi bi-box-arrow-left"></i> Logout</a>
</div>

<div class="main-content">
    <header>
        <h1>Manage Services & Rooms</h1>
        <div class="admin-status">
            <i class="bi bi-person-circle"></i> Online
        </div>
    </header>

    <div class="card">
        <h3>Add New Room/Service</h3>
        <form action="manage_services.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="service_id" value="">
            <input type="text" name="title" placeholder="Service Title (e.g. Deluxe Suite)" required>
            <select name="category" required>
                <option value="" disabled selected>Select Category</option>
                <option value="Solo">Solo Room</option>
                <option value="Double">Double Room</option>
                <option value="Family">Family Room</option>
                <option value="Barkadahan">Barkadahan</option>
                <option value="Convention Hall">Convention Hall</option>
            </select>
            <input type="number" step="0.01" name="price" placeholder="Base Price (₱)" required>
            <input type="number" step="0.01" name="extend_price" placeholder="Extend Price/Hr (₱)" required>
            <input type="file" name="image" accept="image/*" required>
            <textarea name="description" placeholder="Short description of the service..." style="grid-column: span 2;"></textarea>
            <button type="submit" name="save_service" class="btn-gold" style="grid-column: span 2;">Add Service</button>
        </form>
    </div>

    <div class="card">
        <h3>Existing Services</h3>
        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Base Price</th>
                    <th>Ext. Price</th>
                    <th style="text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $services->fetch_assoc()): ?>
                <tr>
                    <td><img src="uploads/services/<?php echo $row['image'] ?: 'default.jpg'; ?>" class="img-preview"></td>
                    <td class="fw-bold"><?php echo $row['title']; ?></td>
                    <td><span class="badge bg-light text-dark"><?php echo $row['category']; ?></span></td>
                    <td class="text-success fw-bold">₱<?php echo number_format($row['price'], 2); ?></td>
                    <td>₱<?php echo number_format($row['extend_price'], 2); ?>/hr</td>
                    <td style="text-align: center;" class="action-btns">
                        <i class="bi bi-pencil-square btn-edit" onclick='openEditModal(<?php echo json_encode($row); ?>)'></i>
                        <a href="manage_services.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Remove this service?')" class="btn-delete text-decoration-none">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="editModal" class="modal">
    <div class="modal-content">
        <h3 class="mb-4">Edit Service</h3>
        <form action="manage_services.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="service_id" id="edit_id">
            <div style="grid-column: span 2;">
                <label class="small text-muted">Service Title</label>
                <input type="text" name="title" id="edit_title" class="w-100" required>
            </div>
            <div>
                <label class="small text-muted">Category</label>
                <select name="category" id="edit_category" class="w-100" required>
                    <option value="Solo">Solo Room</option>
                    <option value="Double">Double Room</option>
                    <option value="Family">Family Room</option>
                    <option value="Barkadahan">Barkadahan</option>
                    <option value="Convention Hall">Convention Hall</option>
                </select>
            </div>
            <div>
                <label class="small text-muted">Base Price (₱)</label>
                <input type="number" step="0.01" name="price" id="edit_price" class="w-100" required>
            </div>
            <div>
                <label class="small text-muted">Extend Price/Hr (₱)</label>
                <input type="number" step="0.01" name="extend_price" id="edit_extend" class="w-100" required>
            </div>
            <div>
                <label class="small text-muted">Update Image</label>
                <input type="file" name="image" accept="image/*" class="w-100">
            </div>
            <textarea name="description" id="edit_description" style="grid-column: span 2;" rows="3" placeholder="Description"></textarea>
            
            <button type="submit" name="save_service" class="btn-gold">Update Service</button>
            <button type="button" onclick="closeModal()" class="btn-gold" style="background:#eee; color:#333;">Cancel</button>
        </form>
    </div>
</div>

<script>
function openEditModal(data) {
    document.getElementById('edit_id').value = data.id;
    document.getElementById('edit_title').value = data.title;
    document.getElementById('edit_category').value = data.category;
    document.getElementById('edit_price').value = data.price;
    document.getElementById('edit_extend').value = data.extend_price;
    document.getElementById('edit_description').value = data.description;
    document.getElementById('editModal').style.display = 'block';
}
function closeModal() { document.getElementById('editModal').style.display = 'none'; }
window.onclick = function(e) { if (e.target == document.getElementById('editModal')) closeModal(); }
</script>

</body>
</html>