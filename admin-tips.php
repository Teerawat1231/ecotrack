<?php
// ===== EcoTrack AI — คำแนะนำประหยัดพลังงาน (Admin) =====
require_once __DIR__ . '/includes/admin_guard.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['add_tip'])) {
        $newId = count($_SESSION['tips']) ? max(array_column($_SESSION['tips'], 'id')) + 1 : 1;
        $_SESSION['tips'][] = ['id' => $newId, 'text' => htmlspecialchars($_POST['new_tip'])];
        $flash = "เพิ่มคำแนะนำประหยัดพลังงานเรียบร้อยแล้ว";
    }

    if (isset($_POST['edit_tip_id'])) {
        $id = (int)$_POST['edit_tip_id'];
        foreach ($_SESSION['tips'] as &$t) {
            if ($t['id'] == $id) {
                $t['text'] = htmlspecialchars($_POST['tip_text']);
            }
        }
        unset($t);
        $flash = "แก้ไขคำแนะนำเรียบร้อยแล้ว";
    }

    if (isset($_POST['delete_tip_id'])) {
        $id = (int)$_POST['delete_tip_id'];
        $_SESSION['tips'] = array_values(array_filter($_SESSION['tips'], fn($t) => $t['id'] != $id));
        $flash = "ลบคำแนะนำเรียบร้อยแล้ว";
    }
}

$page_title = 'คำแนะนำประหยัดพลังงาน | EcoTrack AI';
$active_admin = 'tips';
include 'includes/admin_top.php';
?>

<section class="card" style="max-width:600px;">
    <h3>💡 คำแนะนำประหยัดพลังงาน</h3>
    <p class="muted">คำแนะนำเหล่านี้จะไปแสดงในหน้า "คำแนะนำ" และการ์ดแนะนำของผู้ใช้ทุกคน</p>
    <ul class="tip-manage-list">
        <?php foreach ($_SESSION['tips'] as $t): ?>
        <li>
            <form method="post" class="inline-form" style="flex:1;">
                <input type="text" name="tip_text" value="<?php echo htmlspecialchars($t['text']); ?>" style="flex:1;">
                <button type="submit" name="edit_tip_id" value="<?php echo $t['id']; ?>" class="btn btn-outline">บันทึก</button>
                <button type="submit" name="delete_tip_id" value="<?php echo $t['id']; ?>" class="btn-icon">🗑️</button>
            </form>
        </li>
        <?php endforeach; ?>
    </ul>
    <form method="post" class="inline-form add-form">
        <input type="text" name="new_tip" placeholder="เพิ่มคำแนะนำใหม่..." required>
        <button type="submit" name="add_tip" value="1" class="btn btn-dark">+ เพิ่ม</button>
    </form>
</section>

<?php
$admin_chart_json_for_page = null;
include 'includes/admin_bottom.php';
?>
