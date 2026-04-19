<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>3D Neon Glass Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --neon-red: #ff3131;
            --neon-glow: rgba(255, 49, 49, 0.5);
        }

        body {
            background-color: #080808;
            background-image: radial-gradient(circle at center, #1a0a0a 0%, #000000 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            font-family: 'Poppins', sans-serif;
            perspective: 1500px;
        }

        .main-container {
            width: 100%;
            max-width: 420px;
            height: 620px;
            position: relative;
            transition: transform 0.8s cubic-bezier(0.6, -0.28, 0.735, 0.045);
            transform-style: preserve-3d;
        }

        .main-container.flipped {
            transform: rotateY(180deg);
        }

        .card-face {
            position: absolute;
            width: 100%;
            height: 100%;
            backface-visibility: hidden;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 30px;
            padding: 40px;
            display: flex;
            flex-direction: column;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.5), 
                        inset 0 0 10px rgba(255, 255, 255, 0.05);
        }

        .card-face::before {
            content: "";
            position: absolute;
            top: 0; left: 50%; transform: translateX(-50%);
            width: 40%; height: 4px;
            background: var(--neon-red);
            border-radius: 0 0 10px 10px;
            box-shadow: 0 0 15px var(--neon-red);
        }

        .card-register { transform: rotateY(180deg); }

        .header-icon {
            font-size: 3.5rem;
            color: var(--neon-red);
            filter: drop-shadow(0 0 8px var(--neon-glow));
            margin-bottom: 15px;
        }

        h2 {
            color: #fff;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .small-text { color: #aaa; font-size: 0.9rem; }

        .form-label { color: #eee; font-weight: 500; font-size: 0.85rem; }

        .input-group {
            background: rgba(255, 255, 255, 0.08);
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            overflow: hidden;
            transition: 0.3s;
        }

        .input-group:focus-within {
            border-color: var(--neon-red);
            box-shadow: 0 0 10px var(--neon-glow);
        }

        .input-group-text {
            background: transparent; border: none;
            color: var(--neon-red); padding-left: 15px;
        }

        .form-control { background: transparent; border: none; color: #fff; padding: 12px; }
        .form-control:focus { background: transparent; color: #fff; box-shadow: none; }
        .form-control::placeholder { color: #666; }

        .btn-neon {
            background: var(--neon-red);
            border: none;
            color: #fff;
            font-weight: 700;
            padding: 14px;
            border-radius: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: 0.4s;
            box-shadow: 0 4px 15px var(--neon-glow);
        }

        .btn-neon:hover {
            background: #ff5252;
            box-shadow: 0 0 25px var(--neon-red);
            transform: translateY(-2px);
            color: #fff;
        }

        .toggle-link {
            color: var(--neon-red);
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: 0.3s;
        }

        .toggle-link:hover { color: #fff; text-shadow: 0 0 10px var(--neon-red); }
        hr { border-color: rgba(255, 255, 255, 0.1); }
    </style>
</head>
<body>

<div class="main-container" id="cardBox">
    <div class="card-face card-login">
        <div class="text-center mb-4">
            <i class="fas fa-user-lock header-icon"></i>
            <h2>User Login</h2>
            <p class="small-text">Sign in to access your dashboard</p>
        </div>

        <form action="login_process.php" method="POST">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    <input type="text" name="username" class="form-control" placeholder="Enter username" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-key"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
            </div>

            <button type="submit" class="btn btn-neon w-100 mb-4">
                Login <i class="fas fa-sign-in-alt ms-2"></i>
            </button>
        </form>

        <div class="text-center mt-auto">
            <p class="small-text mb-2">No account yet? <span class="toggle-link" onclick="toggleCard()">Register Now</span></p>
            <hr>
            <a href="index.php" class="text-white-50 text-decoration-none small">
                <i class="fas fa-arrow-left me-1"></i> Back to Home
            </a>
        </div>
    </div>

    <div class="card-face card-register">
        <div class="text-center mb-4">
            <i class="fas fa-user-plus header-icon"></i>
            <h2>Registration</h2>
            <p class="small-text">Fill in the details to sign up</p>
        </div>

        <form action="register_process.php" method="POST">
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                    <input type="text" name="fullname" class="form-control" placeholder="Juan Dela Cruz" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-at"></i></span>
                    <input type="text" name="username" class="form-control" placeholder="choose_username" required>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="Create password" required>
                </div>
            </div>

            <button type="submit" class="btn btn-neon w-100 mb-3">
                Create Account <i class="fas fa-check-circle ms-2"></i>
            </button>
        </form>

        <div class="text-center mt-auto">
            <p class="small-text">Already have an account? <span class="toggle-link" onclick="toggleCard()">Go back to Login</span></p>
        </div>
    </div>
</div>

<script>
    function toggleCard() {
        document.getElementById('cardBox').classList.toggle('flipped');
    }
</script>

</body>
</html>