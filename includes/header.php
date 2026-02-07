<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo isset($page_title) ? $page_title . ' - Purrcats' : 'Purrcats - E-Commerce Adopsi Kucing'; ?></title>
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body { 
                font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; 
                color: #3D2817; 
                background: #FFFBF5; 
                line-height: 1.6; 
            }
            
            /* Header Styles */
            header { 
                background: #FFFBF5; 
                padding: 1.2rem 0; 
                border-bottom: 2px solid #FFE5CC; 
                position: sticky; 
                top: 0; 
                z-index: 1000;
                box-shadow: 0 2px 10px rgba(255, 138, 60, 0.1);
            }
            
            nav { 
                max-width: 1200px; 
                margin: 0 auto; 
                display: flex; 
                justify-content: space-between; 
                align-items: center; 
                padding: 0 2rem; 
            }
            
            .logo { 
                display: flex; 
                align-items: center; 
                gap: 0.8rem; 
                text-decoration: none; 
                transition: transform 0.3s;
            }
            
            .logo:hover { transform: translateY(-2px); }
            
            .logo-icon {
                width: 50px;
                height: 50px;
                background: linear-gradient(135deg, #FFFBF5 0%, #FFFBF5 100%);
                border-radius: 12px;
                display: flex;
                align-items: center;
                justify-content: center;
                overflow: hidden;
                box-shadow: 0 4px 15px rgba(255, 138, 60, 0.3);
            }

            .logo-icon img {
                width: 100%;
                height: 100%;
                object-fit: contain;
                transform: scale(1.4);
            }

            .logo-text h1 { 
                font-size: 1.5rem; 
                color: #FF8A3C; 
                font-weight: 700; 
                margin: 0; 
            }
            
            .logo-text p { 
                font-size: 0.75rem; 
                color: #8B6F47; 
                margin: 0; 
            }
            
            .nav-menu { 
                display: flex; 
                gap: 2rem; 
                align-items: center; 
            }
            
            .nav-menu a { 
                color: #3D2817; 
                text-decoration: none; 
                font-weight: 500; 
                font-size: 0.95rem; 
                transition: all 0.3s;
                padding: 0.5rem 0;
                border-bottom: 2px solid transparent;
            }
            
            .nav-menu a:hover, 
            .nav-menu a.active { 
                color: #FF8A3C;
                border-bottom-color: #FF8A3C;
            }
            
            .btn-orange { 
                background: linear-gradient(135deg, #FF8A3C 0%, #FF7519 100%) !important; 
                color: white !important; 
                padding: 0.7rem 1.8rem; 
                border-radius: 25px; 
                text-decoration: none; 
                font-weight: 600;
                border: none !important;
                box-shadow: 0 4px 15px rgba(255, 138, 60, 0.3);
                transition: all 0.3s;
            }
            
            .btn-orange:hover { 
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(255, 138, 60, 0.4);
            }
            
            @media (max-width: 768px) { 
                .nav-menu { 
                    flex-direction: column;
                    gap: 1rem;
                }
                nav {
                    flex-direction: column;
                    gap: 1rem;
                }
            }
        </style>
    </head>
    <body>
    <header>
        <nav>
            <a href="index.php" class="logo">
                <div class="logo-icon">
                    <img src="/purrcats/assets/images/logo.png" alt="PurrCats">
                </div>
                
                <div class="logo-text">
                    <h1>PurrCats</h1>
                </div>
            </a>
            <div class="nav-menu">
                <a href="/purrcats/index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">Beranda</a>
                <a href="/purrcats/adopsi.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'adopsi.php' ? 'active' : ''; ?>">Katalog Kucing</a>
                <a href="/purrcats/tentang_kami.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'tentang_kami.php' ? 'active' : ''; ?>">Tentang Kami</a>
                <?php if (isLoggedIn()): ?>
                    <?php if (isAdmin()): ?>
                        <a href="/purrcats/admin/dashboard.php" class="nav-btn">Dashboard Admin</a>
                    <?php else: ?>
                        <a href="/purrcats/user/dashboard.php" class="nav-btn">Dashboard Saya</a>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="/purrcats/login.php" class="nav-btn">Masuk/Daftar</a>
                <?php endif; ?>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="/purrcats/logout.php" class="nav-btn">Logout</a>
                <?php endif; ?>
                <?php if(isset($_SESSION['admin_id'])): ?>
                    <a href="/purrcats/logout.php" class="nav-btn">Logout</a>
                <?php endif; ?>
            </div>
        </nav>
    </header>