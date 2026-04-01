<style>
/* ===== NAVBAR ===== */
.navbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 18px 36px;
    background: var(--white);
    border-bottom: 1px solid rgba(167,216,219,0.4);
    position: sticky;
    top: 0;
    z-index: 100;
    backdrop-filter: blur(10px);
}

.navbar-logo {
    display: flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
}

.logo-icon {
    width: 38px;
    height: 38px;
    background: linear-gradient(135deg, var(--teal-mid), var(--teal-deep));
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    color: white;
    flex-shrink: 0;
}

.logo-text {
    font-family: 'Playfair Display', serif;
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--dark);
    line-height: 1.1;
}

.logo-text span {
    display: block;
    font-size: 0.65rem;
    font-family: 'Tajawal', sans-serif;
    font-weight: 400;
    color: var(--teal-mid);
    letter-spacing: 1.5px;
    text-transform: uppercase;
}

.navbar-links {
    display: flex;
    align-items: center;
    gap: 8px;
    list-style: none;
}

.navbar-links a {
    text-decoration: none;
    color: var(--text-body);
    font-size: 0.82rem;
    font-weight: 500;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    padding: 8px 14px;
    border-radius: 8px;
    transition: all 0.25s ease;
}

.navbar-links a:hover,
.navbar-links a.active {
    background: var(--teal-pale);
    color: var(--teal-deep);
}

.navbar-links .nav-cta a {
    background: linear-gradient(135deg, var(--teal-mid), var(--teal-deep));
    color: white;
    padding: 8px 18px;
    border-radius: 20px;
}

.navbar-links .nav-cta a:hover {
    background: linear-gradient(135deg, var(--teal-deep), var(--dark));
    color: white;
    transform: translateY(-1px);
    box-shadow: 0 4px 15px rgba(26,107,122,0.3);
}

/* Hamburger */
.hamburger {
    display: none;
    flex-direction: column;
    gap: 5px;
    cursor: pointer;
    padding: 5px;
    background: none;
    border: none;
}

.hamburger span {
    display: block;
    width: 24px;
    height: 2px;
    background: var(--teal-deep);
    border-radius: 2px;
    transition: all 0.3s ease;
}

/* Mobile nav */
@media (max-width: 700px) {
    .navbar { padding: 14px 20px; }
    .hamburger { display: flex; }

    .navbar-links {
        display: none;
        position: absolute;
        top: 100%;
        left: 0; right: 0;
        background: white;
        flex-direction: column;
        padding: 16px 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        gap: 4px;
        border-radius: 0 0 20px 20px;
    }

    .navbar-links.open { display: flex; }
    .navbar-links a { width: 100%; display: block; }
}
</style>

<nav class="navbar">
    <a href="#" class="navbar-logo">
        <div class="logo-icon">☪</div>
        <div class="logo-text">
            Cerita Lebaran Rafiq
            <span>Ramadhan Kareem</span>
        </div>
    </a>

    <button class="hamburger" onclick="toggleNav()" aria-label="Menu">
        <span></span><span></span><span></span>
    </button>

    <ul class="navbar-links" id="navLinks">
        <li><a href="#beranda" class="active">Beranda</a></li>
        <li><a href="#cerita">Cerita</a></li>
        <li><a href="#galeri">Galeri</a></li>
        <li><a href="#video">Video</a></li>
        <li class="nav-cta"><a href="#footer">Kontak</a></li>
    </ul>
</nav>

<script>
function toggleNav() {
    document.getElementById('navLinks').classList.toggle('open');
}
// Close nav on link click (mobile)
document.querySelectorAll('#navLinks a').forEach(a => {
    a.addEventListener('click', () => document.getElementById('navLinks').classList.remove('open'));
});
</script>