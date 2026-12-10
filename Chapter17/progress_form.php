<?php
session_start();
$progressField = ini_get('session.upload_progress.name');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Upload with Progress</title>
</head>
<body>
  <h1>Upload with Progress</h1>
  <form id="upload-form" action="upload.php" method="post" enctype="multipart/form-data">
    <!-- must come before the file input -->
    <input type="hidden" name="<?= htmlspecialchars($progressField) ?>" value="demo">
    <input type="file" name="the_file" required>
    <button type="submit">Upload</button>
  </form>

  <progress id="bar" max="100" value="0"></progress>
  <span id="pct">0%</span>
    <script>
    const form = document.getElementById('upload-form');

    form.addEventListener('submit', (event) => {
      event.preventDefault();                       // stay on this page
      const timer = setInterval(checkProgress, 500);

      fetch(form.action, { method: 'POST', body: new FormData(form) })
        .then(() => {
          clearInterval(timer);
          show(100);
        });
    });

    async function checkProgress() {
      const response = await fetch('progress.php');
      const data = await response.json();
      if (data.percent !== null) {
        show(data.percent);
      }
    }

    function show(percent) {
      document.getElementById('bar').value = percent;
      document.getElementById('pct').textContent = percent + '%';
    }
  </script>
</body>
</html>