<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) { 
    header("Location: admin_login.php"); 
    exit(); 
}

include 'db_connect.php'; 

// --- PHP LOGIC (Add, Edit, Delete) ---
// 1. Delete Item
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM menu WHERE id = $id");
    header("Location: manage_menu.php");
    exit();
}

// 2. Add Item
if (isset($_POST['add_menu'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $target_dir = "uploads/";
    if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }
    $image = time() . "_" . $_FILES["image"]["name"];
    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_dir . $image)) {
        $stmt = $conn->prepare("INSERT INTO menu (name, description, price, category, image) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdss", $name, $description, $price, $category, $image);
        $stmt->execute();
    }
}

// 3. Edit Item
if (isset($_POST['update_menu'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    if (!empty($_FILES["image"]["name"])) {
        $image = time() . "_" . $_FILES["image"]["name"];
        move_uploaded_file($_FILES["image"]["tmp_name"], "uploads/" . $image);
        $stmt = $conn->prepare("UPDATE menu SET name=?, description=?, price=?, category=?, image=? WHERE id=?");
        $stmt->bind_param("ssdssi", $name, $description, $price, $category, $image, $id);
    } else {
        $stmt = $conn->prepare("UPDATE menu SET name=?, description=?, price=?, category=? WHERE id=?");
        $stmt->bind_param("ssdsi", $name, $description, $price, $category, $id);
    }
    $stmt->execute();
    header("Location: manage_menu.php");
    exit();
}

$menu_items = $conn->query("SELECT * FROM menu ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Menu | Hotel Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        :root { --sidebar-width: 260px; --primary-dark: #111; --accent-gold: #d4af37; --bg-light: #f4f7f6; }
        body { font-family: 'Poppins', sans-serif; margin: 0; background-color: var(--bg-light); display: flex; }

        /* --- SIDEBAR --- */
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

        /* --- CONTENT --- */
        .main-content { margin-left: var(--sidebar-width); width: calc(100% - var(--sidebar-width)); padding: 30px; }
        header { background: #fff; padding: 20px 30px; margin: -30px -30px 30px -30px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center; }
        header h1 { font-size: 1.5rem; margin: 0; color: var(--primary-dark); }
        .admin-status { padding: 8px 15px; border-radius: 8px; color: var(--accent-gold); background: #111; font-size: 0.85rem; }

        .card { background: #fff; padding: 25px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); margin-bottom: 30px; }
        .card h3 { margin-top: 0; color: var(--primary-dark); border-bottom: 2px solid var(--accent-gold); display: inline-block; padding-bottom: 5px; margin-bottom: 20px; }
        
        form { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; }
        input, select, textarea { padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-family: 'Poppins'; }
        .btn-primary-custom { background: var(--primary-dark); color: var(--accent-gold); border: none; padding: 12px; cursor: pointer; border-radius: 8px; font-weight: 600; transition: 0.3s; }
        .btn-primary-custom:hover { background: #000; transform: translateY(-2px); }
        
        table { width: 100%; border-collapse: collapse; }
        table th { background: #f8f9fa; padding: 15px; text-align: left; color: #555; font-size: 0.9rem; }
        table td { padding: 15px; border-bottom: 1px solid #eee; vertical-align: middle; }
        .img-preview { width: 60px; height: 60px; object-fit: cover; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .action-btns i { font-size: 1.2rem; cursor: pointer; margin: 0 5px; }
        .btn-edit { color: #2196F3; }
        .btn-delete { color: #ff4d4d; }

        /* --- MODAL --- */
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); backdrop-filter: blur(3px); }
        .modal-content { background: #fff; margin: 5% auto; padding: 30px; width: 40%; border-radius: 15px; animation: slideDown 0.3s ease; }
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
    <a href="manage_menu.php" class="active"><i class="bi bi-egg-fried"></i> Menu Items</a>
    <a href="manage_services.php"><i class="bi bi-door-open"></i> Services/Rooms</a>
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
        <h1>Manage Menu</h1>
        <div class="admin-status">
            <i class="bi bi-person-circle"></i> Online
        </div>
    </header>

    <div class="card">
        <h3>Add New Dish</h3>
        <form action="manage_menu.php" method="POST" enctype="multipart/form-data">
            <input type="text" name="name" placeholder="Dish Name" required>
            <input type="number" step="0.01" name="price" placeholder="Price (₱)" required>
            <select name="category" required>
                <option value="" disabled selected>Select Category</option>
                <option value="Foods">Foods</option>
                <option value="Drinks">Drinks</option>
            </select>
            <input type="file" name="image" accept="image/*" required>
            <textarea name="description" placeholder="Short description of the dish..." style="grid-column: span 2;"></textarea>
            <button type="submit" name="add_menu" class="btn-primary-custom" style="grid-column: span 2;">Add to Menu</button>
        </form>
    </div>

    <div class="card">
        <h3>Current Menu Items</h3>
        <table>
            <thead>
                <tr>
                    <th>Preview</th>
                    <th>Dish Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th style="text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $menu_items->fetch_assoc()): ?>
                <tr>
                    <td><img src="uploads/<?php echo $row['image']; ?>" class="img-preview"></td>
                    <td class="fw-bold"><?php echo $row['name']; ?></td>
                    <td><span class="badge bg-light text-dark"><?php echo $row['category']; ?></span></td>
                    <td class="text-success fw-bold">₱<?php echo number_format($row['price'], 2); ?></td>
                    <td style="text-align: center;" class="action-btns">
                        <i class="bi bi-pencil-square btn-edit" onclick='openEditModal(<?php echo json_encode($row); ?>)'></i>
                        <a href="manage_menu.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Remove this item?')" class="btn-delete text-decoration-none">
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
        <h3 class="mb-4">Edit Menu Item</h3>
        <form action="manage_menu.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" id="edit_id">
            <div style="grid-column: span 2;">
                <label class="small text-muted">Dish Name</label>
                <input type="text" name="name" id="edit_name" style="width:100%" required>
            </div>
            <div>
                <label class="small text-muted">Price (₱)</label>
                <input type="number" step="0.01" name="price" id="edit_price" style="width:100%" required>
            </div>
            <div>
                <label class="small text-muted">Category</label>
                <select name="category" id="edit_category" style="width:100%" required>
                    <option value="Foods">Foods</option>
                    <option value="Drinks">Drinks</option>
                </select>
            </div>
            <div style="grid-column: span 2;">
                <label class="small text-muted">Update Image (Optional)</label>
                <input type="file" name="image" accept="image/*" style="width:100%">
            </div>
            <textarea name="description" id="edit_description" style="grid-column: span 2;" rows="3"></textarea>
            
            <button type="submit" name="update_menu" class="btn-primary-custom">Save Changes</button>
            <button type="button" onclick="closeModal()" class="btn-primary-custom" style="background:#eee; color:#333;">Cancel</button>
        </form>
    </div>
</div>

<script>
function openEditModal(data) {
    document.getElementById('edit_id').value = data.id;
    document.getElementById('edit_name').value = data.name;
    document.getElementById('edit_price').value = data.price;
    document.getElementById('edit_category').value = data.category;
    document.getElementById('edit_description').value = data.description;
    document.getElementById('editModal').style.display = 'block';
}
function closeModal() { document.getElementById('editModal').style.display = 'none'; }
window.onclick = function(e) { if (e.target == document.getElementById('editModal')) closeModal(); }
</script>

</body>
</html>