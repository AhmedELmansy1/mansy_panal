<?= $this->extend('Layout/Starter') ?>

<?= $this->section('content') ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> 

<?php $validation = $validation ?? \Config\Services::validation(); ?>

<style>
/* 🎨 التنسيقات العامة والخطوط */
:root {
    --bg-dark: #1f2738;
    --card-bg: rgba(255, 255, 255, 0.1);
    --glass-border: rgba(255, 255, 255, 0.3);
    --primary-gradient: linear-gradient(135deg, #e74c3c, #f39c12); /* تدرج لوني جديد للـ Reset */
    --input-focus-shadow: 0 0 0 0.25rem rgba(243, 156, 18, 0.4);
    --text-color: #f0f8ff;
    --primary-color-text: #f39c12; /* برتقالي/أصفر */
}

body {
    background-color: var(--bg-dark);
    font-family: 'Poppins', sans-serif;
    position: relative;
    overflow: hidden;
}

/* 🌟 أنيميشن الخلفية (Bubbles Effect) */
body::before, body::after {
    content: '';
    position: absolute;
    border-radius: 50%;
    filter: blur(150px);
    z-index: -1;
}

body::before {
    top: -10%;
    left: -10%;
    width: 300px;
    height: 300px;
    background: rgba(108, 92, 231, 0.6); /* بنفسجي */
    animation: moveLight1 20s infinite alternate;
}

body::after {
    bottom: -15%;
    right: -10%;
    width: 400px;
    height: 400px;
    background: rgba(253, 121, 168, 0.5); /* وردي */
    animation: moveLight2 25s infinite alternate-reverse;
}

@keyframes moveLight1 {
    0% { transform: translate(0, 0); }
    100% { transform: translate(50px, 80px); }
}

@keyframes moveLight2 {
    0% { transform: translate(0, 0); }
    100% { transform: translate(-70px, -50px); }
}

/* 🖼️ تأثير الزجاج (Glassmorphism) على البطاقة */
.card {
    background: var(--card-bg);
    backdrop-filter: blur(12px); 
    border-radius: 20px;
    border: 1px solid var(--glass-border);
    box-shadow: 0 15px 40px 0 rgba(0, 0, 0, 0.6);
}

/* 📝 تنسيق حقول الإدخال */
.input-group-text, .form-control {
    border: none !important;
    background: rgba(255, 255, 255, 0.08);
    color: var(--text-color) !important;
}

.input-group-text {
    border-right: 1px solid rgba(255, 255, 255, 0.2) !important;
    color: var(--primary-color-text);
}

.form-control::placeholder {
    color: rgba(255, 255, 255, 0.5);
}

.form-control:focus {
    background: rgba(255, 255, 255, 0.15);
    box-shadow: var(--input-focus-shadow);
}

/* 🚀 تنسيق زر تسجيل الدخول */
.btn-primary {
    background: var(--primary-gradient);
    border: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #f39c12, #e74c3c);
    box-shadow: 0 6px 15px rgba(243, 156, 18, 0.5);
    transform: translateY(-2px);
}

/* 💬 تنسيق الروابط والتذييل */
.text-default {
    color: var(--primary-color-text) !important;
    font-weight: 600;
    text-decoration: none;
    transition: color 0.2s;
}

.text-default:hover {
    color: #f1c40f !important;
}

.text-primary {
    color: var(--primary-color-text) !important;
}

.text-muted, .text-white-50 {
    color: rgba(255, 255, 255, 0.6) !important;
}

.text-danger {
    color: #ff3d00 !important;
}

/* تنسيق الشعار */
.logo-area {
    display: inline-flex;
    align-items: center;
    text-decoration: none;
    color: var(--text-color);
}
.logo-txt {
    font-size: 1.5rem;
    font-weight: 800;
    margin-left: 5px;
    letter-spacing: 1px;
    text-shadow: 0 0 5px rgba(255, 255, 255, 0.2);
}

.footer-text {
    font-weight: 600;
    font-size: 0.9rem;
}
</style>

<div class="d-flex flex-column min-vh-100 px-3 pt-4">
    <div class="row justify-content-center my-auto">
        <div class="col-md-9 col-lg-7 col-xl-6">

            <div class="text-center mb-4">
                <a href="https://remblerpro.in/" class="logo-area">
                    <i class="bi bi-shield-shaded display-6 text-info"></i> 
                    <span class="logo-txt text-white">HEX VIP PANEL</span>
                </a>
            </div>

            <div class="card shadow-lg">
                <div class="card-body p-5">

                    <div class="text-center mt-2">
                        <i class="bi bi-question-circle-fill text-primary display-5 mb-2"></i>
                        <h4 class="text-white fw-bold">Forgot Password?</h4>
                        <p class="text-muted">Enter your **Email** to receive the reset link.</p>
                    </div>
                    
                    <div class="p-2 mt-4">
                        <?= form_open() ?>

                        <div class="mb-3">
                            <label class="form-label text-white" for="email">Email</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                                <input type="text" class="form-control <?= $validation->hasError('email') ? 'is-invalid' : '' ?>" 
                                    name="email" id="email" aria-describedby="help-email" placeholder="Your email" required minlength="4">
                            </div>
                            <?php if ($validation->hasError('email')) : ?>
                            <small id="help-email" class="form-text text-danger"><?= $validation->getError('email') ?></small>
                            <?php endif; ?>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary w-100 waves-effect waves-light">
                                <i class="bi bi-send-fill me-1"></i> **Reset Password**
                            </button>
                        </div>
                        
                        <?= form_close() ?>
                    </div>
                    
                    <div class="mt-4 text-center">
                        <p class="mb-0 text-muted">Remembered your password?
                            <a href="<?= site_url('login') ?>" class="text-default">Sign in</a>
                        </p>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-lg-12">
            <div class="text-center p-4">
                <p class="text-white-50 footer-text">© <script>
                        document.write(new Date().getFullYear())
                    </script>Panel. Crafted with <i class="bi bi-heart-fill text-danger"></i> by **@Mr\_TrojanOP**</p>
            </div>
        </div>
    </div>
</div>

<script>
    $(function(){
        <?php if(session()->has("error")) { ?>
            Swal.fire({
                icon: 'error',
                title: 'Oops!',
                text: '<?= session("error") ?>'
            })
        <?php } ?>
    });
</script>

<?= $this->endSection() ?>