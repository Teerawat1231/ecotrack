<?php
// ===== EcoTrack AI — เครื่องใช้ไฟฟ้าของฉัน =====
require_once __DIR__ . '/includes/member_guard.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_appliance_id'])) {
    $id = (int)$_POST['edit_appliance_id'];
    db_update_appliance($id, $current_user['id'], [
        'name' => htmlspecialchars($_POST['appliance_name']),
        'watt' => (int)$_POST['appliance_watt'],
    ]);
    $flash = "แก้ไขข้อมูลเครื่องใช้ไฟฟ้าเรียบร้อยแล้ว";
}

$my_appliances = db_get_appliances_for_user($current_user['id']);

$page_title = 'เครื่องใช้ไฟฟ้าของฉัน | EcoTrack AI';
$active_member = 'appliances';
include 'includes/member_top.php';
?>

<section class="card">
    <h3>🔌 แก้ไขเครื่องใช้ไฟฟ้าที่บันทึกไว้</h3>
    <table class="data-table">
        <thead><tr><th>ชื่ออุปกรณ์</th><th>กำลังไฟ (วัตต์)</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($my_appliances as $a): ?>
            <tr>
                <form method="post">
                    <td><input type="text" name="appliance_name" value="<?php echo htmlspecialchars($a['name']); ?>"></td>
                    <td><input type="number" name="appliance_watt" value="<?php echo $a['watt']; ?>"></td>
                    <td><button type="submit" name="edit_appliance_id" value="<?php echo $a['id']; ?>" class="btn btn-outline">บันทึก</button></td>
                </form>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>

<?php include 'includes/member_bottom.php'; ?>
