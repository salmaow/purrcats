<?php
    require_once '../config.php';
    requireLogin();

    if (!isUser()) {
        header("Location: ../admin/dashboard.php");
        exit();
    }

    $db = getDBConnection();

    // Get user's adoptions
    $stmt = $db->prepare("
        SELECT a.*, c.nama, c.foto, c.umur, c.jenis_kelamin
        FROM adoptions a
        JOIN cats c ON a.cat_id = c.id
        WHERE a.user_id = ?
        ORDER BY a.tanggal_adopsi DESC
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $my_adoptions = $stmt->fetchAll();

    // Count stats
    $total_adoptions = count($my_adoptions);
    $pending_count = count(array_filter($my_adoptions, fn($a) => $a['status_pembayaran'] === 'pending'));
    $paid_count = count(array_filter($my_adoptions, fn($a) => $a['status_pembayaran'] === 'paid'));

    // Available cats count
    $stmt = $db->query("SELECT COUNT(*) as total FROM cats WHERE status = 'available'");
    $available_cats = $stmt->fetch()['total'];

    $page_title = 'Dashboard Saya';
    require_once '../includes/header.php';
?>

<style>
    .dashboard-container {
        max-width: 1200px;
        margin: 2rem auto 5rem;
        padding: 0 2rem;
    }

    .welcome-section {
        background: linear-gradient(135deg, #FF8A3C 0%, #FF7519 100%);
        padding: 3rem 2rem;
        border-radius: 25px;
        color: white;
        margin-bottom: 3rem;
        box-shadow: 0 5px 30px rgba(255, 138, 60, 0.3);
    }

    .welcome-section h1 {
        font-size: 2.3rem;
        margin-bottom: 0.5rem;
    }

    .welcome-section p {
        font-size: 1.1rem;
        opacity: 0.95;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 1.5rem;
        margin-bottom: 3rem;
    }

    .stat-card {
        background: white;
        padding: 2rem 1.5rem;
        border-radius: 20px;
        text-align: center;
        box-shadow: 0 3px 20px rgba(0,0,0,0.08);
        border: 2px solid #FFE5CC;
        transition: all 0.3s;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(255, 138, 60, 0.2);
        border-color: #FF8A3C;
    }

    .stat-card .icon {
        font-size: 2.5rem;
        margin-bottom: 1rem;
    }

    .stat-card .number {
        font-size: 2.5rem;
        font-weight: 700;
        color: #FF8A3C;
        margin-bottom: 0.5rem;
    }

    .stat-card .label {
        color: #6B5744;
        font-size: 0.95rem;
        font-weight: 500;
    }

    .section {
        background: white;
        padding: 2.5rem;
        border-radius: 20px;
        box-shadow: 0 3px 20px rgba(0,0,0,0.08);
        margin-bottom: 2rem;
        border: 2px solid #FFE5CC;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #FFE5CC;
    }

    .section-header h2 {
        color: #3D2817;
        font-size: 1.8rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-primary {
        background: linear-gradient(135deg, #FF8A3C 0%, #FF7519 100%);
        color: white;
        padding: 0.9rem 2rem;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 600;
        display: inline-block;
        box-shadow: 0 3px 15px rgba(255, 138, 60, 0.3);
        transition: all 0.3s;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(255, 138, 60, 0.4);
    }

    .adoptions-grid {
        display: grid;
        gap: 2rem;
    }

    .adoption-card {
        border: 2px solid #FFE5CC;
        border-radius: 20px;
        padding: 2rem;
        display: grid;
        grid-template-columns: 180px 1fr auto;
        gap: 2rem;
        align-items: center;
        transition: all 0.3s;
        background: #FFFBF5;
    }

    .adoption-card:hover {
        border-color: #FF8A3C;
        box-shadow: 0 5px 20px rgba(255, 138, 60, 0.15);
        transform: translateY(-3px);
    }

    .adoption-card img {
        width: 180px;
        height: 180px;
        object-fit: cover;
        border-radius: 15px;
        box-shadow: 0 3px 15px rgba(0,0,0,0.1);
    }

    .adoption-info h3 {
        color: #3D2817;
        font-size: 1.6rem;
        margin-bottom: 0.8rem;
    }

    .adoption-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 0.8rem;
        margin-bottom: 1rem;
    }

    .meta-tag {
        background: white;
        color: #6B5744;
        padding: 0.4rem 1rem;
        border-radius: 12px;
        font-size: 0.85rem;
        border: 1px solid #FFE5CC;
    }

    .adoption-details {
        color: #6B5744;
        font-size: 0.95rem;
        line-height: 1.7;
    }

    .adoption-details p {
        margin-bottom: 0.5rem;
    }

    .adoption-details strong {
        color: #3D2817;
    }

    .status-badge {
        padding: 0.7rem 1.5rem;
        border-radius: 25px;
        font-weight: 700;
        text-align: center;
        font-size: 0.9rem;
        white-space: nowrap;
    }

    .status-pending {
        background: #FFF3E0;
        color: #FF9800;
        border: 2px solid #FF9800;
    }

    .status-paid {
        background: #E8F5E9;
        color: #4CAF50;
        border: 2px solid #4CAF50;
    }

    .status-cancelled {
        background: #FFEBEE;
        color: #F44336;
        border: 2px solid #F44336;
    }

    .empty-state {
        text-align: center;
        padding: 5rem 2rem;
    }

    .empty-state .icon {
        font-size: 5rem;
        margin-bottom: 1.5rem;
    }

    .empty-state h3 {
        color: #3D2817;
        font-size: 1.8rem;
        margin-bottom: 1rem;
    }

    .empty-state p {
        color: #6B5744;
        font-size: 1.1rem;
        margin-bottom: 2rem;
    }

    .tips-section {
        background: linear-gradient(135deg, #FFF5E6 0%, #FFE5CC 100%);
        padding: 2rem;
        border-radius: 20px;
        border: 2px solid #FF8A3C;
    }

    .tips-section h3 {
        color: #3D2817;
        font-size: 1.3rem;
        margin-bottom: 1rem;
    }

    .tips-section ul {
        margin-left: 1.5rem;
        color: #6B5744;
        line-height: 1.9;
    }

    .tips-section li {
        margin-bottom: 0.5rem;
    }

    @media (max-width: 968px) {
        .adoption-card {
            grid-template-columns: 1fr;
            text-align: center;
        }
        
        .adoption-card img {
            margin: 0 auto;
        }
    }
</style>

<div class="dashboard-container">
    <div class="welcome-section">
        <h1>👋 Halo, <?php echo htmlspecialchars($_SESSION['nama_lengkap'] ?? $_SESSION['username']); ?>!</h1>
        <p>Selamat datang di dashboard Anda. Kelola transaksi adopsi kucing Anda di sini.</p>
    </div>
    
    <div class="stats-grid">
        <div class="stat-card">
            <div class="icon">🛒</div>
            <div class="number"><?php echo $total_adoptions; ?></div>
            <div class="label">Total Transaksi</div>
        </div>
        
        <div class="stat-card">
            <div class="icon">⏳</div>
            <div class="number"><?php echo $pending_count; ?></div>
            <div class="label">Menunggu Verifikasi</div>
        </div>
        
        <div class="stat-card">
            <div class="icon">✅</div>
            <div class="number"><?php echo $paid_count; ?></div>
            <div class="label">Pembayaran Verified</div>
        </div>
        
        <div class="stat-card">
            <div class="icon">🐱</div>
            <div class="number"><?php echo $available_cats; ?></div>
            <div class="label">Kucing Tersedia</div>
        </div>
    </div>
    
    <div class="section">
        <div class="section-header">
            <h2>🛍️ Transaksi Adopsi Saya</h2>
            <a href="../adopsi.php" class="btn-primary">+ Adopsi Kucing Lagi</a>
        </div>
        
        <?php if (count($my_adoptions) > 0): ?>
            <div class="adoptions-grid">
                <?php foreach ($my_adoptions as $adoption): ?>
                    <div class="adoption-card">
                        <img src="../<?php echo htmlspecialchars($adoption['foto'] ?: 'assets/default-cat.jpg'); ?>" 
                             alt="<?php echo htmlspecialchars($adoption['nama']); ?>"
                             onerror="this.src='../assets/default-cat.jpg'">
                        
                        <div class="adoption-info">
                            <h3><?php echo htmlspecialchars($adoption['nama']); ?></h3>
                            
                            <div class="adoption-meta">
                                <span class="meta-tag">🎂 <?php echo htmlspecialchars($adoption['umur']); ?></span>
                                <span class="meta-tag">⚥ <?php echo htmlspecialchars($adoption['jenis_kelamin']); ?></span>
                            </div>
                            
                            <div class="adoption-details">
                                <p><strong>Mahar:</strong> Rp <?php echo number_format($adoption['mahar_dibayar'], 0, ',', '.'); ?></p>
                                <p><strong>Tanggal Transaksi:</strong> <?php echo formatTanggalIndo($adoption['tanggal_adopsi']); ?></p>
                                <p><strong>No. Telepon:</strong> <?php echo htmlspecialchars($adoption['no_telepon_adopter']); ?></p>
                                
                                <?php if ($adoption['status_pembayaran'] === 'paid'): ?>
                                    <p style="color: #4CAF50; font-weight: bold; margin-top: 1rem;">
                                        ✅ Pembayaran terverifikasi! Kami akan menghubungi Anda segera.
                                    </p>
                                <?php elseif ($adoption['status_pembayaran'] === 'pending'): ?>
                                    <p style="color: #FF9800; margin-top: 1rem;">
                                        ⏳ Menunggu verifikasi pembayaran dari admin
                                    </p>
                                <?php elseif ($adoption['status_pembayaran'] === 'cancelled'): ?>
                                    <p style="color: #F44336; margin-top: 1rem;">
                                        ❌ Transaksi dibatalkan
                                        <?php if ($adoption['catatan_admin']): ?>
                                            <br><small>Alasan: <?php echo htmlspecialchars($adoption['catatan_admin']); ?></small>
                                        <?php endif; ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div>
                            <div class="status-badge status-<?php echo $adoption['status_pembayaran']; ?>">
                                <?php
                                $status_text = [
                                    'pending' => '⏳ Pending',
                                    'paid' => '✅ Verified',
                                    'cancelled' => '❌ Cancelled'
                                ];
                                echo $status_text[$adoption['status_pembayaran']] ?? $adoption['status_pembayaran'];
                                ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="icon">🛒</div>
                <h3>Belum Ada Transaksi</h3>
                <p>Anda belum melakukan adopsi kucing. Yuk mulai adopsi sekarang!</p>
                <a href="../adopsi.php" class="btn-primary">📦 Lihat Katalog Kucing</a>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="tips-section">
        <h3>💡 Tips Merawat Kucing Adopsi</h3>
        <ul>
            <li><strong>Adaptasi:</strong> Beri waktu 1-2 minggu untuk kucing beradaptasi dengan rumah baru</li>
            <li><strong>Makanan:</strong> Konsistensi pemberian makan 2-3x sehari sangat penting</li>
            <li><strong>Litter Box:</strong> Tempatkan di lokasi yang tenang dan mudah diakses</li>
            <li><strong>Vaksinasi:</strong> Lanjutkan jadwal vaksinasi rutin setiap 6-12 bulan</li>
            <li><strong>Konsultasi:</strong> Hubungi kami kapan saja jika ada pertanyaan!</li>
        </ul>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>