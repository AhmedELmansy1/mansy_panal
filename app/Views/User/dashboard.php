<?= $this->extend('Layout/Starter') ?>

<?= $this->section('content') ?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>

<style>
    /* 🎨 المتغيرات الذهبية */
    :root {
        --gold-primary: #FFD700;
        --gold-dark: #B8860B;
        --gold-gradient: linear-gradient(135deg, #FFD700 0%, #FDB931 50%, #B8860B 100%);
        --bg-deep: #050505;
        --glass-bg: rgba(20, 20, 20, 0.85);
        --glass-border: 1px solid rgba(255, 215, 0, 0.15);
        --text-white: #ffffff;
        --card-hover-shadow: 0 10px 30px rgba(184, 134, 11, 0.2);
    }

    body {
        background-color: var(--bg-deep);
        font-family: 'Poppins', sans-serif;
        overflow-x: hidden;
    }

    /* 🌊 خلفية الأمواج الذهبية */
    .gold-wave-bg {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -2;
        background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23B8860B" fill-opacity="0.2" d="M0,224L48,213.3C96,203,192,181,288,181.3C384,181,480,203,576,224C672,245,768,267,864,261.3C960,256,1056,224,1152,197.3C1248,171,1344,149,1392,138.7L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom;
        background-size: cover;
    }

    /* ✨ طبقة الجسيمات */
    #particles-js {
        position: fixed;
        width: 100%;
        height: 100%;
        z-index: -1;
    }

    /* 🖼️ تصميم الكروت الفاخرة */
    .luxury-card {
        background: var(--glass-bg);
        border: var(--glass-border);
        border-radius: 16px;
        backdrop-filter: blur(12px);
        padding: 1.5rem;
        height: 100%;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .luxury-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
        background: var(--gold-gradient);
    }

    .luxury-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--card-hover-shadow);
        border-color: var(--gold-primary);
    }

    /* العناوين والأرقام */
    .card-title {
        color: rgba(255,255,255,0.7);
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .stat-value {
        font-family: 'Cinzel', serif;
        font-size: 2rem;
        font-weight: 700;
        background: var(--gold-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        text-shadow: 0 0 20px rgba(184, 134, 11, 0.3);
    }

    .sub-stat {
        font-size: 0.8rem;
        color: rgba(255,255,255,0.5);
        margin-top: 5px;
    }

    /* القوائم داخل الكروت */
    .luxury-list .list-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 0;
        border-bottom: 1px solid rgba(255,255,255,0.05);
    }
    
    .luxury-list .list-item:last-child {
        border-bottom: none;
    }

    .luxury-list .label {
        color: #ddd;
        font-size: 0.9rem;
    }

    .luxury-list .value {
        color: var(--gold-primary);
        font-weight: 600;
        font-family: 'Poppins', sans-serif;
    }

    /* شريط العنوان */
    .page-header {
        margin-bottom: 2rem;
        border-bottom: 1px solid rgba(255, 215, 0, 0.1);
        padding-bottom: 1rem;
    }
    
    .page-title {
        font-family: 'Cinzel', serif;
        color: var(--text-white);
        font-size: 1.8rem;
    }

    /* أيقونات */
    .icon-box {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: rgba(255, 215, 0, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--gold-primary);
        font-size: 1.2rem;
    }

    /* Animation Fade Up */
    .fade-up {
        animation: fadeUp 0.8s ease forwards;
        opacity: 0;
        transform: translateY(20px);
    }

    @keyframes fadeUp {
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="gold-wave-bg"></div>
<div id="particles-js"></div>

<div class="container-fluid py-4 px-md-5">

    <div class="row mb-4 fade-up">
        <div class="col-12 d-flex justify-content-between align-items-center page-header">
            <div>
                <h2 class="page-title">Dashboard Overview</h2>
                <small class="text-white-50">Welcome back, Soldier</small>
            </div>
            <div class="text-end">
                <span class="badge bg-transparent border border-warning text-warning p-2">
                    <i class="bi bi-clock me-1"></i> <?= htmlspecialchars($time::now()->format('H:i A')) ?>
                </span>
            </div>
        </div>
    </div>

    <div class="row g-4">

        <div class="col-xl-3 col-md-6 fade-up" style="animation-delay: 0.1s;">
            <div class="luxury-card">
                <div class="card-title">
                    <div class="icon-box"><i class="bi bi-geo-alt-fill"></i></div>
                    Current IP Address
                </div>
                <div class="mt-3">
                    <h4 id="gfg" class="stat-value" style="font-size: 1.5rem;">Loading...</h4>
                    <p class="sub-stat">Secure Connection Established</p>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 fade-up" style="animation-delay: 0.2s;">
            <div class="luxury-card">
                <div class="card-title">
                    <div class="icon-box"><i class="bi bi-person-bounding-box"></i></div>
                    User Profile
                </div>
                <div class="luxury-list mt-2">
                    <div class="list-item">
                        <span class="label">Role</span>
                        <span class="value text-uppercase"><?= htmlspecialchars(getLevel($user->level)) ?></span>
                    </div>
                    <div class="list-item">
                        <span class="label">Balance</span>
                        <span class="value">₹<?= htmlspecialchars($user->saldo) ?></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 fade-up" style="animation-delay: 0.3s;">
            <div class="luxury-card">
                <div class="card-title">
                    <div class="icon-box"><i class="bi bi-key-fill"></i></div>
                    License Keys
                </div>
                <div class="d-flex justify-content-between align-items-end mt-2">
                    <div>
                        <span class="d-block text-white-50 small">Total</span>
                        <span class="value text-white fw-bold h5"><?= htmlspecialchars($keysAll) ?></span>
                    </div>
                    <div class="text-end">
                        <span class="d-block text-white-50 small">Unused</span>
                        <span class="stat-value" style="font-size: 1.5rem;"><?= htmlspecialchars($unusedKeys) ?></span>
                    </div>
                </div>
                <div class="progress mt-3" style="height: 4px; background: rgba(255,255,255,0.1);">
                    <?php 
                        $percentage = ($keysAll > 0) ? ($usedKeys / $keysAll) * 100 : 0; 
                    ?>
                    <div class="progress-bar" role="progressbar" style="width: <?= $percentage ?>%; background: var(--gold-primary);"></div>
                </div>
                <p class="sub-stat mt-2"><?= htmlspecialchars($usedKeys) ?> Keys sold/used</p>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 fade-up" style="animation-delay: 0.4s;">
            <div class="luxury-card">
                <div class="card-title">
                    <div class="icon-box"><i class="bi bi-activity"></i></div>
                    Session & Visits
                </div>
                <div class="luxury-list mt-2">
                    <div class="list-item">
                        <span class="label">Visitor Count</span>
                        <span class="value" id="CounterVisitor">0</span>
                    </div>
                    <div class="list-item">
                        <span class="label">Online For</span>
                        <span class="value small"><?= htmlspecialchars($time::parse(session()->get('time_since'))->humanize()) ?></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 fade-up" style="animation-delay: 0.5s;">
            <div class="luxury-card d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <div class="icon-box me-3" style="width: 50px; height: 50px; font-size: 1.5rem;">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <h5 class="text-white mb-0">Total Registered Users</h5>
                        <small class="text-white-50">Community Growth</small>
                    </div>
                </div>
                <div class="stat-value"><?= htmlspecialchars($userAll) ?></div>
            </div>
        </div>

    </div>
</div>

<script>
    // جلب الـ IP
    $.getJSON("https://api.ipify.org?format=json", function(data) {
        $("#gfg").html(data.ip);
    }).fail(function() {
        $("#gfg").html("Hidden");
    });

    // عداد الزوار (Local Storage)
    let counter = localStorage.getItem('on_load_counter') || 0;
    counter++;
    localStorage.setItem('on_load_counter', counter);
    document.getElementById('CounterVisitor').innerHTML = counter;

    // إعدادات Particles.js الذهبية
    particlesJS("particles-js", {
        "particles": {
            "number": {"value": 60, "density": {"enable": true, "value_area": 800}},
            "color": {"value": "#FFD700"}, /* لون ذهبي للجسيمات */
            "shape": {"type": "circle"},
            "opacity": {"value": 0.5, "random": true},
            "size": {"value": 3, "random": true},
            "line_linked": {
                "enable": true, 
                "distance": 150, 
                "color": "#FFD700", /* خطوط ذهبية */
                "opacity": 0.2, 
                "width": 1
            },
            "move": {"enable": true, "speed": 1.5, "direction": "none", "out_mode": "out"}
        },
        "interactivity": {
            "detect_on": "canvas",
            "events": {
                "onhover": {"enable": true, "mode": "grab"},
                "onclick": {"enable": true, "mode": "push"}
            },
            "modes": {
                "grab": {"distance": 140, "line_linked": {"opacity": 0.6}},
                "push": {"particles_nb": 4}
            }
        },
        "retina_detect": true
    });
</script>

<?= $this->endSection() ?>