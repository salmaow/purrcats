<?php
    require_once '../config.php';
    requireLogin();

    if (!isUser()) {
        header("Location: ../admin/dashboard.php");
        exit();
    }

    $adoption_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    if (!$adoption_id) {
        header("Location: dashboard.php");
        exit();
    }

    $db = getDBConnection();
    $stmt = $db->prepare("
        SELECT a.*, c.nama as nama_kucing, c.foto, c.umur, c.jenis_kelamin
        FROM adoptions a
        JOIN cats c ON a.cat_id = c.id
        WHERE a.id = ? AND a.user_id = ?
    ");
    $stmt->execute([$adoption_id, $_SESSION['user_id']]);
    $adoption = $stmt->fetch();

    if (!$adoption) {
        header("Location: dashboard.php");
        exit();
    }

    $page_title = 'Detail Adopsi';
    require_once '../includes/header.php';
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <style>
            .detail-container { max-width: 900px; margin: 2rem auto 5rem; padding: 0 2rem; }
            .detail-card { background: white; padding: 3rem; border-radius: 25px; box-shadow: 0 5px 30px rgba(0,0,0,0.1); border: 2px solid #FFE5CC; }
            .header-section { display: flex; gap: 2rem; align-items: center; margin-bottom: 2rem; padding-bottom: 2rem; border-bottom: 2px solid #FFE5CC; }
            .header-section img { width: 200px; height: 200px; object-fit: cover; border-radius: 20px; box-shadow: 0 3px 20px rgba(0,0,0,0.1); }
            .header-info h1 { color: #3D2817; font-size: 2.2rem; margin-bottom: 0.5rem; }
            .status-badge { padding: 0.6rem 1.5rem; border-radius: 20px; font-weight: 700; display: inline-block; margin-top: 1rem; }
            .status-pending { background: #FFF3E0; color: #FF9800; }
            .status-paid { background: #E8F5E9; color: #4CAF50; }
            .status-cancelled { background: #FFEBEE; color: #F44336; }
            .info-section { margin-bottom: 2rem; }
            .info-section h3 { color: #3D2817; margin-bottom: 1rem; font-size: 1.3rem; }
            .info-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; }
            .info-item { background: #FFF5E6; padding: 1rem; border-radius: 12px; }
            .info-item strong { color: #3D2817; display: block; margin-bottom: 0.3rem; font-size: 0.9rem; }
            .info-item span { color: #6B5744; font-size: 1.05rem; }
            .btn-back { background: #E0E0E0; color: #333; padding: 0.9rem 2rem; border-radius: 12px; text-decoration: none; display: inline-block; font-weight: 600; }
            @media (max-width: 768px) { .header-section { flex-direction: column; text-align: center; } .info-grid { grid-template-columns: 1fr; } }
        </style>
    </head>
    <body>
        <div class="detail-container">
            <div class="detail-card">
                <div class="header-section">
                    <img src="../<?php echo htmlspecialchars($adoption['foto']); ?>" alt="<?php echo htmlspecialchars($adoption['nama_kucing']); ?>" onerror="this.src='../assets/default-cat.jpg'">
                    <div class="header-info">
                        <h1><?php echo htmlspecialchars($adoption['nama_kucing']); ?></h1>
                        <p style="color: #6B5744; font-size: 1.1rem;">Transaksi ID: #<?php echo $adoption['id']; ?></p>
                        <div class="status-badge status-<?php echo $adoption['status_pembayaran']; ?>">
                            <?php
                            $statuses = ['pending' => '⏳ Menunggu Verifikasi', 'paid' => '✅ Pembayaran Verified', 'cancelled' => '❌ Dibatalkan'];
                            echo $statuses[$adoption['status_pembayaran']];
                            ?>
                        </div>
                    </div>
                </div>
                
                <div class="info-section">
                    <h3>📋 Informasi Transaksi</h3>
                    <div class="info-grid">
                        <div class="info-item">
                            <strong>Nama Adopter</strong>
                            <span><?php echo htmlspecialchars($adoption['nama_adopter']); ?></span>
                        </div>
                        <div class="info-item">
                            <strong>Email</strong>
                            <span><?php echo htmlspecialchars($adoption['email_adopter']); ?></span>
                        </div>
                        <div class="info-item">
                            <strong>No. Telepon</strong>
                            <span><?php echo htmlspecialchars($adoption['no_telepon_adopter']); ?></span>
                        </div>
                        <div class="info-item">
                            <strong>Mahar Dibayar</strong>
                            <span>Rp <?php echo number_format($adoption['mahar_dibayar'], 0, ',', '.'); ?></span>
                        </div>
                        <div class="info-item">
                            <strong>Tanggal Transaksi</strong>
                            <span><?php echo formatTanggalIndo($adoption['tanggal_adopsi']); ?></span>
                        </div>
                        <div class="info-item">
                            <strong>Jumlah Peliharaan</strong>
                            <span><?php echo $adoption['jumlah_peliharaan_saat_adopsi']; ?> ekor</span>
                        </div>
                    </div>
                </div>
                
                <div class="info-section">
                    <h3>📍 Alamat Pengiriman</h3>
                    <div style="background: #FFF5E6; padding: 1.5rem; border-radius: 12px;">
                        <p style="color: #3D2817; line-height: 1.7;"><?php echo nl2br(htmlspecialchars($adoption['alamat_lengkap'])); ?></p>
                    </div>
                </div>
                
                <?php if ($adoption['catatan_admin']): ?>
                    <div class="info-section">
                        <h3>💬 Catatan dari Admin</h3>
                        <div style="background: #E3F2FD; padding: 1.5rem; border-radius: 12px; border-left: 4px solid #2196F3;">
                            <p style="color: #1976D2;"><?php echo nl2br(htmlspecialchars($adoption['catatan_admin'])); ?></p>
                        </div>
                    </div>
                <?php endif; ?>
                
                <div style="margin-top: 2rem;">
                    <a href="dashboard.php" class="btn-back">← Kembali ke Dashboard</a>
                </div>
            </div>
        </div>
        
        <?php require_once '../includes/footer.php'; ?>
    </body>
</html>