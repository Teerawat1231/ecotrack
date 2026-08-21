<?php
// ===== EcoTrack AI — สมัครสมาชิก (ของจริง สร้างบัญชีถาวร) =====
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once __DIR__ . '/includes/db.php';

$page_title = 'สมัครสมาชิก | EcoTrack AI';
$active_page = 'register';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if ($name === '' || $email === '' || $password === '') {
        $error = "กรุณากรอกข้อมูลให้ครบถ้วน";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "รูปแบบอีเมลไม่ถูกต้อง";
    } elseif (strlen($password) < 6) {
        $error = "รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร";
    } elseif ($password !== $confirm) {
        $error = "รหัสผ่านและการยืนยันรหัสผ่านไม่ตรงกัน";
    } elseif (db_find_by_email($email)) {
        $error = "อีเมลนี้มีผู้ใช้งานสมัครไว้แล้ว กรุณาเข้าสู่ระบบแทน";
    } else {
        $user = db_create_user($name, $email, $password, 'user');
        unset($user['password_hash']);
        $_SESSION['auth_user'] = $user;
        $_SESSION['role'] = 'user';
        header('Location: account.php');
        exit;
    }
}

include 'includes/head.php';
include 'includes/nav.php';
?>

    <div class="page-header" style="padding-bottom:0;">
        <span class="hero-badge">สมัครสมาชิก</span>
        <h1>สร้างบัญชี EcoTrack AI</h1>
        <p>สมัครสมาชิกฟรี เพื่อบันทึกประวัติ ดูกราฟสถิติ และรับคำแนะนำการประหยัดไฟที่เหมาะกับคุณ</p>
    </div>
</section>

<main class="landing-main">
    <section class="section auth-section">
        <div class="card auth-card">
            <?php if ($error): ?>
                <div class="auth-alert auth-alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="post" class="stacked-form">
                <label for="name">ชื่อ-นามสกุล</label>
                <input type="text" id="name" name="name" placeholder="ชื่อของคุณ" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>

                <label for="email">อีเมล</label>
                <input type="email" id="email" name="email" placeholder="you@example.com" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>

                <label for="password">รหัสผ่าน</label>
                <input type="password" id="password" name="password" placeholder="อย่างน้อย 6 ตัวอักษร" required>

                <label for="confirm_password">ยืนยันรหัสผ่าน</label>
                <input type="password" id="confirm_password" name="confirm_password" placeholder="กรอกรหัสผ่านอีกครั้ง" required>

                <label class="auth-checkbox" style="margin-top:12px;">
                    <input type="checkbox" required> ยอมรับ<a href="#terms" class="auth-link">ข้อกำหนดการใช้งาน</a>และ<a href="#privacy" class="auth-link">นโยบายความเป็นส่วนตัว</a>
                </label>

                <button type="submit" class="btn btn-hero-primary btn-block" style="margin-top:16px;">สมัครสมาชิก</button>
            </form>

            <p class="auth-note">*บัญชีจะถูกบันทึกไว้จริงในระบบ (ไฟล์ data/users.json) และใช้เข้าสู่ระบบได้ทันทีหลังสมัคร</p>

            <p class="auth-switch">มีบัญชีอยู่แล้ว? <a href="login.php">เข้าสู่ระบบ</a></p>
        </div>
    </section>
<?php include 'includes/footer.php'; ?>
