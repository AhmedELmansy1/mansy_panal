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

    /* 🌊 أنيميشن الخلفية: الأمواج الذهبية */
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

    /* 🖼️ الكروت الزجاجية */
    .luxury-card {
        background: var(--glass-bg);
        border: var(--glass-border);
        border-radius: 16px;
        backdrop-filter: blur(12px);
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.6);
        overflow: hidden;
    }

    .luxury-header {
        background: rgba(255, 215, 0, 0.05);
        padding: 15px 20px;
        border-bottom: 1px solid rgba(255, 215, 0, 0.1);
        font-family: 'Cinzel', serif;
        font-weight: 700;
        color: var(--gold-primary);
        font-size: 1.1rem;
        display: flex;
        align-items: center;
    }

    .luxury-body {
        padding: 20px;
    }

    /* 📝 حقول الإدخال */
    .form-label {
        color: rgba(255, 255, 255, 0.7);
        font-size: 0.9rem;
    }

    .input-group-text {
        background: rgba(255, 215, 0, 0.1);
        border: 1px solid rgba(255, 215, 0, 0.2);
        color: var(--gold-primary);
    }

    .form-control {
        background: var(--input-bg) !important;
        border: 1px solid rgba(255, 215, 0, 0.1) !important;
        color: var(--gold-primary) !important;
    }

    .form-control:focus {
        box-shadow: 0 0 10px rgba(255, 215, 0, 0.2);
        border-color: var(--gold-primary) !important;
    }

    /* 🚀 زر الإرسال */
    .btn-gold {
        background: var(--gold-gradient);
        color: #000;
        border: none;
        font-weight: 700;
        padding: 10px;
        transition: all 0.3s;
    }

    .btn-gold:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 215, 0, 0.4);
        color: #000;
    }

    /* 📊 الجدول */
    .table-custom {
        width: 100%;
        color: #ddd;
    }

    .table-custom thead th {
        background-color: rgba(255, 215, 0, 0.1);
        color: var(--gold-primary);
        border-bottom: 2px solid var(--gold-dark);
        padding: 12px;
        font-family: 'Cinzel', serif;
        font-size: 0.9rem;
    }

    .table-custom tbody td {
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        padding: 12px;
        vertical-align: middle;
        font-size: 0.9rem;
    }

    .table-custom tbody tr:hover {
        background-color: rgba(255, 215, 0, 0.05);
    }

    /* النصوص */
    .text-gold { color: var(--gold-primary) !important; }
    .text-muted { color: rgba(255, 255, 255, 0.5) !important; }

    /* تخصيص رسائل التنبيه لتناسب الثيم */
    .alert {
        background: rgba(20, 20, 20, 0.9);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: #fff;
    }
    .alert-success { border-color: #28a745; border-left: 4px solid #28a745; }
    .alert-danger { border-color: #dc3545; border-left: 4px solid #dc3545; }

</style>

<div class="gold-wave-bg"></div>

<div class="container pt-4">
    
    <div class="row justify-content-center">
        <div class="col-lg-12 mb-3">
            <?= $this->include('Layout/msgStatus') ?>
        </div>
        
        <div class="col-lg-4 mb-4">
            <div class="luxury-card">
                <div class="luxury-header">
                    <i class="bi bi-stars me-2"></i> Generate <?= $title ?>
                </div>
                <div class="luxury-body">
                    <?= form_open() ?>

                    <div class="form-group mb-3">
                        <label for="set_saldo" class="form-label">Set Saldo Amount</label>
                        <div class="input-group mt-2">
                            <span class="input-group-text"><i class="bi bi-currency-dollar"></i></span>
                            <input type="number" class="form-control" name="set_saldo" id="set_saldo" min="1" maxlength="11" value="<?= old('set_saldo', 5) ?>" placeholder="e.g. 10">
                        </div>
                        <?php if ($validation->hasError('set_saldo')) : ?>
                            <small id="help-saldo" class="text-danger mt-1 d-block"><?= $validation->getError('set_saldo') ?></small>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group mt-4">
                        <button type="submit" class="btn btn-gold w-100">
                            <i class="bi bi-qr-code-scan me-2"></i> CREATE CODE
                        </button>
                    </div>
                    
                    <?= form_close() ?>
                </div>
            </div>
        </div>
        
        <div class="col-lg-8 mb-4">
            <?php if ($code) : ?>
                <div class="luxury-card h-100">
                    <div class="luxury-header d-flex justify-content-between">
                        <span><i class="bi bi-clock-history me-2"></i> History Log</span>
                        <span class="badge bg-transparent border border-warning text-warning">Total: <?= $total_code ?></span>
                    </div>
                    <div class="luxury-body p-0">
                        <div class="table-responsive">
                            <table class="table-custom text-center">
                                <thead>
                                    <tr>
                                        <th>#ID</th>
                                        <th>Referral Code</th>
                                        <th>Saldo</th>
                                        <th>Status / User</th>
                                        <th>Created By</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($code as $c) : ?>
                                        <tr>
                                            <td class="text-muted">#<?= $c->id_reff ?></td>
                                            <td class="font-monospace">
                                                <?php if ($c->used_by) : ?>
                                                    <span class="text-muted text-decoration-line-through"><?= substr($c->code, 0, 18) ?>...</span>
                                                <?php else : ?>
                                                    <span class="text-gold fw-bold"><?= substr($c->code, 0, 18) ?>...</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><span class="badge bg-success bg-opacity-25 text-success border border-success">$<?= $c->set_saldo ?></span></td>
                                            <td>
                                                <?php if ($c->used_by) : ?>
                                                    <span class="text-danger small"><i class="bi bi-person-fill"></i> <?= $c->used_by ?></span>
                                                <?php else : ?>
                                                    <span class="badge bg-warning text-dark"><i class="bi bi-check-circle"></i> Unused</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-white-50 small"><?= $c->created_by ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php else : ?>
                <div class="luxury-card text-center p-5">
                    <i class="bi bi-clipboard-x display-1 text-muted mb-3" style="opacity: 0.3;"></i>
                    <h5 class="text-gold">No Records Found</h5>
                    <p class="text-muted small">You haven't generated any referral codes yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>