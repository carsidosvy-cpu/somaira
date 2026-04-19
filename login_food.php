<?php
session_start();
include 'db_connect.php';

$error = "";
$success = "";

// --- LOGIC PARA SA REGISTER ---
if (isset($_POST['register'])) {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $type = $_POST['user_type'];

    $check_stmt = $conn->prepare("SELECT id FROM food_users WHERE email = ?");
    $check_stmt->bind_param("s", $email);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows > 0) {
        $error = "Email na gigamit na! Palihug gamit og lain.";
    } else {
        $stmt = $conn->prepare("INSERT INTO food_users (fullname, email, password, user_type) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $fullname, $email, $password, $type);
        if ($stmt->execute()) { 
            $success = "Registered successfully! Pwede na ka mo-login."; 
        } else {
            $error = "Naay sayop sa pag-register.";
        }
    }
}

// --- LOGIC PARA SA LOGIN ---
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM food_users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['food_user_id'] = $user['id'];
            $_SESSION['food_user_name'] = $user['fullname'];
            $_SESSION['food_user_type'] = $user['user_type'];
            header("Location: index.php");
            exit();
        } else { 
            $error = "Sayop nga password!"; 
        }
    } else { 
        $error = "Email wala makit-i!"; 
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sembuen Dlepuyan | Access</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-red: #e63946;
            --dark-bg: #121212;
            --card-bg: #1e1e1e;
        }

        body { 
            background-color: var(--dark-bg);
            color: #ffffff;
            font-family: 'Segoe UI', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        .login-box {
            width: 100%;
            max-width: 400px;
            background: var(--card-bg);
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.5);
            border-top: 5px solid var(--primary-red);
        }

        .brand-name {
            font-size: 22px;
            font-weight: 800;
            text-align: center;
            margin-bottom: 30px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .brand-name span { color: var(--primary-red); }

        .form-control {
            background-color: #2a2a2a;
            border: 1px solid #333;
            color: white;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 15px;
        }

        .form-control:focus {
            background-color: #333;
            border-color: var(--primary-red);
            color: white;
            box-shadow: none;
        }

        .btn-main {
            background-color: var(--primary-red);
            color: white;
            font-weight: 700;
            text-transform: uppercase;
            padding: 12px;
            border: none;
            width: 100%;
            border-radius: 4px;
            margin-top: 10px;
        }

        .btn-main:hover { background-color: #c1272d; }

        .toggle-link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #888;
        }

        .toggle-link a {
            color: var(--primary-red);
            text-decoration: none;
            font-weight: 600;
        }

        .alert {
            font-size: 13px;
            border-radius: 4px;
            border: none;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="login-box">
    <div class="brand-name">SEMBUEN <span>DLEPUYAN</span></div>

    <?php if($error): ?>
        <div class="alert alert-danger p-2 mb-3" style="background: #2c1a1a; color: #ff8e8e;"><?php echo $error; ?></div>
    <?php endif; ?>
    <?php if($success): ?>
        <div class="alert alert-success p-2 mb-3" style="background: #1a2c1a; color: #8eff8e;"><?php echo $success; ?></div>
    <?php endif; ?>

    <div id="login-form" <?php echo (isset($_POST['register']) && $error) ? 'style="display:none;"' : ''; ?>>
        <form method="POST">
            <input type="email" name="email" class="form-control" placeholder="Email Address" required>
            <input type="password" name="password" class="form-control" placeholder="Password" required>
            <button type="submit" name="login" class="btn-main">Login</button>
        </form>
        <div class="toggle-link">
            Wala pa kay account? <a href="javascript:void(0)" onclick="toggleForms()">Register diri</a>
        </div>
    </div>

    <div id="register-form" <?php echo (isset($_POST['register']) && $error) ? 'style="display:block;"' : 'style="display:none;"'; ?>>
        <form method="POST">
            <input type="text" name="fullname" class="form-control" placeholder="Full Name" required>
            <input type="email" name="email" class="form-control" placeholder="Email Address" required>
            <input type="password" name="password" class="form-control" placeholder="Create Password" required>
            <select name="user_type" class="form-control">
                <option value="Walk-in">Walk-in Customer</option>
                <option value="Guest">Hotel Guest</option>
            </select>
            <button type="submit" name="register" class="btn-main">Register Account</button>
        </form>
        <div class="toggle-link">
            Naa na kay account? <a href="javascript:void(0)" onclick="toggleForms()">Balik sa Login</a>
        </div>
    </div>

    <div class="text-center mt-4">
        <a href="index.php" style="color: #555; font-size: 12px; text-decoration: none;">← Back to Menu</a>
    </div>
</div>

<script>
    function toggleForms() {
        var login = document.getElementById('login-form');
        var register = document.getElementById('register-form');
        if (login.style.display === "none") {
            login.style.display = "block";
            register.style.display = "none";
        } else {
            login.style.display = "none";
            register.style.display = "block";
        }
    }
</script>

</body>
</html>