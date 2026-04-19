<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
    body {
        /* KANI ANG MAGPA-BLACK SA TIBUOK SCREEN */
        background-color: #000000; 
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        margin: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .card-register {
        border: 2px solid #dc3545;
        border-radius: 20px;
        background-color: #ffffff; /* Puti ang box para mo-lutaw sa itom */
        width: 100%;
        max-width: 500px; 
        padding: 40px !important; 
        box-shadow: 0 10px 30px rgba(220, 53, 69, 0.2); /* Red glow effect */
    }

    .register-header h2 {
        color: #dc3545;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 2px;
    }

    .form-label {
        color: #495057;
        font-weight: 700;
        font-size: 1rem;
        margin-bottom: 10px;
    }

    .btn-red {
        background-color: #dc3545;
        color: white;
        border: none;
        padding: 15px; 
        border-radius: 12px;
        font-weight: 700;
        font-size: 1.1rem;
        transition: 0.3s;
    }

    .btn-red:hover {
        background-color: #a71d2a;
        box-shadow: 0 6px 15px rgba(220, 53, 69, 0.4);
        transform: translateY(-3px);
    }

    .input-group-text {
        background-color: #ffffff;
        color: #dc3545;
        border: 2px solid #dee2e6;
        border-right: none;
        border-radius: 12px 0 0 12px;
        padding: 12px 20px;
    }

    .form-control {
        border: 2px solid #dee2e6;
        border-left: none;
        border-radius: 0 12px 12px 0;
        padding: 12px;
        font-size: 1rem;
    }

    .form-control:focus {
        border-color: #dc3545;
        box-shadow: none;
    }

    .login-link {
        color: #dc3545;
        text-decoration: none;
        font-weight: 800;
    }

    .login-link:hover {
        text-decoration: underline;
    }

    .header-icon {
        font-size: 5rem;
        color: #dc3545;
    }
</style>

<div class="container d-flex justify-content-center">
    <div class="card-register shadow-lg">
        <div class="register-header text-center mb-5">
            <i class="fas fa-user-plus header-icon mb-3"></i>
            <h2>Create Account</h2>
            <p class="text-muted">Join us today! It only takes a minute.</p>
        </div>

        <form action="register_process.php" method="POST">
            <div class="mb-4">
                <label class="form-label">Full Name</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                    <input type="text" name="fullname" class="form-control" placeholder="Juan Dela Cruz" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-at"></i></span>
                    <input type="text" name="username" class="form-control" placeholder="Pagsulod sa imong username" required>
                </div>
            </div>

            <div class="mb-5">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
            </div>

            <button type="submit" name="register" class="btn btn-red w-100 mb-4 shadow-sm">
                REGISTER NOW <i class="fas fa-paper-plane ms-2"></i>
            </button>

            <div class="text-center">
                <p class="text-muted">
                    Naa na kay account? 
                    <a href="user_login.php" class="login-link">Login diri</a>
                </p>
            </div>
        </form>
    </div>
</div>