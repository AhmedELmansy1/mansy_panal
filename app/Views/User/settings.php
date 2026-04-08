<header>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <nav class="navbar navbar-expand-md shadow-lg custom-navbar">
        <div class="container px-3">
            <div class="mx-auto text-center">
                <a class="navbar-brand logo-font" href="<?= site_url() ?>">
                    <i class="bi bi-shield-check me-2 text-gold"></i>
                    <span class="brand-text"><?= BASE_NAME ?></span>
                </a>
            </div>
            <span class="navbar-brand d-md-none visibility-hidden"></span>
        </div>
    </nav>
</header>

<?php
// جلب عنوان URL الحالي للدولة في CodeIgniter
$current_url = current_url();
// تحديد الصفحات التي يجب إخفاء القائمة فيها
$hide_menu_pages = [site_url('register'), site_url('login'), site_url('forgot_password')];

if (!in_array($current_url, $hide_menu_pages)) :
?>
    <button id="floatingMenuBtn" class="btn floating-btn shadow">
        <i class="bi bi-list"></i>
    </button>

    <div id="floatingMenu" class="floating-menu shadow-lg">
        <ul class="list-group list-group-flush">
            <li class="list-group-item"><a href="<?= site_url('keys') ?>"><i class="bi bi-key-fill"></i> License Keys</a></li>
            <li class="list-group-item"><a href="<?= site_url('keys/generate') ?>"><i class="bi bi-qr-code"></i> Generate Code</a></li>
            <li class="list-group-item"><a href="<?= site_url('settings') ?>"><i class="bi bi-sliders"></i> Settings</a></li>
            
            <li class="list-group-item divider"></li>

            <?php if (isset($user) && $user->level == 1) : ?>
                <li class="list-group-item header-item">ADMIN CONTROL</li>
                <li class="list-group-item"><a href="<?= site_url('Server') ?>"><i class="bi bi-hdd-network-fill"></i> Server Status</a></li>
                <li class="list-group-item"><a href="<?= site_url('memory') ?>"><i class="bi bi-cpu-fill"></i> BT & Memory</a></li>
                <li class="list-group-item"><a href="<?= site_url('upload') ?>"><i class="bi bi-cloud-upload-fill"></i> Update Online</a></li>
                <li class="list-group-item"><a href="http://www.xmprotect.com/" target="_blank"><i class="bi bi-shield-lock-fill"></i> Protect Lib</a></li>
            <?php endif; ?>

            <?php if (isset($user) && session()->get('userid') == 1) : ?>
                <li class="list-group-item"><a href="<?= site_url('admin/manage-users') ?>"><i class="bi bi-people-fill"></i> Manage Users</a></li>
                <li class="list-group-item"><a href="<?= site_url('admin/create-referral') ?>"><i class="bi bi-person-plus-fill"></i> Create Reseller</a></li>
            <?php endif; ?>

            <li class="list-group-item divider"></li>
            <li class="list-group-item">
                <a href="<?= site_url('logout') ?>" class="logout-link">
                    <i class="bi bi-box-arrow-left"></i> LOGOUT
                </a>
            </li>
        </ul>
    </div>
<?php endif; ?>

