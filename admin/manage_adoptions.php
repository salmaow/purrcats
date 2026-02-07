<?php
    require_once '../config.php';
    requireAdmin();

    $db = getDBConnection();

    // Get all adoptions
    $stmt = $db->query("
        SELECT a.*, c.nama as nama_kucing, c.foto, u.username, u.nama_lengkap, u.email
        FROM adoptions a
        JOIN cats c ON a.cat_id = c.id
        JOIN users u ON a.user_id = u.id
        ORDER BY a.tanggal_adopsi DESC
    ");
    $all_adoptions = $stmt->fetchAll();

    $page_title = 'Kelola Transaksi';
    require_once '../includes/header.php';
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <style>
            .container { max-width: 1400px; margin: 2rem auto 5rem; padding: 0 2rem; }
            .page-header { background: white; padding: 2rem; border-radius: 20px; box-shadow: 0 3px 20px rgba(0,0,0,0.08); margin-bottom: 2rem; border: 2px solid #FFE5CC; }
            .page-header h1 { color: #3D2817; font-size: 2.2rem; margin-bottom: 0.5rem; }
            .page-header p { color: #6B5744; }
            .adoptions-table { background: white; padding: 2rem; border-radius: 20px; box-shadow: 0 3px 20px rgba(0,0,0,0.08); border: 2px solid #FFE5CC; overflow-x: auto; }
            table { width: 100%; border-collapse: collapse; }
            table th, table td { padding: 1rem; text-align: left; border-bottom: 1px solid #FFE5CC; }
            table th { background: #FFF5E6; color: #3D2817; font-weight: 600; font-size: 0.9rem; }
            table tr:hover { background: #FFFBF5; }
            .status-badge { padding: 0.4rem 1rem; border-radius: 15px; font-size: 0.85rem; font-weight: 600; display: inline-block; }
            .status-pending { background: #FFF3E0; color: #FF9800; }
            .status-paid { background: #E8F5E9; color: #4CAF50; }
            .status-cancelled { background: #FFEBEE; color: #F44336; }
            .btn-verify { background: #4CAF50; color: white; padding: 0.6rem 1.2rem; border-radius: 10px; text-decoration: none; font-weight: 600; font-size: 0.85rem; display: inline-block; transition: all 0.3s; }
            .btn-verify:hover { background: #388E3C; transform: translateY(-2px); }
            .empty-state { text-align: center; padding: 3rem; color: #999; }
            .btn-back { background: #E0E0E0; color: #333; padding: 0.8rem 1.5rem; border-radius: 10px; text-decoration: none; display: inline-block; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="page-header">
                <h1>💳 Kelola Semua Transaksi Adopsi</h1>
                <p>Lihat dan verifikasi semua transaksi adopsi kucing</p>
            </div>
            
            <div class="adoptions-table">
                <?php if (count($all_adoptions) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Adopter</th>
                                <th>Kucing</th>
                                <th>Mahar</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($all_adoptions as $adoption): ?>
                                <tr>
                                    <td><strong>#<?php echo $adoption['id']; ?></strong></td>
                                    <td>
                                        <?php echo htmlspecialchars($adoption['nama_lengkap']); ?>
                                        <br><small style="color: #999;">@<?php echo htmlspecialchars($adoption['username']); ?></small>
                                    </td>
                                    <td><?php echo htmlspecialchars($adoption['nama_kucing']); ?></td>
                                    <td>Rp <?php echo number_format($adoption['mahar_dibayar'], 0, ',', '.'); ?></td>
                                    <td><?php echo formatTanggalIndo($adoption['tanggal_adopsi']); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $adoption['status_pembayaran']; ?>">
                                            <?php
                                            $statuses = ['pending' => '⏳ Pending', 'paid' => '✅ Verified', 'cancelled' => '❌ Cancelled'];
                                            echo $statuses[$adoption['status_pembayaran']];
                                            ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($adoption['status_pembayaran'] === 'pending'): ?>
                                            <a href="verify_payment.php?id=<?php echo $adoption['id']; ?>" class="btn-verify">Verifikasi</a>
                                        <?php else: ?>
                                            <span style="color: #999; font-size: 0.85rem;">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-state">
                        <p>Belum ada transaksi adopsi.</p>
                    </div>
                <?php endif; ?>
            </div>
            <div style="margin-top: 1.5rem;">
                <a href="/purrcats/admin/dashboard.php" class="btn-back">← Kembali</a>
            </div>
        </div>
        
        <?php require_once '../includes/footer.php'; ?>
    </body>
</html>