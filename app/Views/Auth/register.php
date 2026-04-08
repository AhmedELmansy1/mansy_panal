<?= $this->extend('Layout/Starter') ?>

<?= $this->section('content') ?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<?php $validation = $validation ?? \Config\Services::validation(); ?>

<style>
    /* 🎨 لوحة الألوان الذهبية الفاخرة */
    :root {
        --gold-primary: #FFD700;       /* ذهبي ساطع */
        --gold-dark: #B8860B;          /* ذهبي داكن */
        --gold-gradient: linear-gradient(135deg, #FFD700 0%, #FDB931 50%, #B8860B 100%);
        --bg-deep: #050505;            /* أسود عميق */
        --glass-bg: rgba(20, 20, 20, 0.85);
        --glass-border: 1px solid rgba(255, 215, 0, 0.2);
        --text-white: #ffffff;
        --input-bg: rgba(255, 255, 255, 0.05);
    }

    /* 🔥 الغلاف الثابت (لحل مشكلة الانضغاط) */
    .login-wrapper {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: var(--bg-deep);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
        overflow-y: auto; /* السماح بالتمرير إذا كانت الشاشة قصيرة */
        padding: 20px 0;
    }

    /* 🌊 أنيميشن الخلفية: الأمواج الذهبية */
    .gold-wave-animation {
        position: fixed; /* Fixed لتبقى في الخلفية حتى عند التمرير */
        width: 200%;
        height: 200%;
        top: -50%;
        left: -50%;
        background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23B8860B" fill-opacity="0.3" d="M0,288L48,272C96,256,192,224,288,208C384,192,480,192,576,197.3C672,203,768,213,864,213.3C960,213,1056,203,1152,186.7C1248,171,1344,149,1392,138.7L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') repeat;
        background-size: 50% 100%;
        filter: blur(120px) contrast(150%);
        opacity: 0.5;
        transform-origin: 0 0;
        animation: flowingGold 40s linear infinite;
        z-index: -1;
    }

    @keyframes flowingGold {
        0% { transform: translateX(0) translateY(0) rotate(0deg); opacity: 0.5; }
        50% { transform: translateX(-50%) translateY(-20%) rotate(5deg); opacity: 0.6; }
        100% { transform: translateX(-100%) translateY(0) rotate(0deg); opacity: 0.5; }
    }

    /* 🖼️ تصميم الكارت الزجاجي */
    .glass-card {
        width: 100%;
        max-width: 450px; /* عرض أكبر قليلاً للتسجيل */
        background: var(--glass-bg);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: var(--glass-border);
        border-radius: 16px;
        padding: 2rem 2.5rem;
        box-shadow: 0 0 40px rgba(184, 134, 11, 0.2);
        position: relative;
        margin: auto; /* للتوسيط العمودي عند التمرير */
    }

    /* العناوين */
    .brand-title {
        font-family: 'Cinzel', serif;
        background: var(--gold-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        font-weight: 700;
        letter-spacing: 2px;
        font-size: 1.6rem;
    }

    /* 📝 الحقول */
    .form-label {
        color: #cccccc;
        font-size: 0.8rem;
        margin-bottom: 4px;
        font-weight: 500;
    }

    .input-group {
        background: var(--input-bg);
        border: 1px solid rgba(255, 215, 0, 0.1);
        border-radius: 8px;
        transition: 0.3s;
        margin-bottom: 1rem;
    }

    .input-group:focus-within {
        border-color: var(--gold-primary);
        box-shadow: 0 0 10px rgba(255, 215, 0, 0.3);
        background: rgba(0, 0, 0, 0.4);
    }

    .input-group-text {
        background: transparent;
        border: none;
        color: var(--gold-primary);
        padding-left: 15px;
    }

    .form-control {
        background: transparent !important;
        border: none !important;
        color: var(--gold-primary) !important;
        height: 42px; /* ارتفاع مناسب */
        box-shadow: none !important;
        font-size: 0.9rem;
    }
    
    .form-control::placeholder {
        color: rgba(255, 255, 255, 0.3);
    }

    /* زر التسجيل الذهبي */
    .btn-gold {
        background: var(--gold-gradient);
        color: #000;
        border: none;
        padding: 12px;
        border-radius: 8px;
        font-weight: 700;
        width: 100%;
        margin-top: 10px;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s;
        box-shadow: 0 5px 15px rgba(184, 134, 11, 0.4);
    }

    .btn-gold:hover {
        transform: scale(1.01);
        box-shadow: 0 8px 25px rgba(255, 215, 0, 0.6);
        color: #000;
    }

    /* أيقونات التواصل */
    .social-btn {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        background: rgba(255, 215, 0, 0.1);
        display: inline-flex;
        justify-content: center;
        align-items: center;
        color: var(--gold-primary);
        margin: 0 8px;
        transition: 0.3s;
        font-size: 1.1rem;
    }

    .social-btn:hover {
        background: var(--gold-primary);
        color: var(--bg-deep);
        box-shadow: 0 0 15px var(--gold-primary);
    }

    /* الشيك بوكس */
    .form-check-input {
        background-color: transparent;
        border-color: var(--gold-dark);
    }
    .form-check-input:checked {
        background-color: var(--gold-primary);
        border-color: var(--gold-primary);
    }
</style>

<div class="login-wrapper">
    
    <div class="gold-wave-animation"></div>

    <div class="glass-card">
        
        <div class="text-center mb-4">
            <i class="bi bi-person-plus-fill" style="font-size: 2.5rem; background: var(--gold-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent; text-shadow: 0 0 15px rgba(255,215,0,0.5);"></i>
            <h4 class="brand-title mt-2">JOIN MANSY GAMING</h4>
            <p class="text-white-50 small" style="letter-spacing: 1px;">START YOUR JOURNEY</p>
        </div>

        <?= form_open() ?>

        <div class="mb-2">
            <label class="form-label">USERNAME</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                <input type="text" class="form-control" name="username" placeholder="Choose a username" value="<?= old('username') ?>" required minlength="4" maxlength="24">
            </div>
            <?php if ($validation->hasError('username')) : ?>
                <small class="text-warning d-block mb-2"><?= $validation->getError('username') ?></small>
            <?php endif; ?>
        </div>

        <div class="mb-2">
            <label class="form-label">PASSWORD</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                <input type="password" class="form-control" name="password" placeholder="Strong password" required minlength="6" maxlength="24">
            </div>
            <?php if ($validation->hasError('password')) : ?>
                <small class="text-warning d-block mb-2"><?= $validation->getError('password') ?></small>
            <?php endif; ?>
        </div>

        <div class="mb-2">
            <label class="form-label">CONFIRM PASSWORD</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-shield-lock-fill"></i></span>
                <input type="password" class="form-control" name="password2" placeholder="Repeat password" required minlength="6" maxlength="24">
            </div>
            <?php if ($validation->hasError('password2')) : ?>
                <small class="text-warning d-block mb-2"><?= $validation->getError('password2') ?></small>
            <?php endif; ?>
        </div>

        <div class="mb-2">
            <label class="form-label">REFERRAL CODE <span class="text-muted small">(Optional)</span></label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-ticket-perforated-fill"></i></span>
                <input type="text" class="form-control" name="referral" placeholder="Enter code if any" value="<?= old('referral') ?>" maxlength="25">
            </div>
        </div>

        <input type="hidden" name="ip" value="<?= $_SERVER['REMOTE_ADDR'] ?>">

        <div class="form-check mb-4 mt-3">
            <input type="checkbox" class="form-check-input" id="terms-check" required>
            <label class="form-check-label text-white-50 small" for="terms-check">
                I accept <a href="#" class="text-warning fw-bold text-decoration-none">Terms & Conditions</a>
            </label>
        </div>

        <button type="submit" class="btn-gold">
            CREATE ACCOUNT <i class="bi bi-arrow-right-circle ms-1"></i>
        </button>

        <?= form_close() ?>

        <div class="text-center mt-4 pt-3 border-top border-secondary border-opacity-25">
            <p class="text-white-50 small mb-3">Already a member? <a href="<?= site_url('login') ?>" class="text-warning fw-bold text-decoration-none">Login Here</a></p>
            
            <div class="d-flex justify-content-center">
                <a href="https://t.me/mansygaming" target="_blank" class="social-btn" title="Channel"><i class="bi bi-telegram"></i></a>
                <a href="https://t.me/A_M_A_N_S_Y" target="_blank" class="social-btn" title="Admin"><i class="bi bi-person-circle"></i></a>
            </div>
            
            <div class="mt-3">
                 <small class="text-white-50" style="font-size: 0.65rem;">© <?= date('Y') ?> MansyGaming. All rights reserved.</small>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> 
<script>
    $(function(){
        <?php if(session()->has("error")) { ?>
            Swal.fire({
                icon: 'error',
                title: 'Registration Failed',
                text: '<?= session("error") ?>',
                background: '#000',
                color: '#FFD700',
                confirmButtonColor: '#B8860B',
                iconColor: '#FFD700'
            });
        <?php } ?>

        // تفعيل Tooltips
        $('body').tooltip({
            selector: '[data-bs-toggle="tooltip"]'
        });
    });
</script>

<?= $this->endSection() ?>