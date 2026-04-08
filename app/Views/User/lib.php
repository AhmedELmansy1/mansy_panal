<?= $this->extend('Layout/Starter') ?>

<?= $this->section('content') ?>
<link rel="stylesheet" href="./assets/css/storm.css">
<style>
    /* Card style */
    .upload-card {
        max-width: 600px;
        margin: 0 auto;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        border-radius: 0.5rem;
    }

    .upload-card-header {
        background-color: #dc3545;
        color: #fff;
        font-weight: 600;
        font-size: 1.2rem;
        padding: 1rem;
        border-top-left-radius: 0.5rem;
        border-top-right-radius: 0.5rem;
    }

    .upload-card-body {
        padding: 1.5rem;
    }

    /* Button hover effect */
    .btn-danger:hover {
        background-color: #c82333;
        border-color: #bd2130;
    }

    /* Input focus */
    .form-control:focus {
        border-color: #dc3545;
        box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
    }
</style>

<div class="container mt-5">
    <?= $this->include('Layout/msgStatus') ?>

    <div class="card upload-card">
        <div class="card-header upload-card-header">
            Upload Library (.so)
        </div>
        <div class="card-body upload-card-body">
            <form method="post" action="<?= base_url('lib'); ?>" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="file" class="form-label">Choose File</label>
                    <input type="file" name="file" id="file" class="form-control">
                </div>
                <button type="submit" class="btn btn-danger w-100">Upload</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
