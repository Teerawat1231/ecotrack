<?php
// ===== EcoTrack AI — ประวัติการใช้งาน =====
require_once __DIR__ . '/includes/member_guard.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_history_id'])) {
    $id = (int)$_POST['delete_history_id'];
    db_delete_usage($id, $current_user['id']);
    $flash = "ลบประวัติรายการที่เลือกเรียบร้อยแล้ว";
}

$my_history = db_get_usage_for_user($current_user['id'], $current_user['auto_delete_days'] ?? 30);

$page_title = 'ประวัติการใช้งาน | EcoTrack AI';
$active_member = 'history';
include 'includes/member_top.php';
?>

<section class="card">
    <h3>📊 ประวัติการใช้งาน</h3>
    <?php if (!empty($my_history)): ?>
    <table class="data-table">
        <thead><tr><th>วันที่</th><th>เครื่องใช้ไฟฟ้า</th><th>หน่วย (kWh)</th><th>ค่าไฟ (บาท)</th><th>CO₂ (kg)</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($my_history as $h): ?>
            <tr>
                <td><?php echo thai_date_short($h['created_at']); ?></td>
                <td><?php echo htmlspecialchars($h['device']); ?></td>
                <td><?php echo $h['kwh']; ?></td>
                <td><?php echo number_format($h['cost'], 2); ?></td>
                <td><?php echo $h['co2']; ?></td>
                <td>
                    <form method="post">
                        <button type="submit" name="delete_history_id" value="<?php echo $h['id']; ?>" class="btn-icon" title="ลบรายการนี้">🗑️</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p class="muted">ยังไม่มีประวัติการใช้งาน — ลองไปคำนวณค่าไฟที่ <a href="calculator.php" class="auth-link">หน้าคำนวณไฟฟ้า</a> ผลลัพธ์จะถูกบันทึกมาแสดงที่นี่โดยอัตโนมัติ</p>
    <?php endif; ?>
</section>

<?php include 'includes/member_bottom.php'; ?>
