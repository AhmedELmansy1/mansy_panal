<?php
session_start();

// ✅ Check login
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>ABU FAHAD File Manager</title>
<style>
    body { background:#111; color:#fff; font-family:Arial; text-align:center; padding:30px; }
    input, button { padding:10px; margin:5px; border-radius:5px; border:none; }
    input[type=file] { background:#222; color:#fff; }
    button { padding:8px 12px; border-radius:5px; margin:2px; border:none; cursor:pointer; }
    button.upload { background:#28a745; color:#fff; }
    button.delete { background:#dc3545; color:#fff; }
    button.copy { background:#007bff; color:#fff; }
    button.edit { background:#ffc107; color:#000; }
    table { width:85%; margin:auto; border-collapse:collapse; margin-top:30px; }
    th, td { border:1px solid #333; padding:10px; text-align:center; }
    a { color:#0ff; text-decoration:none; }
    .logout { margin-top:20px; }

    /* ✅ Progress bar style */
    progress {
        width:85%;
        height:20px;
        border-radius:10px;
        overflow:hidden;
        margin-top:10px;
    }
    progress::-webkit-progress-bar {
        background-color:#333;
        border-radius:10px;
    }
    progress::-webkit-progress-value {
        background-color:#28a745;
        border-radius:10px;
    }
    #status { margin-top:8px; font-weight:bold; }
</style>
</head>
<body>

<h2>📂 ABU FAHAD File Manager</h2>

<!-- ✅ File upload form -->
<form id="uploadForm" enctype="multipart/form-data">
    <input type="file" name="file" required>
    <button type="submit" class="upload">⬆️ Upload File</button>
</form>

<!-- ✅ Progress bar -->
<progress id="progressBar" value="0" max="100"></progress>
<p id="status"></p>

<hr>

<h3>📁 Uploaded Files</h3>
<table>
<tr><th>#</th><th>File Name</th><th>Size</th><th>Actions</th></tr>

<?php
$dir = "uploads/";
$baseURL = "https://panel.new.x10.mx/abufahad/uploads/";

if (!is_dir($dir)) mkdir($dir, 0777, true);
$files = array_diff(scandir($dir), array('.', '..'));

if (empty($files)) {
    echo "<tr><td colspan='4'>No files uploaded yet.</td></tr>";
} else {
    $i = 1;
    foreach ($files as $file) {
        $path = $dir . $file;
        $size = round(filesize($path) / 1024, 2) . " KB";
        $fullLink = $baseURL . urlencode($file);

        echo "<tr>
                <td>$i</td>
                <td>$file</td>
                <td>$size</td>
                <td>
                    <a href='$path' download>⬇️ Download</a> |
                    <a href='delete.php?file=$file' onclick='return confirm(\"Delete $file ?\")'>🗑 Delete</a> |
                    <button type='button' class='copy' onclick=\"copyLink('$fullLink')\">📋 Copy</button>";

        if (pathinfo($file, PATHINFO_EXTENSION) === 'json') {
            echo " | <a href='edit.php?file=" . urlencode($file) . "'><button type='button' class='edit'>✏️ Edit</button></a>";
        }

        echo "</td></tr>";
        $i++;
    }
}
?>
</table>

<div class="logout">
    <a href="logout.php" style="color:#f00;">🚪 Logout</a>
</div>

<script>
// ✅ Copy link
function copyLink(link) {
    navigator.clipboard.writeText(link).then(() => {
        alert('✅ Copied: ' + link);
    }).catch(() => {
        alert('❌ Failed to copy');
    });
}

// ✅ File upload with progress bar
document.getElementById("uploadForm").onsubmit = function(e) {
  e.preventDefault();
  var formData = new FormData(this);
  var xhr = new XMLHttpRequest();

  xhr.upload.addEventListener("progress", function(e) {
    if (e.lengthComputable) {
      var percent = (e.loaded / e.total) * 100;
      document.getElementById("progressBar").value = percent;
      document.getElementById("status").innerText = "📤 Uploading: " + Math.round(percent) + "%";
    }
  });

  xhr.onload = function() {
    if (xhr.status == 200) {
      document.getElementById("status").innerText = "✅ File uploaded successfully!";
      setTimeout(() => location.reload(), 1500);
    } else {
      document.getElementById("status").innerText = "❌ Upload failed!";
    }
  };

  xhr.onerror = function() {
    document.getElementById("status").innerText = "⚠️ Connection error!";
  };

  xhr.open("POST", "upload.php");
  xhr.send(formData);
};
</script>

</body>
</html>
