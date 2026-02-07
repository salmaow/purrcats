<?php
    require_once 'config.php';

    $error = '';
    $success = '';

    if (isLoggedIn()) {
        header("Location: user/dashboard.php");
        exit();
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
        $username = sanitizeInput($_POST['username']);
        $email = sanitizeInput($_POST['email']);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        $nama_lengkap = sanitizeInput($_POST['nama_lengkap']);
        
        if (empty($username) || empty($email) || empty($password) || empty($nama_lengkap)) {
            $error = "Semua field harus diisi!";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Format email tidak valid!";
        } elseif (strlen($password) < 6) {
            $error = "Password minimal 6 karakter!";
        } elseif ($password !== $confirm_password) {
            $error = "Password dan konfirmasi password tidak cocok!";
        } elseif (strlen($username) < 4) {
            $error = "Username minimal 4 karakter!";
        } else {
            $db = getDBConnection();
            
            // Check username
            $stmt = $db->prepare("SELECT id FROM users WHERE username = ?");
            $stmt->execute([$username]);
            if ($stmt->fetch()) {
                $error = "Username sudah digunakan!";
            } else {
                // Check email
                $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
                $stmt->execute([$email]);
                if ($stmt->fetch()) {
                    $error = "Email sudah terdaftar!";
                } else {
                    // Insert new user
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $db->prepare("INSERT INTO users (username, email, password, nama_lengkap) VALUES (?, ?, ?, ?)");
                    
                    if ($stmt->execute([$username, $email, $hashed_password, $nama_lengkap])) {
                        $success = "Registrasi berhasil! Silakan login.";
                    } else {
                        $error = "Terjadi kesalahan. Silakan coba lagi.";
                    }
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
        <title>Daftar - Purrcats E-Commerce</title>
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
            
            .register-container {
                background: white;
                padding: 3rem;
                border-radius: 25px;
                box-shadow: 0 10px 40px rgba(0,0,0,0.1);
                max-width: 550px;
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
                font-weight: 500;
            }
            
            .alert-error {
                background: #FFE8E8;
                color: #C33;
                border: 2px solid #FFCCCC;
            }
            
            .alert-success {
                background: #E8F5E9;
                color: #2E7D32;
                border: 2px solid #A5D6A7;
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
            
            .form-group small {
                display: block;
                margin-top: 0.3rem;
                color: #8B6F47;
                font-size: 0.85rem;
            }
            
            .password-strength {
                margin-top: 0.5rem;
                height: 4px;
                background: #FFE5CC;
                border-radius: 2px;
                overflow: hidden;
            }
            
            .password-strength-bar {
                height: 100%;
                width: 0%;
                transition: all 0.3s;
            }
            
            .strength-weak { width: 33%; background: #f44336; }
            .strength-medium { width: 66%; background: #ff9800; }
            .strength-strong { width: 100%; background: #4caf50; }
            
            .btn-register {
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
            
            .btn-register:hover {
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
            
            .terms {
                font-size: 0.85rem;
                color: #8B6F47;
                text-align: center;
                margin-top: 1rem;
                line-height: 1.5;
            }
            
            .terms a {
                color: #FF8A3C;
                text-decoration: none;
            }
        </style>
    </head>
    <body>
        <div class="register-container">
            <div class="logo-section">
                <div class="logo-icon">
                    <img src="/purrcats/assets/images/logo.png" alt="PurrCats">
                </div>
                <h1>Daftar Akun</h1>
                <p>Bergabung dengan PurrCats sekarang</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <?php echo $success; ?>
                    <br><br>
                    <a href="login.php" style="color: #2E7D32; text-decoration: underline; font-weight: bold;">
                        Klik di sini untuk login
                    </a>
                </div>
            <?php else: ?>
                <form method="POST" id="registerForm">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" required placeholder="Contoh: Salma Nurjanah">
                    </div>
                    
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" required placeholder="Min. 4 karakter" minlength="4">
                        <small>Username untuk login</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" required placeholder="contoh@email.com">
                    </div>
                    
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" id="password" required placeholder="Min. 6 karakter" minlength="6" onkeyup="checkPasswordStrength()">
                        <div class="password-strength">
                            <div class="password-strength-bar" id="strengthBar"></div>
                        </div>
                        <small id="strengthText">Password minimal 6 karakter</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Konfirmasi Password</label>
                        <input type="password" name="confirm_password" required placeholder="Ketik ulang password">
                    </div>
                    
                    <button type="submit" name="register" class="btn-register">
                        Daftar Sekarang
                    </button>
                    
                    <div class="terms">
                        Dengan mendaftar, Anda menyetujui <a href="#">Syarat & Ketentuan</a> serta <a href="#">Kebijakan Privasi</a> kami
                    </div>
                </form>
            <?php endif; ?>
            
            <div class="links">
                Sudah punya akun? <a href="login.php">Login di sini</a>
            </div>
            
            <div class="back-home">
                <a href="index.php">← Kembali ke Beranda</a>
            </div>
        </div>
        
        <script>
            function checkPasswordStrength() {
                const password = document.getElementById('password').value;
                const strengthBar = document.getElementById('strengthBar');
                const strengthText = document.getElementById('strengthText');
                
                // Remove all classes
                strengthBar.className = 'password-strength-bar';
                
                if (password.length === 0) {
                    strengthText.textContent = 'Password minimal 6 karakter';
                    strengthBar.style.width = '0%';
                } else if (password.length < 6) {
                    strengthText.textContent = 'Password terlalu lemah';
                    strengthBar.classList.add('strength-weak');
                } else if (password.length < 10) {
                    strengthText.textContent = 'Password cukup kuat';
                    strengthBar.classList.add('strength-medium');
                } else {
                    strengthText.textContent = 'Password kuat!';
                    strengthBar.classList.add('strength-strong');
                }
            }
        </script>
    </body>
</html>