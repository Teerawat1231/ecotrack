<?php
// ===== EcoTrack AI — เปลี่ยนรหัสผ่าน =====
require_once __DIR__ . '/includes/member_guard.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $old = $_POST['old_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($new === '' || $new !== $confirm) {
        $flash = "❌ รหัสผ่านใหม่และการยืนยันไม่ตรงกัน";
    } elseif (strlen($new) < 6) {
        $flash = "❌ รหัสผ่านใหม่ต้องมีอย่างน้อย 6 ตัวอักษร";
    } else {
        $fullUser = db_find_by_id($current_user['id']);
        if (!$fullUser || !password_verify($old, $fullUser['password_hash'])) {
            $flash = "❌ รหัสผ่านเดิมไม่ถูกต้อง";
        } else {
            db_update_user($current_user['id'], ['password_hash' => password_hash($new, PASSWORD_DEFAULT)]);
            $flash = "✅ เปลี่ยนรหัสผ่านสำเร็จ";
        }
    }
}

$page_title = 'เปลี่ยนรหัสผ่าน | EcoTrack AI';
$active_member = 'password';
include 'includes/member_top.php';
?>

<section class="card" style="max-width:480px;">
    <h3>🔑 เปลี่ยนรหัสผ่าน</h3>
    <form method="post" class="stacked-form">
        <label>รหัสผ่านเดิม</label>
        <input type="password" name="old_password" placeholder="กรอกรหัสผ่านเดิม" required>
        <label>รหัสผ่านใหม่</label>
        <input type="password" name="new_password" placeholder="อย่างน้อย 6 ตัวอักษร" required>
        <label>ยืนยันรหัสผ่านใหม่</label>
        <input type="password" name="confirm_password" placeholder="ยืนยันรหัสผ่านใหม่" required>
        <button type="submit" name="change_password" value="1" class="btn btn-dark btn-block">เปลี่ยนรหัสผ่าน</button>
    </form>
</section>

<?php include 'includes/member_bottom.php'; ?>
