<style>
    footer { 
        background: linear-gradient(135deg, #3D2817 0%, #2D1E10 100%); 
        color: #D4C4B0; 
        padding: 3rem 2rem 1.5rem; 
        margin-top: 5rem; 
    }

    .footer-grid { 
        max-width: 1200px; 
        margin: 0 auto 2rem; 
        display: grid; 
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); 
        gap: 2.5rem; 
    }

    .footer-col h3 { 
        color: #FF8A3C; 
        font-size: 1.2rem; 
        margin-bottom: 1rem;
        font-weight: 700;
    }

    .footer-col p, 
    .footer-col a { 
        color: #B8A896; 
        text-decoration: none; 
        display: block; 
        margin-bottom: 0.7rem; 
        font-size: 0.9rem;
        transition: all 0.3s;
        line-height: 1.6;
    }

    .footer-col a:hover { 
        color: #FF8A3C; 
        padding-left: 5px;
        transform: translateX(3px);
    }

    .footer-bottom { 
        text-align: center; 
        padding-top: 2rem; 
        border-top: 1px solid rgba(255, 255, 255, 0.1); 
        color: #8B7355; 
        font-size: 0.9rem; 
    }

    .footer-bottom p {
        margin-bottom: 0.5rem;
    }

    .social-links {
        display: flex;
        gap: 1rem;
        margin-top: 1rem;
    }

    .social-links a {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: rgba(255, 138, 60, 0.1);
        padding: 0.5rem 1rem;
        border-radius: 20px;
        transition: all 0.3s;
        text-decoration: none;
    }

    .social-links a:hover {
        background: rgba(255, 138, 60, 0.2);
        transform: translateY(-2px);
    }

    .footer-divider {
        height: 1px;
        background: rgba(255, 255, 255, 0.1);
        margin: 2rem 0;
    }

    .footer-note {
        background: rgba(255, 138, 60, 0.1);
        padding: 1rem;
        border-radius: 10px;
        font-size: 0.85rem;
        line-height: 1.6;
        margin-top: 1rem;
    }

    @media (max-width: 768px) {
        .footer-grid {
            grid-template-columns: 1fr;
            gap: 2rem;
        }
        
        .social-links {
            flex-direction: column;
        }
    }
</style>

<footer>
    <div class="footer-grid">
        <div class="footer-col">
            <h3>🐾 Purrcats </h3>
            <p style="margin-top: 1rem; font-style: italic; color: #FF8A3C;">
                "Dari poor ke purr - transformasi kasih sayang untuk para kucing terlantar."
            </p>
            <div style="margin-top: 1rem; padding: 1rem; background: rgba(255, 138, 60, 0.1); border-radius: 10px; font-size: 0.85rem;">
                💡 Mahar bukan harga jual, melainkan bentuk komitmen serius untuk merawat kucing seumur hidup.
            </div>
        </div>
        
        <div class="footer-col">
            <h3>🔗 Navigasi Cepat</h3>
            <a href="<?php echo isLoggedIn() ? (isAdmin() ? 'admin/dashboard.php' : 'user/dashboard.php') : 'index.php'; ?>">🏠 Beranda</a>
            <a href="<?php echo isLoggedIn() ? 'adopsi.php' : '../adopsi.php'; ?>">🐱 Katalog Kucing</a>
            <a href="<?php echo isLoggedIn() ? 'tentang_kami.php' : '../tentang_kami.php'; ?>">ℹ️ Tentang Kami</a>
        </div>
        
        <div class="footer-col">
            <h3>📞 Hubungi Kami</h3>
            <?php 
            $db = getDBConnection();
            $stmt = $db->query("SELECT * FROM kontak_komunitas LIMIT 1");
            $kontak = $stmt->fetch();
            if ($kontak): 
            ?>
                <a href="https://wa.me/<?php echo $kontak['whatsapp']; ?>" target="_blank">
                    📱 WhatsApp: <?php echo $kontak['whatsapp']; ?>
                </a>
                <a href="https://instagram.com/<?php echo ltrim($kontak['instagram'], '@'); ?>" target="_blank">
                    📷 Instagram: <?php echo $kontak['instagram']; ?>
                </a>
                <a href="mailto:<?php echo $kontak['email']; ?>">
                    ✉️ Email: <?php echo $kontak['email']; ?>
                </a>
                <?php if ($kontak['alamat']): ?>
                    <p style="margin-top: 1rem;">
                        📍 <?php echo htmlspecialchars($kontak['alamat']); ?>
                    </p>
                <?php endif; ?>
            <?php else: ?>
                <a href="https://wa.me/6281234567890" target="_blank">📱 WhatsApp: 0812-3456-7890</a>
                <a href="https://instagram.com/purrcats.life" target="_blank">📷 Instagram: purrcats.life</a>
                <a href="mailto:purrcats@gmail.com">✉️ Email: purrcats@gmail.com</a>
            <?php endif; ?>
        </div>
        
        <div class="footer-col">
            <h3>💰 Tentang Mahar</h3>
            <p><strong>Mahar Rp 100.000 - 500.000 untuk:</strong></p>
            <p>✓ Biaya vaksinasi & sterilisasi</p>
            <p>✓ Perawatan medis rescue</p>
            <p>✓ Operasional shelter</p>
            <p>✓ Makanan kucing berkualitas</p>
            <p>✓ Bentuk komitmen serius adopter</p>
        </div>
    </div>
    
    <div class="footer-divider"></div>
    
    <div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> PurrCats. All Rights Reserved.</p>
        <p>Made with 🧡 for rescue cats in Indonesia</p>
    </div>
</footer>

<button id="backToTop" style="display: none; position: fixed; bottom: 30px; right: 30px; background: linear-gradient(135deg, #FF8A3C 0%, #FF7519 100%); color: white; border: none; border-radius: 50%; width: 50px; height: 50px; font-size: 1.5rem; cursor: pointer; box-shadow: 0 5px 20px rgba(255, 138, 60, 0.4); z-index: 9999; transition: all 0.3s;" onclick="scrollToTop()">↑</button>

<script>
window.onscroll = function() {
    const backToTop = document.getElementById('backToTop');
    if (document.body.scrollTop > 300 || document.documentElement.scrollTop > 300) {
        backToTop.style.display = 'block';
    } else {
        backToTop.style.display = 'none';
    }
};

function scrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
}
</script>

</body>
</html>