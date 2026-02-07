<?php
    require_once '../config.php';
    requireAdmin();

    $cat_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    if (!$cat_id) {
        header("Location: dashboard.php");
        exit();
    }

    $db = getDBConnection();
    $stmt = $db->prepare("SELECT * FROM cats WHERE id = ?");
    $stmt->execute([$cat_id]);
    $cat = $stmt->fetch();

    if (!$cat) {
        header("Location: dashboard.php");
        exit();
    }

    $error = '';
    $success = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nama = sanitizeInput($_POST['nama']);
        $umur = sanitizeInput($_POST['umur']);
        $jenis_kelamin = $_POST['jenis_kelamin'];
        $kondisi = sanitizeInput($_POST['kondisi']);
        $mahar = intval($_POST['mahar']);
        $tanggal_rescue = $_POST['tanggal_rescue'];
        $status = $_POST['status'];
        
        if (empty($nama) || empty($umur) || empty($kondisi) || empty($mahar)) {
            $error = "Field wajib harus diisi!";
        } elseif ($mahar < 100000 || $mahar > 500000) {
            $error = "Mahar harus antara Rp 100.000 - Rp 500.000";
        } else {
            $foto = $cat['foto'];
            
            // Upload foto baru jika ada
            if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
                $upload = uploadFile($_FILES['foto'], 'cats');
                if ($upload['success']) {
                    $foto = $upload['path'];
                    // Hapus foto lama
                    if ($cat['foto'] && file_exists('../' . $cat['foto'])) {
                        unlink('../' . $cat['foto']);
                    }
                } else {
                    $error = $upload['message'];
                }
            }
            
            if (!$error) {
                $stmt = $db->prepare("
                    UPDATE cats 
                    SET nama = ?, umur = ?, jenis_kelamin = ?, foto = ?, kondisi = ?, 
                        mahar = ?, tanggal_rescue = ?, status = ?
                    WHERE id = ?
                ");
                
                if ($stmt->execute([$nama, $umur, $jenis_kelamin, $foto, $kondisi, $mahar, $tanggal_rescue, $status, $cat_id])) {
                    $success = "Data kucing berhasil diupdate!";
                    // Reload data
                    $stmt = $db->prepare("SELECT * FROM cats WHERE id = ?");
                    $stmt->execute([$cat_id]);
                    $cat = $stmt->fetch();
                } else {
                    $error = "Gagal update data.";
                }
            }
        }
    }

    $page_title = 'Edit Kucing';
    require_once '../includes/header.php';
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <style>
            /* Sama seperti add_cat.php */
            .form-container { max-width: 900px; margin: 2rem auto 5rem; padding: 0 2rem; }
            .form-card { background: white; padding: 3rem; border-radius: 25px; box-shadow: 0 5px 30px rgba(0,0,0,0.1); border: 2px solid #FFE5CC; }
            .form-card h1 { color: #3D2817; margin-bottom: 0.5rem; font-size: 2.2rem; }
            .alert { padding: 1.2rem; border-radius: 15px; margin-bottom: 2rem; font-weight: 500; }
            .alert-error { background: #FFE8E8; color: #C33; border: 2px solid #FFCCCC; }
            .alert-success { background: #E8F5E9; color: #2E7D32; border: 2px solid #A5D6A7; }
            .form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem; }
            .form-group { margin-bottom: 1.5rem; }
            .form-group.full { grid-column: 1 / -1; }
            .form-group label { display: block; margin-bottom: 0.6rem; color: #3D2817; font-weight: 600; }
            .form-group label .required { color: #F44336; }
            .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 0.9rem; border: 2px solid #FFE5CC; border-radius: 12px; font-size: 1rem; font-family: inherit; transition: all 0.3s; }
            .form-group input:focus, .form-group select:focus, .form-group textarea:focus { outline: none; border-color: #FF8A3C; box-shadow: 0 0 0 3px rgba(255, 138, 60, 0.1); }
            .form-group textarea { min-height: 150px; resize: vertical; }
            .form-group small { color: #8B6F47; font-size: 0.85rem; display: block; margin-top: 0.4rem; }
            .current-photo { margin-bottom: 1rem; }
            .current-photo img { max-width: 300px; border-radius: 15px; box-shadow: 0 3px 15px rgba(0,0,0,0.1); }
            .file-input-label { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.9rem 1.5rem; background: linear-gradient(135deg, #FF8A3C 0%, #FF7519 100%); color: white; border-radius: 12px; cursor: pointer; font-weight: 600; transition: all 0.3s; }
            .file-input-label:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(255, 138, 60, 0.3); }
            input[type="file"] { display: none; }
            .button-group { display: flex; gap: 1rem; margin-top: 2rem; }
            .btn { padding: 1.1rem 2.5rem; border: none; border-radius: 12px; font-size: 1.1rem; font-weight: 600; cursor: pointer; transition: all 0.3s; text-decoration: none; display: inline-block; }
            .btn-primary { background: linear-gradient(135deg, #FF8A3C 0%, #FF7519 100%); color: white; flex: 1; box-shadow: 0 5px 20px rgba(255, 138, 60, 0.3); }
            .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(255, 138, 60, 0.4); }
            .btn-secondary { background: #E0E0E0; color: #333; }
            .btn-secondary:hover { background: #BDBDBD; }
            @media (max-width: 768px) { .form-grid { grid-template-columns: 1fr; } }
        </style>
    </head>
    <body>
        <div class="form-container">
            <div class="form-card">
                <h1>✏️ Edit Data Kucing</h1>
                <p style="color: #6B5744; margin-bottom: 2rem;">Edit informasi kucing: <?php echo htmlspecialchars($cat['nama']); ?></p>
                
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Nama Kucing <span class="required">*</span></label>
                            <input type="text" name="nama" required value="<?php echo htmlspecialchars($cat['nama']); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label>Umur <span class="required">*</span></label>
                            <input type="text" name="umur" required value="<?php echo htmlspecialchars($cat['umur']); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label>Jenis Kelamin <span class="required">*</span></label>
                            <select name="jenis_kelamin" required>
                                <option value="Jantan" <?php echo $cat['jenis_kelamin'] === 'Jantan' ? 'selected' : ''; ?>>Jantan</option>
                                <option value="Betina" <?php echo $cat['jenis_kelamin'] === 'Betina' ? 'selected' : ''; ?>>Betina</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Mahar <span class="required">*</span></label>
                            <input type="number" name="mahar" required min="100000" max="500000" step="10000" value="<?php echo $cat['mahar']; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label>Tanggal Rescue</label>
                            <input type="date" name="tanggal_rescue" value="<?php echo $cat['tanggal_rescue']; ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status">
                                <option value="available" <?php echo $cat['status'] === 'available' ? 'selected' : ''; ?>>Available</option>
                                <option value="reserved" <?php echo $cat['status'] === 'reserved' ? 'selected' : ''; ?>>Reserved</option>
                                <option value="adopted" <?php echo $cat['status'] === 'adopted' ? 'selected' : ''; ?>>Adopted</option>
                            </select>
                        </div>
                        
                        <div class="form-group full">
                            <label>Foto Kucing</label>
                            <div class="current-photo">
                                <img src="../<?php echo htmlspecialchars($cat['foto']); ?>" alt="<?php echo htmlspecialchars($cat['nama']); ?>" onerror="this.src='../assets/default-cat.jpg'">
                            </div>
                            <label class="file-input-label" for="foto">Ganti Foto</label>
                            <input type="file" id="foto" name="foto" accept="image/*">
                            <small>Kosongkan jika tidak ingin mengubah foto</small>
                        </div>
                        
                        <div class="form-group full">
                            <label>Kondisi & Cerita <span class="required">*</span></label>
                            <textarea name="kondisi" required><?php echo htmlspecialchars($cat['kondisi']); ?></textarea>
                        </div>
                    </div>
                    
                    <div class="button-group">
                        <button type="submit" class="btn btn-primary">Ubah Data</button>
                        <a href="dashboard.php" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
        
        <?php require_once '../includes/footer.php'; ?>
    </body>
</html>