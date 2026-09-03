<?php
// ===== EcoTrack AI — คำแนะนำประหยัดพลังงาน (Admin) =====
require_once __DIR__ . '/includes/admin_guard.php';
?>

<style>
/* =========================================================
   EcoTrack AI - Admin Tips
   White Text + Clear Buttons
   ========================================================= */

/* ===== ตัวอักษรทั้งหมด ===== */
.card,
.card h3,
.card p,
.card span,
.data-table,
.data-table th,
.data-table td,
.data-table label,
.inline-form,
.muted {
    color: #ffffff !important;
}

/* ===== หัวตาราง ===== */
.data-table th {
    color: #ffffff !important;
    background: rgba(255, 255, 255, 0.08);
}

/* ===== ข้อมูลในตาราง ===== */
.data-table td {
    color: #ffffff !important;
}

/* ===== ข้อความในหัวตารางย่อย ===== */
.data-table .th-sub {
    color: rgba(255, 255, 255, 0.75) !important;
    font-size: 12px;
}

/* =========================================================
   ช่องกรอกข้อมูล
   ========================================================= */

.data-table input[type="text"],
.add-form input[type="text"] {
    color: #ffffff !important;
    background-color: #1e293b !important;
    border: 1px solid rgba(255, 255, 255, 0.35) !important;
}

/* Placeholder */
.data-table input::placeholder,
.add-form input::placeholder {
    color: rgba(255, 255, 255, 0.75) !important;
    opacity: 1;
}

/* เมื่อคลิกช่องกรอก */
.data-table input:focus,
.add-form input:focus {
    color: #ffffff !important;
    background-color: #1e293b !important;
    border-color: #ffffff !important;
    outline: none;
}

/* =========================================================
   Select
   ========================================================= */

.data-table select,
.add-form select {
    color: #ffffff !important;
    background-color: #1e293b !important;
    border: 1px solid rgba(255, 255, 255, 0.35) !important;
}

/* ตัวเลือกใน Select */
.data-table select option,
.add-form select option {
    color: #ffffff !important;
    background-color: #1e293b !important;
}

/* =========================================================
   ปุ่มทั่วไป
   ========================================================= */

.data-table button,
.data-table .btn,
.data-table .btn-outline,
.data-table .btn-icon,
.add-form button {
    color: #ffffff !important;
}

/* ===== ปุ่มบันทึก ===== */
.data-table .btn-outline {
    color: #ffffff !important;
    background-color: transparent !important;
    border: 1px solid rgba(255, 255, 255, 0.5) !important;
    font-weight: 600;
}

.data-table .btn-outline:hover {
    color: #ffffff !important;
    background-color: rgba(255, 255, 255, 0.15) !important;
}

/* =========================================================
   ปุ่มลบ
   ========================================================= */

.data-table .btn-icon {
    color: #ffffff !important;
    background: #dc2626 !important;
    border: 1px solid #dc2626 !important;
    font-weight: bold !important;
    text-shadow: none !important;
    opacity: 1 !important;
    cursor: pointer;
}

/* Hover ปุ่มลบ */
.data-table .btn-icon:hover {
    color: #ffffff !important;
    background: #991b1b !important;
    border-color: #991b1b !important;
}

/* =========================================================
   ปุ่มเพิ่ม
   ========================================================= */

.add-form .btn-dark {
    color: #ffffff !important;
    background: #334155 !important;
    border: 1px solid #64748b !important;
    font-weight: 600;
}

.add-form .btn-dark:hover {
    color: #ffffff !important;
    background: #475569 !important;
    border-color: #94a3b8 !important;
}

/* ===== Form ===== */
.inline-form {
    color: #ffffff !important;
}

/* ===== ตารางเลื่อน ===== */
.table-scroll {
    color: #ffffff !important;
}
</style>

<?php

// =========================================================
// หมวดหมู่คำแนะนำ
// =========================================================

$categories = [
    'เครื่องปรับอากาศ',
    'อุปกรณ์ไฟฟ้าทั่วไป',
    'แสงสว่าง',
    'พฤติกรรมการใช้ไฟ',
    'อื่นๆ'
];


// =========================================================
// จัดการข้อมูลคำแนะนำ
// =========================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    /* ===== เพิ่มคำแนะนำ ===== */
    if (isset($_POST['add_tip'])) {

        $text = trim($_POST['new_tip'] ?? '');
        $category = $_POST['new_tip_category'] ?? 'อื่นๆ';

        if ($text !== '') {

            db_add_tip(
                $current_user['id'],
                htmlspecialchars($text),
                $category
            );

            $flash =
                "เพิ่มคำแนะนำประหยัดพลังงานเรียบร้อยแล้ว";
        }
    }


    /* ===== แก้ไขคำแนะนำ ===== */
    if (isset($_POST['edit_tip_id'])) {

        $id = (int)$_POST['edit_tip_id'];

        db_update_tip(
            $id,
            $current_user['id'],
            [
                'text' =>
                    htmlspecialchars($_POST['tip_text']),

                'category' =>
                    $_POST['tip_category'] ?? 'อื่นๆ',
            ]
        );

        $flash = "แก้ไขคำแนะนำเรียบร้อยแล้ว";
    }


    /* ===== ลบคำแนะนำ ===== */
    if (isset($_POST['delete_tip_id'])) {

        db_delete_tip(
            (int)$_POST['delete_tip_id']
        );

        $flash = "ลบคำแนะนำเรียบร้อยแล้ว";
    }
}


