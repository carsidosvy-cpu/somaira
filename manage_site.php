<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) { 
    header("Location: admin_login.php"); 
    exit(); 
}
include 'db_connect.php';

$success = "";
$error = "";

// --- UPDATE LOGIC ---
if (isset($_POST['update_site'])) {
    foreach ($_POST['content'] as $key => $value) {
        $clean_val = mysqli_real_escape_string($conn, $value);
        $conn->query("UPDATE site_settings SET meta_value = '$clean_val' WHERE meta_key = '$key'");
    }

    if (isset($_FILES['about_img']) && $_FILES['about_img']['error'] == 0) {
        $target_dir = "assets/img/site/";
        if (!is_dir($target_dir)) { mkdir($target_dir, 0777, true); }
        
        $ext = pathinfo($_FILES['about_img']['name'], PATHINFO_EXTENSION);
        $new_name = "about_image_" . time() . "." . $ext;
        $upload_path = $target_dir . $new_name;

        if (move_uploaded_file($_FILES['about_img']['tmp_name'], $upload_path)) {
            $conn->query("UPDATE site_settings SET meta_value = '$upload_path' WHERE meta_key = 'about_img'");
        }
    }
    $success = "Site settings and images updated successfully!";
}

$res = $conn->query("SELECT * FROM site_settings");
$site = [];
while($row = $res->fetch_assoc()) { 
    $site[$row['meta_key']] = $row['meta_value']; 
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Site Settings</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f7f6; padding: 20px; }
        .container-box { max-width: 1000px; margin: auto; background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .section-title { background: #111; color: #d4af37; padding: 10px 15px; border-radius: 5px; margin-top: 30px; font-weight: 600; }
        label { font-weight: 600; margin-top: 15px; display: block; }
        
        /* Mission & Vision Styling */
        .mv-box { 
            background: #ffffff !important; 
            color: #000000 !important; 
            border: 2px solid #eee !important;
            border-radius: 8px;
            padding: 15px;
            font-size: 1rem;
        }
        .mv-box:focus {
            border-color: #d4af37;
            box-shadow: none;
        }

        .btn-save { background: #d4af37; color: #000; border: none; padding: 15px; border-radius: 8px; margin-top: 30px; font-weight: 700; width: 100%; transition: 0.3s; }
        .btn-save:hover { background: #b8962d; }
        .img-preview { width: 100%; max-width: 300px; height: 180px; object-fit: cover; border-radius: 8px; border: 2px solid #ddd; margin-bottom: 10px; }
    </style>
</head>
<body>

<div class="container-box">
    <div class="header-area d-flex justify-content-between align-items-center">
        <h2><i class="bi bi-gear-fill"></i> Site Settings</h2>
        <a href="admin_dashboard.php" class="btn btn-dark btn-sm">Back to Dashboard</a>
    </div>

    <?php if($success) echo "<div class='alert alert-success mt-3'><i class='bi bi-check-circle'></i> $success</div>"; ?>

    <form method="POST" enctype="multipart/form-data">
        
        <div class="section-title"><i class="bi bi-house"></i> Home Section</div>
        <label>Banner Title</label>
        <input type="text" name="content[home_title]" class="form-control" value="<?php echo $site['home_title'] ?? ''; ?>">
        <label>Banner Subtitle</label>
        <textarea name="content[home_subtitle]" class="form-control" rows="2"><?php echo $site['home_subtitle'] ?? ''; ?></textarea>

        <div class="section-title"><i class="bi bi-info-circle"></i> About Section</div>
        <div class="row mt-2">
            <div class="col-md-4">
                <label>Current Image</label>
                <img src="<?php echo $site['about_img'] ?? 'assets/img/default.jpg'; ?>" class="img-preview d-block mb-2">
                <input type="file" name="about_img" class="form-control form-control-sm">
            </div>
            <div class="col-md-8">
                <label>About Description (Main Text)</label>
                <textarea name="content[about_desc]" class="form-control mb-2" rows="4"><?php echo $site['about_desc'] ?? ''; ?></textarea>
                
                <label>About Features (1 per line)</label>
                <textarea name="content[about_features]" class="form-control" rows="3" placeholder="Modern Amenities&#10;Professional Service"><?php echo $site['about_features'] ?? ''; ?></textarea>
                
                <label>About Footer Text</label>
                <textarea name="content[about_footer_text]" class="form-control" rows="2"><?php echo $site['about_footer_text'] ?? ''; ?></textarea>
            </div>
        </div>

        <div class="section-title"><i class="bi bi-bullseye"></i> Mission & Vision</div>
        <div class="row mt-2">
            <div class="col-md-6">
                <label><i class="bi bi-flag"></i> Our Mission</label>
                <textarea name="content[mission]" class="form-control mv-box" rows="8"><?php echo $site['mission'] ?? ''; ?></textarea>
            </div>
            <div class="col-md-6">
                <label><i class="bi bi-eye"></i> Our Vision</label>
                <textarea name="content[vision]" class="form-control mv-box" rows="8"><?php echo $site['vision'] ?? ''; ?></textarea>
            </div>
        </div>

        <div class="section-title"><i class="bi bi-telephone"></i> Contact Details</div>
        <div class="row">
            <div class="col-md-6">
                <label>Phone Number</label>
                <input type="text" name="content[contact_phone]" class="form-control" value="<?php echo $site['contact_phone'] ?? ''; ?>">
            </div>
            <div class="col-md-6">
                <label>Email Address</label>
                <input type="text" name="content[contact_email]" class="form-control" value="<?php echo $site['contact_email'] ?? ''; ?>">
            </div>
            <div class="col-12">
                <label>Full Address</label>
                <textarea name="content[address]" class="form-control" rows="2"><?php echo $site['address'] ?? ''; ?></textarea>
            </div>
        </div>

        <button type="submit" name="update_site" class="btn-save shadow">
            <i class="bi bi-cloud-upload"></i> SAVE ALL SITE CHANGES
        </button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>