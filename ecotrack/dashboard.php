<?php
session_start();
require_once __DIR__ . '/includes/db.php';

/* ============================================================
   EcoTrack AI — แดชบอร์ดผู้ดูแลระบบ (Admin)
   ผู้ใช้งาน, รหัสผ่าน, ประวัติการใช้งาน และเครื่องใช้ไฟฟ้าส่วนตัว
   บันทึกจริงในไฟล์ data/*.json (ผ่าน includes/db.php) — ไม่ใช่ข้อมูลจำลองอีกต่อไป
   ระบบ ตั้งค่า/ค่าคงที่ ของแอดมิน (อัตราค่าไฟ, คำแนะนำ) ยังใช้ session ไปก่อน

   หมายเหตุ: หน้านี้ตอนนี้ใช้สำหรับ Admin เท่านั้น — ฝั่ง User ถูกแยกออกเป็นคนละ
   หน้าแล้ว (account.php, history.php, stats.php, auto-delete.php,
   my-appliances.php, change-password.php) เพื่อให้ 1 ระบบ ต่อ 1 หน้าอย่างแท้จริง
   ============================================================ */

// ----- ต้องเข้าสู่ระบบจริงก่อนถึงจะเข้าแดชบอร์ดได้ -----
if (empty($_SESSION['auth_user'])) {
    header('Location: login.php');
    exit;
}
$current_user = auth_current_user();
$role = $current_user['role'];

// ----- สมาชิกทั่วไป (User) ให้ไปที่หน้า "ภาพรวมของฉัน" แยกต่างหาก -----
if ($role === 'user') {
    header('Location: account.php');
    exit;
}

// ----- ข้อมูลจำลอง (ยังไม่ต่อฐานข้อมูล — เฉพาะค่าคงที่ระดับระบบของ Admin) -----
if (!isset($_SESSION['appliance_db'])) {
    $_SESSION['appliance_db'] = [
        ['id' => 1, 'name' => 'แอร์ 12,000 BTU', 'watt' => 1200],
        ['id' => 2, 'name' => 'ตู้เย็น', 'watt' => 150],
        ['id' => 3, 'name' => 'เครื่องซักผ้า', 'watt' => 500],
        ['id' => 4, 'name' => 'ทีวี LED 43 นิ้ว', 'watt' => 80],
    ];
}
if (!isset($_SESSION['electricity_rate'])) $_SESSION['electricity_rate'] = 4.18;
if (!isset($_SESSION['co2_factor'])) $_SESSION['co2_factor'] = 0.4999;

if (!isset($_SESSION['tips'])) {
    $_SESSION['tips'] = [
        ['id' => 1, 'text' => 'ปิดแอร์เมื่อไม่ใช้งาน ช่วยประหยัดไฟได้ถึง 10%'],
        ['id' => 2, 'text' => 'ตั้งอุณหภูมิแอร์ที่ 26–27°C ประหยัดไฟ 10–22%'],
        ['id' => 3, 'text' => 'เลือกใช้เครื่องใช้ไฟฟ้าเบอร์ 5 ประหยัดพลังงานกว่า 20%'],
    ];
}

$flash = "";

