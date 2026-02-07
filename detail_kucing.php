<?php
    require_once 'config.php';

    $cat_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    if (!$cat_id) {
        header("Location: adopsi.php");
        exit();
    }

    $db = getDBConnection();
    $stmt = $db->prepare("SELECT * FROM cats WHERE id = ? AND status = 'available'");
    $stmt->execute([$cat_id]);
    $cat = $stmt->fetch();

    if (!$cat) {
        header("Location: adopsi.php");
        exit();
    }

    $page_title = 'Detail ' . $cat['nama'];
    require_once 'includes/header.php';
?>

<style>
    .detail-container { 
        max-width: 1200px; 
        margin: 2rem auto 5rem; 
        padding: 0 2rem; 
    }

    .breadcrumb {
        margin-bottom: 2rem;
        font-size: 0.9rem;
    }

    .breadcrumb a {
        color: #FF8A3C;
        text-decoration: none;
    }

    .breadcrumb a:hover {
        text-decoration: underline;
    }

    .breadcrumb span {
        color: #6B5744;
        margin: 0 0.5rem;
    }

    .product-detail {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 3rem;
        background: white;
        padding: 3rem;
        border-radius: 25px;
        box-shadow: 0 5px 30px rgba(0,0,0,0.1);
        border: 2px solid #FFE5CC;
    }

    .product-images {
        position: sticky;
        top: 100px;
        height: fit-content;
    }

    .main-image {
        width: 100%;
        height: 500px;
        object-fit: cover;
        border-radius: 20px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        margin-bottom: 1rem;
    }

    .product-info h1 {
        font-size: 2.5rem;
        color: #3D2817;
        margin-bottom: 1rem;
    }

    .status-available {
        display: inline-block;
        background: #e8f5e9;
        color: #4caf50;
        padding: 0.5rem 1.2rem;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.9rem;
        margin-bottom: 1.5rem;
    }

    .price-section {
        background: linear-gradient(135deg, #FFF5E6 0%, #FFE5CC 100%);
        padding: 2rem;
        border-radius: 20px;
        margin-bottom: 2rem;
        border: 2px solid #FF8A3C;
    }

    .price-label {
        font-size: 0.9rem;
        color: #6B5744;
        margin-bottom: 0.5rem;
    }

    .price-amount {
        font-size: 2.5rem;
        color: #FF8A3C;
        font-weight: 700;
    }

    .price-note {
        font-size: 0.85rem;
        color: #6B5744;
        margin-top: 0.5rem;
        font-style: italic;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
        margin-bottom: 2rem;
        padding: 1.5rem;
        background: #FFF5E6;
        border-radius: 15px;
    }

    .info-item {
        display: flex;
        align-items: center;
        gap: 0.8rem;
    }

    .info-item .icon {
        font-size: 1.8rem;
    }

    .info-item .content {
        flex: 1;
    }

    .info-item .label {
        font-size: 0.85rem;
        color: #8B6F47;
        margin-bottom: 0.2rem;
    }

    .info-item .value {
        font-size: 1.1rem;
        color: #3D2817;
        font-weight: 600;
    }

    .section-title {
        font-size: 1.5rem;
        color: #3D2817;
        margin-bottom: 1rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .kondisi-text {
        color: #5D4E42;
        line-height: 1.9;
        font-size: 1.05rem;
        margin-bottom: 2rem;
        white-space: pre-line;
    }

    .checkout-section {
        background: linear-gradient(135deg, #FF8A3C 0%, #FF7519 100%);
        padding: 2rem;
        border-radius: 20px;
        color: white;
        text-align: center;
        margin-top: 2rem;
    }

    .checkout-section h3 {
        font-size: 1.8rem;
        margin-bottom: 1rem;
    }

    .checkout-section p {
        margin-bottom: 1.5rem;
        font-size: 1.05rem;
        opacity: 0.95;
    }

    .btn-checkout {
        background: white;
        color: #FF8A3C;
        padding: 1.2rem 3rem;
        border-radius: 30px;
        text-decoration: none;
        font-weight: 700;
        font-size: 1.2rem;
        display: inline-block;
        transition: all 0.3s;
        box-shadow: 0 5px 20px rgba(0,0,0,0.2);
    }

    .btn-checkout:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.3);
    }

    .btn-login {
        background: white;
        color: #FF8A3C;
        padding: 1.2rem 3rem;
        border-radius: 30px;
        text-decoration: none;
        font-weight: 700;
        font-size: 1.2rem;
        display: inline-block;
        transition: all 0.3s;
        margin: 0 0.5rem;
    }

    .features-list {
        background: white;
        padding: 2rem;
        border-radius: 15px;
        margin-top: 2rem;
        border: 2px solid #FFE5CC;
    }

    .features-list h4 {
        color: #3D2817;
        margin-bottom: 1rem;
        font-size: 1.2rem;
    }

    .features-list ul {
        list-style: none;
        padding: 0;
    }

    .features-list li {
        padding: 0.8rem 0;
        border-bottom: 1px solid #FFE5CC;
        color: #5D4E42;
        display: flex;
        align-items: center;
        gap: 0.8rem;
    }

    .features-list li:last-child {
        border-bottom: none;
    }

    @media (max-width: 968px) {
        .product-detail {
            grid-template-columns: 1fr;
            gap: 2rem;
        }
        
        .product-images {
            position: static;
        }
        
        .main-image {
            height: 400px;
        }
        
        .info-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="detail-container">
    <div class="breadcrumb">
        <a href="index.php">🏠 Beranda</a>
        <span>/</span>
        <a href="adopsi.php">📦 Katalog</a>
        <span>/</span>
        <span><?php echo htmlspecialchars($cat['nama']); ?></span>
    </div>
    
    <div class="product-detail">
        <div class="product-images">
            <img src="<?php echo htmlspecialchars($cat['foto'] ?: 'assets/default-cat.jpg'); ?>" 
                 alt="<?php echo htmlspecialchars($cat['nama']); ?>" 
                 class="main-image"
                 onerror="this.src='assets/default-cat.jpg'">
        </div>
        
        <div class="product-info">
            <h1><?php echo htmlspecialchars($cat['nama']); ?></h1>
            <span class="status-available">✅ Siap Diadopsi</span>
            
            <div class="price-section">
                <div class="price-label">Mahar Komitmen:</div>
                <div class="price-amount">Rp <?php echo number_format($cat['mahar'], 0, ',', '.'); ?></div>
                <div class="price-note">*Mahar sebagai bentuk tanggung jawab seumur hidup</div>
            </div>
            
            <div class="info-grid">
                <div class="info-item">
                    <div class="icon">🎂</div>
                    <div class="content">
                        <div class="label">Usia</div>
                        <div class="value"><?php echo htmlspecialchars($cat['umur']); ?></div>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="icon">⚥</div>
                    <div class="content">
                        <div class="label">Jenis Kelamin</div>
                        <div class="value"><?php echo htmlspecialchars($cat['jenis_kelamin']); ?></div>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="icon">📅</div>
                    <div class="content">
                        <div class="label">Tanggal Rescue</div>
                        <div class="value"><?php echo formatTanggalIndo($cat['tanggal_rescue']); ?></div>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="icon">🏥</div>
                    <div class="content">
                        <div class="label">Status</div>
                        <div class="value">Divaksin & Sehat</div>
                    </div>
                </div>
            </div>
            
            <h3 class="section-title">📖 Cerita & Kondisi</h3>
            <div class="kondisi-text">
                <?php echo nl2br(htmlspecialchars($cat['kondisi'])); ?>
            </div>
            
            <div class="features-list">
                <h4>✨ Yang Anda Dapatkan:</h4>
                <ul>
                    <li>✅ Kucing sudah divaksin lengkap</li>
                    <li>✅ Sudah diperiksa kesehatan oleh dokter hewan</li>
                    <li>✅ Konsultasi gratis</li>
                    <li>✅ Panduan perawatan lengkap</li>
                    <li>✅ Support grup adopter</li>
                    <li>✅ Update rutin kondisi kucing</li>
                </ul>
            </div>
            
            <div class="checkout-section">
                <h3>💝 Siap Memberikan Rumah untuk <?php echo htmlspecialchars($cat['nama']); ?>?</h3>
                <p>Klik tombol di bawah untuk melanjutkan proses adopsi</p>
                
                <?php if (isLoggedIn() && isUser()): ?>
                    <a href="checkout.php?cat_id=<?php echo $cat['id']; ?>" class="btn-checkout">
                        🛒 Adopsi Sekarang
                    </a>
                <?php elseif (isLoggedIn() && isAdmin()): ?>
                    <p style="opacity: 0.9; margin-top: 1rem;">Anda login sebagai admin. Gunakan akun user untuk mengadopsi.</p>
                <?php else: ?>
                    <a href="login.php?redirect=detail_kucing.php?id=<?php echo $cat['id']; ?>" class="btn-login">
                        🔐 Masuk untuk Adopsi
                    </a>
                    <p style="margin-top: 1rem; font-size: 0.9rem;">Silakan login atau daftar terlebih dahulu untuk melanjutkan</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>