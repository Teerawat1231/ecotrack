<?php
// ===== EcoTrack AI — คำแนะนำประหยัดพลังงาน (Admin) =====
require_once __DIR__ . '/includes/admin_guard.php';

$categories = ['เครื่องปรับอากาศ', 'อุปกรณ์ไฟฟ้าทั่วไป', 'แสงสว่าง', 'พฤติกรรมการใช้ไฟ', 'อื่นๆ'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['add_tip'])) {
        $text = trim($_POST['new_tip'] ?? '');
        $category = $_POST['new_tip_category'] ?? 'อื่นๆ';
        if ($text !== '') {
            db_add_tip($current_user['id'], htmlspecialchars($text), $category);
            $flash = "เพิ่มคำแนะนำประหยัดพลังงานเรียบร้อยแล้ว";
        }
    }

    if (isset($_POST['edit_tip_id'])) {
        $id = (int)$_POST['edit_tip_id'];
        db_update_tip($id, $current_user['id'], [
            'text' => htmlspecialchars($_POST['tip_text']),
            'category' => $_POST['tip_category'] ?? 'อื่นๆ',
        ]);
        $flash = "แก้ไขคำแนะนำเรียบร้อยแล้ว";
    }

    if (isset($_POST['delete_tip_id'])) {
        db_delete_tip((int)$_POST['delete_tip_id']);
        $flash = "ลบคำแนะนำเรียบร้อยแล้ว";
    }
}

$tips = db_load_tips();
usort($tips, fn($a, $b) => strtotime($b['updated_at']) <=> strtotime($a['updated_at']));

$page_title = 'คำแนะนำประหยัดพลังงาน | EcoTrack AI';
$active_admin = 'tips';
include 'includes/admin_top.php';
?>

<section class="card">
    <h3>💡 คำแนะนำประหยัดพลังงาน</h3>
    <p class="muted">คำแนะนำเหล่านี้จะไปแสดงในหน้า "คำแนะนำ" และการ์ดแนะนำของผู้ใช้ทุกคนโดยอัตโนมัติ แก้ไขหรือเพิ่มที่นี่แล้วมีผลทันที</p>

    <?php if (!empty($tips)): ?>
    <div class="table-scroll">
    <table class="data-table">
        <thead>
            <tr>
                <th>รหัสคำแนะนำ<br><span class="th-sub">(Tip ID)</span></th>
                <th>เนื้อหาคำแนะนำ</th>
                <th>หมวดหมู่</th>
                <th>ผู้ดูแลที่แก้ไข<br><span class="th-sub">(Admin ID)</span></th>
                <th>วันที่เพิ่ม</th>
                <th>แก้ไขล่าสุด</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($tips as $t): ?>
            <tr>
                <form method="post">
                    <td>#<?php echo (int)$t['id']; ?></td>
                    <td><input type="text" name="tip_text" value="<?php echo htmlspecialchars($t['text']); ?>" style="min-width:220px;"></td>
                    <td>
                        <select name="tip_category">
                            <?php foreach ($categories as $c): ?>
                                <option value="<?php echo htmlspecialchars($c); ?>" <?php echo ($t['category'] ?? '') === $c ? 'selected' : ''; ?>><?php echo htmlspecialchars($c); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    <td>#<?php echo (int)($t['admin_id'] ?? 0); ?></td>
                    <td><?php echo thai_date_short($t['created_at'] ?? $t['updated_at']); ?></td>
                    <td><?php echo thai_datetime($t['updated_at'] ?? $t['created_at']); ?></td>
                    <td class="actions-cell">
                        <button type="submit" name="edit_tip_id" value="<?php echo $t['id']; ?>" class="btn btn-outline">บันทึก</button>
                        <button type="submit" name="delete_tip_id" value="<?php echo $t['id']; ?>" class="btn-icon" title="ลบ">🗑️</button>
                    </td>
                </form>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
    <?php else: ?>
        <p class="muted">ยังไม่มีคำแนะนำในระบบ</p>
    <?php endif; ?>

    <form method="post" class="inline-form add-form">
        <input type="text" name="new_tip" placeholder="เพิ่มคำแนะนำใหม่..." required style="flex:2;">
        <select name="new_tip_category">
            <?php foreach ($categories as $c): ?>
                <option value="<?php echo htmlspecialchars($c); ?>"><?php echo htmlspecialchars($c); ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" name="add_tip" value="1" class="btn btn-dark">+ เพิ่ม</button>
    </form>
</section>

<?php
$admin_chart_json_for_page = null;
include 'includes/admin_bottom.php';
?>
