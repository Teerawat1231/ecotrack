<?php
// ===== EcoTrack AI — เข้าสู่ระบบ (ของจริง ผูกกับไฟล์ข้อมูลผู้ใช้) =====
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once __DIR__ . '/includes/db.php';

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
        $user = db_find_by_email($email);
        if (!$user) {
            $error = "ไม่พบบัญชีผู้ใช้งานนี้ในระบบ — ลองสมัครสมาชิกก่อนใช้งาน";
        } elseif (($user['status'] ?? 'active') === 'locked') {
            $error = "บัญชีนี้ถูกล็อกโดยผู้ดูแลระบบ กรุณาติดต่อผู้ดูแลระบบ";
        } elseif (!password_verify($password, $user['password_hash'])) {
            $error = "อีเมลหรือรหัสผ่านไม่ถูกต้อง";
        } else {
            unset($user['password_hash']);
            $_SESSION['auth_user'] = $user;
            $_SESSION['role'] = $user['role'];
            header('Location: ' . ($user['role'] === 'admin' ? 'dashboard.php' : 'account.php'));
            exit;
        }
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
                <input type="email" id="email" name="email" placeholder="you@example.com" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>

                <label for="password">รหัสผ่าน</label>
                <input type="password" id="password" name="password" placeholder="กรอกรหัสผ่านของคุณ" required>

                <div class="auth-row">
                    <label class="auth-checkbox"><input type="checkbox" name="remember"> จดจำฉันไว้</label>
                    <a href="forgot-password.php" class="auth-link">ลืมรหัสผ่าน?</a>
                </div>

                <button type="submit" class="btn btn-hero-primary btn-block">เข้าสู่ระบบ</button>
            </form>

            <p class="auth-note">ทดลองเข้าสู่ระบบด้วยบัญชีตัวอย่าง:<br>
                สมาชิก — user@ecotrackai.com / user1234<br>
                แอดมิน — admin@ecotrackai.com / admin1234</p>

            <p class="auth-switch">ยังไม่มีบัญชี? <a href="register.php">สมัครสมาชิก</a></p>
        </div>
    </section>
<?php include 'includes/footer.php'; ?>