<style>
/* 🎨 المتغيرات الذهبية */
:root {
    --gold-primary: #FFD700;
    --gold-dark: #B8860B;
    --gold-gradient: linear-gradient(135deg, #FFD700 0%, #FDB931 50%, #B8860B 100%);
    --bg-deep: #050505;
    --glass-bg: rgba(20, 20, 20, 0.95); /* خلفية داكنة جداً */
    --glass-border: 1px solid rgba(255, 215, 0, 0.2);
}

/* ⚙️ الناف بار العلوي */
.custom-navbar {
    background-color: rgba(5, 5, 5, 0.9);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid rgba(184, 134, 11, 0.3);
}

.logo-font {
    font-family: 'Cinzel', serif; /* خط فخم للشعار */
    font-size: 1.6rem !important;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    display: flex;
    align-items: center;
    justify-content: center;
}

.text-gold {
    color: var(--gold-primary);
    text-shadow: 0 0 10px rgba(255, 215, 0, 0.6);
}

.brand-text {
    background: var(--gold-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    text-shadow: 0 0 20px rgba(184, 134, 11, 0.2);
}

/* 🔘 زر القائمة العائمة */
.floating-btn {
    position: fixed;
    top: 25px;
    left: 25px;
    width: 55px;
    height: 55px;
    border-radius: 12px; /* زوايا أقل دوران لشكل عصري */
    font-size: 26px;
    background: var(--gold-gradient);
    color: #000; /* أيقونة سوداء لتباين فخم */
    border: none;
    cursor: pointer;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    z-index: 1000;
    box-shadow: 0 5px 20px rgba(184, 134, 11, 0.4);
    display: flex;
    align-items: center;
    justify-content: center;
}

.floating-btn:hover {
    transform: scale(1.1) rotate(90deg);
    box-shadow: 0 10px 30px rgba(255, 215, 0, 0.6);
    color: #000;
}

/* 🏙️ قائمة البوب آب العائمة */
.floating-menu {
    position: fixed;
    top: 95px;
    left: 25px;
    width: 280px;
    background: var(--glass-bg);
    backdrop-filter: blur(15px);
    border: var(--glass-border);
    display: none;
    z-index: 999;
    border-radius: 16px;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.8);
    overflow: hidden;
    animation: slideIn 0.3s ease forwards;
}

@keyframes slideIn {
    from { opacity: 0; transform: translateY(-20px) scale(0.95); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}

.floating-menu .list-group-item {
    background: transparent !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important;
    padding: 14px 20px;
    transition: all 0.3s ease;
}

.floating-menu .list-group-item:last-child {
    border-bottom: none !important;
}

.floating-menu .list-group-item a {
    text-decoration: none;
    color: #e0e0e0;
    font-family: 'Poppins', sans-serif;
    font-size: 0.95rem;
    font-weight: 500;
    display: flex;
    align-items: center;
    transition: 0.3s;
}

.floating-menu .list-group-item a i {
    margin-right: 15px;
    font-size: 1.1rem;
    color: var(--gold-dark); /* لون ذهبي داكن للأيقونات */
    transition: 0.3s;
}

/* تأثير التمرير (Hover) */
.floating-menu .list-group-item:hover {
    background: rgba(255, 215, 0, 0.05) !important;
    border-left: 3px solid var(--gold-primary);
}

.floating-menu .list-group-item:hover a {
    color: var(--gold-primary);
    transform: translateX(5px);
}

.floating-menu .list-group-item:hover a i {
    color: var(--gold-primary);
    text-shadow: 0 0 10px var(--gold-primary);
}

/* تنسيق الفواصل والعناوين */
.floating-menu .divider {
    padding: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(255, 215, 0, 0.3), transparent);
    margin: 5px 0;
}

.floating-menu .header-item {
    font-family: 'Cinzel', serif;
    font-size: 0.75rem;
    font-weight: 700;
    color: var(--gold-dark);
    padding: 15px 20px 5px;
    letter-spacing: 1px;
    pointer-events: none;
}

/* تنسيق خاص لتسجيل الخروج */
.logout-link {
    color: #ff4d4d !important;
    font-weight: 600 !important;
    text-transform: uppercase;
    font-size: 0.85rem !important;
}

.logout-link:hover {
    color: #ff1a1a !important;
    text-shadow: 0 0 10px rgba(255, 0, 0, 0.4);
}

/* إخفاء عنصر وهمي */
.visibility-hidden {
    visibility: hidden;
}
</style>

<script>
    // التحكم في ظهور القائمة
    const menuBtn = document.getElementById('floatingMenuBtn');
    const menu = document.getElementById('floatingMenu');

    if(menuBtn && menu) {
        menuBtn.addEventListener('click', (e) => {
            e.stopPropagation(); // منع إغلاق القائمة فوراً عند الضغط على الزر
            if (menu.style.display === 'block') {
                menu.style.display = 'none';
                menuBtn.innerHTML = '<i class="bi bi-list"></i>'; // إعادة الأيقونة
            } else {
                menu.style.display = 'block';
                menuBtn.innerHTML = '<i class="bi bi-x-lg"></i>'; // تغيير الأيقونة لإغلاق
            }
        });

        // إخفاء القائمة عند النقر خارجها
        document.addEventListener('click', (event) => {
            if (!menu.contains(event.target) && !menuBtn.contains(event.target)) {
                menu.style.display = 'none';
                menuBtn.innerHTML = '<i class="bi bi-list"></i>';
            }
        });
    }
</script>