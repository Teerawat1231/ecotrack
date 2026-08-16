<?php
// ===== EcoTrack AI — โปรไฟล์ของฉัน (เปลี่ยนรูปโปรไฟล์) =====
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once __DIR__ . '/includes/db.php';

if (empty($_SESSION['auth_user'])) {
    header('Location: login.php');
    exit;
}
$me = auth_current_user();

$page_title = 'โปรไฟล์ของฉัน | EcoTrack AI';
$active_page = 'profile';
$error = "";
$success = "";

// ----- อัปโหลด/เปลี่ยนรูปโปรไฟล์ -----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_avatar'])) {
    if (empty($_FILES['avatar']['name']) || $_FILES['avatar']['error'] === UPLOAD_ERR_NO_FILE) {
        $error = "กรุณาเลือกไฟล์รูปภาพก่อนอัปโหลด";
    } elseif ($_FILES['avatar']['error'] === UPLOAD_ERR_INI_SIZE || $_FILES['avatar']['error'] === UPLOAD_ERR_FORM_SIZE) {
        $error = "ไฟล์มีขนาดใหญ่เกินกว่าที่เซิร์ฟเวอร์อนุญาต กรุณาเลือกไฟล์ที่เล็กลง";
    } elseif ($_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
        $error = "อัปโหลดไม่สำเร็จ (รหัสข้อผิดพลาด: " . $_FILES['avatar']['error'] . ") กรุณาลองใหม่";
    } else {
        $allowedExt = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $ext = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));

        // ตรวจว่าเป็นไฟล์รูปภาพจริงด้วย getimagesize (ไม่ต้องพึ่ง extension fileinfo
        // ซึ่งบาง XAMPP อาจไม่ได้เปิดใช้งานไว้ และทำให้เกิด fatal error ได้)
        $imgInfo = @getimagesize($_FILES['avatar']['tmp_name']);

        if (!in_array($ext, $allowedExt) || $imgInfo === false) {
            $error = "รองรับเฉพาะไฟล์รูปภาพ JPG, PNG, GIF หรือ WEBP เท่านั้น";
        } elseif ($_FILES['avatar']['size'] > 3 * 1024 * 1024) {
            $error = "ไฟล์ต้องมีขนาดไม่เกิน 3MB";
        } else {
            $uploadDir = __DIR__ . '/assets/uploads/';
            if (!is_dir($uploadDir)) { @mkdir($uploadDir, 0777, true); }

            if (!is_writable($uploadDir)) {
                $error = "โฟลเดอร์ assets/uploads เขียนไฟล์ไม่ได้ กรุณาตั้งค่าสิทธิ์โฟลเดอร์ (chmod 755 หรือมากกว่า) แล้วลองใหม่";
            } else {
                $filename = 'user_' . $me['id'] . '_' . time() . '.' . $ext;
                $destPath = $uploadDir . $filename;

                if (move_uploaded_file($_FILES['avatar']['tmp_name'], $destPath)) {
                    // ลบรูปเก่าของผู้ใช้คนนี้ (ถ้ามี) เพื่อไม่ให้ไฟล์สะสม
                    if (!empty($me['profile_image']) && file_exists(__DIR__ . '/' . $me['profile_image'])) {
                        @unlink(__DIR__ . '/' . $me['profile_image']);
                    }
                    $relativePath = 'assets/uploads/' . $filename;
                    db_update_user($me['id'], ['profile_image' => $relativePath]);
                    $me = auth_current_user();
                    $success = "อัปเดตรูปโปรไฟล์เรียบร้อยแล้ว";
                } else {
                    $error = "ไม่สามารถบันทึกไฟล์ได้ กรุณาตรวจสอบสิทธิ์การเขียนไฟล์ของโฟลเดอร์ assets/uploads";
                }
            }
        }
    }
}

// ----- แก้ไขชื่อ -----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_name'])) {
    $newName = trim($_POST['name'] ?? '');
    if ($newName === '') {
        $error = "กรุณากรอกชื่อ";
    } else {
        db_update_user($me['id'], ['name' => $newName]);
        $me = auth_current_user();
        $success = "อัปเดตชื่อเรียบร้อยแล้ว";
    }
}

$avatarSrc = !empty($me['profile_image']) ? $me['profile_image'] : 'assets/logo.png';

include 'includes/head.php';
include 'includes/nav.php';
?>

    <div class="page-header" style="padding-bottom:0;">
        <span class="hero-badge">โปรไฟล์ของฉัน</span>
        <h1>จัดการโปรไฟล์</h1>
        <p>เปลี่ยนรูปโปรไฟล์และแก้ไขข้อมูลบัญชีของคุณ</p>
    </div>
</section>

<main class="landing-main">
    <section class="section auth-section">
        <div class="card auth-card" style="max-width:460px;">
            <?php if ($error): ?>
                <div class="auth-alert auth-alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="auth-alert auth-alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <div class="profile-avatar-wrap">
                <img src="<?php echo htmlspecialchars($avatarSrc); ?>?t=<?php echo time(); ?>" alt="รูปโปรไฟล์" class="profile-avatar-big" onerror="this.onerror=null;this.src='assets/logo.png';">
            </div>

            <form method="post" enctype="multipart/form-data" class="stacked-form">
                <label for="avatar">เลือกรูปโปรไฟล์ใหม่ (JPG, PNG, GIF, WEBP — ไม่เกิน 3MB)</label>
                <input type="file" id="avatar" name="avatar" accept="image/png,image/jpeg,image/gif,image/webp">
                <button type="submit" name="upload_avatar" value="1" class="btn btn-hero-primary btn-block" style="margin-top:12px;">อัปโหลดรูปโปรไฟล์</button>
            </form>

            <hr class="profile-divider">

            <form method="post" class="stacked-form">
                <label for="name">ชื่อ-นามสกุล</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($me['name']); ?>" required>
                <label>อีเมล</label>
                <input type="text" value="<?php echo htmlspecialchars($me['email']); ?>" disabled>
                <button type="submit" name="update_name" value="1" class="btn btn-outline btn-block" style="margin-top:12px;">บันทึกชื่อ</button>
            </form>

            <p class="auth-switch"><a href="logout.php">ออกจากระบบ</a></p>
        </div>
    </section>
<?php include 'includes/footer.php'; ?>
