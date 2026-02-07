<?php
    require_once 'config.php';

    $error = '';
    $success = '';
    $step = 1;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $db = getDBConnection();
        
        // Step 1: Verify username/email
        if (isset($_POST['verify'])) {
            $identifier = sanitizeInput($_POST['identifier']);
            $user_type = $_POST['user_type'];
            
            if (empty($identifier)) {
                $error = "Username atau email harus diisi!";
            } else {
                if ($user_type === 'admin') {
                    $stmt = $db->prepare("SELECT * FROM admin WHERE username = ? OR email = ?");
                    $stmt->execute([$identifier, $identifier]);
                    $user = $stmt->fetch();
                    
                    if ($user) {
                        $_SESSION['reset_user_id'] = $user['id'];
                        $_SESSION['reset_user_type'] = 'admin';
                        $_SESSION['reset_username'] = $user['username'];
                        $step = 2;
                    } else {
                        $error = "Admin tidak ditemukan!";
                    }
                } else {
                    $stmt = $db->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
                    $stmt->execute([$identifier, $identifier]);
                    $user = $stmt->fetch();
                    
                    if ($user) {
                        $_SESSION['reset_user_id'] = $user['id'];
                        $_SESSION['reset_user_type'] = 'user';
                        $_SESSION['reset_username'] = $user['username'];
                        $step = 2;
                    } else {
                        $error = "User tidak ditemukan!";
                    }
                }
            }
        }
        
        // Step 2: Reset password
        if (isset($_POST['reset']) && isset($_SESSION['reset_user_id'])) {
            $new_password = $_POST['new_password'];
            $confirm_password = $_POST['confirm_password'];
            
            if (empty($new_password) || empty($confirm_password)) {
                $error = "Semua field harus diisi!";
                $step = 2;
            } elseif (strlen($new_password) < 6) {
                $error = "Password minimal 6 karakter!";
                $step = 2;
            } elseif ($new_password !== $confirm_password) {
                $error = "Password tidak cocok!";
                $step = 2;
            } else {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                
                if ($_SESSION['reset_user_type'] === 'admin') {
                    $stmt = $db->prepare("UPDATE admin SET password = ? WHERE id = ?");
                } else {
                    $stmt = $db->prepare("UPDATE users SET password = ? WHERE id = ?");
                }
                
                if ($stmt->execute([$hashed_password, $_SESSION['reset_user_id']])) {
                    $success = "Password berhasil direset!";
                    unset($_SESSION['reset_user_id']);
                    unset($_SESSION['reset_user_type']);
                    unset($_SESSION['reset_username']);
                    $step = 3;
                } else {
                    $error = "Gagal reset password.";
                    $step = 2;
                }
            }
        }
    } elseif (isset($_SESSION['reset_user_id'])) {
        $step = 2;
    }
?>
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Reset Password - Purrcats</title>
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body { 
                font-family: -apple-system, sans-serif; 
                background: linear-gradient(135deg, #FFF5E6 0%, #FFE5CC 100%); 
                min-height: 100vh; 
                display: flex; 
                align-items: center; 
                justify-content: center; 
                padding: 2rem; 
            }
            
            .reset-container {
                background: white;
                padding: 3rem;
                border-radius: 25px;
                box-shadow: 0 10px 40px rgba(0,0,0,0.1);
                max-width: 500px;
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
            
            .info-box {
                background: #E3F2FD;
                border-left: 4px solid #2196F3;
                padding: 1rem;
                border-radius: 8px;
                margin-bottom: 1.5rem;
                color: #1976D2;
                font-size: 0.9rem;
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
            }
            
            .form-group {
                margin-bottom: 1.5rem;
            }
            
            .form-group label {
                display: block;
                margin-bottom: 0.5rem;
                color: #3D2817;
                font-weight: 600;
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
                color: #8B6F47;
                font-size: 0.85rem;
                display: block;
                margin-top: 0.3rem;
            }
            
            .btn {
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
            
            .btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(255, 138, 60, 0.4);
            }
            
            .back {
                text-align: center;
                margin-top: 1.5rem;
            }
            
            .back a {
                color: #8B6F47;
                text-decoration: none;
            }
            
            .back a:hover {
                color: #FF8A3C;
            }
            
            .success-icon {
                text-align: center;
                font-size: 4rem;
                margin-bottom: 1rem;
            }
        </style>
    </head>
    <body>
        <div class="reset-container">
            <div class="logo-section">
                <div class="logo-icon">
                    <img src="/purrcats/assets/images/logo.png" alt="PurrCats">
                </div>
                <h1>Atur Ulang Password</h1>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if ($step === 1): ?>
                <div class="info-box">
                    ℹ️ Masukkan username atau email Anda
                </div>
                
                <div class="tabs">
                    <button class="tab active" onclick="switchTab('user', this)">Adopter</button>
                    <button class="tab" onclick="switchTab('admin', this)">Admin</button>
                </div>
                
                <form method="POST">
                    <input type="hidden" name="user_type" id="user_type" value="user">
                    
                    <div class="form-group">
                        <label>Username atau Email</label>
                        <input type="text" name="identifier" required autofocus>
                    </div>
                    
                    <button type="submit" name="verify" class="btn">Verifikasi</button>
                </form>
                
            <?php elseif ($step === 2): ?>
                <div class="info-box">
                    ℹ️ Akun: <strong><?php echo htmlspecialchars($_SESSION['reset_username']); ?></strong>
                </div>
                
                <form method="POST">
                    <div class="form-group">
                        <label>Password Baru</label>
                        <input type="password" name="new_password" required autofocus>
                        <small>Minimal 6 karakter</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Konfirmasi Password</label>
                        <input type="password" name="confirm_password" required>
                    </div>
                    
                    <button type="submit" name="reset" class="btn">Reset Password</button>
                </form>
                
            <?php elseif ($step === 3): ?>
                <div class="success-icon">✅</div>
                <div style="text-align: center;">
                    <h2 style="color: #3D2817; margin-bottom: 1rem;">Berhasil!</h2>
                    <p style="color: #6B5744; margin-bottom: 2rem;">Password Anda telah direset</p>
                    <a href="login.php" class="btn" style="display: inline-block; text-decoration: none; width: auto; padding: 1rem 3rem;">
                        Login Sekarang
                    </a>
                </div>
            <?php endif; ?>
            
            <div class="back">
                <a href="login.php">← Kembali ke Login</a>
            </div>
        </div>
        
        <script>
            function switchTab(type, button) {
                document.querySelectorAll('.tab').forEach(btn => btn.classList.remove('active'));
                button.classList.add('active');
                document.getElementById('user_type').value = type;
            }
        </script>
    </body>
</html>