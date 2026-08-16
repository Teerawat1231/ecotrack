<?php
// ===== EcoTrack AI — ลบประวัติอัตโนมัติ =====
require_once __DIR__ . '/includes/member_guard.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['auto_delete_days'])) {
    $days = (int)$_POST['auto_delete_days'];
    db_update_user($current_user['id'], ['auto_delete_days' => $days]);
    $current_user = auth_current_user();
    db_purge_old_usage($current_user['id'], $days); // ลบประวัติเก่าตามค่าใหม่ทันที
    $flash = "บันทึกการตั้งค่าลบประวัติอัตโนมัติทุก {$days} วันแล้ว";
}

$page_title = 'ลบประวัติอัตโนมัติ | EcoTrack AI';
$active_member = 'auto-delete';
include 'includes/member_top.php';
?>

<section class="card">
    <h3>🗑️ ลบประวัติอัตโนมัติ</h3>
    <p class="muted">ตั้งค่าให้ระบบลบประวัติการใช้งานที่เก่ากว่าที่กำหนดโดยอัตโนมัติ ระบบจะลบให้ทันทีเมื่อบันทึกค่าใหม่ และตรวจซ้ำทุกครั้งที่คุณเข้าดูประวัติ</p>
    <form method="post" class="radio-form">
        <?php foreach ([3, 7, 15, 30] as $d): ?>
        <label class="radio-pill">
            <input type="radio" name="auto_delete_days" value="<?php echo $d; ?>" <?php echo ($current_user['auto_delete_days'] ?? 30) == $d ? 'checked' : ''; ?>>
            ทุก <?php echo $d; ?> วัน
        </label>
        <?php endforeach; ?>
        <button type="submit" class="btn btn-dark">บันทึกการตั้งค่า</button>
    </form>
</section>

<?php include 'includes/member_bottom.php'; ?>
