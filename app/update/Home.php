<?= $this->extend('Layout/Starter') ?>
<?= $this->section('content') ?>

<div class="row">
    <?= $this->include('Layout/msgStatus') ?>

    <div class="col-lg-12">
        <div class="card mb-3">
            <div class="card-header h6 p-3 bg-default text-black">
                Send Notification to Users
            </div>
            <div class="card-body" style="padding-bottom:130px;">
                <?= form_open_multipart('notify') ?>
                <textarea name="textarea_field" id="textarea_field" class="form-control" placeholder="Send Notification" required></textarea>
                <div class="form-group my-2">
                    <button type="submit" class="btn btn-dark">Push Notification</button>
                </div>
                <?= form_close() ?>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header h6 p-3 bg-default text-black">
                Upload Online Lib
            </div>
            <div class="card-body">
                <?= form_open_multipart('upload') ?>
                <input type="file" name="offensive" accept=".so" class="form-control" required>
                <br><br>
                <input type="submit" name="submit" value="upload" class="btn btn-primary w-100 waves-effect waves-light">
                <?= form_close() ?>
                <div class="progress mt-3">
                    <div class="progress-bar" role="progressbar" style="width: 0%;"></div>
                </div>
            </div>
        </div>

        <?php
        // هنا تضع المسار المطلق الصحيح على استضافتك
        $dirPath = '/home/vippane1/public_html/key-panel.xyz/HEX/update/';

        $files = [];
        if (is_dir($dirPath)) {
            $files = scandir($dirPath);
            $files = array_diff($files, ['.', '..']);
        }
        ?>

        <div class="card mb-3">
            <div class="card-header h6 p-3 bg-default text-black">
                Files in HEX/update folder
            </div>
            <div class="card-body">
                <?php if(empty($files)) : ?>
                    <p>No files found in the folder.</p>
                <?php else: ?>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>File Name</th>
                                <th>Size (KB)</th>
                                <th>Last Modified</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($files as $file): 
                                $filePath = $dirPath . $file;
                                ?>
                                <tr>
                                    <td><?= esc($file) ?></td>
                                    <td><?= number_format(filesize($filePath) / 1024, 2) ?></td>
                                    <td><?= date("Y-m-d H:i:s", filemtime($filePath)) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

<script>
$('form').submit(function(event) {
    event.preventDefault();

    var form = this;
    var formData = new FormData(form);
    var xhr = new XMLHttpRequest();

    xhr.upload.addEventListener('progress', function(event) {
        if (event.lengthComputable) {
            var percentComplete = event.loaded / event.total * 100;
            $('.progress-bar').css('width', percentComplete + '%');
        }
    });

    xhr.onreadystatechange = function() {
        if (xhr.readyState == 4) {
            if(xhr.status == 200) {
                Swal.fire({
                    icon: 'success',
                    title: 'Upload completed',
                    text: xhr.responseText
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Upload failed',
                    text: 'Please try again.'
                });
            }
            $('.progress-bar').css('width', '0%');
        }
    };

    xhr.open('POST', $(form).attr('action'));
    xhr.send(formData);
});
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9.17.2/dist/sweetalert2.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@9.17.2/dist/sweetalert2.min.css">

<script>
$(function(){
    <?php if(session()->has("success")) { ?>
        Swal.fire({
            icon: 'success',
            title: 'Great! Your lib has been uploaded',
            text: '<?= session("success") ?>'
        });
    <?php } ?>

    <?php if(session()->has("msg")) { ?>
        Swal.fire({
            icon: 'success',
            title: 'Great! Notification Successfully sent to the users',
            text: '<?= session("msg") ?>'
        });
    <?php } ?>

    <?php if(session()->has("info")) { ?>
        Swal.fire({
            icon: 'info',
            title: 'Done! Key Time Has been Changed',
            text: '<?= session("info") ?>'
        });
    <?php } ?>
});
</script>

<?= $this->endSection() ?>