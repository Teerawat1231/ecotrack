<?php $active_page = $active_page ?? ''; ?>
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
            <a href="#login" class="btn btn-hero-cta">เข้าสู่ระบบ</a>
        </div>
    </header>
