<?php
// ===== EcoTrack AI — ฐานข้อมูลเครื่องใช้ไฟฟ้า (Admin) =====
require_once __DIR__ . '/includes/admin_guard.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['add_appliance'])) {
        $newId = count($_SESSION['appliance_db']) ? max(array_column($_SESSION['appliance_db'], 'id')) + 1 : 1;
        $_SESSION['appliance_db'][] = [
            'id' => $newId,
            'name' => htmlspecialchars($_POST['new_appliance_name']),
            'watt' => (int)$_POST['new_appliance_watt'],
        ];
        $flash = "เพิ่มเครื่องใช้ไฟฟ้าลงฐานข้อมูลเรียบร้อยแล้ว";
    }

    if (isset($_POST['edit_master_appliance_id'])) {
        $id = (int)$_POST['edit_master_appliance_id'];
        foreach ($_SESSION['appliance_db'] as &$a) {
            if ($a['id'] == $id) {
                $a['name'] = htmlspecialchars($_POST['appliance_name']);
                $a['watt'] = (int)$_POST['appliance_watt'];
            }
        }
        unset($a);
        $flash = "แก้ไขข้อมูลเครื่องใช้ไฟฟ้าเรียบร้อยแล้ว";
    }

    if (isset($_POST['delete_appliance_id'])) {
        $id = (int)$_POST['delete_appliance_id'];
        $_SESSION['appliance_db'] = array_values(array_filter($_SESSION['appliance_db'], fn($a) => $a['id'] != $id));
        $flash = "ลบเครื่องใช้ไฟฟ้าออกจากฐานข้อมูลแล้ว";
    }
}

$page_title = 'ฐานข้อมูลเครื่องใช้ไฟฟ้า | EcoTrack AI';
$active_admin = 'appliances';
include 'includes/admin_top.php';
?>

<section class="card">
    <h3>🔌 ฐานข้อมูลเครื่องใช้ไฟฟ้า</h3>
    <table class="data-table">
        <thead><tr><th>ชื่ออุปกรณ์</th><th>กำลังไฟ (วัตต์)</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($_SESSION['appliance_db'] as $a): ?>
            <tr>
                <form method="post">
                    <td><input type="text" name="appliance_name" value="<?php echo htmlspecialchars($a['name']); ?>"></td>
                    <td><input type="number" name="appliance_watt" value="<?php echo $a['watt']; ?>"></td>
                    <td class="actions-cell">
                        <button type="submit" name="edit_master_appliance_id" value="<?php echo $a['id']; ?>" class="btn btn-outline">บันทึก</button>
                        <button type="submit" name="delete_appliance_id" value="<?php echo $a['id']; ?>" class="btn-icon" title="ลบ">🗑️</button>
                    </td>
                </form>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <form method="post" class="inline-form add-form">
        <input type="text" name="new_appliance_name" placeholder="ชื่ออุปกรณ์ใหม่" required>
        <input type="number" name="new_appliance_watt" placeholder="วัตต์" required>
        <button type="submit" name="add_appliance" value="1" class="btn btn-dark">+ เพิ่ม</button>
    </form>
</section>

<?php
$admin_chart_json_for_page = null;
include 'includes/admin_bottom.php';
?>
