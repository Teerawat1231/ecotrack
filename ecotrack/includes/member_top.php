<?php
// ต้องตั้งค่าตัวแปรเหล่านี้ก่อน include ไฟล์นี้:
// $page_title, $active_member (account|history|stats|auto-delete|appliances|password), $flash (optional)
$flash = $flash ?? '';
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($page_title); ?></title>
<link rel="icon" href="assets/logo.png" type="image/png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@500;600;700;800&family=Noto+Sans+Thai:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="dashboard.css">
</head>
<body class="role-user">

<!-- ===== Header ===== -->
<header class="site-header role-header">
    <div class="brand">
        <img src="<?php echo htmlspecialchars(!empty($current_user['profile_image']) ? $current_user['profile_image'] : 'assets/logo.png'); ?>" alt="EcoTrack AI" onerror="this.onerror=null;this.src='assets/logo.png';" style="border-radius:50%;object-fit:cover;">
        <div class="brand-text">
            <span class="brand-name">EcoTrack AI</span>
            <span class="brand-tagline"><?php echo htmlspecialchars($current_user['name']); ?></span>
        </div>
    </div>
    <nav class="main-nav">
        <a href="index.php">🏠 หน้าแรก</a>
        <a href="account.php" class="active">📊 บัญชีของฉัน</a>
    </nav>
    <div class="header-actions">
        <span class="role-badge badge-user">User (สมาชิก)</span>
        <a href="logout.php" class="btn btn-outline">🚪 ออกจากระบบ</a>
    </div>
</header>

<?php if ($flash): ?>
<div class="flash-msg"><?php echo htmlspecialchars($flash); ?></div>
<?php endif; ?>

<div class="layout">
    <aside class="sidebar role-sidebar">
        <p class="sidebar-title">เมนูสมาชิก (USER)</p>
        <ul class="sidebar-menu">
            <li class="<?php echo $active_member === 'account' ? 'active' : ''; ?>"><a href="account.php">📊 ภาพรวมของฉัน</a></li>
            <li class="<?php echo $active_member === 'history' ? 'active' : ''; ?>"><a href="history.php">🕒 ประวัติการใช้งาน</a></li>
            <li class="<?php echo $active_member === 'stats' ? 'active' : ''; ?>"><a href="stats.php">📈 กราฟสถิติ</a></li>
            <li class="<?php echo $active_member === 'auto-delete' ? 'active' : ''; ?>"><a href="auto-delete.php">🗑️ ลบประวัติอัตโนมัติ</a></li>
            <li class="<?php echo $active_member === 'appliances' ? 'active' : ''; ?>"><a href="my-appliances.php">🔌 เครื่องใช้ไฟฟ้าของฉัน</a></li>
            <li class="<?php echo $active_member === 'password' ? 'active' : ''; ?>"><a href="change-password.php">🔑 เปลี่ยนรหัสผ่าน</a></li>
        </ul>
    </aside>

    <main class="main-content dash-main">
