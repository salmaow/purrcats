<?php
    require_once 'config.php';
    $page_title = 'Beranda';

    $db = getDBConnection();

    // Get featured cats (3 terbaru yang available)
    $stmt = $db->query("SELECT * FROM cats WHERE status = 'available' ORDER BY tanggal_ditambahkan DESC LIMIT 3");
    $featured_cats = $stmt->fetchAll();

    // Get stats
    $stmt = $db->query("SELECT COUNT(*) as total FROM cats WHERE status = 'available'");
    $total_available = $stmt->fetch()['total'];

    $stmt = $db->query("SELECT COUNT(*) as total FROM cats WHERE status = 'adopted'");
    $total_adopted = $stmt->fetch()['total'];

    $stmt = $db->query("SELECT COUNT(*) as total FROM users");
    $total_users = $stmt->fetch()['total'];

    require_once 'includes/header.php';
?>

<style>
    /* Hero Section */
    .hero { 
        background: linear-gradient(135deg, #FFF5E6 0%, #FFE5CC 100%); 
        padding: 5rem 2rem 4rem; 
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .hero::before {
        content: '🐾';
        position: absolute;
        font-size: 15rem;
        opacity: 0.05;
        top: -3rem;
        right: -3rem;
        transform: rotate(-15deg);
    }

    .hero-badge { 
        display: inline-block; 
        background: rgba(255, 138, 60, 0.2); 
        color: #FF8A3C; 
        padding: 0.6rem 1.5rem; 
        border-radius: 25px; 
        font-size: 0.9rem; 
        font-weight: 600; 
        margin-bottom: 1.5rem;
        border: 2px solid #FF8A3C;
    }

    .hero h2 { 
        font-size: 3rem; 
        color: #3D2817; 
        max-width: 900px; 
        margin: 0 auto 1.5rem; 
        line-height: 1.2; 
    }

    .hero .highlight {
        color: #FF8A3C;
        position: relative;
    }

    .hero p { 
        font-size: 1.2rem; 
        color: #6B5744; 
        max-width: 700px; 
        margin: 0 auto 2rem; 
        line-height: 1.8;
    }

    .hero-cta {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
        margin-top: 2rem;
    }

    .btn-primary {
        background: linear-gradient(135deg, #FF8A3C 0%, #FF7519 100%);
        color: white;
        padding: 1rem 2.5rem;
        border-radius: 30px;
        text-decoration: none;
        font-weight: 600;
        font-size: 1.1rem;
        box-shadow: 0 5px 20px rgba(255, 138, 60, 0.4);
        transition: all 0.3s;
        display: inline-block;
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(255, 138, 60, 0.5);
    }

    .btn-secondary {
        background: white;
        color: #FF8A3C;
        padding: 1rem 2.5rem;
        border-radius: 30px;
        text-decoration: none;
        font-weight: 600;
        font-size: 1.1rem;
        border: 2px solid #FF8A3C;
        transition: all 0.3s;
        display: inline-block;
    }

    .btn-secondary:hover {
        background: #FF8A3C;
        color: white;
    }

    /* Stats Section */
    .stats { 
        max-width: 1000px; 
        margin: -3rem auto 5rem; 
        padding: 0 2rem; 
        display: grid; 
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); 
        gap: 1.5rem; 
        position: relative; 
        z-index: 10; 
    }

    .stat-box { 
        background: white; 
        padding: 2rem 1.5rem; 
        border-radius: 20px; 
        text-align: center; 
        box-shadow: 0 5px 25px rgba(0,0,0,0.08);
        border: 2px solid #FFE5CC;
        transition: all 0.3s;
    }

    .stat-box:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(255, 138, 60, 0.2);
        border-color: #FF8A3C;
    }

    .stat-box .icon { 
        font-size: 2.5rem; 
        margin-bottom: 1rem; 
    }

    .stat-box h3 { 
        font-size: 2.5rem; 
        color: #FF8A3C; 
        margin-bottom: 0.5rem; 
        font-weight: 700; 
    }

    .stat-box p { 
        color: #6B5744; 
        font-size: 0.95rem;
        font-weight: 500;
    }

    /* Featured Section */
    .section { 
        max-width: 1200px; 
        margin: 0 auto 5rem; 
        padding: 0 2rem; 
    }

    .section-title { 
        text-align: center; 
        margin-bottom: 3rem; 
    }

    .section-title .badge {
        display: inline-block;
        background: rgba(255, 138, 60, 0.1);
        color: #FF8A3C;
        padding: 0.5rem 1.2rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        margin-bottom: 1rem;
    }

    .section-title h2 { 
        font-size: 2.5rem; 
        color: #3D2817; 
        margin-bottom: 1rem; 
    }

    .section-title p { 
        color: #6B5744; 
        font-size: 1.1rem; 
        max-width: 700px; 
        margin: 0 auto; 
    }

    /* Cats Grid */
    .cats-grid { 
        display: grid; 
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); 
        gap: 2rem; 
        margin-bottom: 2.5rem; 
    }

    .cat-card { 
        background: white; 
        border-radius: 20px; 
        overflow: hidden; 
        box-shadow: 0 3px 20px rgba(0,0,0,0.08);
        transition: all 0.3s;
        border: 2px solid #FFE5CC;
    }

    .cat-card:hover { 
        transform: translateY(-8px); 
        box-shadow: 0 10px 30px rgba(255, 138, 60, 0.2);
        border-color: #FF8A3C;
    }

    .cat-image { 
        position: relative; 
        height: 280px; 
        overflow: hidden;
        background: #f5f5f5;
    }

    .cat-image img { 
        width: 100%; 
        height: 100%; 
        object-fit: cover;
        transition: transform 0.5s;
    }

    .cat-card:hover .cat-image img {
        transform: scale(1.1);
    }

    .cat-badge { 
        position: absolute; 
        top: 1rem; 
        left: 1rem; 
        background: rgba(255, 255, 255, 0.95); 
        color: #FF8A3C; 
        padding: 0.5rem 1rem; 
        border-radius: 20px; 
        font-size: 0.85rem; 
        font-weight: 600;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .mahar-badge {
        position: absolute;
        bottom: 1rem;
        right: 1rem;
        background: linear-gradient(135deg, #FF8A3C 0%, #FF7519 100%);
        color: white;
        padding: 0.6rem 1.2rem;
        border-radius: 20px;
        font-weight: 700;
        font-size: 1rem;
        box-shadow: 0 3px 15px rgba(255, 138, 60, 0.4);
    }

    .cat-content { 
        padding: 1.8rem; 
    }

    .cat-content h3 { 
        font-size: 1.6rem; 
        color: #3D2817; 
        margin-bottom: 0.8rem;
        font-weight: 700;
    }

    .cat-tags { 
        display: flex; 
        flex-wrap: wrap; 
        gap: 0.6rem; 
        margin-bottom: 1rem; 
    }

    .cat-tag { 
        background: #FFF5E6; 
        color: #8B6F47; 
        padding: 0.4rem 0.9rem; 
        border-radius: 15px; 
        font-size: 0.85rem;
        border: 1px solid #FFE5CC;
    }

    .cat-story { 
        color: #6B5744; 
        font-size: 0.95rem; 
        line-height: 1.7; 
        margin-bottom: 1.2rem; 
        display: -webkit-box; 
        line-clamp: 3; 
        -webkit-box-orient: vertical; 
        overflow: hidden; 
    }

    .btn-detail { 
        display: inline-block; 
        color: #FF8A3C; 
        text-decoration: none; 
        font-weight: 600; 
        font-size: 0.95rem;
        transition: all 0.3s;
    }

    .btn-detail:hover {
        color: #FF7519;
        padding-left: 5px;
    }

    .view-all-btn { 
        text-align: center; 
        margin-top: 3rem; 
    }

    .btn-brown { 
        background: linear-gradient(135deg, #5D4E42 0%, #3D2817 100%); 
        color: white; 
        padding: 1rem 3rem; 
        border-radius: 30px; 
        text-decoration: none; 
        font-weight: 600;
        display: inline-block;
        font-size: 1.1rem;
        box-shadow: 0 5px 20px rgba(61, 40, 23, 0.3);
        transition: all 0.3s;
    }

    .btn-brown:hover { 
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(61, 40, 23, 0.4);
    }

    /* Why Us Section */
    .why-us-section { 
        background: linear-gradient(135deg, #FFF5E6 0%, #FFE5CC 100%); 
        padding: 5rem 2rem; 
        margin: 5rem 0;
    }

    .why-us-wrapper { 
        max-width: 1100px; 
        margin: 0 auto; 
    }

    .why-us-wrapper .section-title {
        margin-bottom: 3rem;
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
    }

    .feature-card {
        background: white;
        padding: 2rem;
        border-radius: 20px;
        text-align: center;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        transition: all 0.3s;
        border: 2px solid transparent;
    }

    .feature-card:hover {
        transform: translateY(-5px);
        border-color: #FF8A3C;
        box-shadow: 0 8px 25px rgba(255, 138, 60, 0.2);
    }

    .feature-card .icon {
        font-size: 3rem;
        margin-bottom: 1rem;
    }

    .feature-card h3 {
        font-size: 1.3rem;
        color: #3D2817;
        margin-bottom: 0.8rem;
    }

    .feature-card p {
        color: #6B5744;
        line-height: 1.7;
    }

    .empty-state { 
        text-align: center; 
        padding: 5rem 2rem; 
    }

    .empty-state .icon { 
        font-size: 5rem; 
        margin-bottom: 1rem; 
    }

    .empty-state h3 { 
        font-size: 1.8rem; 
        color: #3D2817; 
        margin-bottom: 1rem; 
    }

    .empty-state p { 
        color: #6B5744; 
        font-size: 1.1rem; 
    }

    @media (max-width: 768px) { 
        .hero h2 { font-size: 2rem; }
        .cats-grid { grid-template-columns: 1fr; }
        .stats { margin-top: -2rem; }
        .hero-cta { flex-direction: column; align-items: center; }
        .features-grid { grid-template-columns: 1fr; }
    }
</style>

<section class="hero">
    <span class="hero-badge">Selamat datang di PurrCats</span>
    <h2>Adopt <span class="highlight">Don't Shop</span></h2>
    <p>Setiap transaksi adalah bentuk tanggung jawab seumur hidup untuk memberikan rumah penuh kasih.</p>
    <div class="hero-cta">
        <a href="adopsi.php" class="btn-primary">Lihat Katalog Kucing</a>
        <a href="tentang_kami.php" class="btn-secondary">Pelajari Lebih Lanjut</a>
    </div>
</section>

<div class="stats">
    <div class="stat-box">
        <div class="icon">🏪</div>
        <h3><?php echo $total_available; ?></h3>
        <p>Kucing Siap Adopsi</p>
    </div>
    <div class="stat-box">
        <div class="icon">✅</div>
        <h3><?php echo $total_adopted; ?></h3>
        <p>Berhasil Diadopsi</p>
    </div>
    <div class="stat-box">
        <div class="icon">👥</div>
        <h3><?php echo $total_users; ?></h3>
        <p>Adopter Terdaftar</p>
    </div>
</div>

<section class="section">
    <div class="section-title">
        <!-- <span class="badge">🌟 Produk Unggulan</span> -->
        <h2>Pilih Kucing</h2>
        <p>Kucing-kucing siap menemukan rumah baru mereka.</p>
    </div>
    
    <?php if (count($featured_cats) > 0): ?>
        <div class="cats-grid">
            <?php foreach ($featured_cats as $cat): ?>
                <div class="cat-card">
                    <div class="cat-image">
                        <img src="<?php echo htmlspecialchars($cat['foto'] ?: 'assets/default-cat.jpg'); ?>" 
                             alt="<?php echo htmlspecialchars($cat['nama']); ?>"
                             onerror="this.src='assets/default-cat.jpg'">
                        <span class="cat-badge">✨ Available</span>
                        <span class="mahar-badge">Rp <?php echo number_format($cat['mahar'], 0, ',', '.'); ?></span>
                    </div>
                    <div class="cat-content">
                        <h3><?php echo htmlspecialchars($cat['nama']); ?></h3>
                        <div class="cat-tags">
                            <span class="cat-tag">🎂 <?php echo htmlspecialchars($cat['umur']); ?></span>
                            <span class="cat-tag">⚥ <?php echo htmlspecialchars($cat['jenis_kelamin']); ?></span>
                        </div>
                        <p class="cat-story">
                            <?php echo htmlspecialchars(substr($cat['kondisi'], 0, 150)); ?>...
                        </p>
                        <a href="detail_kucing.php?id=<?php echo $cat['id']; ?>" class="btn-detail">
                            Lihat Detail & Adopsi →
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="view-all-btn">
            <a href="adopsi.php" class="btn-brown">Lihat Semua Kucing (<?php echo $total_available; ?> Kucing)</a>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <div class="icon">🐱</div>
            <h3>Belum Ada Kucing Tersedia</h3>
            <p>Saat ini stok kucing sedang kosong. Silakan cek kembali nanti!</p>
        </div>
    <?php endif; ?>
</section>

<section class="why-us-section">
    <div class="why-us-wrapper">
        <div class="section-title">
            <!-- <span class="badge">Keunggulan Kami</span> -->
            <h2>Mengapa Memilih Purrcats?</h2>
            <p>Platform adopsi kucing dengan sistem transparan dan bertanggung jawab</p>
        </div>
        
        <div class="features-grid">
            <div class="feature-card">
                <div class="icon">💰</div>
                <h3>Mahar Transparan</h3>
                <p>Sistem mahar Rp 100rb-500rb sebagai bentuk komitmen. Semua biaya jelas dan tercatat dalam transaksi.</p>
            </div>
            
            <div class="feature-card">
                <div class="icon">🏥</div>
                <h3>Sudah Divaksin</h3>
                <p>Setiap kucing sudah melalui pemeriksaan kesehatan, vaksinasi lengkap, dan siap untuk diadopsi.</p>
            </div>
            
            <div class="feature-card">
                <div class="icon">📋</div>
                <h3>Proses Jelas</h3>
                <p>Alur transaksi yang mudah: pilih kucing → checkout → upload bukti bayar → verifikasi admin → kucing siap diadopsi!</p>
            </div>
            
            <div class="feature-card">
                <div class="icon">🤝</div>
                <h3>Pendampingan</h3>
                <p>Kami memberikan konsultasi gratis untuk memastikan kucing beradaptasi dengan baik.</p>
            </div>
            
            <div class="feature-card">
                <div class="icon">📸</div>
                <h3>Dokumentasi Lengkap</h3>
                <p>Setiap kucing memiliki cerita rescue dan fkondisi yang berbeda-beda.</p>
            </div>
            
            <div class="feature-card">
                <div class="icon">🌍</div>
                <h3>Ramah Lingkungan</h3>
                <p>Kami menggunakan produk ramah lingkungan dan mengelola limbah dengan baik.</p>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>