<?php
    require_once '../config.php';
    requireAdmin();

    $error = '';
    $success = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nama = sanitizeInput($_POST['nama']);
        $umur = sanitizeInput($_POST['umur']);
        $jenis_kelamin = $_POST['jenis_kelamin'];
        $kondisi = sanitizeInput($_POST['kondisi']);
        $mahar = intval($_POST['mahar']);
        $tanggal_rescue = $_POST['tanggal_rescue'];
        
        if (empty($nama) || empty($umur) || empty($jenis_kelamin) || empty($kondisi) || empty($mahar)) {
            $error = "Semua field wajib harus diisi!";
        } elseif ($mahar < 100000 || $mahar > 500000) {
            $error = "Mahar harus antara Rp 100.000 - Rp 500.000";
        } else {
            // Upload foto
            $foto = '';
            if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
                $upload = uploadFile($_FILES['foto'], 'cats');
                if ($upload['success']) {
                    $foto = $upload['path'];
                } else {
                    $error = $upload['message'];
                }
            } else {
                $error = "Foto kucing harus diupload!";
            }
            
            if (!$error) {
                $db = getDBConnection();
                $stmt = $db->prepare("
                    INSERT INTO cats (nama, umur, jenis_kelamin, foto, kondisi, mahar, tanggal_rescue)
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                ");
                
                if ($stmt->execute([$nama, $umur, $jenis_kelamin, $foto, $kondisi, $mahar, $tanggal_rescue])) {
                    $success = "Kucing berhasil ditambahkan!";
                } else {
                    $error = "Gagal menambahkan kucing.";
                }
            }
        }
    }

    $page_title = 'Tambah Kucing';
    require_once '../includes/header.php';
?>

<style>
    .form-container {
        max-width: 900px;
        margin: 2rem auto 5rem;
        padding: 0 2rem;
    }

    .form-card {
        background: white;
        padding: 3rem;
        border-radius: 25px;
        box-shadow: 0 5px 30px rgba(0,0,0,0.1);
        border: 2px solid #FFE5CC;
    }

    .form-card h1 {
        color: #3D2817;
        margin-bottom: 0.5rem;
        font-size: 2.2rem;
    }

    .form-card .subtitle {
        color: #6B5744;
        margin-bottom: 2rem;
        font-size: 1.05rem;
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
        border: 2px solid #FFCCCC;
    }

    .alert-success {
        background: #E8F5E9;
        color: #2E7D32;
        border: 2px solid #A5D6A7;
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
    }

    .form-group label .required {
        color: #F44336;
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
        min-height: 150px;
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
        display: none;
    }

    .file-preview img {
        max-width: 300px;
        max-height: 300px;
        border-radius: 15px;
        box-shadow: 0 3px 15px rgba(0,0,0,0.1);
    }

    .button-group {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
    }

    .btn {
        padding: 1.1rem 2.5rem;
        border: none;
        border-radius: 12px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-block;
    }

    .btn-primary {
        background: linear-gradient(135deg, #FF8A3C 0%, #FF7519 100%);
        color: white;
        flex: 1;
        box-shadow: 0 5px 20px rgba(255, 138, 60, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(255, 138, 60, 0.4);
    }

    .btn-secondary {
        background: #E0E0E0;
        color: #333;
    }

    .btn-secondary:hover {
        background: #BDBDBD;
    }

    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
    }

    .remove-preview {
        position: absolute;
        top: -10px;
        right: -10px;
        background: #ff4d4d;
        color: white;
        border-radius: 50%;
        width: 28px;
        height: 28px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-weight: bold;
        cursor: pointer;
        box-shadow: 0 3px 10px rgba(0,0,0,0.2);
    }
    .preview-wrapper {
        position: relative;
        display: inline-block;
    }
</style>

<div class="form-container">
    <div class="form-card">
        <h1>🐱 Tambah Kucing Baru</h1>
        <p class="subtitle">Isi form di bawah untuk menambahkan kucing rescue ke katalog</p>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                <?php echo $success; ?>
                <br><br>
                <a href="dashboard.php" style="color: #2E7D32; text-decoration: underline; font-weight: bold;">Kembali ke Dashboard</a>
                |
                <a href="add_cat.php" style="color: #2E7D32; text-decoration: underline; font-weight: bold;">Tambah Lagi</a>
            </div>
        <?php else: ?>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nama Kucing <span class="required">*</span></label>
                        <input type="text" name="nama" required placeholder="Contoh: Oren">
                    </div>
                    
                    <div class="form-group">
                        <label>Umur <span class="required">*</span></label>
                        <input type="text" name="umur" required placeholder="Contoh: 3 bulan, 1 tahun">
                    </div>
                    
                    <div class="form-group">
                        <label>Jenis Kelamin <span class="required">*</span></label>
                        <select name="jenis_kelamin" required>
                            <option value="">Pilih</option>
                            <option value="Jantan">Jantan</option>
                            <option value="Betina">Betina</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Mahar (Rp 100.000 - 500.000) <span class="required">*</span></label>
                        <input type="number" name="mahar" required min="100000" max="500000" step="10000" placeholder="150000">
                        <small>Mahar sebagai bentuk komitmen adopter</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Tanggal Rescue <span class="required">*</span></label>
                        <input type="date" name="tanggal_rescue" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    
                    <div class="form-group full">
                        <label>Foto Kucing <span class="required">*</span></label>
                        <div class="file-input-wrapper">
                            <label class="file-input-label" for="foto">
                                Pilih Foto Kucing
                            </label>
                            <input type="file" id="foto" name="foto" accept="image/*" required onchange="previewImage(this)">
                            <small>Format: JPG, PNG, GIF (Maks 5MB)</small>
                        </div>
                        <div class="file-preview" id="preview"></div>
                    </div>
                    
                    <div class="form-group full">
                        <label>Kondisi & Cerita Rescue <span class="required">*</span></label>
                        <textarea name="kondisi" required placeholder="Ceritakan kondisi awal kucing saat ditemukan, proses perawatan, dan kondisi saat ini...
Contoh:
Ditemukan di pinggir jalan dengan kondisi lemas dan kelaparan. Setelah dirawat selama 2 minggu dengan pemberian makanan bergizi dan obat-obatan, Oren kini aktif dan sehat. Sudah vaksin lengkap dan siap untuk diadopsi ke rumah yang penuh kasih sayang."></textarea>
                        <small>Cerita lengkap akan membantu calon adopter memahami perjalanan kucing ini</small>
                    </div>
                </div>
                
                <div class="button-group">
                    <button type="submit" class="btn btn-primary">Simpan Kucing</button>
                    <a href="dashboard.php" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        <?php endif; ?>
    </div>
</div>

<script>
    function previewImage(input) {
        const preview = document.getElementById('preview');
        const file = input.files[0];

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.style.display = 'block';
                preview.innerHTML = `
                    <div class="preview-wrapper">
                        <span class="remove-preview" onclick="removeImage()">×</span>
                        <img src="${e.target.result}" alt="Preview">
                    </div>
                `;
            };
            reader.readAsDataURL(file);
        }
    }

    function removeImage() {
        const preview = document.getElementById('preview');
        const input = document.getElementById('foto');

        preview.innerHTML = '';
        preview.style.display = 'none';
        input.value = ''; // Reset file input
    }
</script>


<?php require_once '../includes/footer.php'; ?>