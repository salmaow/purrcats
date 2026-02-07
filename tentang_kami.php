<?php
    require_once 'config.php';
    $page_title = 'Tentang Kami';
    require_once 'includes/header.php';
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <style>
            .hero-about { background: linear-gradient(135deg, #FFF5E6 0%, #FFE5CC 100%); padding: 5rem 2rem 4rem; text-align: center; }
            .hero-badge { display: inline-block; background: rgba(255, 138, 60, 0.2); color: #FF8A3C; padding: 0.6rem 1.5rem; border-radius: 25px; font-size: 0.9rem; font-weight: 600; margin-bottom: 1.5rem; border: 2px solid #FF8A3C; }
            .hero-about h1 { font-size: 3rem; color: #3D2817; margin-bottom: 1rem; }
            .hero-about p { font-size: 1.2rem; color: #6B5744; max-width: 800px; margin: 0 auto; }
            .content-section { max-width: 900px; margin: 4rem auto; padding: 0 2rem; }
            .content-section h2 { font-size: 2.2rem; color: #3D2817; margin-bottom: 1.5rem; }
            .content-section p { font-size: 1.05rem; color: #6B5744; margin-bottom: 1.5rem; line-height: 1.8; }
            .features-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; margin: 3rem 0; }
            .feature-card { background: white; padding: 2rem; border-radius: 20px; box-shadow: 0 3px 20px rgba(0,0,0,0.08); border: 2px solid #FFE5CC; transition: all 0.3s; }
            .feature-card:hover { transform: translateY(-5px); border-color: #FF8A3C; box-shadow: 0 8px 30px rgba(255, 138, 60, 0.2); }
            .feature-card .icon { font-size: 2.5rem; margin-bottom: 1rem; }
            .feature-card h3 { font-size: 1.3rem; color: #3D2817; margin-bottom: 0.8rem; }
            .feature-card p { font-size: 0.95rem; color: #6B5744; line-height: 1.7; }
            .values-section { background: linear-gradient(135deg, #FFF5E6 0%, #FFE5CC 100%); padding: 4rem 2rem; margin: 4rem 0; }
            .values-content { max-width: 900px; margin: 0 auto; }
            .values-content h2 { font-size: 2.2rem; color: #3D2817; margin-bottom: 2rem; text-align: center; }
            .value-item { background: white; padding: 1.5rem; border-radius: 15px; margin-bottom: 1rem; display: flex; align-items: start; gap: 1rem; border: 2px solid #FFE5CC; }
            .value-item .icon { font-size: 1.8rem; }
            .value-item h4 { font-size: 1.1rem; color: #3D2817; margin-bottom: 0.5rem; }
            .value-item p { font-size: 0.95rem; color: #6B5744; line-height: 1.7; }
            .cta-section { text-align: center; padding: 3rem 2rem; }
            .btn-primary { background: linear-gradient(135deg, #FF8A3C 0%, #FF7519 100%); color: white; padding: 1.2rem 3rem; border-radius: 30px; text-decoration: none; font-weight: 700; font-size: 1.2rem; display: inline-block; box-shadow: 0 5px 20px rgba(255, 138, 60, 0.4); transition: all 0.3s; }
            .btn-primary:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(255, 138, 60, 0.5); }
            @media (max-width: 768px) { .hero-about h1 { font-size: 2.2rem; } .features-grid { grid-template-columns: 1fr; } }
        </style>
    </head>
    <body>
        <section class="hero-about">
            <span class="hero-badge">Tentang PurrCats</span>
            <h1>Misi Kami: Adopsi dengan Tanggung Jawab</h1>
            <p>Platform adopsi kucing dengan sistem mahar komitmen</p>
        </section>
        
        <section class="content-section">
            <h2>Mengapa "PurrCats"? 🐾</h2>
            <p><strong>Purr</strong> adalah suara gemuruh lembut yang dikeluarkan kucing saat mereka merasa bahagia dan nyaman. Namun <strong>purr</strong> juga bisa kita maknai sebagai <strong>"poor"</strong> - menggambarkan nasib kucing-kucing domestik yang sering dipandang sebelah mata.</p>
            <p>PurrCats adalah platform adopsi kucing yang menggunakan sistem <strong>mahar Rp 100.000 - Rp 500.000</strong> sebagai bentuk komitmen dari calon adopter. Ini bukan harga jual, melainkan tanda tanggung jawab seumur hidup.</p>
            <p>Kami percaya bahwa setiap kucing, terlepas dari ras atau latar belakangnya, berhak mendapat rumah yang penuh cinta dan adopter yang berkomitmen.</p>
        </section>
        
        <section class="content-section">
            <h2>Kenapa Ada Mahar?</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="icon">💰</div>
                    <h3>Bentuk Komitmen</h3>
                    <p>Mahar memastikan adopter serius dan siap berkomitmen merawat kucing hingga akhir hayatnya, bukan sekadar iseng dan lucu.</p>
                </div>
                
                <div class="feature-card">
                    <div class="icon">🏥</div>
                    <h3>Biaya Perawatan</h3>
                    <p>Mahar membantu menutupi biaya vaksinasi, sterilisasi, dan perawatan medis yang sudah dijalani kucing.</p>
                </div>
                
                <div class="feature-card">
                    <div class="icon">🏠</div>
                    <h3>Operasional Shelter</h3>
                    <p>Dana digunakan untuk operasional shelter, makanan, dan merawat kucing rescue lainnya yang belum siap adopsi.</p>
                </div>
            </div>
        </section>
        
        <section class="values-section">
            <div class="values-content">
                <h2>Nilai yang Kami Pegang</h2>
                
                <div class="value-item">
                    <div class="icon">🔍</div>
                    <div>
                        <h4>Transparansi Penuh</h4>
                        <p>Setiap transaksi tercatat jelas. Kami memberikan laporan penggunaan dana secara berkala dan dokumentasi lengkap setiap kucing.</p>
                    </div>
                </div>
                
                <div class="value-item">
                    <div class="icon">✅</div>
                    <div>
                        <h4>Kurasi Adopter</h4>
                        <p>Kami verifikasi setiap transaksi dan memastikan adopter benar-benar siap memberikan rumah yang layak.</p>
                    </div>
                </div>
                
                <div class="value-item">
                    <div class="icon">🤝</div>
                    <div>
                        <h4>Pendampingan Berkelanjutan</h4>
                        <p>Konsultasi gratis. Kami siap membantu adopter dalam proses adaptasi dan perawatan kucing.</p>
                    </div>
                </div>
                
                <div class="value-item">
                    <div class="icon">📱</div>
                    <div>
                        <h4>Platform Modern</h4>
                        <p>Proses adopsi yang mudah, transparan, dan terstruktur.</p>
                    </div>
                </div>
            </div>
        </section>
        
        <section class="cta-section">
            <h2 style="color: #3D2817; font-size: 2rem; margin-bottom: 1rem;">Siap Mengadopsi dengan Komitmen?</h2>
            <p style="color: #6B5744; font-size: 1.1rem; margin-bottom: 2rem;">Temukan kucing yang cocok untuk Anda dan berikan mereka rumah yang penuh kasih sayang</p>
            <a href="adopsi.php" class="btn-primary">Lihat Katalog Kucing</a>
        </section>
        
        <?php require_once 'includes/footer.php'; ?>
    </body>
</html>