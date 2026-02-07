<?php
    require_once '../config.php';
    requireAdmin();

    $db = getDBConnection();

    // Get statistics
    $stmt = $db->query("SELECT COUNT(*) as total FROM cats WHERE status = 'available'");
    $total_available = $stmt->fetch()['total'];

    $stmt = $db->query("SELECT COUNT(*) as total FROM cats WHERE status = 'adopted'");
    $total_adopted = $stmt->fetch()['total'];

    $stmt = $db->query("SELECT COUNT(*) as total FROM adoptions WHERE status_pembayaran = 'pending'");
    $pending_payments = $stmt->fetch()['total'];

    $stmt = $db->query("SELECT COUNT(*) as total FROM users");
    $total_users = $stmt->fetch()['total'];

    $stmt = $db->query("SELECT SUM(mahar_dibayar) as total FROM adoptions WHERE status_pembayaran = 'paid'");
    $total_revenue = $stmt->fetch()['total'] ?? 0;

    // Get recent cats
    $stmt = $db->query("SELECT * FROM cats ORDER BY tanggal_ditambahkan DESC LIMIT 5");
    $recent_cats = $stmt->fetchAll();

    // Get pending adoptions
    $stmt = $db->query("
        SELECT a.*, c.nama as nama_kucing, u.username, u.nama_lengkap
        FROM adoptions a
        JOIN cats c ON a.cat_id = c.id
        JOIN users u ON a.user_id = u.id
        WHERE a.status_pembayaran = 'pending'
        ORDER BY a.tanggal_adopsi DESC
        LIMIT 10
    ");
    $pending_adoptions = $stmt->fetchAll();

    $page_title = 'Admin Dashboard';
    require_once '../includes/header.php';
?>

<style>
    .admin-container {
        max-width: 1400px;
        margin: 2rem auto 5rem;
        padding: 0 2rem;
    }

    .admin-header {
        background: linear-gradient(135deg, #3D2817 0%, #2D1E10 100%);
        padding: 3rem 2rem;
        border-radius: 25px;
        color: white;
        margin-bottom: 3rem;
        box-shadow: 0 5px 30px rgba(61, 40, 23, 0.3);
    }

    .admin-header h1 {
        font-size: 2.5rem;
        margin-bottom: 0.5rem;
    }

    .admin-header p {
        font-size: 1.1rem;
        opacity: 0.9;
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

    .btn-success {
        background: linear-gradient(135deg, #4CAF50 0%, #388E3C 100%);
        color: white;
        padding: 0.9rem 2rem;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 600;
        display: inline-block;
        box-shadow: 0 3px 15px rgba(76, 175, 80, 0.3);
        transition: all 0.3s;
    }

    .btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(76, 175, 80, 0.4);
    }

    .btn-info {
        background: #2196F3;
        color: white;
        padding: 0.6rem 1.2rem;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.85rem;
        display: inline-block;
        transition: all 0.3s;
    }

    .btn-info:hover {
        background: #1976D2;
        transform: translateY(-2px);
    }

    .btn-danger {
        background: #F44336;
        color: white;
        padding: 0.6rem 1.2rem;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.85rem;
        display: inline-block;
        transition: all 0.3s;
    }

    .btn-danger:hover {
        background: #D32F2F;
        transform: translateY(-2px);
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    table th, table td {
        padding: 1rem;
        text-align: left;
        border-bottom: 1px solid #FFE5CC;
    }

    table th {
        background: #FFF5E6;
        color: #3D2817;
        font-weight: 600;
        font-size: 0.9rem;
    }

    table tr:hover {
        background: #FFFBF5;
    }

    .status-badge {
        padding: 0.4rem 1rem;
        border-radius: 15px;
        font-size: 0.85rem;
        font-weight: 600;
        display: inline-block;
    }

    .status-available {
        background: #E8F5E9;
        color: #4CAF50;
    }

    .status-adopted {
        background: #E3F2FD;
        color: #2196F3;
    }

    .status-reserved {
        background: #FFF3E0;
        color: #FF9800;
    }

    .action-buttons {
        display: flex;
        gap: 0.5rem;
    }

    .empty-state {
        text-align: center;
        padding: 3rem;
        color: #999;
    }

    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        table {
            font-size: 0.85rem;
        }
    }
</style>

<div class="admin-container">
    <div class="admin-header">
        <h1>👨‍💼 Dashboard Admin</h1>
        <p>Selamat datang, <?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?>! Kelola website Purrcats E-Commerce</p>
    </div>
    
    <div class="stats-grid">
        <div class="stat-card">
            <div class="icon">🐱</div>
            <div class="number"><?php echo $total_available; ?></div>
            <div class="label">Kucing Tersedia</div>
        </div>
        
        <div class="stat-card">
            <div class="icon">❤️</div>
            <div class="number"><?php echo $total_adopted; ?></div>
            <div class="label">Berhasil Diadopsi</div>
        </div>
        
        <div class="stat-card">
            <div class="icon">⏳</div>
            <div class="number"><?php echo $pending_payments; ?></div>
            <div class="label">Pembayaran Pending</div>
        </div>
        
        <div class="stat-card">
            <div class="icon">👥</div>
            <div class="number"><?php echo $total_users; ?></div>
            <div class="label">Total User</div>
        </div>
        
        <div class="stat-card">
            <div class="icon">💰</div>
            <div class="number">Rp <?php echo number_format($total_revenue / 1000, 0); ?>K</div>
            <div class="label">Total Revenue</div>
        </div>
    </div>
    
    <div class="section">
        <div class="section-header">
            <h2>🐾 Kucing Terbaru</h2>
            <a href="add_cat.php" class="btn-success">+ Tambah Kucing Baru</a>
        </div>
        
        <?php if (count($recent_cats) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Umur</th>
                        <th>Jenis Kelamin</th>
                        <th>Mahar</th>
                        <th>Status</th>
                        <th>Tanggal Rescue</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_cats as $cat): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($cat['nama']); ?></strong></td>
                            <td><?php echo htmlspecialchars($cat['umur']); ?></td>
                            <td><?php echo htmlspecialchars($cat['jenis_kelamin']); ?></td>
                            <td>Rp <?php echo number_format($cat['mahar'], 0, ',', '.'); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo $cat['status']; ?>">
                                    <?php echo ucfirst($cat['status']); ?>
                                </span>
                            </td>
                            <td><?php echo formatTanggalIndo($cat['tanggal_rescue']); ?></td>
                            <td>
                                <div class="action-buttons">
                                    <a href="../detail_kucing.php?id=<?php echo $cat['id']; ?>" class="btn-info">Lihat</a>
                                    <a href="edit_cat.php?id=<?php echo $cat['id']; ?>" class="btn-info">Edit</a>
                                    <a href="delete_cat.php?id=<?php echo $cat['id']; ?>" class="btn-danger" onclick="return confirm('Yakin hapus kucing ini?')">Hapus</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty-state">
                <p>Belum ada kucing yang ditambahkan.</p>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="section">
        <div class="section-header">
            <h2>💳 Pembayaran Pending</h2>
            <a href="manage_adoptions.php" class="btn-info">Lihat Semua Transaksi</a>
        </div>
        
        <?php if (count($pending_adoptions) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Adopter</th>
                        <th>Username</th>
                        <th>Kucing</th>
                        <th>Mahar</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pending_adoptions as $adoption): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($adoption['nama_lengkap']); ?></strong></td>
                            <td><?php echo htmlspecialchars($adoption['username']); ?></td>
                            <td><?php echo htmlspecialchars($adoption['nama_kucing']); ?></td>
                            <td>Rp <?php echo number_format($adoption['mahar_dibayar'], 0, ',', '.'); ?></td>
                            <td><?php echo formatTanggalIndo($adoption['tanggal_adopsi']); ?></td>
                            <td>
                                <a href="verify_payment.php?id=<?php echo $adoption['id']; ?>" class="btn-success">Verifikasi</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty-state">
                <p>Tidak ada pembayaran yang pending.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>