<style>
/* ===== SIDEBAR ===== */
/* NOTE: CSS variables --teal-mid, --teal-deep, --dark, --text-body, --gold
   sudah di-define di home.blade.php sebagai aliases, jadi sidebar ini tetap bekerja */

.sidebar {
    display: flex;
    flex-direction: column;
    gap: 18px;
}

/* Sidebar card base */
.s-card {
    background: white;
    border: 1px solid rgba(42, 157, 171, 0.14);
    border-radius: 18px;
    padding: 20px;
    overflow: hidden;
    position: relative;
    transition: box-shadow 0.3s ease, transform 0.3s ease;
}
.s-card:hover {
    box-shadow: 0 8px 32px rgba(26,107,122,0.09);
    transform: translateY(-1px);
}

.s-card::before {
    content: '';
    position: absolute;
    top: -18px; right: -18px;
    width: 80px; height: 80px;
    background: radial-gradient(circle, rgba(42,157,171,0.08), transparent 70%);
    border-radius: 50%;
    pointer-events: none;
}

.s-card-title {
    font-family: 'Cormorant Garamond', serif;
    font-size: 0.95rem;
    font-weight: 600;
    color: var(--dark);
    margin-bottom: 14px;
    padding-bottom: 10px;
    border-bottom: 1px solid rgba(42,157,171,0.12);
    display: flex;
    align-items: center;
    gap: 9px;
}

.s-card-title .s-icon {
    width: 28px; height: 28px;
    background: linear-gradient(135deg, var(--teal-mid), var(--teal-deep));
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 13px; color: white; flex-shrink: 0;
}

/* ── Countdown ── */
.countdown-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
    margin-top: 4px;
}

.countdown-box {
    background: linear-gradient(135deg, var(--teal-mid), var(--teal-deep));
    border-radius: 12px;
    padding: 12px 8px;
    text-align: center;
    color: white;
    position: relative;
    overflow: hidden;
}
.countdown-box::after {
    content: '';
    position: absolute;
    top: 0; left: -100%;
    width: 60%; height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.08), transparent);
    animation: cdShimmer 3s ease-in-out infinite;
}
@keyframes cdShimmer {
    0%   { left: -60%; }
    100% { left: 120%; }
}

.countdown-num {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.9rem;
    font-weight: 700;
    line-height: 1;
    display: block;
    transition: transform 0.25s ease;
}
.countdown-num.tick { transform: scale(1.08); }

.countdown-label {
    font-family: 'DM Sans', sans-serif;
    font-size: 0.6rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    opacity: 0.82;
    margin-top: 2px;
}

.countdown-note {
    text-align: center;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.72rem;
    color: var(--teal-mid);
    margin-top: 10px;
    font-style: italic;
}

/* ── Doa harian ── */
.doa-text {
    font-family: 'Amiri', serif;
    font-size: 1.1rem;
    color: var(--dark);
    text-align: right;
    direction: rtl;
    line-height: 1.85;
    margin-bottom: 10px;
    padding: 12px 14px;
    background: rgba(42,157,171,0.04);
    border-radius: 10px;
    border-right: 2px solid var(--teal-mid);
}

.doa-trans {
    font-family: 'DM Sans', sans-serif;
    font-size: 0.77rem;
    color: var(--teal-deep);
    font-style: italic;
    line-height: 1.55;
    font-weight: 300;
}

