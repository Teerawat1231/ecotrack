<?php
// ===== EcoTrack AI — ลืมรหัสผ่าน =====
$page_title = 'ลืมรหัสผ่าน | EcoTrack AI';
$active_page = 'login';

$sent = false;
$error = "";
$submitted_email = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submitted_email = trim($_POST['email'] ?? '');
    if ($submitted_email === '' || !filter_var($submitted_email, FILTER_VALIDATE_EMAIL)) {
        $error = "กรุณากรอกอีเมลให้ถูกต้อง";
    } else {
        // ยังไม่มีระบบส่งอีเมลจริง — จำลองการส่งลิงก์รีเซ็ตรหัสผ่านเพื่อสาธิตระบบ
        $sent = true;
    }
}

include 'includes/head.php';
include 'includes/nav.php';
?>

    <div class="page-header" style="padding-bottom:0;">
        <span class="hero-badge">ลืมรหัสผ่าน</span>
        <h1>รีเซ็ตรหัสผ่านของคุณ</h1>
        <p>กรอกอีเมลที่ใช้สมัครสมาชิก เราจะส่งลิงก์สำหรับตั้งรหัสผ่านใหม่ไปให้คุณ</p>
    </div>
</section>

<main class="landing-main">
    <section class="section auth-section">
        <div class="card auth-card">
            <?php if ($sent): ?>
                <div class="auth-alert auth-alert-success">
                    ✅ เราได้ส่งลิงก์สำหรับรีเซ็ตรหัสผ่านไปยัง <strong><?php echo htmlspecialchars($submitted_email); ?></strong> แล้ว
                    กรุณาตรวจสอบกล่องข้อความอีเมลของคุณ
                </div>
                <a href="login.php" class="btn btn-hero-outline btn-block">กลับไปหน้าเข้าสู่ระบบ</a>
            <?php else: ?>
                <?php if ($error): ?>
                    <div class="auth-alert auth-alert-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <form method="post" class="stacked-form">
                    <label for="email">อีเมล</label>
                    <input type="email" id="email" name="email" placeholder="you@example.com" required>
                    <button type="submit" class="btn btn-hero-primary btn-block">ส่งลิงก์รีเซ็ตรหัสผ่าน</button>
                </form>
                <p class="auth-note">*ระบบนี้เป็นเวอร์ชันสาธิต ยังไม่มีการส่งอีเมลจริง</p>
                <p class="auth-switch">นึกรหัสผ่านได้แล้ว? <a href="login.php">เข้าสู่ระบบ</a></p>
            <?php endif; ?>
        </div>
    </section>
<?php include 'includes/footer.php'; ?>
