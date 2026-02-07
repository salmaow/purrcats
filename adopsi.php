<?php
    require_once 'config.php';
    $page_title = 'Katalog Kucing';

    $db = getDBConnection();

    // Filter
    $filter_gender = isset($_GET['gender']) ? $_GET['gender'] : '';
    $filter_mahar = isset($_GET['mahar']) ? $_GET['mahar'] : '';
    $search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';

    // Build query
    $query = "SELECT * FROM cats WHERE status = 'available'";
    $params = [];

    if ($search) {
        $query .= " AND (nama LIKE ? OR kondisi LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }

    if ($filter_gender) {
        $query .= " AND jenis_kelamin = ?";
        $params[] = $filter_gender;
    }

    if ($filter_mahar) {
        switch ($filter_mahar) {
            case '100':
                $query .= " AND mahar <= 150000";
                break;
            case '200':
                $query .= " AND mahar > 150000 AND mahar <= 300000";
                break;
            case '300':
                $query .= " AND mahar > 300000";
                break;
        }
    }

    $query .= " ORDER BY tanggal_ditambahkan DESC";

    $stmt = $db->prepare($query);
    $stmt->execute($params);
    $all_cats = $stmt->fetchAll();

    require_once 'includes/header.php';
?>

<style>
    .page-header { 
        background: linear-gradient(135deg, #FFF5E6 0%, #FFE5CC 100%); 
        padding: 4rem 2rem 3rem; 
        text-align: center; 
    }

    .page-badge { 
        display: inline-block; 
        background: rgba(255, 138, 60, 0.2); 
        color: #FF8A3C; 
        padding: 0.6rem 1.5rem; 
        border-radius: 25px; 
        font-size: 0.9rem; 
        font-weight: 600; 
        margin-bottom: 1rem;
        border: 2px solid #FF8A3C;
    }

    .page-header h1 { 
        font-size: 2.8rem; 
        color: #3D2817; 
        margin-bottom: 1rem; 
        max-width: 800px; 
        margin-left: auto; 
        margin-right: auto; 
    }

    .page-header p { 
        font-size: 1.1rem; 
        color: #6B5744; 
        max-width: 700px; 
        margin: 0 auto; 
        line-height: 1.7; 
    }

    .main-content { 
        max-width: 1200px; 
        margin: 3rem auto 5rem; 
        padding: 0 2rem; 
    }

    /* Filter Section */
    .filter-section {
        background: white;
        padding: 2rem;
        border-radius: 20px;
        box-shadow: 0 3px 20px rgba(0,0,0,0.08);
        margin-bottom: 3rem;
        border: 2px solid #FFE5CC;
    }

    .filter-title {
        font-size: 1.3rem;
        color: #3D2817;
        margin-bottom: 1.5rem;
        font-weight: 700;
    }

    .filter-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .filter-group label {
        display: block;
        color: #6B5744;
        font-weight: 600;
        margin-bottom: 0.5rem;
        font-size: 0.95rem;
    }

    .filter-group input,
    .filter-group select {
        width: 100%;
        padding: 0.8rem;
        border: 2px solid #FFE5CC;
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s;
    }

    .filter-group input:focus,
    .filter-group select:focus {
        outline: none;
        border-color: #FF8A3C;
    }

    .filter-buttons {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .btn-filter {
        background: linear-gradient(135deg, #FF8A3C 0%, #FF7519 100%);
        color: white;
        padding: 0.8rem 2rem;
        border-radius: 25px;
        border: none;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 3px 15px rgba(255, 138, 60, 0.3);
    }

    .btn-filter:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(255, 138, 60, 0.4);
    }

    .btn-reset {
        background: white;
        color: #FF8A3C;
        padding: 0.8rem 2rem;
        border-radius: 25px;
        border: 2px solid #FF8A3C;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s;
    }

    .btn-reset:hover {
        background: #FF8A3C;
        color: white;
    }

    /* Results */
    .results-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .results-count {
        font-size: 1.2rem;
        color: #3D2817;
        font-weight: 600;
    }

    .results-count span {
        color: #FF8A3C;
        font-size: 1.4rem;
    }

    /* Cats Grid - Same as index */
    .cats-grid { 
        display: grid; 
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); 
        gap: 2rem; 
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

    .cat-actions {
        display: flex;
        gap: 0.8rem;
        margin-top: 1.5rem;
    }

    .btn-view {
        flex: 1;
        text-align: center;
        background: linear-gradient(135deg, #FF8A3C 0%, #FF7519 100%);
        color: white;
        padding: 0.9rem;
        border-radius: 12px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s;
        box-shadow: 0 3px 15px rgba(255, 138, 60, 0.3);
    }

    .btn-view:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(255, 138, 60, 0.4);
    }

    .empty-state { 
        text-align: center; 
        padding: 5rem 2rem;
        background: white;
        border-radius: 20px;
        box-shadow: 0 3px 20px rgba(0,0,0,0.08);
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
        margin-bottom: 2rem;
    }

    @media (max-width: 768px) { 
        .page-header h1 { font-size: 2rem; }
        .cats-grid { grid-template-columns: 1fr; }
        .filter-grid { grid-template-columns: 1fr; }
        .results-header { flex-direction: column; align-items: flex-start; }
    }
</style>

<section class="page-header">
    <span class="page-badge">Adopsi Kucing</span>
    <h1>Katalog Kucing</h1>
    <p>Temukan teman berbulu yang cocok untuk Anda. Komitmen seumur hidup untuk memberikan kasih sayang.</p>
</section>

<section class="main-content">
    <!-- Filter Section -->
    <div class="filter-section">
        <form method="GET" action="">
            <div class="filter-grid">
                <div class="filter-group">
                    <label>Cari Nama atau Kondisi</label>
                    <input type="text" name="search" placeholder="Cari kucing..." value="<?php echo htmlspecialchars($search); ?>">
                </div>
                
                <div class="filter-group">
                    <label>Jenis Kelamin</label>
                    <select name="gender">
                        <option value="">Semua</option>
                        <option value="Jantan" <?php echo $filter_gender === 'Jantan' ? 'selected' : ''; ?>>Jantan</option>
                        <option value="Betina" <?php echo $filter_gender === 'Betina' ? 'selected' : ''; ?>>Betina</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label>Range Mahar</label>
                    <select name="mahar">
                        <option value="">Semua Harga</option>
                        <option value="100" <?php echo $filter_mahar === '100' ? 'selected' : ''; ?>>≤ Rp 150.000</option>
                        <option value="200" <?php echo $filter_mahar === '200' ? 'selected' : ''; ?>>Rp 150.000 - 300.000</option>
                        <option value="300" <?php echo $filter_mahar === '300' ? 'selected' : ''; ?>>> Rp 300.000</option>
                    </select>
                </div>
            </div>
            
            <div class="filter-buttons">
                <button type="submit" class="btn-filter">Terapkan Filter</button>
                <a href="adopsi.php" class="btn-reset">Reset Filter</a>
            </div>
        </form>
    </div>
    
    <!-- Results -->
    <div class="results-header">
        <div class="results-count">
            Menampilkan <span><?php echo count($all_cats); ?></span> kucing
            <?php if ($search || $filter_gender || $filter_mahar): ?>
                <span style="font-size: 0.9rem; color: #6B5744;">(dengan filter)</span>
            <?php endif; ?>
        </div>
    </div>
    
    <?php if (count($all_cats) > 0): ?>
        <div class="cats-grid">
            <?php foreach ($all_cats as $cat): ?>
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
                            <span class="cat-tag">📅 <?php echo formatTanggalIndo($cat['tanggal_rescue']); ?></span>
                        </div>
                        
                        <p class="cat-story">
                            <?php echo htmlspecialchars(substr($cat['kondisi'], 0, 150)); ?>...
                        </p>
                        
                        <div class="cat-actions">
                            <a href="detail_kucing.php?id=<?php echo $cat['id']; ?>" class="btn-view">
                                Lihat Detail & Adopsi
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <div class="icon">😿</div>
            <h3>Kucing Tidak Ditemukan</h3>
            <p>Maaf, tidak ada kucing yang sesuai dengan filter Anda.</p>
            <a href="adopsi.php" class="btn-filter" style="display: inline-block; text-decoration: none;">
                🔄 Lihat Semua Kucing
            </a>
        </div>
    <?php endif; ?>
</section>

<?php require_once 'includes/footer.php'; ?>