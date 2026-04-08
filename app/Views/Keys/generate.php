<?= $this->extend('Layout/Starter') ?>

<?= $this->section('content') ?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>

<?php $validation = $validation ?? \Config\Services::validation(); ?>

<style>
    /* 🎨 Luxury Gold Variables */
    :root {
        --gold-primary: #FFD700;
        --gold-dark: #B8860B;
        --gold-gradient: linear-gradient(135deg, #FFD700 0%, #FDB931 50%, #B8860B 100%);
        --bg-deep: #050505;
        --glass-bg: rgba(20, 20, 20, 0.85);
        --glass-border: 1px solid rgba(255, 215, 0, 0.2);
        --text-white: #ffffff;
        --input-bg: rgba(255, 255, 255, 0.05);
    }

    body {
        background-color: var(--bg-deep);
        font-family: 'Poppins', sans-serif;
        overflow-x: hidden;
        color: var(--text-white);
    }

    /* 🌊 Gold Wave Background */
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

    /* ✨ Particles Overlay */
    #particles-js {
        position: fixed;
        width: 100%;
        height: 100%;
        z-index: -1;
    }

    /* 🖼️ Luxury Glass Card */
    .luxury-card {
        background: var(--glass-bg);
        border: var(--glass-border);
        border-radius: 16px;
        backdrop-filter: blur(12px);
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.7);
        overflow: hidden;
        transition: transform 0.3s ease;
    }

    .luxury-header {
        background: linear-gradient(90deg, rgba(255, 215, 0, 0.1), transparent);
        padding: 20px 25px;
        border-bottom: 1px solid rgba(255, 215, 0, 0.15);
        font-family: 'Cinzel', serif;
        font-weight: 700;
        color: var(--gold-primary);
        font-size: 1.2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        letter-spacing: 1px;
    }

    .luxury-body {
        padding: 30px;
    }

    /* 📝 Inputs & Selects */
    .form-label {
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.9rem;
        margin-bottom: 8px;
    }

    .form-control, .form-select {
        background: var(--input-bg) !important;
        border: 1px solid rgba(255, 215, 0, 0.15) !important;
        color: var(--gold-primary) !important;
        border-radius: 6px;
        padding: 10px 15px;
    }

    .form-control:focus, .form-select:focus {
        box-shadow: 0 0 15px rgba(255, 215, 0, 0.15);
        border-color: var(--gold-primary) !important;
    }
    
    .form-select {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23FFD700' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
    }

    /* Readonly Estimation Input */
    input#estimation {
        background: rgba(0, 0, 0, 0.3) !important;
        border-color: var(--gold-dark) !important;
        font-weight: bold;
        letter-spacing: 1px;
    }

    /* 🚀 Gold Button */
    .btn-gold {
        background: var(--gold-gradient);
        color: #000;
        border: none;
        font-weight: 700;
        padding: 12px 25px;
        border-radius: 8px;
        transition: all 0.3s;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .btn-gold:hover {
        transform: translateY(-2px);
        box-shadow: 0 0 20px rgba(255, 215, 0, 0.4);
        color: #000;
    }

    .btn-outline-gold {
        border: 1px solid var(--gold-primary);
        color: var(--gold-primary);
        background: transparent;
        padding: 5px 10px;
        border-radius: 6px;
        transition: 0.3s;
    }

    .btn-outline-gold:hover {
        background: var(--gold-primary);
        color: #000;
    }

    /* Alert Styling */
    .alert-custom {
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid rgba(16, 185, 129, 0.3);
        color: #d1fae5;
        border-radius: 12px;
        backdrop-filter: blur(5px);
    }
    
    .key-highlight {
        color: var(--gold-primary);
        font-family: 'Courier New', monospace;
        font-weight: bold;
        background: rgba(0,0,0,0.3);
        padding: 2px 6px;
        border-radius: 4px;
        border: 1px solid rgba(255, 215, 0, 0.2);
    }

    /* Animation */
    .fade-up {
        animation: fadeUp 0.8s ease forwards;
        opacity: 0;
        transform: translateY(20px);
    }
    @keyframes fadeUp { to { opacity: 1; transform: translateY(0); } }

</style>

<div class="gold-wave-bg"></div>
<div id="particles-js"></div>

<div class="row justify-content-center mt-5 fade-up">
    <div class="col-lg-6">
        
        <?= $this->include('Layout/msgStatus') ?>

        <?php if (session()->getFlashdata('user_key')) : ?>
            <div class="alert alert-custom alert-dismissible fade show shadow-lg mb-4" role="alert">
                <div class="d-flex align-items-center mb-2">
                    <i class="bi bi-check-circle-fill text-success me-2 fs-4"></i>
                    <h5 class="mb-0 text-white font-cinzel">License Generated Successfully</h5>
                </div>
                <hr style="border-color: rgba(255,255,255,0.1);">
                <div class="mt-2">
                    <p class="mb-1"><strong>Game:</strong> <?= session()->getFlashdata('game') ?> (<?= session()->getFlashdata('duration') ?> Days)</p>
                    <p class="mb-1"><strong>License Key:</strong> <span class="key-highlight"><?= session()->getFlashdata('user_key') ?></span></p>
                    <p class="mb-1"><strong>Devices:</strong> <?= session()->getFlashdata('max_devices') ?></p>
                    
                    <div class="mt-3 p-2 rounded" style="background: rgba(0,0,0,0.2);">
                        <small class="text-white-50">
                            <i class="bi bi-info-circle me-1"></i> Duration starts upon first login.<br>
                            <i class="bi bi-wallet2 me-1"></i> Cost: <span class="text-danger">-$<?= session()->getFlashdata('fees') ?></span> 
                            (Balance: <span class="text-gold">$<?= $user->saldo ?></span>)
                        </small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="luxury-card">
            <div class="luxury-header">
                <span><i class="bi bi-magic me-2"></i> CREATE LICENSE</span>
                <a class="btn-outline-gold btn-sm" href="<?= site_url('keys') ?>" title="View All Keys">
                    <i class="bi bi-list-ul"></i> History
                </a>
            </div>

            <div class="luxury-body">
                <?= form_open() ?>

                <div class="row">
                    <div class="form-group col-lg-6 mb-4">
                        <label for="game" class="form-label">SELECT GAME</label>
                        <?= form_dropdown(['class' => 'form-select', 'name' => 'game', 'id' => 'game'], $game, old('game') ?: '') ?>
                        <?php if ($validation->hasError('game')) : ?>
                            <small class="text-danger mt-1 d-block"><?= $validation->getError('game') ?></small>
                        <?php endif; ?>
                    </div>

                    <div class="form-group col-lg-6 mb-4">
                        <label for="max_devices" class="form-label">MAX DEVICES</label>
                        <input type="number" name="max_devices" id="max_devices" class="form-control" placeholder="1" value="<?= old('max_devices') ?: 1 ?>" min="1">
                        <?php if ($validation->hasError('max_devices')) : ?>
                            <small class="text-danger mt-1 d-block"><?= $validation->getError('max_devices') ?></small>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="form-group mb-4">
                    <label for="duration" class="form-label">DURATION</label>
                    <?= form_dropdown(['class' => 'form-select', 'name' => 'duration', 'id' => 'duration'], $duration, old('duration') ?: '') ?>
                    <?php if ($validation->hasError('duration')) : ?>
                        <small class="text-danger mt-1 d-block"><?= $validation->getError('duration') ?></small>
                    <?php endif; ?>
                </div>

                <div class="form-group mb-4">
                    <label class="form-label">BULK GENERATION</label>
                    <select class="form-select" name="loopcount">
                        <option value="1">Generate 1 Key</option>
                        <option value="5">Generate 5 Keys</option>
                        <option value="10">Generate 10 Keys</option>
                        <option value="50">Generate 50 Keys</option>
                        <option value="100">Generate 100 Keys</option>
                    </select>
                </div>

                <div class="form-group mb-4">
                    <label for="estimation" class="form-label">ESTIMATED COST ($)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-gold text-gold"><i class="bi bi-currency-dollar"></i></span>
                        <input type="text" id="estimation" class="form-control text-gold" placeholder="0.00" readonly>
                    </div>
                </div>

                <div class="form-group mt-5">
                    <button type="submit" class="btn btn-gold w-100">
                        <i class="bi bi-lightning-charge-fill me-2"></i> GENERATE NOW
                    </button>
                </div>

                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('js') ?>
<script>
$(document).ready(function() {
    // Logic Calculation
    var price = JSON.parse('<?= $price ?>');

    function calculatePrice() {
        var device = parseInt($("#max_devices").val()) || 1;
        var duration = $("#duration").val();
        var gprice = price[duration] || 0;
        $("#estimation").val(device * gprice);
    }

    calculatePrice();
    $("#max_devices, #duration, #game").on('change keyup', calculatePrice);

    // Particles JS Configuration (Gold)
    particlesJS("particles-js", {
        "particles": {
            "number": {"value": 40, "density": {"enable": true, "value_area": 800}},
            "color": {"value": "#FFD700"},
            "shape": {"type": "circle"},
            "opacity": {"value": 0.4, "random": true},
            "size": {"value": 3, "random": true},
            "line_linked": {"enable": true, "distance": 150, "color": "#FFD700", "opacity": 0.2, "width": 1},
            "move": {"enable": true, "speed": 1.5, "direction": "none", "out_mode": "out"}
        },
        "interactivity": {
            "detect_on": "canvas",
            "events": {"onhover": {"enable": true, "mode": "grab"}, "onclick": {"enable": true, "mode": "push"}},
            "modes": {"grab": {"distance": 140, "line_linked": {"opacity": 0.6}}, "push": {"particles_nb": 3}}
        },
        "retina_detect": true
    });
});
</script>
<style>
    /* Helper classes for JS injected elements */
    .text-gold { color: var(--gold-primary) !important; }
    .border-gold { border-color: rgba(255, 215, 0, 0.3) !important; }
    .font-cinzel { font-family: 'Cinzel', serif; }
</style>
<?= $this->endSection() ?>