<?php
// ===== EcoTrack AI — จัดการผู้ใช้งาน (Admin) =====
require_once __DIR__ . '/includes/admin_guard.php';
?>

<style>
/* =========================================================
   EcoTrack AI - Admin Users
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

/* ===== ชื่อ / อีเมล ===== */
.data-table td a {
    color: #ffffff !important;
}

/* ===== Select Role ===== */
.data-table select {
    color: #ffffff !important;
    background-color: #1e293b !important;
    border: 1px solid rgba(255, 255, 255, 0.35);
}

/* ===== ตัวเลือกใน Select ===== */
.data-table select option {
    color: #ffffff !important;
    background-color: #1e293b !important;
}

/* ===== ปุ่มทั่วไป ===== */
.data-table button,
.data-table .btn,
.data-table .btn-outline,
.data-table .btn-icon {
    color: #ffffff !important;
}

/* ===== ปุ่ม Outline ===== */
.data-table .btn-outline {
    color: #ffffff !important;
    background-color: transparent !important;
    border: 1px solid rgba(255, 255, 255, 0.4) !important;
}

.data-table .btn-outline:hover {
    color: #ffffff !important;
    background-color: rgba(255, 255, 255, 0.12) !important;
}

/* =========================================================
   ปุ่มลบบัญชี
   ========================================================= */

.data-table .btn-danger {
    color: #ffffff !important;
    background: #dc2626 !important;
    border: 1px solid #dc2626 !important;
    font-weight: bold !important;
    text-shadow: none !important;
    opacity: 1 !important;
}

.data-table .btn-danger:hover {
    color: #ffffff !important;
    background: #991b1b !important;
    border-color: #991b1b !important;
    cursor: pointer;
}

/* ===== Status ===== */
.status-pill {
    color: #ffffff !important;
}

/* ===== Form ===== */
.inline-form {
    color: #ffffff !important;
}

/* ===== Placeholder ===== */
input::placeholder,
select::placeholder {
    color: #ffffff !important;
    opacity: 0.8;
}
</style>

<?php

// =========================================================
// จัดการข้อมูลผู้ใช้งาน
// =========================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    /* ===== เปลี่ยน Role ===== */
    if (isset($_POST['change_role_user_id'])) {

        $id = (int)$_POST['change_role_user_id'];

        db_update_user($id, [
            'role' => $_POST['new_role']
        ]);

        $flash = "เปลี่ยนสิทธิ์ผู้ใช้งานเรียบร้อยแล้ว";
    }


    /* ===== ล็อก / ปลดล็อกบัญชี ===== */
    if (isset($_POST['toggle_lock_user_id'])) {

        $id = (int)$_POST['toggle_lock_user_id'];

        $target = db_find_by_id($id);

        if ($target) {

            $newStatus =
                ($target['status'] ?? 'active') === 'active'
                ? 'locked'
                : 'active';

            db_update_user($id, [
                'status' => $newStatus
            ]);

            $flash =
                $newStatus === 'locked'
                ? "ล็อกบัญชีผู้ใช้งานเรียบร้อยแล้ว"
                : "ปลดล็อกบัญชีผู้ใช้งานเรียบร้อยแล้ว";
        }
    }


    /* ===== รีเซ็ตรหัสผ่าน ===== */
    if (isset($_POST['reset_password_user_id'])) {

        $id = (int)$_POST['reset_password_user_id'];

        $temp = substr(
            bin2hex(random_bytes(4)),
            0,
            8
        );

        db_update_user($id, [
            'password_hash' =>
                password_hash($temp, PASSWORD_DEFAULT)
        ]);

        $flash =
            "รีเซ็ตรหัสผ่านเรียบร้อยแล้ว — " .
            "รหัสผ่านชั่วคราว: $temp " .
            "(แจ้งให้ผู้ใช้งานเปลี่ยนรหัสผ่านทันทีหลังเข้าสู่ระบบ)";
    }


    /* ===== ลบบัญชี ===== */
    if (isset($_POST['delete_user_id'])) {

        $id = (int)$_POST['delete_user_id'];

        db_delete_user($id);

        $flash = "ลบบัญชีผู้ใช้งานเรียบร้อยแล้ว";
    }
}


// =========================================================
// ตั้งค่าหน้า
// =========================================================

$page_title = 'จัดการผู้ใช้งาน | EcoTrack AI';
$active_admin = 'users';

include 'includes/admin_top.php';

?>

<section class="card">

    <h3>👤 จัดการผู้ใช้งาน</h3>

    <table class="data-table">

        <thead>

            <tr>
                <th>ชื่อ</th>
                <th>อีเมล</th>
                <th>สิทธิ์ (Role)</th>
                <th>สถานะ</th>
                <th>จัดการ</th>
            </tr>

        </thead>

        <tbody>

        <?php foreach (db_load_users() as $u): ?>

            <?php
            $status = $u['status'] ?? 'active';
            ?>

            <tr>

                <!-- ===== ชื่อ ===== -->
                <td>
                    <?php
                    echo htmlspecialchars($u['name']);
                    ?>
                </td>


                <!-- ===== อีเมล ===== -->
                <td>
                    <?php
                    echo htmlspecialchars($u['email']);
                    ?>
                </td>


                <!-- ===== Role ===== -->
                <td>

                    <form method="post" class="inline-form">

                        <select name="new_role">

                            <option
                                value="user"
                                <?php
                                echo $u['role'] === 'user'
                                    ? 'selected'
                                    : '';
                                ?>
                            >
                                User
                            </option>

                            <option
                                value="admin"
                                <?php
                                echo $u['role'] === 'admin'
                                    ? 'selected'
                                    : '';
                                ?>
                            >
                                Admin
                            </option>

                        </select>

                        <button
                            type="submit"
                            name="change_role_user_id"
                            value="<?php echo $u['id']; ?>"
                            class="btn-icon"
                            title="บันทึกสิทธิ์"
                        >
                            💾
                        </button>

                    </form>

                </td>


                <!-- ===== สถานะ ===== -->
                <td>

                    <span
                        class="status-pill status-<?php echo $status; ?>"
                    >

                        <?php
                        echo $status === 'active'
                            ? 'ใช้งานได้'
                            : 'ถูกล็อก';
                        ?>

                    </span>

                </td>


                <!-- ===== จัดการบัญชี ===== -->
                <td class="actions-cell">

                    <form method="post" class="inline-form">

                        <!-- ล็อก / ปลดล็อก -->
                        <button
                            type="submit"
                            name="toggle_lock_user_id"
                            value="<?php echo $u['id']; ?>"
                            class="btn btn-outline"
                        >
                            <?php
                            echo $status === 'active'
                                ? '🔒 ล็อกบัญชี'
                                : '🔓 ปลดล็อก';
                            ?>
                        </button>


                        <!-- รีเซ็ตรหัสผ่าน -->
                        <button
                            type="submit"
                            name="reset_password_user_id"
                            value="<?php echo $u['id']; ?>"
                            class="btn btn-outline"
                        >
                            รีเซ็ตรหัสผ่าน
                        </button>


                        <!-- ลบบัญชี -->
                        <button
                            type="submit"
                            name="delete_user_id"
                            value="<?php echo $u['id']; ?>"
                            class="btn btn-danger"
                            onclick="return confirm('ยืนยันการลบบัญชีนี้?');"
                        >
                            🗑️ ลบบัญชี
                        </button>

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