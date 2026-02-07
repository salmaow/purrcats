<?php
    require_once 'config.php';
    requireLogin();

    if (!isUser()) {
        header("Location: admin/dashboard.php");
        exit();
    }

    $cat_id = isset($_GET['cat_id']) ? intval($_GET['cat_id']) : 0;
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

    // Check if already adopted this cat
    $stmt = $db->prepare("SELECT id FROM adoptions WHERE user_id = ? AND cat_id = ? AND status_pembayaran != 'cancelled'");
    $stmt->execute([$_SESSION['user_id'], $cat_id]);
    if ($stmt->fetch()) {
        $error_message = "Anda sudah mengajukan adopsi untuk kucing ini.";
    }

    $error = '';
    $success = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($error_message)) {
        $nama_adopter = sanitizeInput($_POST['nama_adopter']);
        $email_adopter = sanitizeInput($_POST['email_adopter']);
        $no_telepon_adopter = sanitizeInput($_POST['no_telepon_adopter']);
        $alamat_lengkap = sanitizeInput($_POST['alamat_lengkap']);
        $jumlah_peliharaan = intval($_POST['jumlah_peliharaan_saat_adopsi']);
        $pengalaman = sanitizeInput($_POST['pengalaman_saat_adopsi']);
        
        if (empty($nama_adopter) || empty($email_adopter) || empty($no_telepon_adopter) || empty($alamat_lengkap) || empty($pengalaman)) {
            $error = "Semua field wajib harus diisi!";
        } elseif (!filter_var($email_adopter, FILTER_VALIDATE_EMAIL)) {
            $error = "Format email tidak valid!";
        } else {
            // Handle bukti pembayaran upload
            $bukti_pembayaran = '';
            if (isset($_FILES['bukti_pembayaran']) && $_FILES['bukti_pembayaran']['error'] === 0) {
                $upload = uploadFile($_FILES['bukti_pembayaran'], 'payments');
                if ($upload['success']) {
                    $bukti_pembayaran = $upload['path'];
                } else {
                    $error = $upload['message'];
                }
            }
            
            if (!$error) {
                // Insert adoption record
                $stmt = $db->prepare("
                    INSERT INTO adoptions (
                        user_id, cat_id, nama_adopter, email_adopter, no_telepon_adopter,
                        alamat_lengkap, jumlah_peliharaan_saat_adopsi, pengalaman_saat_adopsi,
                        mahar_dibayar, bukti_pembayaran, status_pembayaran
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')
                ");
                
                if ($stmt->execute([
                    $_SESSION['user_id'], $cat_id, $nama_adopter, $email_adopter, 
                    $no_telepon_adopter, $alamat_lengkap, $jumlah_peliharaan, 
                    $pengalaman, $cat['mahar'], $bukti_pembayaran
                ])) {
                    // Update cat status to reserved
                    $stmt = $db->prepare("UPDATE cats SET status = 'reserved' WHERE id = ?");
                    $stmt->execute([$cat_id]);
                    
                    $success = "Checkout berhasil! Transaksi Anda sedang diproses.";
                } else {
                    $error = "Gagal melakukan checkout. Silakan coba lagi.";
                }
            }
        }
    }

    $page_title = 'Checkout - ' . $cat['nama'];
    require_once 'includes/header.php';
?>

<style>
    .checkout-container {
        max-width: 900px;
        margin: 2rem auto 5rem;
        padding: 0 2rem;
    }

    .cat-summary {
        background: white;
        padding: 2rem;
        border-radius: 20px;
        box-shadow: 0 3px 20px rgba(0,0,0,0.08);
        margin-bottom: 2rem;
        display: flex;
        gap: 2rem;
        align-items: center;
        border: 2px solid #FFE5CC;
    }

    .cat-summary img {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 15px;
    }

    .cat-summary-info h2 {
        color: #3D2817;
        margin-bottom: 0.5rem;
        font-size: 1.8rem;
    }

    .cat-summary-info .price {
        font-size: 2rem;
        color: #FF8A3C;
        font-weight: 700;
        margin-top: 0.5rem;
    }

    .checkout-card {
        background: white;
        padding: 3rem;
        border-radius: 20px;
        box-shadow: 0 3px 20px rgba(0,0,0,0.08);
        border: 2px solid #FFE5CC;
    }

    .checkout-card h1 {
        color: #3D2817;
        margin-bottom: 1rem;
        font-size: 2rem;
        text-align: center;
    }

    .checkout-steps {
        display: flex;
        justify-content: space-between;
        margin: 2rem 0 3rem;
        padding: 0 1rem;
    }

    .step {
        flex: 1;
        text-align: center;
        position: relative;
    }

    .step::before {
        content: '';
        position: absolute;
        top: 20px;
        left: 50%;
        right: -50%;
        height: 2px;
        background: #FFE5CC;
        z-index: 0;
    }

    .step:last-child::before {
        display: none;
    }

    .step-number {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #FF8A3C 0%, #FF7519 100%);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 0.5rem;
        font-weight: 700;
        position: relative;
        z-index: 1;
    }

    .step-label {
        font-size: 0.85rem;
        color: #6B5744;
        font-weight: 600;
    }

    .alert {
        padding: 1.2rem;
        border-radius: 15px;
        margin-bottom: 2rem;
        font-weight: 500;
    }

    .alert-error {
        background: #FFE8E8;
        color: #C33;
        border: 2px solid #ffcccc;
    }

    .alert-success {
        background: #E8F5E9;
        color: #2E7D32;
        border: 2px solid #a5d6a7;
    }

    .form-section {
        margin-bottom: 2.5rem;
    }

    .form-section-title {
        font-size: 1.3rem;
        color: #3D2817;
        margin-bottom: 1.5rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding-bottom: 0.8rem;
        border-bottom: 2px solid #FFE5CC;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.6rem;
        color: #3D2817;
        font-weight: 600;
        font-size: 0.95rem;
    }

    .form-group label .required {
        color: #f44336;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 0.9rem;
        border: 2px solid #FFE5CC;
        border-radius: 12px;
        font-size: 1rem;
        font-family: inherit;
        transition: all 0.3s;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #FF8A3C;
        box-shadow: 0 0 0 3px rgba(255, 138, 60, 0.1);
    }

    .form-group textarea {
        min-height: 120px;
        resize: vertical;
    }

    .form-group small {
        color: #8B6F47;
        font-size: 0.85rem;
        display: block;
        margin-top: 0.4rem;
    }

    .file-input-wrapper {
        position: relative;
    }

    .file-input-label {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.9rem 1.5rem;
        background: linear-gradient(135deg, #FF8A3C 0%, #FF7519 100%);
        color: white;
        border-radius: 12px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s;
    }

    .file-input-label:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 138, 60, 0.3);
    }

    input[type="file"] {
        display: none;
    }

    .file-preview {
        margin-top: 1rem;
        padding: 1rem;
        background: #FFF5E6;
        border-radius: 10px;
        display: none;
    }

    .bank-info {
        background: linear-gradient(135deg, #FFF5E6 0%, #FFE5CC 100%);
        padding: 1.5rem;
        border-radius: 15px;
        margin-bottom: 1.5rem;
        border: 2px solid #FF8A3C;
    }

    .bank-info h4 {
        color: #3D2817;
        margin-bottom: 1rem;
        font-size: 1.1rem;
    }

    .bank-item {
        background: white;
        padding: 1rem;
        border-radius: 10px;
        margin-bottom: 0.8rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .bank-item:last-child {
        margin-bottom: 0;
    }

    .bank-name {
        font-weight: 700;
        color: #3D2817;
        font-size: 1.1rem;
    }

    .bank-account {
        color: #FF8A3C;
        font-weight: 600;
        font-size: 1.05rem;
    }

    .btn-submit {
        width: 100%;
        padding: 1.3rem;
        border: none;
        border-radius: 15px;
        font-size: 1.2rem;
        font-weight: 700;
        cursor: pointer;
        background: linear-gradient(135deg, #FF8A3C 0%, #FF7519 100%);
        color: white;
        transition: all 0.3s;
        box-shadow: 0 5px 20px rgba(255, 138, 60, 0.4);
        margin-top: 2rem;
    }

    .btn-submit:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(255, 138, 60, 0.5);
    }

    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
        
        .cat-summary {
            flex-direction: column;
            text-align: center;
        }
        
        .checkout-steps {
            flex-direction: column;
            gap: 1.5rem;
        }
        
        .step::before {
            display: none;
        }
    }
</style>

<div class="checkout-container">
    <div class="cat-summary">
        <img src="<?php echo htmlspecialchars($cat['foto'] ?: 'assets/default-cat.jpg'); ?>" 
             alt="<?php echo htmlspecialchars($cat['nama']); ?>"
             onerror="this.src='assets/default-cat.jpg'">
        <div class="cat-summary-info">
            <h2><?php echo htmlspecialchars($cat['nama']); ?></h2>
            <p style="color: #6B5744;"><?php echo htmlspecialchars($cat['umur']); ?> • <?php echo htmlspecialchars($cat['jenis_kelamin']); ?></p>
            <div class="price">Rp <?php echo number_format($cat['mahar'], 0, ',', '.'); ?></div>
        </div>
    </div>
    
    <div class="checkout-card">
        <h1>🛒 Checkout Adopsi</h1>
        
        <div class="checkout-steps">
            <div class="step">
                <div class="step-number">1</div>
                <div class="step-label">Isi Data</div>
            </div>
            <div class="step">
                <div class="step-number">2</div>
                <div class="step-label">Transfer</div>
            </div>
            <div class="step">
                <div class="step-number">3</div>
                <div class="step-label">Upload Bukti</div>
            </div>
            <div class="step">
                <div class="step-number">4</div>
                <div class="step-label">Verifikasi</div>
            </div>
        </div>
        
        <?php if (isset($error_message)): ?>
            <div class="alert alert-error">
                <?php echo $error_message; ?>
                <br><a href="user/dashboard.php" style="color: #C33; text-decoration: underline;">Lihat dashboard Anda</a>
            </div>
        <?php else: ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <?php echo $success; ?>
                    <br><br>
                    <a href="user/dashboard.php" style="display: inline-block; background: #2E7D32; color: white; padding: 0.8rem 2rem; border-radius: 10px; text-decoration: none; font-weight: 600; margin-top: 1rem;">
                        Lihat Status Transaksi
                    </a>
                </div>
            <?php else: ?>
                
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-section">
                        <h3 class="form-section-title">👤 Data Adopter</h3>
                        <div class="form-grid">
                            <div class="form-group">
                                <label>Nama Lengkap <span class="required">*</span></label>
                                <input type="text" name="nama_adopter" required value="<?php echo htmlspecialchars($_SESSION['nama_lengkap'] ?? ''); ?>">
                            </div>
                            
                            <div class="form-group">
                                <label>Email <span class="required">*</span></label>
                                <input type="email" name="email_adopter" required value="<?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?>">
                            </div>
                            
                            <div class="form-group full">
                                <label>No. Telepon / WhatsApp <span class="required">*</span></label>
                                <input type="tel" name="no_telepon_adopter" required placeholder="08xxx">
                                <small>Untuk koordinasi pengiriman kucing</small>
                            </div>
                            
                            <div class="form-group full">
                                <label>Alamat Lengkap <span class="required">*</span></label>
                                <textarea name="alamat_lengkap" required placeholder="Masukkan alamat lengkap untuk pengiriman..."></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <h3 class="form-section-title">📋 Kesiapan Adopsi</h3>
                        <div class="form-grid">
                            <div class="form-group">
                                <label>Jumlah Hewan Peliharaan Saat Ini</label>
                                <input type="number" name="jumlah_peliharaan_saat_adopsi" min="0" value="0" required>
                            </div>
                            
                            <div class="form-group full">
                                <label>Pengalaman Memelihara Kucing <span class="required">*</span></label>
                                <textarea name="pengalaman_saat_adopsi" required placeholder="Ceritakan pengalaman Anda memelihara kucing atau alasan ingin mengadopsi..."></textarea>
                                <small>Kami ingin memahami kesiapan Anda dalam merawat kucing</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <h3 class="form-section-title">💳 Pembayaran</h3>
                        
                        <div class="bank-info">
                            <h4>Transfer Mahar ke Rekening:</h4>
                            <div class="bank-item">
                                <span class="bank-name">Bank BCA</span>
                                <span class="bank-account">1234567890 a.n. Purrcats</span>
                            </div>
                            <div class="bank-item">
                                <span class="bank-name">Bank Mandiri</span>
                                <span class="bank-account">0987654321 a.n. Purrcats</span>
                            </div>
                            <div class="bank-item">
                                <span class="bank-name">GoPay / OVO</span>
                                <span class="bank-account">081234567890</span>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Upload Bukti Transfer <span class="required">*</span></label>
                            <div class="file-input-wrapper">
                                <label class="file-input-label" for="bukti_pembayaran">
                                    📷 Pilih Foto Bukti Transfer
                                </label>
                                <input type="file" id="bukti_pembayaran" name="bukti_pembayaran" accept="image/*" required onchange="previewFile(this)">
                                <small style="display: block; margin-top: 0.5rem;">Format: JPG, PNG (Maks 5MB)</small>
                                <div class="file-preview" id="filePreview"></div>
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn-submit">
                        ✅ Submit & Proses Adopsi
                    </button>
                </form>
                
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<script>
    function previewFile(input) {
        const preview = document.getElementById('filePreview');
        const file = input.files[0];
        
        if (file) {
            preview.style.display = 'block';
            preview.innerHTML = `
                <strong>File dipilih:</strong> ${file.name} (${(file.size / 1024 / 1024).toFixed(2)} MB)
            `;
        }
    }
</script>

<?php require_once 'includes/footer.php'; ?>