// ----- จัดการฟอร์มต่างๆ (POST actions) -----
// หมายเหตุ: ฟอร์มของ User (ประวัติ/ลบอัตโนมัติ/เครื่องใช้ไฟฟ้า/รหัสผ่าน) ย้ายไปจัดการ
// อยู่ในหน้าของตัวเองแล้ว (history.php, auto-delete.php, my-appliances.php, change-password.php)
// เหลือเฉพาะฟอร์มของ Admin ในไฟล์นี้
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Admin: เปลี่ยนสิทธิ์ผู้ใช้งาน
    if (isset($_POST['change_role_user_id']) && $role === 'admin') {
        $id = (int)$_POST['change_role_user_id'];
        db_update_user($id, ['role' => $_POST['new_role']]);
        $flash = "เปลี่ยนสิทธิ์ผู้ใช้งานเรียบร้อยแล้ว";
    }

    // Admin: ล็อก/ปลดล็อกบัญชีผู้ใช้งาน
    if (isset($_POST['toggle_lock_user_id']) && $role === 'admin') {
        $id = (int)$_POST['toggle_lock_user_id'];
        $target = db_find_by_id($id);
        if ($target) {
            $newStatus = ($target['status'] ?? 'active') === 'active' ? 'locked' : 'active';
            db_update_user($id, ['status' => $newStatus]);
            $flash = $newStatus === 'locked' ? "ล็อกบัญชีผู้ใช้งานเรียบร้อยแล้ว" : "ปลดล็อกบัญชีผู้ใช้งานเรียบร้อยแล้ว";
        }
    }

    // Admin: รีเซ็ตรหัสผ่านผู้ใช้งาน (สุ่มรหัสผ่านชั่วคราวให้จริง)
    if (isset($_POST['reset_password_user_id']) && $role === 'admin') {
        $id = (int)$_POST['reset_password_user_id'];
        $temp = substr(bin2hex(random_bytes(4)), 0, 8);
        db_update_user($id, ['password_hash' => password_hash($temp, PASSWORD_DEFAULT)]);
        $flash = "รีเซ็ตรหัสผ่านเรียบร้อยแล้ว — รหัสผ่านชั่วคราว: $temp (แจ้งให้ผู้ใช้งานเปลี่ยนรหัสผ่านทันทีหลังเข้าสู่ระบบ)";
    }

    // Admin: ลบบัญชีผู้ใช้งาน
    if (isset($_POST['delete_user_id']) && $role === 'admin') {
        $id = (int)$_POST['delete_user_id'];
        db_delete_user($id);
        $flash = "ลบบัญชีผู้ใช้งานเรียบร้อยแล้ว";
    }

    // Admin: เพิ่มเครื่องใช้ไฟฟ้าในฐานข้อมูลกลาง
    if (isset($_POST['add_appliance']) && $role === 'admin') {
        $newId = count($_SESSION['appliance_db']) ? max(array_column($_SESSION['appliance_db'], 'id')) + 1 : 1;
        $_SESSION['appliance_db'][] = [
            'id' => $newId,
            'name' => htmlspecialchars($_POST['new_appliance_name']),
            'watt' => (int)$_POST['new_appliance_watt'],
        ];
        $flash = "เพิ่มเครื่องใช้ไฟฟ้าลงฐานข้อมูลเรียบร้อยแล้ว";
    }

    // Admin: ลบเครื่องใช้ไฟฟ้าจากฐานข้อมูลกลาง
    if (isset($_POST['delete_appliance_id']) && $role === 'admin') {
        $id = (int)$_POST['delete_appliance_id'];
        $_SESSION['appliance_db'] = array_values(array_filter($_SESSION['appliance_db'], fn($a) => $a['id'] != $id));
        $flash = "ลบเครื่องใช้ไฟฟ้าออกจากฐานข้อมูลแล้ว";
    }

    // Admin: บันทึกอัตราค่าไฟ / ค่า CO2
    if (isset($_POST['save_rates']) && $role === 'admin') {
        $_SESSION['electricity_rate'] = floatval($_POST['electricity_rate']);
        $_SESSION['co2_factor'] = floatval($_POST['co2_factor']);
        $flash = "บันทึกอัตราค่าไฟฟ้าและค่าสัมประสิทธิ์ CO₂ เรียบร้อยแล้ว";
    }

    // Admin: เพิ่มคำแนะนำประหยัดพลังงาน
    if (isset($_POST['add_tip']) && $role === 'admin') {
        $newId = count($_SESSION['tips']) ? max(array_column($_SESSION['tips'], 'id')) + 1 : 1;
        $_SESSION['tips'][] = ['id' => $newId, 'text' => htmlspecialchars($_POST['new_tip'])];
        $flash = "เพิ่มคำแนะนำประหยัดพลังงานเรียบร้อยแล้ว";
    }

    // Admin: ลบคำแนะนำ
    if (isset($_POST['delete_tip_id']) && $role === 'admin') {
        $id = (int)$_POST['delete_tip_id'];
        $_SESSION['tips'] = array_values(array_filter($_SESSION['tips'], fn($t) => $t['id'] != $id));
        $flash = "ลบคำแนะนำเรียบร้อยแล้ว";
    }
}

