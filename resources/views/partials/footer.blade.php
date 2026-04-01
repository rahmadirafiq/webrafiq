<style>
/* ===== FOOTER ===== */
.footer {
    background: linear-gradient(135deg, var(--dark) 0%, #0a2f38 100%);
    color: rgba(255,255,255,0.85);
    padding: 48px 40px 28px;
    position: relative;
    overflow: hidden;
}

.footer::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--teal-mid), var(--gold), var(--teal-mid));
}

/* Decorative mosque silhouette */
.footer-deco {
    position: absolute;
    bottom: 0; right: 40px;
    opacity: 0.04;
    font-size: 120px;
    line-height: 1;
    pointer-events: none;
}

.footer-grid {
    display: grid;
    grid-template-columns: 1.5fr 1fr 1fr;
    gap: 40px;
    margin-bottom: 36px;
    position: relative;
}

.footer-brand .brand-name {
    font-family: 'Playfair Display', serif;
    font-size: 1.3rem;
    font-weight: 700;
    color: white;
    margin-bottom: 6px;
}

.footer-brand .brand-arabic {
    font-family: 'Amiri', serif;
    font-size: 1rem;
    color: var(--teal-light);
    margin-bottom: 14px;
    direction: rtl;
}

.footer-brand p {
    font-size: 0.82rem;
    line-height: 1.7;
    color: rgba(255,255,255,0.6);
    max-width: 240px;
}

.footer-col h4 {
    font-size: 0.78rem;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: var(--teal-light);
    margin-bottom: 14px;
    font-weight: 600;
}

.footer-col ul {
    list-style: none;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.footer-col ul li a {
    text-decoration: none;
    color: rgba(255,255,255,0.6);
    font-size: 0.83rem;
    transition: color 0.2s ease;
    display: flex;
    align-items: center;
    gap: 7px;
}

.footer-col ul li a:hover {
    color: var(--teal-light);
}

.footer-col ul li a::before {
    content: '›';
    color: var(--teal-mid);
    font-size: 1rem;
}

/* Social links */
.footer-socials {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.social-link {
    display: flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
    color: rgba(255,255,255,0.7);
    font-size: 0.83rem;
    padding: 8px 12px;
    border-radius: 10px;
    border: 1px solid rgba(255,255,255,0.08);
    transition: all 0.25s ease;
    background: rgba(255,255,255,0.03);
}

.social-link:hover {
    background: rgba(167,216,219,0.12);
    border-color: rgba(167,216,219,0.3);
    color: white;
    transform: translateX(4px);
}

.social-link .s-ico {
    width: 30px; height: 30px;
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 14px;
    flex-shrink: 0;
}

.social-link.fb  .s-ico { background: #1877f2; }
.social-link.ig  .s-ico { background: linear-gradient(135deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888); }
.social-link.gh  .s-ico { background: #333; }
.social-link.yt  .s-ico { background: #ff0000; }

/* Footer bottom */
.footer-bottom {
    border-top: 1px solid rgba(255,255,255,0.08);
    padding-top: 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    position: relative;
}

.footer-bottom p {
    font-size: 0.78rem;
    color: rgba(255,255,255,0.4);
}

.footer-bottom .made-with {
    font-size: 0.78rem;
    color: rgba(255,255,255,0.4);
    display: flex;
    align-items: center;
    gap: 5px;
}

.footer-bottom .made-with span {
    color: #e74c3c;
}

/* Responsive */
@media (max-width: 768px) {
    .footer { padding: 36px 24px 24px; }
    .footer-grid { grid-template-columns: 1fr; gap: 28px; }
}
</style>

<footer class="footer" id="footer">
    <div class="footer-deco">🕌</div>

    <div class="footer-grid">
        {{-- Brand --}}
        <div class="footer-brand">
            <div class="brand-name">Cerita Lebaran</div>
            <br>
            <p>Perjalanan spiritual dari Ramadhan menuju Lebaran — merangkai kenangan indah, mempererat tali silaturahmi, dan mensyukuri setiap berkah-Nya.</p>
        </div>

        {{-- Navigasi --}}
        <div class="footer-col">
            <h4>Navigasi</h4>
            <ul>
                <li><a href="#beranda">Beranda</a></li>
                <li><a href="#cerita">Cerita Ramadhan</a></li>
                <li><a href="#galeri">Galeri Foto</a></li>
                <li><a href="#video">Video Lebaran</a></li>
                <li><a href="#footer">Kontak</a></li>
            </ul>
        </div>

        {{-- Social Media --}}
        <div class="footer-col">
            <h4>Ikuti Kami</h4>
            <div class="footer-socials">
                <a href="https://www.facebook.com/wowbdbdpaqsb" target="_blank" class="social-link fb">
                    <div class="s-ico"><i class="fab fa-facebook-f"></i></div>
                    Facebook
                </a>
                <a href="https://www.instagram.com/_xxrafyq" target="_blank" class="social-link ig">
                    <div class="s-ico"><i class="fab fa-instagram"></i></div>
                    Instagram
                </a>
                <a href="https://github.com/rahmadirafiq" target="_blank" class="social-link gh">
                    <div class="s-ico"><i class="fab fa-github"></i></div>
                    GitHub
                </a>
                <a href="https://www.youtube.com/@_xxrafyq" target="_blank" class="social-link yt">
                    <div class="s-ico"><i class="fab fa-youtube"></i></div>
                    YouTube
                </a>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <p>© {{ date('Y') }} Cerita Lebaran · Tugas Kuliah Laravel · Semua hak dilindungi</p>
        <p class="made-with">Dibuat dengan <span>♥</span> dan semangat Ramadhan</p>
    </div>
</footer>