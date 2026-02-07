<?php
    require_once '../config.php';
    requireAdmin();

    $adoption_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    if (!$adoption_id) {
        header("Location: manage_adoptions.php");
        exit();
    }

    $db = getDBConnection();
    $stmt = $db->prepare("
        SELECT a.*, c.nama as nama_kucing, c.foto as foto_kucing, u.username, u.nama_lengkap, u.email
        FROM adoptions a
        JOIN cats c ON a.cat_id = c.id
        JOIN users u ON a.user_id = u.id
        WHERE a.id = ?
    ");
    $stmt->execute([$adoption_id]);
    $adoption = $stmt->fetch();

    if (!$adoption) {
        header("Location: manage_adoptions.php");
        exit();
    }

    $error = '';
    $success = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'];
        $catatan = sanitizeInput($_POST['catatan_admin'] ?? '');
        
        if ($action === 'approve') {
            $stmt = $db->prepare("UPDATE adoptions SET status_pembayaran = 'paid', catatan_admin = ? WHERE id = ?");
            if ($stmt->execute([$catatan, $adoption_id])) {
                // Update cat status
                $stmt = $db->prepare("UPDATE cats SET status = 'adopted' WHERE id = ?");
                $stmt->execute([$adoption['cat_id']]);
                
                $success = "Pembayaran berhasil diverifikasi!";
            } else {
                $error = "Gagal verifikasi.";
            }
        } elseif ($action === 'reject') {
            $stmt = $db->prepare("UPDATE adoptions SET status_pembayaran = 'cancelled', catatan_admin = ? WHERE id = ?");
            if ($stmt->execute([$catatan, $adoption_id])) {
                // Set cat back to available
                $stmt = $db->prepare("UPDATE cats SET status = 'available' WHERE id = ?");
                $stmt->execute([$adoption['cat_id']]);
                
                $success = "Transaksi dibatalkan.";
            } else {
                $error = "Gagal membatalkan.";
            }
        }
    }

    $page_title = 'Verifikasi Pembayaran';
    require_once '../includes/header.php';
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <style>
            .verify-container { max-width: 1000px; margin: 2rem auto 5rem; padding: 0 2rem; }
            .verify-card { background: white; padding: 3rem; border-radius: 25px; box-shadow: 0 5px 30px rgba(0,0,0,0.1); border: 2px solid #FFE5CC; }
            .verify-card h1 { color: #3D2817; margin-bottom: 2rem; font-size: 2.2rem; }
            .alert { padding: 1.2rem; border-radius: 15px; margin-bottom: 2rem; font-weight: 500; }
            .alert-error { background: #FFE8E8; color: #C33; border: 2px solid #FFCCCC; }
            .alert-success { background: #E8F5E9; color: #2E7D32; border: 2px solid #A5D6A7; }
            .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem; }
            .info-section { background: #FFF5E6; padding: 1.5rem; border-radius: 15px; }
            .info-section h3 { color: #3D2817; margin-bottom: 1rem; font-size: 1.2rem; }
            .info-item { margin-bottom: 0.8rem; }
            .info-item strong { color: #3D2817; }
            .info-item span { color: #6B5744; }
            .bukti-section { margin: 2rem 0; }
            .bukti-section h3 { color: #3D2817; margin-bottom: 1rem; }
            .bukti-section img { max-width: 100%; border-radius: 15px; box-shadow: 0 3px 20px rgba(0,0,0,0.1); }
            .form-group { margin-bottom: 1.5rem; }
            .form-group label { display: block; margin-bottom: 0.6rem; color: #3D2817; font-weight: 600; }
            .form-group textarea { width: 100%; padding: 0.9rem; border: 2px solid #FFE5CC; border-radius: 12px; font-size: 1rem; font-family: inherit; min-height: 100px; }
            .form-group textarea:focus { outline: none; border-color: #FF8A3C; }
            .action-buttons { display: flex; gap: 1rem; margin-top: 2rem; }
            .btn { padding: 1.1rem 2.5rem; border: none; border-radius: 12px; font-size: 1.1rem; font-weight: 600; cursor: pointer; transition: all 0.3s; }
            .btn-approve { background: linear-gradient(135deg, #4CAF50 0%, #388E3C 100%); color: white; flex: 1; }
            .btn-approve:hover { transform: translateY(-2px); box-shadow: 0 5px 20px rgba(76, 175, 80, 0.4); }
            .btn-reject { background: linear-gradient(135deg, #F44336 0%, #D32F2F 100%); color: white; flex: 1; }
            .btn-reject:hover { transform: translateY(-2px); box-shadow: 0 5px 20px rgba(244, 67, 54, 0.4); }
            .btn-back { background: #E0E0E0; color: #333; padding: 0.8rem 1.5rem; border-radius: 10px; text-decoration: none; display: inline-block; }
            @media (max-width: 768px) { .info-grid { grid-template-columns: 1fr; } }
        </style>
    </head>
    <body>
        <div class="verify-container">
            <div class="verify-card">
                <h1>💳 Verifikasi Pembayaran Adopsi</h1>
                
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <?php echo $success; ?>
                        <br><br>
                        <a href="manage_adoptions.php" style="color: #2E7D32; text-decoration: underline; font-weight: bold;">Kembali ke Kelola Transaksi</a>
                    </div>
                <?php else: ?>
                    <div class="info-grid">
                        <div class="info-section">
                            <h3>👤 Data Adopter</h3>
                            <div class="info-item"><strong>Nama:</strong> <span><?php echo htmlspecialchars($adoption['nama_lengkap']); ?></span></div>
                            <div class="info-item"><strong>Username:</strong> <span><?php echo htmlspecialchars($adoption['username']); ?></span></div>
                            <div class="info-item"><strong>Email:</strong> <span><?php echo htmlspecialchars($adoption['email_adopter']); ?></span></div>
                            <div class="info-item"><strong>No. Telepon:</strong> <span><?php echo htmlspecialchars($adoption['no_telepon_adopter']); ?></span></div>
                            <div class="info-item"><strong>Alamat:</strong> <span><?php echo htmlspecialchars($adoption['alamat_lengkap']); ?></span></div>
                        </div>
                        
                        <div class="info-section">
                            <h3>🐱 Data Kucing</h3>
                            <div class="info-item"><strong>Nama Kucing:</strong> <span><?php echo htmlspecialchars($adoption['nama_kucing']); ?></span></div>
                            <div class="info-item"><strong>Mahar:</strong> <span>Rp <?php echo number_format($adoption['mahar_dibayar'], 0, ',', '.'); ?></span></div>
                            <div class="info-item"><strong>Tanggal Transaksi:</strong> <span><?php echo formatTanggalIndo($adoption['tanggal_adopsi']); ?></span></div>
                            <div class="info-item"><strong>Jumlah Hewan Peliharaan:</strong> <span><?php echo $adoption['jumlah_peliharaan_saat_adopsi']; ?></span></div>
                            <div class="info-item"><strong>Pengalaman:</strong> <span><?php echo nl2br(htmlspecialchars(substr($adoption['pengalaman_saat_adopsi'], 0, 100))); ?>...</span></div>
                        </div>
                    </div>
                    
                    <?php if ($adoption['bukti_pembayaran']): ?>
                        <div class="bukti-section">
                            <h3>📷 Bukti Transfer</h3>
                            <img src="../<?php echo htmlspecialchars($adoption['bukti_pembayaran']); ?>" alt="Bukti Transfer" onerror="this.src='../assets/default-cat.jpg'">
                        </div>
                    <?php else: ?>
                        <div class="alert alert-error">⚠️ Bukti transfer belum diupload!</div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="form-group">
                            <label>Catatan Admin (Opsional)</label>
                            <textarea name="catatan_admin" placeholder="Tambahkan catatan jika perlu..."></textarea>
                        </div>
                        
                        <div class="action-buttons">
                            <button type="submit" name="action" value="approve" class="btn btn-approve" onclick="return confirm('Yakin verifikasi pembayaran ini?')">
                                ✅ Approve & Verifikasi
                            </button>
                            <button type="submit" name="action" value="reject" class="btn btn-reject" onclick="return confirm('Yakin batalkan transaksi ini?')">
                                ❌ Reject & Batalkan
                            </button>
                        </div>
                    </form>
                    
                    <div style="margin-top: 1.5rem;">
                        <a href="manage_adoptions.php" class="btn-back">← Kembali</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <?php require_once '../includes/footer.php'; ?>
    </body>
</html>