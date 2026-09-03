<?php
// ===== EcoTrack AI — ฐานข้อมูลเครื่องใช้ไฟฟ้า (Admin) =====
require_once __DIR__ . '/includes/admin_guard.php';
?>

<style>
/* =========================================================
   EcoTrack AI - Admin Appliances
   White Text + Clear Buttons
   ========================================================= */

/* ===== ตัวอักษรทั้งหมด ===== */
.card,
.card h3,
.data-table,
.data-table th,
.data-table td,
.data-table span,
.data-table label,
.inline-form {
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

/* =========================================================
   ช่องกรอกข้อมูล
   ========================================================= */

.data-table input[type="text"],
.data-table input[type="number"],
.add-form input[type="text"],
.add-form input[type="number"] {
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
   ปุ่มเพิ่มเครื่องใช้ไฟฟ้า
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
</style>

<?php

// =========================================================
// จัดการฐานข้อมูลเครื่องใช้ไฟฟ้า
// =========================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    /* ===== เพิ่มเครื่องใช้ไฟฟ้า ===== */
    if (isset($_POST['add_appliance'])) {

        $newId = count($_SESSION['appliance_db'])
            ? max(array_column($_SESSION['appliance_db'], 'id')) + 1
            : 1;

        $_SESSION['appliance_db'][] = [
            'id' => $newId,
            'name' => htmlspecialchars($_POST['new_appliance_name']),
            'watt' => (int)$_POST['new_appliance_watt'],
        ];

        $flash = "เพิ่มเครื่องใช้ไฟฟ้าลงฐานข้อมูลเรียบร้อยแล้ว";
    }


    /* ===== แก้ไขเครื่องใช้ไฟฟ้า ===== */
    if (isset($_POST['edit_master_appliance_id'])) {

        $id = (int)$_POST['edit_master_appliance_id'];

        foreach ($_SESSION['appliance_db'] as &$a) {

            if ($a['id'] == $id) {

                $a['name'] =
                    htmlspecialchars($_POST['appliance_name']);

                $a['watt'] =
                    (int)$_POST['appliance_watt'];
            }
        }

        unset($a);

        $flash = "แก้ไขข้อมูลเครื่องใช้ไฟฟ้าเรียบร้อยแล้ว";
    }


    /* ===== ลบเครื่องใช้ไฟฟ้า ===== */
    if (isset($_POST['delete_appliance_id'])) {

        $id = (int)$_POST['delete_appliance_id'];

        $_SESSION['appliance_db'] = array_values(
            array_filter(
                $_SESSION['appliance_db'],
                fn($a) => $a['id'] != $id
            )
        );

        $flash = "ลบเครื่องใช้ไฟฟ้าออกจากฐานข้อมูลแล้ว";
    }
}


// =========================================================
// ตั้งค่าหน้า
// =========================================================

$page_title = 'ฐานข้อมูลเครื่องใช้ไฟฟ้า | EcoTrack AI';
$active_admin = 'appliances';

include 'includes/admin_top.php';

?>

<section class="card">

    <h3>🔌 ฐานข้อมูลเครื่องใช้ไฟฟ้า</h3>

    <table class="data-table">

        <thead>
            <tr>
                <th>ชื่ออุปกรณ์</th>
                <th>กำลังไฟ (วัตต์)</th>
                <th>จัดการ</th>
            </tr>
        </thead>

        <tbody>

        <?php foreach ($_SESSION['appliance_db'] as $a): ?>

            <tr>

                <form method="post">

                    <!-- ชื่ออุปกรณ์ -->
                    <td>
                        <input
                            type="text"
                            name="appliance_name"
                            value="<?php echo htmlspecialchars($a['name']); ?>"
                        >
                    </td>


                    <!-- กำลังไฟ -->
                    <td>
                        <input
                            type="number"
                            name="appliance_watt"
                            value="<?php echo $a['watt']; ?>"
                        >
                    </td>


                    <!-- ปุ่มจัดการ -->
                    <td class="actions-cell">

                        <!-- บันทึก -->
                        <button
                            type="submit"
                            name="edit_master_appliance_id"
                            value="<?php echo $a['id']; ?>"
                            class="btn btn-outline"
                        >
                            💾 บันทึก
                        </button>


                        <!-- ลบ -->
                        <button
                            type="submit"
                            name="delete_appliance_id"
                            value="<?php echo $a['id']; ?>"
                            class="btn-icon"
                            title="ลบเครื่องใช้ไฟฟ้า"
                            onclick="return confirm('ยืนยันการลบเครื่องใช้ไฟฟ้านี้?');"
                        >
                            🗑️ ลบ
                        </button>

                    </td>

                </form>

            </tr>

        <?php endforeach; ?>

        </tbody>

    </table>


    <!-- =====================================================
         เพิ่มเครื่องใช้ไฟฟ้าใหม่
         ===================================================== -->

    <form method="post" class="inline-form add-form">

        <input
            type="text"
            name="new_appliance_name"
            placeholder="ชื่ออุปกรณ์ใหม่"
            required
        >

        <input
            type="number"
            name="new_appliance_watt"
            placeholder="วัตต์"
            required
        >

        <button
            type="submit"
            name="add_appliance"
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