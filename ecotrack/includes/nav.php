<?php
$active_page = $active_page ?? '';
if (!isset($GLOBALS['_ecotrack_db_loaded'])) {
    require_once __DIR__ . '/db.php';
    $GLOBALS['_ecotrack_db_loaded'] = true;
}
$nav_user = !empty($_SESSION['auth_user']) ? auth_current_user() : null;
?>
<section class="hero-section">
    <div class="hero-decor">
        <span class="cloud c1"></span>
        <span class="cloud c2"></span>
        <span class="cloud c3"></span>
    </div>

    <header class="hero-nav">
        <a href="index.php" class="brand">
            <img src="assets/logo.png" alt="EcoTrack AI">
            <span class="brand-name">EcoTrack AI</span>
        </a>
        <nav class="main-nav">
            <a href="calculator.php" class="<?php echo $active_page === 'calculator' ? 'active' : ''; ?>">คำนวณไฟฟ้า</a>
            <a href="problems.php" class="<?php echo $active_page === 'problems' ? 'active' : ''; ?>">ปัญหาที่เราแก้</a>
            <a href="tips.php" class="<?php echo $active_page === 'tips' ? 'active' : ''; ?>">คำแนะนำ</a>
            <a href="roles.php" class="<?php echo $active_page === 'roles' ? 'active' : ''; ?>">สิทธิ์ผู้ใช้งาน</a>
            <a href="about.php" class="<?php echo $active_page === 'about' ? 'active' : ''; ?>">เกี่ยวกับเรา</a>
        </nav>
        <div class="hero-nav-actions">
            <button class="theme-toggle-btn" type="button" title="สลับธีม" aria-label="สลับธีม">☀️</button>
            <?php if ($nav_user): ?>
                <div class="nav-user-menu">
                    <a href="profile.php" class="nav-user-trigger">
                        <img src="<?php echo htmlspecialchars(!empty($nav_user['profile_image']) ? $nav_user['profile_image'] : 'assets/logo.png'); ?>" alt="" onerror="this.onerror=null;this.src='assets/logo.png';">
                        <span><?php echo htmlspecialchars($nav_user['name']); ?></span>
                    </a>
                    <div class="nav-user-dropdown">
                        <a href="profile.php">👤 โปรไฟล์ของฉัน</a>
                        <a href="<?php echo $nav_user['role'] === 'admin' ? 'dashboard.php' : 'account.php'; ?>">📊 <?php echo $nav_user['role'] === 'admin' ? 'แผงควบคุมผู้ดูแลระบบ' : 'บัญชีของฉัน'; ?></a>
                        <a href="logout.php">🚪 ออกจากระบบ</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="login.php" class="btn btn-hero-cta">เข้าสู่ระบบ</a>
            <?php endif; ?>
        </div>
    </header>
