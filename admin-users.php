<?php
// ===== EcoTrack AI — จัดการผู้ใช้งาน (Admin) =====
require_once __DIR__ . '/includes/admin_guard.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['change_role_user_id'])) {
        $id = (int)$_POST['change_role_user_id'];
        db_update_user($id, ['role' => $_POST['new_role']]);
        $flash = "เปลี่ยนสิทธิ์ผู้ใช้งานเรียบร้อยแล้ว";
    }

    if (isset($_POST['toggle_lock_user_id'])) {
        $id = (int)$_POST['toggle_lock_user_id'];
        $target = db_find_by_id($id);
        if ($target) {
            $newStatus = ($target['status'] ?? 'active') === 'active' ? 'locked' : 'active';
            db_update_user($id, ['status' => $newStatus]);
            $flash = $newStatus === 'locked' ? "ล็อกบัญชีผู้ใช้งานเรียบร้อยแล้ว" : "ปลดล็อกบัญชีผู้ใช้งานเรียบร้อยแล้ว";
        }
    }

    if (isset($_POST['reset_password_user_id'])) {
        $id = (int)$_POST['reset_password_user_id'];
        $temp = substr(bin2hex(random_bytes(4)), 0, 8);
        db_update_user($id, ['password_hash' => password_hash($temp, PASSWORD_DEFAULT)]);
        $flash = "รีเซ็ตรหัสผ่านเรียบร้อยแล้ว — รหัสผ่านชั่วคราว: $temp (แจ้งให้ผู้ใช้งานเปลี่ยนรหัสผ่านทันทีหลังเข้าสู่ระบบ)";
    }

    if (isset($_POST['delete_user_id'])) {
        $id = (int)$_POST['delete_user_id'];
        db_delete_user($id);
        $flash = "ลบบัญชีผู้ใช้งานเรียบร้อยแล้ว";
    }
}

$page_title = 'จัดการผู้ใช้งาน | EcoTrack AI';
$active_admin = 'users';
include 'includes/admin_top.php';
?>

<section class="card">
    <h3>👤 จัดการผู้ใช้งาน</h3>
    <table class="data-table">
        <thead><tr><th>ชื่อ</th><th>อีเมล</th><th>สิทธิ์ (Role)</th><th>สถานะ</th><th>จัดการ</th></tr></thead>
        <tbody>
        <?php foreach (db_load_users() as $u): $status = $u['status'] ?? 'active'; ?>
            <tr>
                <td><?php echo htmlspecialchars($u['name']); ?></td>
                <td><?php echo htmlspecialchars($u['email']); ?></td>
                <td>
                    <form method="post" class="inline-form">
                        <select name="new_role">
                            <option value="user"  <?php echo $u['role']==='user'?'selected':''; ?>>User</option>
                            <option value="admin" <?php echo $u['role']==='admin'?'selected':''; ?>>Admin</option>
                        </select>
                        <button type="submit" name="change_role_user_id" value="<?php echo $u['id']; ?>" class="btn-icon" title="บันทึกสิทธิ์">💾</button>
                    </form>
                </td>
                <td><span class="status-pill status-<?php echo $status; ?>"><?php echo $status === 'active' ? 'ใช้งานได้' : 'ถูกล็อก'; ?></span></td>
                <td class="actions-cell">
                    <form method="post" class="inline-form">
                        <button type="submit" name="toggle_lock_user_id" value="<?php echo $u['id']; ?>" class="btn btn-outline"><?php echo $status === 'active' ? '🔒 ล็อกบัญชี' : '🔓 ปลดล็อก'; ?></button>
                        <button type="submit" name="reset_password_user_id" value="<?php echo $u['id']; ?>" class="btn btn-outline">รีเซ็ตรหัสผ่าน</button>
                        <button type="submit" name="delete_user_id" value="<?php echo $u['id']; ?>" class="btn btn-danger" onclick="return confirm('ยืนยันการลบบัญชีนี้?');">ลบบัญชี</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>

<?php
$admin_chart_json_for_page = null;
include 'includes/admin_bottom.php';
?>