// =========================================================
// โหลดข้อมูลคำแนะนำ
// =========================================================

$tips = db_load_tips();

usort(
    $tips,
    fn($a, $b) =>
        strtotime($b['updated_at'])
        <=>
        strtotime($a['updated_at'])
);


// =========================================================
// ตั้งค่าหน้า
// =========================================================

$page_title =
    'คำแนะนำประหยัดพลังงาน | EcoTrack AI';

$active_admin = 'tips';

include 'includes/admin_top.php';

?>

<section class="card">

    <h3>💡 คำแนะนำประหยัดพลังงาน</h3>

    <p class="muted">
        คำแนะนำเหล่านี้จะไปแสดงในหน้า
        "คำแนะนำ" และการ์ดแนะนำของผู้ใช้ทุกคนโดยอัตโนมัติ
        แก้ไขหรือเพิ่มที่นี่แล้วมีผลทันที
    </p>


    <!-- =====================================================
         ตารางคำแนะนำ
         ===================================================== -->

    <?php if (!empty($tips)): ?>

    <div class="table-scroll">

        <table class="data-table">

            <thead>

                <tr>

                    <th>
                        รหัสคำแนะนำ
                        <br>
                        <span class="th-sub">
                            (Tip ID)
                        </span>
                    </th>

                    <th>
                        เนื้อหาคำแนะนำ
                    </th>

                    <th>
                        หมวดหมู่
                    </th>

                    <th>
                        ผู้ดูแลที่แก้ไข
                        <br>
                        <span class="th-sub">
                            (Admin ID)
                        </span>
                    </th>

                    <th>
                        วันที่เพิ่ม
                    </th>

                    <th>
                        แก้ไขล่าสุด
                    </th>

                    <th>
                        จัดการ
                    </th>

                </tr>

            </thead>


            <tbody>

            <?php foreach ($tips as $t): ?>

                <tr>

                    <form method="post">

                        <!-- ===== Tip ID ===== -->
                        <td>
                            #
                            <?php
                            echo (int)$t['id'];
                            ?>
                        </td>


                        <!-- ===== เนื้อหา ===== -->
                        <td>

                            <input
                                type="text"
                                name="tip_text"
                                value="<?php
                                    echo htmlspecialchars(
                                        $t['text']
                                    );
                                ?>"
                                style="min-width:220px;"
                            >

                        </td>


                        <!-- ===== หมวดหมู่ ===== -->
                        <td>

                            <select name="tip_category">

                                <?php foreach ($categories as $c): ?>

                                    <option
                                        value="<?php
                                            echo htmlspecialchars($c);
                                        ?>"
                                        <?php
                                        echo ($t['category'] ?? '') === $c
                                            ? 'selected'
                                            : '';
                                        ?>
                                    >
                                        <?php
                                        echo htmlspecialchars($c);
                                        ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </td>


                        <!-- ===== Admin ID ===== -->
                        <td>
                            #
                            <?php
                            echo (int)(
                                $t['admin_id'] ?? 0
                            );
                            ?>
                        </td>


                        <!-- ===== วันที่เพิ่ม ===== -->
                        <td>
                            <?php
                            echo thai_date_short(
                                $t['created_at']
                                ?? $t['updated_at']
                            );
                            ?>
                        </td>


                        <!-- ===== แก้ไขล่าสุด ===== -->
                        <td>
                            <?php
                            echo thai_datetime(
                                $t['updated_at']
                                ?? $t['created_at']
                            );
                            ?>
                        </td>


                        <!-- ===== ปุ่มจัดการ ===== -->
                        <td class="actions-cell">

                            <!-- บันทึก -->
                            <button
                                type="submit"
                                name="edit_tip_id"
                                value="<?php
                                    echo $t['id'];
                                ?>"
                                class="btn btn-outline"
                            >
                                💾 บันทึก
                            </button>


                            <!-- ลบ -->
                            <button
                                type="submit"
                                name="delete_tip_id"
                                value="<?php
                                    echo $t['id'];
                                ?>"
                                class="btn-icon"
                                title="ลบคำแนะนำ"
                                onclick="return confirm('ยืนยันการลบคำแนะนำนี้?');"
                            >
                                🗑️ ลบ
                            </button>

                        </td>

                    </form>

                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

    </div>


    <?php else: ?>

        <p class="muted">
            ยังไม่มีคำแนะนำในระบบ
        </p>

    <?php endif; ?>


    <!-- =====================================================
         เพิ่มคำแนะนำใหม่
         ===================================================== -->

    <form
        method="post"
        class="inline-form add-form"
    >

        <!-- ข้อความคำแนะนำ -->
        <input
            type="text"
            name="new_tip"
            placeholder="เพิ่มคำแนะนำใหม่..."
            required
            style="flex:2;"
        >


        <!-- หมวดหมู่ -->
        <select name="new_tip_category">

            <?php foreach ($categories as $c): ?>

                <option
                    value="<?php
                        echo htmlspecialchars($c);
                    ?>"
                >
                    <?php
                    echo htmlspecialchars($c);
                    ?>
                </option>

            <?php endforeach; ?>

        </select>


        <!-- ปุ่มเพิ่ม -->
        <button
            type="submit"
            name="add_tip"
            value="1"
            class="btn btn-dark"
        >
            ➕ เพิ่ม
        </button>

    </form>

</section>


<?php

$admin_chart_json_for_page = null;

include 'includes/admin_bottom.php';

?>