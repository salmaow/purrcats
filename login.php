<?php
require_once 'config.php';

$error = '';
$redirect = isset($_GET['redirect']) ? $_GET['redirect'] : '';

if (isLoggedIn()) {
    header("Location: " . (isAdmin() ? "admin/dashboard.php" : "user/dashboard.php"));
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = sanitizeInput($_POST['username']);
    $password = $_POST['password'];
    $login_as = isset($_POST['login_as']) ? $_POST['login_as'] : 'user';
    
    if (empty($username) || empty($password)) {
        $error = "Username dan password harus diisi!";
    } else {
        $db = getDBConnection();
        
        if ($login_as === 'admin') {
            $stmt = $db->prepare("SELECT * FROM admin WHERE username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_type'] = 'admin';
                $_SESSION['username'] = $user['username'];
                $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
                header("Location: admin/dashboard.php");
                exit();
            } else {
                $error = "Username atau password admin salah!";
            }
        } else {
            $stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_type'] = 'user';
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
                
                // Update last login
                $stmt = $db->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
                $stmt->execute([$user['id']]);
                
                // Redirect ke halaman sebelumnya atau dashboard
                if ($redirect) {
                    header("Location: " . $redirect);
                } else {
                    header("Location: user/dashboard.php");
                }
                exit();
            } else {
                $error = "Username atau password salah!";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login - Purrcats E-Commerce</title>
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body { 
                font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; 
                background: linear-gradient(135deg, #FFF5E6 0%, #FFE5CC 100%); 
                min-height: 100vh; 
                display: flex; 
                align-items: center; 
                justify-content: center; 
                padding: 2rem; 
            }
            
            .login-container {
                background: white;
                padding: 3rem;
                border-radius: 25px;
                box-shadow: 0 10px 40px rgba(0,0,0,0.1);
                max-width: 480px;
                width: 100%;
                border: 2px solid #FFE5CC;
            }
            
            .logo-section {
                text-align: center;
                margin-bottom: 2rem;
            }
            
            .logo-icon {
                width: 80px;
                height: 80px;
                background: linear-gradient(135deg, #FF8A3C 0%, #FF7519 100%);
                border-radius: 20px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 3rem;
                margin-bottom: 1rem;
                box-shadow: 0 5px 20px rgba(255, 138, 60, 0.3);
            }

            .logo-icon img {
                width: 100%;
                height: 100%;
                object-fit: contain;
                transform: scale(1.4);
            }
            
            .logo-section h1 {
                color: #3D2817;
                font-size: 2rem;
                margin-bottom: 0.3rem;
            }
            
            .logo-section p {
                color: #8B6F47;
                font-size: 0.95rem;
            }
            
            .alert {
                padding: 1rem;
                border-radius: 12px;
                margin-bottom: 1.5rem;
                background: #FFE8E8;
                color: #C33;
                border: 2px solid #FFCCCC;
                font-weight: 500;
            }
            
            .tabs {
                display: flex;
                gap: 0.8rem;
                margin-bottom: 2rem;
            }
            
            .tab {
                flex: 1;
                padding: 1rem;
                border: 2px solid #FFE5CC;
                background: white;
                color: #8B6F47;
                border-radius: 12px;
                cursor: pointer;
                font-size: 1rem;
                font-weight: 600;
                transition: all 0.3s;
                text-align: center;
            }
            
            .tab.active {
                background: linear-gradient(135deg, #FF8A3C 0%, #FF7519 100%);
                color: white;
                border-color: #FF8A3C;
                box-shadow: 0 3px 15px rgba(255, 138, 60, 0.3);
            }
            
            .form-group {
                margin-bottom: 1.5rem;
            }
            
            .form-group label {
                display: block;
                margin-bottom: 0.5rem;
                color: #3D2817;
                font-weight: 600;
                font-size: 0.95rem;
            }
            
            .form-group input {
                width: 100%;
                padding: 1rem;
                border: 2px solid #FFE5CC;
                border-radius: 12px;
                font-size: 1rem;
                transition: all 0.3s;
            }
            
            .form-group input:focus {
                outline: none;
                border-color: #FF8A3C;
                box-shadow: 0 0 0 3px rgba(255, 138, 60, 0.1);
            }
            
            .forgot-password {
                text-align: right;
                margin-top: -0.8rem;
                margin-bottom: 1rem;
            }
            
            .forgot-password a {
                color: #FF8A3C;
                text-decoration: none;
                font-size: 0.9rem;
                font-weight: 500;
            }
            
            .forgot-password a:hover {
                text-decoration: underline;
            }
            
            .btn-login {
                width: 100%;
                padding: 1.1rem;
                border: none;
                border-radius: 12px;
                font-size: 1.1rem;
                font-weight: 600;
                cursor: pointer;
                background: linear-gradient(135deg, #FF8A3C 0%, #FF7519 100%);
                color: white;
                transition: all 0.3s;
                box-shadow: 0 5px 20px rgba(255, 138, 60, 0.3);
            }
            
            .btn-login:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(255, 138, 60, 0.4);
            }
            
            .links {
                text-align: center;
                margin-top: 1.5rem;
                padding-top: 1.5rem;
                border-top: 1px solid #FFE5CC;
            }
            
            .links a {
                color: #FF8A3C;
                text-decoration: none;
                font-weight: 600;
            }
            
            .links a:hover {
                text-decoration: underline;
            }
            
            .back-home {
                text-align: center;
                margin-top: 1.5rem;
            }
            
            .back-home a {
                color: #8B6F47;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                gap: 0.3rem;
            }
            
            .back-home a:hover {
                color: #FF8A3C;
            }
        </style>
    </head>
    <body>
        <div class="login-container">
            <div class="logo-section">
                <div class="logo-icon">
                    <img src="/purrcats/assets/images/logo.png" alt="PurrCats">
                </div>
                <h1>Masuk Akun</h1>
            </div>
            
            <?php if ($error): ?>
                <div class="alert"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="tabs">
                <button class="tab active" onclick="switchTab('user', this)">
                    Adopter
                </button>
                <button class="tab" onclick="switchTab('admin', this)">
                    Admin
                </button>
            </div>
            
            <form method="POST">
                <input type="hidden" name="login_as" id="login_as" value="user">
                
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" required autofocus placeholder="Masukkan username Anda">
                </div>
                
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required placeholder="Masukkan password Anda">
                </div>
                
                <div class="forgot-password">
                    <a href="reset_password.php">Lupa Password?</a>
                </div>
                
                <button type="submit" name="login" class="btn-login">
                    Masuk
                </button>
            </form>
            
            <div class="links">
                Belum punya akun? <a href="register.php">Daftar di sini</a>
            </div>
            
            <div class="back-home">
                <a href="index.php">← Kembali ke Beranda</a>
            </div>
        </div>
        
        <script>
            function switchTab(type, button) {
                // Remove active from all tabs
                document.querySelectorAll('.tab').forEach(btn => btn.classList.remove('active'));
                
                // Add active to clicked tab
                button.classList.add('active');
                
                // Update hidden input
                document.getElementById('login_as').value = type;
            }
        </script>
    </body>
</html>