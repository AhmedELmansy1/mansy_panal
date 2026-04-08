<?= $this->extend('Layout/Starter') ?>

<?= $this->section('content') ?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<?php $validation = $validation ?? \Config\Services::validation(); ?>

<style>
    /* 🎨 المتغيرات الذهبية */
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

    /* 🖼️ الكارت الزجاجي الفاخر */
    .luxury-card {
        background: var(--glass-bg);
        border: var(--glass-border);
        border-radius: 16px;
        backdrop-filter: blur(12px);
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.7);
        overflow: hidden;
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
        align-items: center;
        letter-spacing: 1px;
    }

    .luxury-body {
        padding: 30px;
    }

    /* 📝 حقول الإدخال */
    .form-label {
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.9rem;
        margin-bottom: 8px;
    }

    .input-group-text {
        background: rgba(255, 215, 0, 0.1);
        border: 1px solid rgba(255, 215, 0, 0.2);
        color: var(--gold-primary);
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

    /* تخصيص سهم القائمة المنسدلة ليكون ذهبي */
    .form-select {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23FFD700' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
    }

    /* 🚀 زر التحديث */
    .btn-gold {
        background: var(--gold-gradient);
        color: #000;
        border: none;
        font-weight: 700;
        padding: 12px;
        border-radius: 8px;
        transition: all 0.3s;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .btn-gold:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(184, 134, 11, 0.4);
        color: #000;
    }

    /* روابط العودة */
    .back-link {
        color: rgba(255, 255, 255, 0.5);
        text-decoration: none;
        transition: 0.3s;
        font-size: 0.9rem;
    }

    .back-link:hover {
        color: var(--gold-primary);
        text-shadow: 0 0 10px var(--gold-primary);
    }

    /* رسائل الخطأ */
    .text-danger {
        color: #ff6b6b !important;
        font-size: 0.8rem;
        margin-top: 5px;
        display: block;
    }
</style>

<div class="gold-wave-bg"></div>

<div class="row justify-content-center pt-5">
    
    <div class="col-lg-8">
        <?= $this->include('Layout/msgStatus') ?>
    </div>

    <div class="col-lg-8 mb-5">
        <div class="luxury-card">
            
            <div class="luxury-header">
                <i class="bi bi-person-gear me-3" style="font-size: 1.5rem;"></i> 
                <span>EDIT ACCOUNT &middot; <span class="text-white"><?= getName($target) ?></span></span>
            </div>
            
            <div class="luxury-body">
                <?= form_open() ?>
                <input type="hidden" name="user_id" value="<?= $target->id_users ?>">
                
                <div class="row g-4">
                    
                    <div class="col-md-6">
                        <label for="username" class="form-label">USERNAME</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                            <input type="text" name="username" id="username" class="form-control" 
                                value="<?= old('username') ?: $target->username ?>">
                        </div>
                        <?php if ($validation->hasError('username')) : ?>
                            <small class="text-danger"><?= $validation->getError('username') ?></small>
                        <?php endif; ?>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="fullname" class="form-label">FULLNAME</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person-vcard-fill"></i></span>
                            <input type="text" name="fullname" id="fullname" class="form-control" 
                                value="<?= old('fullname') ?: $target->fullname ?>">
                        </div>
                        <?php if ($validation->hasError('fullname')) : ?>
                            <small class="text-danger"><?= $validation->getError('fullname') ?></small>
                        <?php endif; ?>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="level" class="form-label">ROLE / PERMISSION</label>
                        <?php $sel_level = ['' => 'Select Role', '1' => 'Administrator', '2' => 'Reseller', '3' => 'User']; ?>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-shield-lock-fill"></i></span>
                            <?= form_dropdown(['class' => 'form-select', 'name' => 'level', 'id' => 'level'], $sel_level, $target->level) ?>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="status" class="form-label">ACCOUNT STATUS</label>
                        <?php $sel_status = ['' => 'Select Status', '0' => 'Banned / Blocked', '1' => 'Active']; ?>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-activity"></i></span>
                            <?= form_dropdown(['class' => 'form-select', 'name' => 'status', 'id' => 'status'], $sel_status, $target->status) ?>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="saldo" class="form-label">BALANCE (SALDO)</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-currency-dollar"></i></span>
                            <input type="number" name="saldo" id="saldo" class="form-control" 
                                value="<?= old('saldo') ?: $target->saldo ?>">
                        </div>
                        <?php if ($validation->hasError('saldo')) : ?>
                            <small class="text-danger"><?= $validation->getError('saldo') ?></small>
                        <?php endif; ?>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="uplink" class="form-label">UPLINK (REFERRAL)</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-link-45deg"></i></span>
                            <input type="text" name="uplink" id="uplink" class="form-control" 
                                value="<?= old('uplink') ?: $target->uplink ?>">
                        </div>
                        <?php if ($validation->hasError('uplink')) : ?>
                            <small class="text-danger"><?= $validation->getError('uplink') ?></small>
                        <?php endif; ?>
                    </div>
                    
                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-gold w-100 shadow-lg">
                            <i class="bi bi-check-circle-fill me-2"></i> UPDATE INFORMATION
                        </button>
                    </div>

                </div>
                <?= form_close() ?>
            </div>
        </div>

        <div class="text-center mt-3">
            <a href="<?= site_url('admin/manage-users') ?>" class="back-link">
                <i class="bi bi-arrow-left"></i> Back to Manage Users
            </a>
        </div>
    </div>
</div>

<?= $this->endSection() ?>