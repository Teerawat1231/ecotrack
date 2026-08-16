<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $page_title ?? 'EcoTrack AI | ระบบคำนวณและแนะนำสำหรับการใช้ไฟฟ้า'; ?></title>
<link rel="icon" href="assets/logo.png" type="image/png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@500;600;700;800&family=Noto+Sans+Thai:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="landing.css">
<link rel="stylesheet" href="darktheme.css">
</head>
<body>
<script>
(function () {
    var saved = localStorage.getItem('ecotrack-theme');
    if (saved !== 'light') document.body.classList.add('dark-mode');
})();
</script>
