<?php
require_once 'includes/session.php';

if (isset($_POST['login'])) {
    $password = $_POST['password'];
    // PASSWORD SEMENTARA: "admin123"
    if ($password === 'admin123') {
        $_SESSION['admin_logged_in'] = true;
        header('Location: admin.php');
        exit;
    } else {
        $error = "Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css?v=5" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { 
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
        }
        .login-card { 
            width: 100%; 
            max-width: 400px; 
            padding: 40px; 
            border-radius: 20px; 
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            border: none;
        }
    </style>
</head>
<body>

<div class="card login-card">
    <div class="card-body text-center">
        <div class="mx-auto mb-4" style="width: 150px;">
            <img src="images/logo.png" alt="Moonko Shop" class="img-fluid">
        </div>
        <h3 class="mb-2 fw-bold">Admin Login</h3>
        <p class="text-muted mb-4">Silakan masuk untuk mengelola toko</p>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger rounded-pill"><?= $error ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-floating mb-3">
                <input type="password" name="password" class="form-control rounded-pill" id="floatingPassword" placeholder="Password" required>
                <label for="floatingPassword">Password</label>
            </div>
            <button type="submit" name="login" class="btn btn-primary w-100 py-3 rounded-pill shadow fw-bold">Masuk Sekarang</button>
        </form>
        <div class="mt-4">
            <a href="index.php" class="text-decoration-none text-muted small"><i class="fas fa-arrow-left me-1"></i> Kembali ke Home</a>
        </div>
    </div>
</div>

</body>
</html>