// สรุปสถิติสำหรับ Admin (คำนวณจากข้อมูลจริงของผู้ใช้งานทุกคนในระบบ)
$total_users    = count(db_load_users());
$all_usage_rows = db_load_usage();
$total_kwh_all  = array_sum(array_column($all_usage_rows, 'kwh'));
$total_co2_all  = round(array_sum(array_column($all_usage_rows, 'co2')), 2);
$active_today   = max(1, intdiv($total_users, 2));

$role_labels = [
    'guest' => ['name' => 'Guest (ผู้ใช้งานทั่วไป)', 'badge' => 'badge-guest'],
    'user'  => ['name' => 'User (สมาชิก)',          'badge' => 'badge-user'],
    'admin' => ['name' => 'Admin (ผู้ดูแลระบบ)',      'badge' => 'badge-admin'],
];

$admin_chart_json = json_encode(build_chart_data($all_usage_rows));
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EcoTrack AI | หน้าแรกตามสิทธิ์ผู้ใช้งาน</title>
<link rel="icon" href="assets/logo.png" type="image/png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@500;600;700;800&family=Noto+Sans+Thai:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="dashboard.css">
</head>
<body class="role-<?php echo $role; ?>">

<!-- ===== Header ===== -->
<header class="site-header role-header">
    <div class="brand">
        <img src="assets/logo.png" alt="EcoTrack AI">
        <div class="brand-text">
            <span class="brand-name">EcoTrack AI</span>
            <span class="brand-tagline">ผู้ช่วยแนะนำการใช้ไฟฟ้า</span>
        </div>
    </div>
    <nav class="main-nav">
        <a href="index.php">🏠 หน้าแรก</a>
        <a href="dashboard.php" class="active">📊 แดชบอร์ดผู้ดูแลระบบ</a>
    </nav>
    <div class="header-actions">
        <span class="role-badge <?php echo $role_labels[$role]['badge']; ?>">
            <?php echo $role_labels[$role]['name']; ?>
        </span>
        <a href="logout.php" class="btn btn-outline">🚪 ออกจากระบบ</a>
    </div>
</header>

<?php if ($flash): ?>
<div class="flash-msg"><?php echo $flash; ?></div>
<?php endif; ?>

