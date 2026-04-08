<?= $this->extend('Layout/Starter') ?>

<?= $this->section('content') ?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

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

    /* 🖼️ Luxury Glass Card */
    .luxury-card {
        background: var(--glass-bg);
        border: var(--glass-border);
        border-radius: 16px;
        backdrop-filter: blur(12px);
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.7);
        overflow: hidden;
        margin-bottom: 2rem;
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

    /* 📝 Inputs & Textareas */
    .form-label {
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.85rem;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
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

    /* Custom Select Arrow */
    .form-select {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23FFD700' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
    }

    /* 🚀 Gold Button */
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

    .btn-gold:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 0 20px rgba(255, 215, 0, 0.4);
        color: #000;
    }

    .btn-gold:disabled {
        background: #333;
        color: #666;
        cursor: not-allowed;
    }

    /* Device Counter Badge */
    .maxDev {
        background: rgba(255, 215, 0, 0.1);
        color: var(--gold-primary);
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 0.8rem;
        border: 1px solid rgba(255, 215, 0, 0.2);
        margin-left: 5px;
    }

    /* Header Actions */
    .btn-icon {
        color: var(--gold-primary);
        border: 1px solid rgba(255, 215, 0, 0.2);
        padding: 5px 10px;
        border-radius: 6px;
        transition: 0.3s;
    }
    .btn-icon:hover {
        background: var(--gold-primary);
        color: #000;
    }

    /* Animation */
    .fade-down {
        animation: fadeDown 0.8s ease forwards;
        opacity: 0;
        transform: translateY(-20px);
    }
    @keyframes fadeDown { to { opacity: 1; transform: translateY(0); } }

</style>

<div class="gold-wave-bg"></div>

<div class="container py-5">
    <div class="row justify-content-center">
        
        <div class="col-lg-8">
            <?= $this->include('Layout/msgStatus') ?>
        </div>

        <div class="col-lg-8">
            <div class="luxury-card fade-down">
                
                <div class="luxury-header">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-pencil-square me-3 fs-5"></i>
                        <span>EDIT LICENSE KEY</span>
                    </div>
                    <div>
                        <a href="<?= site_url('keys/generate') ?>" class="btn-icon me-2" title="Generate New"><i class="bi bi-plus-lg"></i></a>
                        <a href="<?= site_url('keys') ?>" class="btn-icon" title="List All"><i class="bi bi-list-ul"></i></a>
                    </div>
                </div>
                
                <div class="luxury-body">
                    <?= form_open('keys/edit') ?>
                    <input type="hidden" name="id_keys" value="<?= $key->id_keys ?>">
                    
                    <div class="row g-4">
                        
                        <?php if (($user->level == 1) || ($user->level == 2)) : ?>
                            <div class="col-md-6">
                                <label for="game" class="form-label">Product / Service</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-controller"></i></span>
                                    <input type="text" name="game" id="game" class="form-control" value="<?= $key->game ?>">
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="user_key" class="form-label">License Key</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-key-fill"></i></span>
                                    <input type="text" name="user_key" id="user_key" class="form-control" value="<?= $key->user_key ?>">
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="duration" class="form-label">Duration (Hours)</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-hourglass-split"></i></span>
                                    <input type="number" name="duration" id="duration" class="form-control" value="<?= $key->duration ?>">
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="max_devices" class="form-label">Max Devices</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-phone"></i></span>
                                    <input type="number" name="max_devices" id="max_devices" class="form-control" value="<?= $key->max_devices ?>">
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <div class="col-md-6">
                            <label for="status" class="form-label">Key Status</label>
                            <?php $sel_status = ['' => 'Select Status', '0' => 'Banned / Blocked', '1' => 'Active']; ?>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-activity"></i></span>
                                <?= form_dropdown(['class' => 'form-select', 'name' => 'status', 'id' => 'status'], $sel_status, $key->status) ?>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="registrator" class="form-label">Created By</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" name="registrator" id="registrator" class="form-control" value="<?= $key->registrator ?>" readonly>
                            </div>
                        </div>
                        
                        <div class="col-12">
                            <label for="expired_date" class="form-label">
                                Expiration Date <span class="text-white-50 small"><?= !$key->expired_date ? '(Not activated yet)' : '' ?></span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
                                <input type="text" name="expired_date" id="expired_date" class="form-control" value="<?= $key->expired_date ?>">
                            </div>
                        </div>
                        
                        <div class="col-12">
                            <label for="devices" class="form-label d-flex justify-content-between">
                                <span>Connected Devices IDs</span>
                                <span class="maxDev" data-bs-toggle="tooltip" title="Active / Max Allowed"><?= $key_info->total ?> / <?= $key->max_devices ?></span>
                            </label>
                            <textarea class="form-control font-monospace" name="devices" id="devices" rows="<?= max(3, $key_info->total) ?>" placeholder="No devices connected yet..."><?= $key_info->devices ?></textarea>
                            <small class="text-white-50 mt-1 d-block"><i class="bi bi-info-circle"></i> Separate multiple Device IDs with a new line.</small>
                        </div>
                        
                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-gold w-100 btnUpdate" disabled>
                                <i class="bi bi-save2-fill me-2"></i> SAVE CHANGES
                            </button>
                        </div>

                    </div>
                    <?= form_close() ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('js') ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Enable inputs for editing
        $("input, select, textarea").prop('disabled', false);
        
        // Enable update button on change
        $("input, select, textarea").on('input change', function() {
            $(".btnUpdate").prop('disabled', false);
        });
        
        // Dynamic device counter
        var total = parseInt("<?= $key_info->total ?>");
        $("#max_devices").on('change keyup', function() {
            var newMax = parseInt($(this).val()) || 0;
            $(".maxDev").text(total + ' / ' + newMax);
            $("#devices").attr('rows', Math.max(3, newMax));
        });

        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })
    });
</script>
<?= $this->endSection() ?>