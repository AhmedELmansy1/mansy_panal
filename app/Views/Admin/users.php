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
        --gold-gradient: linear-gradient(135deg, #FFD700 0%, #FDB931 100%);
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
        font-size: 0.9rem;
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

    /* الأزرار داخل الجدول وفي الرأس */
    .btn-action {
        background: rgba(255, 215, 0, 0.1);
        border: 1px solid rgba(255, 215, 0, 0.3);
        color: var(--gold-primary);
        transition: all 0.3s ease;
        border-radius: 6px;
        font-size: 0.85rem;
    }

    .btn-action:hover {
        background: var(--gold-dark);
        color: #000;
        border-color: var(--gold-dark);
        transform: translateY(-1px);
    }

    /* قائمة الإجراءات المنسدلة */
    .dropdown-menu {
        background: rgba(10, 10, 10, 0.95);
        border: var(--glass-border);
        border-radius: 10px;
    }

    .dropdown-item {
        color: var(--text-white) !important;
        transition: background-color 0.2s;
    }

    .dropdown-item:hover {
        background-color: var(--gold-dark);
        color: #000 !important;
    }

    /* تنسيق الشارات (Badges) */
    .badge-level-admin { background-color: var(--gold-dark); color: #000 !important; }
    .badge-level-reseller { background-color: #f9d856; color: #111 !important; }
    .badge-level-user { background-color: #00bcd4; color: #111 !important; }

    .badge-saldo {
        padding: 0.4em 0.8em;
        border-radius: 12px;
        font-weight: 600;
        background: rgba(255, 215, 0, 0.1);
        color: var(--gold-primary);
        border: 1px solid rgba(255, 215, 0, 0.3);
    }
    
    .text-success { color: #00e676 !important; }
    .text-danger { color: #ff5252 !important; }
    .text-muted { color: rgba(255, 255, 255, 0.4) !important; }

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

</style>

<div class="gold-wave-bg"></div>

<div class="row pt-5">
    <div class="col-lg-12">
        <?= $this->include('Layout/msgStatus') ?>
    </div>
    
    <div class="col-lg-12">
        <div class="luxury-card shadow-sm">

            <div class="luxury-header">
                <i class="bi bi-people-fill me-3" style="font-size: 1.5rem;"></i> 
                MANAGE ALL USERS
                
                <ul class="nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle btn btn-sm btn-action me-2" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-gear-fill me-1"></i> Actions
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <li>
                                <a class="dropdown-item" href="<?= site_url('keys/generate') ?>">
                                    <i class="bi bi-key-fill me-2 text-gold"></i> Generate Referral Code
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="<?= site_url('admin/user/alter') ?>">
                                    <i class="bi bi-trash-fill me-2 text-danger"></i> Delete Users (Bulk)
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table id="datatable" class="table table-custom text-center" style="width:100%">
                        <thead>
                            <tr>
                                <th scope="row">#ID</th>
                                <th>USERNAME</th>
                                <th>FULLNAME</th>
                                <th>ROLE</th>
                                <th>BALANCE</th>
                                <th>STATUS</th>
                                <th>UPLINK</th>
                                <th>ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            </tbody>
                    </table>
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
    // تهيئة DataTables
    $(document).ready(function() {
        var table = $('#datatable').DataTable({
            processing: true,
            serverSide: true,
            order: [
                [0, "desc"]
            ],
            ajax: "<?= site_url('admin/api/users') ?>",
            columns: [
                { data: 'id', name: 'id' }, // 0. #ID
                { data: 'username' }, // 1. Username
                { // 2. Fullname
                    data: 'fullname',
                    render: function(data, type, row, meta) {
                        return (row.fullname ? row.fullname : '<span class="text-muted fst-italic">N/A</span>');
                    }
                },
                { // 3. Level (Role)
                    data: 'level',
                    render: function(data) {
                        let badgeClass = '';
                        let displayData = data;
                        if (data === 'Admin') {
                            badgeClass = 'badge-level-admin';
                            displayData = 'ADMINISTRATOR';
                        } else if (data === 'Reseller') {
                            badgeClass = 'badge-level-reseller';
                            displayData = 'RESELLER';
                        } else {
                            badgeClass = 'badge-level-user';
                            displayData = 'USER';
                        }
                        return `<span class="badge ${badgeClass}">${displayData}</span>`;
                    }
                },
                { // 4. Saldo (Balance)
                    data: 'saldo',
                    render: function(data, type, row, meta) {
                        let saldoDisplay = `$${row.saldo}`;
                        if (row.level === 'Admin') {
                             saldoDisplay = `<i class="bi bi-infinity text-gold"></i>`;
                        }
                        return `<span class="badge badge-saldo">${saldoDisplay}</span>`;
                    }
                },
                { // 5. Status
                    data: 'status',
                    name: 'status',
                    render: function(data, type, row, meta) {
                        const icon = row.status == 1 ? 'bi-check-circle-fill' : 'bi-x-octagon-fill';
                        const colorClass = row.status == 1 ? 'text-success' : 'text-danger';
                        const text = row.status == 1 ? 'ACTIVE' : 'BANNED';
                        return `<span class="${colorClass} fw-bold"><i class="bi ${icon} me-1"></i> ${text}</span>`;
                    }
                },
                { // 6. Uplink
                    data: 'uplink',
                    render: function(data) {
                        return data ? data : '<span class="text-muted">N/A</span>';
                    }
                },
                { // 7. Action
                    data: null,
                    orderable: false, // لا يمكن فرزه
                    render: function(data, type, row, meta) {
                        const editUrl = `<?= site_url('admin/user') ?>/${row.id}`;
                        const deleteUrl = `<?= site_url('admin/user/singledelete') ?>/${row.id}`;
                        
                        // زر التعديل (ذهبي)
                        const btnEdit = `<a href="${editUrl}" class="btn btn-action btn-sm" data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil-square"></i></a>`;
                        
                        // زر الحذف (أحمر خطر)
                        const btnDelete = `<a href="${deleteUrl}" class="btn btn-action btn-sm text-danger" data-bs-toggle="tooltip" title="Delete" onclick="return confirmDelete(event, '${row.id}');"><i class="bi bi-trash-fill"></i></a>`;
                        
                        return `<div class="d-flex justify-content-center">${btnEdit} ${btnDelete}</div>`;
                    }
                }
            ],
            // تخصيص لغات DataTables لتتوافق مع الثيم
            language: {
                processing: '<i class="bi bi-arrow-clockwise spin"></i> Loading...',
                search: "_INPUT_",
                searchPlaceholder: "Search users...",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                paginate: {
                    next: '<i class="bi bi-arrow-right"></i>',
                    previous: '<i class="bi bi-arrow-left"></i>'
                }
            }
        });
        
        // تفعيل Tooltips
        $('body').tooltip({
            selector: '[data-bs-toggle="tooltip"]'
        });

        // دالة تأكيد الحذف عبر SweetAlert2
        window.confirmDelete = function(e, userId) {
            e.preventDefault();
            const url = e.currentTarget.href;

            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this user!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                background: 'rgba(20, 20, 20, 0.95)',
                color: '#fff',
                customClass: {
                    container: 'swal2-dark-theme',
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            });
            return false;
        }
    });
</script>
<?= $this->endSection() ?>