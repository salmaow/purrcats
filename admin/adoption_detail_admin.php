<?php
require_once '../config.php';
requireAdmin();

$adoption_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$adoption_id) {
    header("Location: dashboard.php");
    exit();
}

$db = getDBConnection();
$stmt = $db->prepare("
    SELECT a.*, c.nama as nama_kucing, c.foto as foto_kucing, 
           u.username, u.nama_lengkap, u.email
    FROM adoptions a
    JOIN cats c ON a.cat_id = c.id
    JOIN users u ON a.user_id = u.id
    WHERE a.id = ?
");
$stmt->execute([$adoption_id]);
$adoption = $stmt->fetch();

if (!$adoption) {
    header("Location: dashboard.php");
    exit();
}

$page_title = 'Detail Transaksi Adopsi';
require_once '../includes/header.php';
?>

<style>
    /* Gunakan style yang sama seperti user/adoption_detail.php */
    .detail-container { max-width: 1000px; margin: 2rem auto 5rem; padding: 0 2rem; }
    .detail-card { background: white; padding: 3rem; border-radius: 25px; box-shadow: 0 5px 30px rgba(0,0,0,0.1); border: 2px solid #FFE5CC; }
    /* ... dst sama seperti adoption_detail.php user ... */
    
    .admin-actions {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
    }
</style>

<div class="detail-container">
    <div class="detail-card">
        <h1>📋 Detail Transaksi Adopsi #<?php echo $adoption['id']; ?></h1>
        
        <!-- Foto Kucing & Info Dasar -->
        <div class="header-section">
            <img src="../<?php echo $adoption['foto_kucing']; ?>" alt="<?php echo $adoption['nama_kucing']; ?>">
            <div>
                <h2><?php echo $adoption['nama_kucing']; ?></h2>
                <div class="status-badge status-<?php echo $adoption['status_pembayaran']; ?>">
                    <?php
                    $statuses = [
                        'pending' => '⏳ Menunggu Verifikasi',
                        'paid' => '✅ Verified',
                        'cancelled' => '❌ Dibatalkan'
                    ];
                    echo $statuses[$adoption['status_pembayaran']];
                    ?>
                </div>
            </div>
        </div>
        
        <!-- Data Adopter -->
        <div class="info-section">
            <h3>👤 Data Adopter</h3>
            <div class="info-grid">
                <div class="info-item">
                    <strong>Nama Lengkap:</strong>
                    <span><?php echo htmlspecialchars($adoption['nama_lengkap']); ?></span>
                </div>
                <div class="info-item">
                    <strong>Username:</strong>
                    <span><?php echo htmlspecialchars($adoption['username']); ?></span>
                </div>
                <div class="info-item">
                    <strong>Email:</strong>
                    <span><?php echo htmlspecialchars($adoption['email_adopter']); ?></span>
                </div>
                <div class="info-item">
                    <strong>No. Telepon:</strong>
                    <span><?php echo htmlspecialchars($adoption['no_telepon_adopter']); ?></span>
                </div>
            </div>
        </div>
        
        <!-- Alamat Lengkap -->
        <div class="info-section">
            <h3>📍 Alamat Lengkap</h3>
            <div style="background: #FFF5E6; padding: 1.5rem; border-radius: 12px;">
                <p><?php echo nl2br(htmlspecialchars($adoption['alamat_lengkap'])); ?></p>
            </div>
        </div>
        
        <!-- KESIAPAN ADOPSI - LENGKAP -->
        <div class="info-section">
            <h3>📋 Kesiapan & Pengalaman Adopter</h3>
            <div class="info-grid">
                <div class="info-item">
                    <strong>Jumlah Hewan Peliharaan Saat Ini:</strong>
                    <span><?php echo $adoption['jumlah_peliharaan_saat_adopsi']; ?> ekor</span>
                </div>
            </div>
            
            <div style="background: #E3F2FD; padding: 1.5rem; border-radius: 12px; margin-top: 1rem; border-left: 4px solid #2196F3;">
                <h4 style="color: #1976D2; margin-bottom: 0.8rem;">💬 Pengalaman & Alasan Adopsi:</h4>
                <p style="color: #0D47A1; line-height: 1.8; white-space: pre-line;">
                    <?php echo nl2br(htmlspecialchars($adoption['pengalaman_saat_adopsi'])); ?>
                </p>
            </div>
        </div>
        
        <!-- Bukti Pembayaran -->
        <?php if ($adoption['bukti_pembayaran']): ?>
        <div class="info-section">
            <h3>📷 Bukti Transfer</h3>
            <img src="../<?php echo $adoption['bukti_pembayaran']; ?>" 
                 style="max-width: 100%; border-radius: 15px; box-shadow: 0 3px 20px rgba(0,0,0,0.1);" 
                 alt="Bukti Transfer">
        </div>
        <?php endif; ?>
        
        <!-- Catatan Admin -->
        <?php if ($adoption['catatan_admin']): ?>
        <div class="info-section">
            <h3>💬 Catatan Admin</h3>
            <div style="background: #FFF3E0; padding: 1.5rem; border-radius: 12px; border-left: 4px solid #FF9800;">
                <p><?php echo nl2br(htmlspecialchars($adoption['catatan_admin'])); ?></p>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Admin Actions -->
        <div class="admin-actions">
            <a href="dashboard.php" class="btn btn-secondary">← Kembali</a>
            
            <?php if ($adoption['status_pembayaran'] === 'pending'): ?>
                <a href="verify_payment.php?id=<?php echo $adoption['id']; ?>" 
                   class="btn btn-primary">
                    ✅ Verifikasi Sekarang
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>