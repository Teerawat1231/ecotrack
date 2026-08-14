<?php
// ===== EcoTrack AI — เข้าสู่ระบบ =====
session_start();
$page_title = 'เข้าสู่ระบบ | EcoTrack AI';
$active_page = 'login';

$error = "";
$success = $_GET['registered'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = "กรุณากรอกอีเมลและรหัสผ่านให้ครบถ้วน";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "รูปแบบอีเมลไม่ถูกต้อง";
    } else {
        // ยังไม่มีฐานข้อมูลจริง — จำลองการเข้าสู่ระบบสำเร็จเพื่อสาธิตระบบ
        $_SESSION['auth_user'] = ['name' => explode('@', $email)[0], 'email' => $email];
        $_SESSION['role'] = 'user';
        header('Location: dashboard.php?role=user');
        exit;
    }
}

include 'includes/head.php';
include 'includes/nav.php';
?>

    <div class="page-header" style="padding-bottom:0;">
        <span class="hero-badge">เข้าสู่ระบบ</span>
        <h1>ยินดีต้อนรับกลับ</h1>
        <p>เข้าสู่ระบบเพื่อดูประวัติการใช้ไฟฟ้าและคำแนะนำเฉพาะบุคคลของคุณ</p>
    </div>
</section>

<main class="landing-main">
    <section class="section auth-section">
        <div class="card auth-card">
            <?php if ($error): ?>
                <div class="auth-alert auth-alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="auth-alert auth-alert-success">สมัครสมาชิกสำเร็จ กรุณาเข้าสู่ระบบ</div>
            <?php endif; ?>

            <form method="post" class="stacked-form">
                <label for="email">อีเมล</label>
                <input type="email" id="email" name="email" placeholder="you@example.com" required>

                <label for="password">รหัสผ่าน</label>
                <input type="password" id="password" name="password" placeholder="กรอกรหัสผ่านของคุณ" required>

                <div class="auth-row">
                    <label class="auth-checkbox"><input type="checkbox" name="remember"> จดจำฉันไว้</label>
                    <a href="forgot-password.php" class="auth-link">ลืมรหัสผ่าน?</a>
                </div>

                <button type="submit" class="btn btn-hero-primary btn-block">เข้าสู่ระบบ</button>
            </form>

            <p class="auth-note">*ระบบนี้เป็นเวอร์ชันสาธิต ยังไม่เชื่อมฐานข้อมูลจริง กรอกอีเมล/รหัสผ่านใดก็ได้เพื่อทดลองเข้าสู่ระบบ</p>

            <p class="auth-switch">ยังไม่มีบัญชี? <a href="register.php">สมัครสมาชิก</a></p>
        </div>
    </section>
<?php include 'includes/footer.php'; ?>
