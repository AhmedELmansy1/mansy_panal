<header>
    <nav class="navbar navbar-expand-md navbar-dark bg-dark shadow-sm">
        <div class="container px-3">
            <!-- Display BASE_NAME in the center -->
            <div class="mx-auto text-center">
                <a class="navbar-brand" href="<?= site_url() ?>">
                    <i class="bi bi-x-diamond-fill"></i> <?= BASE_NAME ?>
                </a>
            </div>
        </div>
    </nav>
</header>

<?php
$current_url = current_url();
$hide_menu_pages = [site_url('register'), site_url('login')];

if (!in_array($current_url, $hide_menu_pages)) :
?>
    <!-- Floating Shortcut Button -->
    <button id="floatingMenuBtn" class="btn floating-btn shadow">
        <i class="bi bi-list"></i>
    </button>

    <!-- Floating Popup Menu -->
    <div id="floatingMenu" class="floating-menu shadow-lg rounded">
        <ul class="list-group list-group-flush">
            <li class="list-group-item"><a href="<?= site_url('keys') ?>"><i class="bi bi-key"></i> License</a></li>
            <li class="list-group-item"><a href="<?= site_url('keys/generate') ?>"><i class="bi bi-plus-square"></i> Generate</a></li>
            <li class="list-group-item"><a href="<?= site_url('settings') ?>"><i class="bi bi-gear"></i> Settings</a></li>

            <?php if (isset($user) && $user->level == 1) : ?>
                <li class="list-group-item"><a href="<?= site_url('Server') ?>"><i class="bi bi-hdd-rack"></i> Server Online</a></li>
                <li class="list-group-item"><a href="<?= site_url('memory') ?>"><i class="bi bi-code-square"></i> BT & Memory</a></li>
                <li class="list-group-item"><a href="<?= site_url('upload') ?>"><i class="bi bi-grid-1x2"></i> Update Online</a></li>
            <?php endif; ?>

            <?php if (isset($user) && session()->get('userid') == 1) : ?>
                <li class="list-group-item"><a href="<?= site_url('admin/manage-users') ?>"><i class="bi bi-people"></i> Manage Users</a></li>
                <li class="list-group-item"><a href="http://www.xmprotect.com/"><i class="bi bi-file-earmark-lock2-fill"></i> Protect Your Lib</a></li>
                <li class="list-group-item"><a href="<?= site_url('admin/create-referral') ?>"><i class="bi bi-people"></i> Create Reseller</a></li>
            <?php endif; ?>

            <li class="list-group-item"><a href="<?= site_url('logout') ?>" class="text-danger"><i class="bi bi-box-arrow-left"></i> Logout</a></li>
        </ul>
    </div>
<?php endif; ?>

<!-- CSS for Floating Button and Menu -->
<style>
.floating-btn {
    position: fixed;
    top: 20px;
    left: 20px;
    width: 55px;
    height: 55px;
    border-radius: 50%;
    font-size: 26px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #ff416c, #ff4b2b);
    color: #fff;
    border: none;
    cursor: pointer;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    z-index: 1000;
}
.floating-btn:hover {
    transform: scale(1.1);
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
}

.floating-menu {
    position: fixed;
    top: 80px;
    left: 20px;
    width: 260px;
    background: rgba(255,255,255,0.95);
    display: none;
    z-index: 1000;
    animation: fadeIn 0.4s ease forwards;
}
.floating-menu ul { margin: 0; padding: 0; list-style: none; }
.floating-menu .list-group-item {
    padding: 12px 18px;
    border-bottom: 1px solid #eee;
    cursor: pointer;
    transition: background 0.3s ease;
}
.floating-menu .list-group-item a {
    text-decoration: none;
    color: #333;
    display: flex;
    align-items: center;
    font-weight: 500;
}
.floating-menu .list-group-item a i {
    margin-right: 12px;
    font-size: 18px;
}
.floating-menu .list-group-item:hover {
    background: linear-gradient(135deg, #ff416c, #ff4b2b);
}
.floating-menu .list-group-item:hover a {
    color: #fff;
}

@keyframes fadeIn {
    0% {opacity: 0; transform: translateY(-10px);}
    100% {opacity: 1; transform: translateY(0);}
}
</style>

<!-- JavaScript to toggle floating menu -->
<script>
const menuBtn = document.getElementById('floatingMenuBtn');
const menu = document.getElementById('floatingMenu');

menuBtn?.addEventListener('click', () => {
    menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
});

// Hide menu when clicking outside
document.addEventListener('click', (event) => {
    if(menu && menuBtn && !menu.contains(event.target) && !menuBtn.contains(event.target)){
        menu.style.display = 'none';
    }
});
</script>