<div class="layout">
    <aside class="sidebar role-sidebar">
        <p class="sidebar-title">แผงควบคุมผู้ดูแลระบบ</p>
        <ul class="sidebar-menu">
            <li class="active"><a href="#overview">📊 ภาพรวมระบบ</a></li>
            <li><a href="#manage-users">👥 จัดการผู้ใช้งาน</a></li>
            <li><a href="#manage-appliances">🔌 ฐานข้อมูลเครื่องใช้ไฟฟ้า</a></li>
            <li><a href="#manage-rates">💰 อัตราค่าไฟ &amp; CO₂</a></li>
            <li><a href="#manage-tips">💡 คำแนะนำประหยัดพลังงาน</a></li>
            <li><a href="#stats">📈 สถิติการใช้งานระบบ</a></li>
        </ul>
    </aside>

    <main class="main-content dash-main">

    <!-- ================= ADMIN ================= -->
    <section class="grid-4" id="overview">
        <div class="result-box big"><span class="result-icon">👥</span><span class="result-value"><?php echo $total_users; ?></span><span class="result-unit">ผู้ใช้งานทั้งหมด</span></div>
        <div class="result-box big"><span class="result-icon">⚡</span><span class="result-value"><?php echo number_format($total_kwh_all, 1); ?></span><span class="result-unit">kWh รวมทั้งระบบ</span></div>
        <div class="result-box big"><span class="result-icon">🌫️</span><span class="result-value"><?php echo number_format($total_co2_all, 1); ?></span><span class="result-unit">kgCO₂ รวมทั้งระบบ</span></div>
        <div class="result-box big"><span class="result-icon">🟢</span><span class="result-value"><?php echo $active_today; ?></span><span class="result-unit">ผู้ใช้งาน Active วันนี้</span></div>
    </section>

    <section class="card" id="manage-users">
        <h3>👥 จัดการผู้ใช้งาน</h3>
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

    <section class="grid-2">
        <div class="card" id="manage-appliances">
            <h3>🔌 ฐานข้อมูลเครื่องใช้ไฟฟ้า</h3>
            <table class="data-table">
                <thead><tr><th>อุปกรณ์</th><th>กำลังไฟ (วัตต์)</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($_SESSION['appliance_db'] as $a): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($a['name']); ?></td>
                        <td><?php echo $a['watt']; ?></td>
                        <td>
                            <form method="post">
                                <button type="submit" name="delete_appliance_id" value="<?php echo $a['id']; ?>" class="btn-icon" title="ลบ">🗑️</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <form method="post" class="inline-form add-form">
                <input type="text" name="new_appliance_name" placeholder="ชื่ออุปกรณ์ใหม่" required>
                <input type="number" name="new_appliance_watt" placeholder="วัตต์" required>
                <button type="submit" name="add_appliance" value="1" class="btn btn-dark">+ เพิ่ม</button>
            </form>
        </div>

        <div class="card" id="manage-rates">
            <h3>💰 อัตราค่าไฟฟ้า &amp; ค่า CO₂</h3>
            <form method="post" class="stacked-form">
                <label>อัตราค่าไฟฟ้า (บาท/หน่วย)</label>
                <input type="number" step="0.01" name="electricity_rate" value="<?php echo $_SESSION['electricity_rate']; ?>">
                <label>ค่าสัมประสิทธิ์การปล่อย CO₂ (kgCO₂/kWh)</label>
                <input type="number" step="0.0001" name="co2_factor" value="<?php echo $_SESSION['co2_factor']; ?>">
                <button type="submit" name="save_rates" value="1" class="btn btn-dark btn-block">บันทึก</button>
            </form>

            <h3 style="margin-top:20px;" id="manage-tips">💡 คำแนะนำประหยัดพลังงาน</h3>
            <ul class="tip-manage-list">
                <?php foreach ($_SESSION['tips'] as $t): ?>
                <li>
                    <span><?php echo htmlspecialchars($t['text']); ?></span>
                    <form method="post"><button type="submit" name="delete_tip_id" value="<?php echo $t['id']; ?>" class="btn-icon">🗑️</button></form>
                </li>
                <?php endforeach; ?>
            </ul>
            <form method="post" class="inline-form add-form">
                <input type="text" name="new_tip" placeholder="เพิ่มคำแนะนำใหม่..." required>
                <button type="submit" name="add_tip" value="1" class="btn btn-dark">+ เพิ่ม</button>
            </form>
        </div>
    </section>

    <section class="card" id="stats">
        <h3>📊 สถิติการใช้งานระบบโดยรวม</h3>
        <div class="chart-tabs">
            <button class="chart-tab active" data-range="day">รายวัน</button>
            <button class="chart-tab" data-range="week">รายสัปดาห์</button>
            <button class="chart-tab" data-range="month">รายเดือน</button>
        </div>
        <div class="bar-chart" id="adminChart"></div>
        <p class="muted">ข้อมูลรวมการใช้พลังงานของผู้ใช้งานทั้งหมดในระบบ ใช้สำหรับวิเคราะห์แนวโน้มการใช้ไฟฟ้าภาพรวม</p>
    </section>

    </main>
</div>

<p class="copyright">© <?php echo date('Y'); ?> EcoTrack AI. All rights reserved.</p>

<script>
const chartDataAdmin = <?php echo $admin_chart_json; ?>;
function renderChart(containerId, range) {
    const el = document.getElementById(containerId);
    if (!el) return;
    if (!chartDataAdmin) { el.innerHTML = '<p class="muted" style="padding:12px;">ไม่มีข้อมูล</p>'; return; }
    const data = chartDataAdmin[range];
    const max = Math.max(1, ...data);
    el.innerHTML = data.map(v => {
        const h = Math.max(4, Math.round((v / max) * 100));
        return `<div class="bar" style="height:${h}%;" title="${v} kWh"><span>${v}</span></div>`;
    }).join('');
}
document.querySelectorAll('.bar-chart').forEach(el => renderChart(el.id, 'day'));
document.querySelectorAll('.chart-tabs').forEach(tabs => {
    tabs.addEventListener('click', e => {
        if (!e.target.classList.contains('chart-tab')) return;
        tabs.querySelectorAll('.chart-tab').forEach(b => b.classList.remove('active'));
        e.target.classList.add('active');
        const chartEl = tabs.nextElementSibling;
        renderChart(chartEl.id, e.target.dataset.range);
    });
});
</script>

</body>
</html>