/* ── Amalan list ── */
.amalan-list {
    list-style: none;
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.amalan-list li {
    display: flex;
    align-items: center;
    gap: 10px;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.81rem;
    color: var(--text-body);
    padding: 9px 11px;
    background: rgba(42,157,171,0.03);
    border-radius: 10px;
    border: 1px solid rgba(42,157,171,0.1);
    cursor: pointer;
    transition: all 0.22s ease;
    user-select: none;
}

.amalan-list li:hover {
    background: var(--teal-pale);
    border-color: rgba(42,157,171,0.25);
    transform: translateX(3px);
}

.amalan-list li.done {
    opacity: 0.55;
    text-decoration: line-through;
    color: var(--ink-muted, #8a9aaa);
}

.amalan-list li .check-circle {
    width: 20px; height: 20px;
    border: 1.5px solid rgba(42,157,171,0.5);
    border-radius: 50%;
    flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    font-size: 11px;
    color: transparent;
    transition: all 0.22s ease;
    background: transparent;
}

.amalan-list li.done .check-circle {
    background: var(--teal-mid);
    color: white;
    border-color: var(--teal-mid);
}

/* ── Quote ── */
.quote-box {
    background: linear-gradient(135deg, var(--teal-deep), #0d3d47);
    border-radius: 16px;
    padding: 22px 20px;
    color: white;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.quote-box::before {
    content: '"';
    position: absolute;
    top: -8px; left: 12px;
    font-size: 72px;
    font-family: 'Cormorant Garamond', serif;
    color: rgba(255,255,255,0.07);
    line-height: 1;
    pointer-events: none;
}

/* Animated background pattern */
.quote-box::after {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(ellipse at 80% 20%, rgba(42,157,171,0.15), transparent 60%);
    pointer-events: none;
}

.quote-text {
    font-family: 'Cormorant Garamond', serif;
    font-style: italic;
    font-size: 0.92rem;
    line-height: 1.75;
    margin-bottom: 10px;
    position: relative;
    z-index: 1;
}

.quote-author {
    font-family: 'DM Sans', sans-serif;
    font-size: 0.7rem;
    opacity: 0.6;
    letter-spacing: 0.5px;
    position: relative;
    z-index: 1;
}

/* ── Ucapan button ── */
.ucapan-btn {
    display: block;
    width: 100%;
    padding: 13px 12px;
    background: linear-gradient(135deg, var(--gold, #b08d57), #8a6830);
    color: white;
    border: none;
    border-radius: 12px;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.86rem;
    font-weight: 600;
    cursor: pointer;
    text-align: center;
    transition: all 0.25s ease;
    letter-spacing: 0.3px;
    position: relative;
    overflow: hidden;
}
.ucapan-btn::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, transparent 30%, rgba(255,255,255,0.1));
    opacity: 0;
    transition: opacity 0.25s;
}
.ucapan-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(176,141,87,0.35);
}
.ucapan-btn:hover::before { opacity: 1; }
.ucapan-btn:active { transform: translateY(0); }

/* ── Modal ucapan ── */
.modal-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(13,61,71,0.55);
    backdrop-filter: blur(8px);
    z-index: 1500;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.modal-overlay.active { display: flex; animation: modalFadeIn 0.3s ease; }
@keyframes modalFadeIn {
    from { opacity: 0; }
    to   { opacity: 1; }
}

.modal-box {
    background: white;
    border-radius: 24px;
    padding: 40px 32px;
    max-width: 420px;
    width: 100%;
    text-align: center;
    box-shadow: 0 32px 80px rgba(0,0,0,0.18);
    animation: modalPopIn 0.35s var(--ease-out, cubic-bezier(0.16,1,0.3,1));
    position: relative;
}

@keyframes modalPopIn {
    from { transform: scale(0.88) translateY(20px); opacity: 0; }
    to   { transform: scale(1)    translateY(0);    opacity: 1; }
}

/* Decorative top accent */
.modal-box::before {
    content: '';
    position: absolute;
    top: 0; left: 50%;
    transform: translateX(-50%);
    width: 60px; height: 3px;
    background: linear-gradient(90deg, var(--teal-mid), var(--gold, #b08d57));
    border-radius: 0 0 4px 4px;
}

.modal-emoji {
    font-size: 2.8rem;
    margin-bottom: 14px;
    display: block;
    animation: emojiFloat 2.5s ease-in-out infinite;
}
@keyframes emojiFloat {
    0%,100% { transform: translateY(0); }
    50%      { transform: translateY(-5px); }
}

.modal-title {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--dark);
    margin-bottom: 8px;
}

.modal-arabic {
    font-family: 'Amiri', serif;
    font-size: 1.45rem;
    color: var(--teal-deep);
    direction: rtl;
    margin-bottom: 14px;
    line-height: 1.85;
}

.modal-text {
    font-family: 'DM Sans', sans-serif;
    font-size: 0.87rem;
    color: var(--text-body);
    line-height: 1.75;
    margin-bottom: 22px;
    font-weight: 300;
}

.modal-close {
    padding: 12px 32px;
    background: linear-gradient(135deg, var(--teal-mid), var(--teal-deep));
    color: white;
    border: none;
    border-radius: 100px;
    cursor: pointer;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.88rem;
    font-weight: 500;
    transition: all 0.25s ease;
    letter-spacing: 0.3px;
}
.modal-close:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(42,157,171,0.35);
}
</style>

<div class="sidebar">

    {{-- Countdown --}}
    <div class="s-card">
        <div class="s-card-title">
            <div class="s-icon">⏳</div>
            Hitung Mundur
        </div>
        <div class="countdown-grid">
            <div class="countdown-box">
                <span class="countdown-num" id="cd-days">00</span>
                <span class="countdown-label">Hari</span>
            </div>
            <div class="countdown-box">
                <span class="countdown-num" id="cd-hours">00</span>
                <span class="countdown-label">Jam</span>
            </div>
            <div class="countdown-box">
                <span class="countdown-num" id="cd-mins">00</span>
                <span class="countdown-label">Menit</span>
            </div>
            <div class="countdown-box">
                <span class="countdown-num" id="cd-secs">00</span>
                <span class="countdown-label">Detik</span>
            </div>
        </div>
        <p class="countdown-note" id="cd-note">Menuju Idul Fitri 1447 H 🌙</p>
    </div>

    {{-- Doa Harian --}}
    <div class="s-card">
        <div class="s-card-title">
            <div class="s-icon">📿</div>
            Doa Berbuka Puasa
        </div>
        <p class="doa-text">اَللّٰهُمَّ لَكَ صُمْتُ وَبِكَ آمَنْتُ وَعَلَيْكَ تَوَكَّلْتُ وَعَلٰى رِزْقِكَ أَفْطَرْتُ</p>
        <p class="doa-trans">"Ya Allah, untuk-Mu aku berpuasa, kepada-Mu aku beriman, kepada-Mu aku bertawakkal, dan dengan rezeki-Mu aku berbuka."</p>
    </div>

    {{-- Checklist Amalan --}}
    <div class="s-card">
        <div class="s-card-title">
            <div class="s-icon">✅</div>
            Amalan Hari Ini
        </div>
        <ul class="amalan-list">
            <li onclick="toggleAmalan(this)">
                <div class="check-circle">✓</div> Sholat Subuh berjamaah
            </li>
            <li onclick="toggleAmalan(this)">
                <div class="check-circle">✓</div> Tadarus Al-Qur'an
            </li>
            <li onclick="toggleAmalan(this)">
                <div class="check-circle">✓</div> Sholat Tarawih
            </li>
            <li onclick="toggleAmalan(this)">
                <div class="check-circle">✓</div> Sedekah hari ini
            </li>
            <li onclick="toggleAmalan(this)">
                <div class="check-circle">✓</div> Zikir pagi & petang
            </li>
        </ul>
    </div>

    {{-- Quote --}}
    <div class="quote-box">
        <p class="quote-text">Puasa bukan hanya menahan lapar dan dahaga, tapi juga melatih jiwa untuk lebih dekat kepada-Nya.</p>
        <p class="quote-author">— Hikmah Ramadhan</p>
    </div>

    {{-- Ucapan Lebaran --}}
    <div class="s-card">
        <div class="s-card-title">
            <div class="s-icon">🎉</div>
            Ucapan Lebaran
        </div>
        <button class="ucapan-btn" onclick="showUcapan()">
            🌸 Kirim Ucapan Lebaran
        </button>
    </div>

</div>

<script>
// ── Countdown (AUTO HIJRIYAH) ──
(function(){
    const note = document.getElementById('cd-note');
    let target = null;

    // Ambil tahun Hijriyah sekarang
    async function getIdulFitri(){
        const now = new Date();

        try {
            // Ambil tanggal hari ini versi Hijriyah
            const res = await fetch(`https://api.aladhan.com/v1/gToH?date=${now.getDate()}-${now.getMonth()+1}-${now.getFullYear()}`);
            const data = await res.json();

            let hijriYear = parseInt(data.data.hijri.year);

            // Ambil 1 Syawal tahun ini
            let fitri = await fetch(`https://api.aladhan.com/v1/hToG?date=1-10-${hijriYear}`);
            let fitriData = await fitri.json();

            let gDate = fitriData.data.gregorian.date.split('-'); // DD-MM-YYYY
            target = new Date(`${gDate[2]}-${gDate[1]}-${gDate[0]}T00:00:00`);

            // Kalau sudah lewat → ambil tahun depan
            if(target < now){
                hijriYear += 1;
                fitri = await fetch(`https://api.aladhan.com/v1/hToG?date=1-10-${hijriYear}`);
                fitriData = await fitri.json();

                gDate = fitriData.data.gregorian.date.split('-');
                target = new Date(`${gDate[2]}-${gDate[1]}-${gDate[0]}T00:00:00`);
            }

        } catch (e) {
            console.error('Gagal ambil tanggal Hijriyah:', e);

            // fallback manual (biar tetap jalan)
            target = new Date('2027-02-08T00:00:00');
        }
    }

    function tick(){
        if(!target) return;

        const now  = new Date();
        let diff   = target - now;

        if(diff <= 0) diff = 0;

        const d = Math.floor(diff/86400000);
        const h = Math.floor((diff%86400000)/3600000);
        const m = Math.floor((diff%3600000)/60000);
        const s = Math.floor((diff%60000)/1000);

        function set(id, val){
            const el = document.getElementById(id);
            if(!el) return;
            const str = String(val).padStart(2,'0');
            if(el.textContent !== str){
                el.textContent = str;
                el.classList.add('tick');
                setTimeout(()=>el.classList.remove('tick'), 200);
            }
        }

        set('cd-days',  d);
        set('cd-hours', h);
        set('cd-mins',  m);
        set('cd-secs',  s);

        if(note){
            note.textContent = diff === 0
                ? 'Selamat Idul Fitri 🌙✨'
                : 'Menuju Idul Fitri 🌙';
        }
    }

    // INIT
    getIdulFitri().then(()=>{
        tick();
        setInterval(tick, 1000);
    });

})();

// ── Amalan toggle ──
function toggleAmalan(el){
    el.classList.toggle('done');
}

// ── Modal ucapan ──
// function showUcapan(){
//     const modal = document.getElementById('ucapanModal');
//     if(modal){ modal.classList.add('active'); document.body.style.overflow='hidden'; }
// }

// function closeUcapan(e){
//     if(!e || e.target.id === 'ucapanModal'){
//         const modal = document.getElementById('ucapanModal');
//         if(modal){ modal.classList.remove('active'); document.body.style.overflow=''; }
//     }
// }
</script>