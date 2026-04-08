<?= $this->extend('Layout/Starter') ?>

<?= $this->section('content') ?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> 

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
        --table-row-hover: rgba(255, 215, 0, 0.05);
        --input-bg: rgba(255, 255, 255, 0.05);
    }

    body {
        background-color: var(--bg-deep);
        font-family: 'Poppins', sans-serif;
        overflow-x: hidden;
        color: var(--text-white);
        position: relative;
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
        justify-content: space-between;
        align-items: center;
        letter-spacing: 1px;
    }

    /* 📊 تنسيق الجدول DataTables */
    #datatable {
        color: var(--text-white);
    }

    /* تخصيص رؤوس الجدول */
    #datatable thead th {
        background-color: rgba(255, 215, 0, 0.1);
        color: var(--gold-primary);
        border-bottom: 2px solid var(--gold-dark);
        padding: 12px;
        font-family: 'Cinzel', serif;
        font-size: 0.85rem;
    }
    
    /* تخصيص جسم الجدول */
    #datatable tbody tr:hover {
        background-color: var(--table-row-hover);
    }

    #datatable tbody td {
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        padding: 12px;
        vertical-align: middle;
        font-size: 0.9rem;
    }

    /* الأزرار داخل الجدول */
    .btn-action {
        background: rgba(255, 215, 0, 0.1);
        border: 1px solid rgba(255, 215, 0, 0.3);
        color: var(--gold-primary);
        transition: all 0.3s ease;
        border-radius: 6px;
        font-size: 0.85rem;
        margin: 0 2px;
    }

    .btn-action:hover {
        background: var(--gold-dark);
        color: #000;
        border-color: var(--gold-dark);
        transform: translateY(-2px);
    }

    .btn-action-danger {
        background: rgba(220, 53, 69, 0.1);
        border: 1px solid rgba(220, 53, 69, 0.3);
        color: #ff6b6b;
    }
    
    .btn-action-danger:hover {
        background: #dc3545;
        color: #fff;
        border-color: #dc3545;
    }
    
    .btn-action-warning {
        background: rgba(255, 193, 7, 0.1);
        border: 1px solid rgba(255, 193, 7, 0.3);
        color: #ffc107;
    }

    .btn-action-warning:hover {
        background: #ffc107;
        color: #000;
        border-color: #ffc107;
    }

    /* نصوص ملونة */
    .text-success { color: #00e676 !important; }
    .text-danger { color: #ff5252 !important; }
    .text-gold { color: var(--gold-primary) !important; }
    .text-muted { color: rgba(255, 255, 255, 0.4) !important; }
    .font-monospace { font-family: 'Courier New', monospace; }

    /* DataTables Pagination & Search */
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate {
        color: var(--text-white);
    }
    .dataTables_wrapper .paginate_button {
        color: var(--gold-primary) !important;
        background: var(--input-bg);
        border: 1px solid rgba(255, 215, 0, 0.1);
    }
    .dataTables_wrapper .paginate_button.current, 
    .dataTables_wrapper .paginate_button.current:hover {
        background: var(--gold-gradient) !important;
        color: #000 !important;
        border-color: var(--gold-dark);
    }
    .dataTables_wrapper .paginate_button:hover {
        background: rgba(255, 215, 0, 0.2) !important;
        color: var(--gold-primary) !important;
    }
    .dataTables_filter input {
        background: var(--input-bg) !important;
        border: 1px solid rgba(255, 215, 0, 0.3) !important;
        color: var(--gold-primary) !important;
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

<div class="container py-5 fade-up">
    <div class="row justify-content-center">
        <div class="col-lg-12">
            <?= $this->include('Layout/msgStatus') ?>
        </div>
        
        <div class="col-lg-12">
            <div class="luxury-card shadow-sm">
                
                <div class="luxury-header">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-key-fill me-2 fs-5"></i>
                        <span>REGISTERED LICENSE KEYS</span>
                    </div>
                    
                    <a href="<?= site_url('keys/generate') ?>" class="btn btn-sm btn-action">
                        <i class="bi bi-plus-lg me-1"></i> CREATE NEW
                    </a>
                </div>

                <div class="card-body">
                    <?php if ($keylist) : ?>
                        <div class="table-responsive">
                            <table id="datatable" class="table table-bordered table-hover text-center" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>#ID</th>
                                        <th>PRODUCT / GAME</th>
                                        <th>LICENSE KEY</th>
                                        <th>USER KEY</th>
                                        <th>DEVICES</th>
                                        <th>DURATION</th>
                                        <th>EXPIRATION</th>
                                        <th>ACTIONS</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    <?php else : ?>
                        <div class="text-center p-5">
                            <i class="bi bi-inbox display-4 text-muted mb-3" style="opacity: 0.3;"></i>
                            <h5 class="text-gold">No Keys Found</h5>
                            <p class="text-muted small">Start by generating a new license key.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('css') ?>
<?= link_tag("https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap5.min.css") ?>
<?= $this->endSection() ?>

<?= $this->section('js') ?>
<?= script_tag("https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js") ?>
<?= script_tag("https://cdn.datatables.net/1.10.25/js/dataTables.bootstrap5.min.js") ?>

<script>
$(document).ready(function() {
    var table = $('#datatable').DataTable({
        processing: true,
        serverSide: true,
        order: [[0, "desc"]],
        ajax: "<?= site_url('keys/api') ?>",
        columns: [
            { data: 'id', name: 'id_keys' }, // 0. #ID
            { data: 'game' }, // 1. Game
            { // 2. Registered Key (This field seems unused in standard logic, usually 'user_key' is the main one)
               data: 'user_key', // Assuming 'user_key' holds the license string
               render: function(data, type, row) {
                    // Displaying first few chars for security or full if needed
                    return `<span class="font-monospace text-gold">${data}</span>`;
               }
            }, 
            { // 3. Status/User Key Logic (Adjusted based on logic: status active/banned)
                data: 'status',
                render: function(data, type, row) {
                    var cls = (row.status == '1' || row.status == 'Active') ? "text-success" : "text-danger";
                    var txt = (row.status == '1' || row.status == 'Active') ? "ACTIVE" : "BANNED";
                    return `<span class="${cls} fw-bold small"><i class="bi bi-circle-fill me-1" style="font-size: 6px; vertical-align: middle;"></i> ${txt}</span>`;
                }
            },
            { // 4. Devices
                data: 'devices', // Note: Make sure your API returns current device count in 'devices' or separate field
                render: function(data, type, row) {
                    // Assuming 'devices' is current count, 'max_devices' is limit
                    var current = data ? data : 0; 
                    // If your API returns the actual device string, you might need to count it. 
                    // Let's assume the API returns the count for 'devices' column here or we use a placeholder ID to update via JS if needed.
                    // Based on previous code:
                    return `<span class="badge bg-dark border border-secondary text-light" id="devMax-${row.user_key}">${current}/${row.max_devices}</span>`;
                }
            },
            { data: 'duration' }, // 5. Duration
            { // 6. Expired
                data: 'expired',
                render: function(data) {
                    return data ? `<span class="text-white-50 small">${data}</span>` : '<span class="text-muted small fst-italic">Not Started</span>';
                }
            },
            { // 7. Action
                data: null,
                orderable: false,
                render: function(data, type, row) {
                    var btnReset = `<button class="btn btn-action btn-action-warning btn-sm" onclick="resetUserKey('${row.user_key}')" data-bs-toggle="tooltip" title="Reset Devices"><i class="bi bi-bootstrap-reboot"></i></button>`;
                    var btnEdits = `<a href="<?= site_url('keys') ?>/${row.id}" class="btn btn-action btn-sm" data-bs-toggle="tooltip" title="Edit Key"><i class="bi bi-pencil-square"></i></a>`;
                    var btnDelete = `<button class="btn btn-action btn-action-danger btn-sm" onclick="deleteKeys('${row.user_key}')" data-bs-toggle="tooltip" title="Delete Key"><i class="bi bi-trash-fill"></i></button>`;
                    return `<div class="d-flex justify-content-center gap-1">${btnReset} ${btnEdits} ${btnDelete}</div>`;
                }
            }
        ],
        // Custom Language
        language: {
            processing: '<i class="bi bi-arrow-clockwise spin"></i> Loading...',
            search: "_INPUT_",
            searchPlaceholder: "Search keys...",
            lengthMenu: "Show _MENU_",
            info: "Showing _START_-_END_ of _TOTAL_",
            paginate: {
                next: '<i class="bi bi-arrow-right"></i>',
                previous: '<i class="bi bi-arrow-left"></i>'
            }
        }
    });

    // Tooltips initialization
    $('body').tooltip({ selector: '[data-bs-toggle="tooltip"]' });
});

// SweetAlert2 Functions
function deleteKeys(keys) {
    Swal.fire({
        title: 'Delete Key?',
        text: "This action cannot be undone!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        background: 'rgba(20, 20, 20, 0.95)',
        color: '#fff',
        iconColor: '#d33'
    }).then((result) => {
        if (result.isConfirmed) {
            $.getJSON("<?= site_url('keys/delete') ?>", { userkey: keys, delete: 1 }, function(data) {
                if (data.delete) {
                    Swal.fire({
                        title: 'Deleted!',
                        text: 'License key has been deleted.',
                        icon: 'success',
                        background: 'rgba(20, 20, 20, 0.95)',
                        color: '#fff',
                        confirmButtonColor: '#B8860B'
                    }).then(() => $('#datatable').DataTable().ajax.reload());
                } else {
                    Swal.fire('Error!', "Failed to delete key.", 'error');
                }
            });
        }
    });
}

function resetUserKey(keys) {
    Swal.fire({
        title: 'Reset Devices?',
        text: "This will clear all connected devices.",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#FFD700',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, reset',
        background: 'rgba(20, 20, 20, 0.95)',
        color: '#fff',
        iconColor: '#FFD700',
        customClass: {
            confirmButton: 'text-dark fw-bold' // Make text dark on yellow button
        }
    }).then((result) => {
        if (result.isConfirmed) {
            $.getJSON("<?= site_url('keys/reset') ?>", { userkey: keys, reset: 1 }, function(data) {
                if (data.reset) {
                    $(`#devMax-${keys}`).html(`0/${data.devices_max}`);
                    Swal.fire({
                        title: 'Reset!',
                        text: 'Devices have been cleared.',
                        icon: 'success',
                        background: 'rgba(20, 20, 20, 0.95)',
                        color: '#fff',
                        confirmButtonColor: '#B8860B'
                    });
                     $('#datatable').DataTable().ajax.reload();
                } else {
                    Swal.fire('Failed!', "Could not reset key.", 'error');
                }
            });
        }
    });
}
</script>
<?= $this->endSection() ?>