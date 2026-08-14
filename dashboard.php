<?php
session_start();

/* ============================================================
   EcoTrack AI — หน้าแรกตามสิทธิ์ผู้ใช้งาน (Guest / User / Admin)
   หมายเหตุ: ระบบยังไม่มีฐานข้อมูลจริง จึงจำลองข้อมูลด้วย $_SESSION
   เพื่อสาธิตการทำงานของแต่ละสิทธิ์ — เมื่อมีระบบ login/DB จริง
   ค่อยเปลี่ยนไปดึงข้อมูลจากฐานข้อมูลแทน
   ============================================================ */

// ----- ปุ่มสลับสิทธิ์ (โหมดทดสอบ ใช้แทนระบบ login จริงชั่วคราว) -----
if (isset($_GET['role']) && in_array($_GET['role'], ['guest', 'user', 'admin'])) {
    $_SESSION['role'] = $_GET['role'];
}
$role = $_SESSION['role'] ?? 'guest';

// ----- ข้อมูลจำลอง (mock data) -----
if (!isset($_SESSION['history'])) {
    $_SESSION['history'] = [
        ['id' => 1, 'date' => '20 ก.ค. 2569', 'device' => 'แอร์ 12,000 BTU', 'kwh' => 8.64, 'cost' => 36.12, 'co2' => 4.32],
        ['id' => 2, 'date' => '19 ก.ค. 2569', 'device' => 'ตู้เย็น', 'kwh' => 3.60, 'cost' => 15.05, 'co2' => 1.80],
        ['id' => 3, 'date' => '18 ก.ค. 2569', 'device' => 'เครื่องซักผ้า', 'kwh' => 1.00, 'cost' => 4.18, 'co2' => 0.50],
    ];
}
if (!isset($_SESSION['my_appliances'])) {
    $_SESSION['my_appliances'] = [
        ['id' => 1, 'name' => 'แอร์ห้องนอน', 'watt' => 1200],
        ['id' => 2, 'name' => 'ตู้เย็นครัว', 'watt' => 150],
    ];
}
if (!isset($_SESSION['auto_delete_days'])) {
    $_SESSION['auto_delete_days'] = 30;
}
if (!isset($_SESSION['users'])) {
    $_SESSION['users'] = [
        ['id' => 1, 'name' => 'สมชาย ใจดี',  'email' => 'somchai@example.com', 'role' => 'user', 'status' => 'active'],
        ['id' => 2, 'name' => 'สมหญิง รักไทย', 'email' => 'somying@example.com', 'role' => 'user', 'status' => 'active'],
        ['id' => 3, 'name' => 'ผู้ดูแลระบบ',   'email' => 'admin@ecotrackai.com', 'role' => 'admin', 'status' => 'active'],
    ];
}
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
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // User: ลบประวัติรายการเดียว
    if (isset($_POST['delete_history_id']) && $role === 'user') {
        $id = (int)$_POST['delete_history_id'];
        $_SESSION['history'] = array_values(array_filter($_SESSION['history'], fn($h) => $h['id'] != $id));
        $flash = "ลบประวัติรายการที่เลือกเรียบร้อยแล้ว";
    }

    // User: ตั้งค่าลบประวัติอัตโนมัติ
    if (isset($_POST['auto_delete_days']) && $role === 'user') {
        $_SESSION['auto_delete_days'] = (int)$_POST['auto_delete_days'];
        $flash = "บันทึกการตั้งค่าลบประวัติอัตโนมัติทุก {$_SESSION['auto_delete_days']} วันแล้ว";
    }

    // User: แก้ไขเครื่องใช้ไฟฟ้าที่บันทึกไว้
    if (isset($_POST['edit_appliance_id']) && $role === 'user') {
        $id = (int)$_POST['edit_appliance_id'];
        foreach ($_SESSION['my_appliances'] as &$a) {
            if ($a['id'] == $id) {
                $a['name'] = htmlspecialchars($_POST['appliance_name']);
                $a['watt'] = (int)$_POST['appliance_watt'];
            }
        }
        unset($a);
        $flash = "แก้ไขข้อมูลเครื่องใช้ไฟฟ้าเรียบร้อยแล้ว";
    }

    // User: เปลี่ยนรหัสผ่าน (mock: รหัสเดิมที่ถูกต้องคือ "1234")
    if (isset($_POST['change_password']) && $role === 'user') {
        $old = $_POST['old_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        if ($old !== '1234') {
            $flash = "❌ รหัสผ่านเดิมไม่ถูกต้อง";
        } elseif ($new === '' || $new !== $confirm) {
            $flash = "❌ รหัสผ่านใหม่และการยืนยันไม่ตรงกัน";
        } else {
            $flash = "✅ เปลี่ยนรหัสผ่านสำเร็จ";
        }
    }

    // Admin: เปลี่ยนสิทธิ์ผู้ใช้งาน
    if (isset($_POST['change_role_user_id']) && $role === 'admin') {
        $id = (int)$_POST['change_role_user_id'];
        foreach ($_SESSION['users'] as &$u) {
            if ($u['id'] == $id) $u['role'] = $_POST['new_role'];
        }
        unset($u);
        $flash = "เปลี่ยนสิทธิ์ผู้ใช้งานเรียบร้อยแล้ว";
    }

    // Admin: ล็อก/ปลดล็อกบัญชีผู้ใช้งาน
    if (isset($_POST['toggle_lock_user_id']) && $role === 'admin') {
        $id = (int)$_POST['toggle_lock_user_id'];
        foreach ($_SESSION['users'] as &$u) {
            if ($u['id'] == $id) {
                $u['status'] = ($u['status'] ?? 'active') === 'active' ? 'locked' : 'active';
                $flash = $u['status'] === 'locked' ? "ล็อกบัญชีผู้ใช้งานเรียบร้อยแล้ว" : "ปลดล็อกบัญชีผู้ใช้งานเรียบร้อยแล้ว";
            }
        }
        unset($u);
    }

    // Admin: รีเซ็ตรหัสผ่านผู้ใช้งาน
    if (isset($_POST['reset_password_user_id']) && $role === 'admin') {
        $flash = "รีเซ็ตรหัสผ่านให้ผู้ใช้งานเรียบร้อยแล้ว (ระบบได้ส่งรหัสผ่านชั่วคราวทางอีเมล)";
    }

    // Admin: ลบบัญชีผู้ใช้งาน
    if (isset($_POST['delete_user_id']) && $role === 'admin') {
        $id = (int)$_POST['delete_user_id'];
        $_SESSION['users'] = array_values(array_filter($_SESSION['users'], fn($u) => $u['id'] != $id));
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

// สรุปสถิติสำหรับ Admin (คำนวณจากข้อมูลจำลอง)
$total_users   = count($_SESSION['users']);
$total_kwh_all = array_sum(array_column($_SESSION['history'], 'kwh')) * 18; // จำลองยอดรวมทั้งระบบ
$total_co2_all = round($total_kwh_all * $_SESSION['co2_factor'], 2);
$active_today  = max(1, intdiv($total_users, 2));

$role_labels = [
    'guest' => ['name' => 'Guest (ผู้ใช้งานทั่วไป)', 'badge' => 'badge-guest'],
    'user'  => ['name' => 'User (สมาชิก)',          'badge' => 'badge-user'],
    'admin' => ['name' => 'Admin (ผู้ดูแลระบบ)',      'badge' => 'badge-admin'],
];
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
        <a href="dashboard.php" class="active">📊 แดชบอร์ดผู้ใช้งาน</a>
    </nav>
    <div class="header-actions">
        <span class="role-badge <?php echo $role_labels[$role]['badge']; ?>">
            <?php echo $role_labels[$role]['name']; ?>
        </span>
    </div>
</header>

<!-- ===== แถบสลับสิทธิ์ (โหมดทดสอบ ใช้ก่อนมีระบบ login จริง) ===== -->
<div class="role-switch-bar">
    <span>🧪 โหมดทดสอบ — สลับดูหน้าตามสิทธิ์ผู้ใช้งาน (จะใช้ระบบ login จริงแทนในภายหลัง):</span>
    <div class="role-switch-buttons">
        <a href="?role=guest" class="btn <?php echo $role === 'guest' ? 'btn-dark' : 'btn-outline'; ?>">Guest</a>
        <a href="?role=user"  class="btn <?php echo $role === 'user'  ? 'btn-dark' : 'btn-outline'; ?>">User</a>
        <a href="?role=admin" class="btn <?php echo $role === 'admin' ? 'btn-dark' : 'btn-outline'; ?>">Admin</a>
    </div>
</div>

<?php if ($flash): ?>
<div class="flash-msg"><?php echo $flash; ?></div>
<?php endif; ?>

<div class="layout">
    <aside class="sidebar role-sidebar">
    <?php if ($role === 'guest'): ?>
        <p class="sidebar-title">เมนู Guest</p>
        <ul class="sidebar-menu">
            <li class="active"><a href="#calc">🧮 คำนวณการใช้ไฟฟ้า</a></li>
            <li><a href="#history-locked">🔒 ประวัติการใช้งาน</a></li>
        </ul>
        <div class="sidebar-card">
            <p class="sidebar-card-title">สมัครสมาชิกฟรี เพื่อรับสิทธิ์เพิ่ม</p>
            <ul class="check-list">
                <li>✔ บันทึกและดูประวัติย้อนหลัง</li>
                <li>✔ ดูกราฟสถิติรายวัน/สัปดาห์/เดือน</li>
                <li>✔ รับคำแนะนำเฉพาะบุคคล</li>
            </ul>
            <a href="register.php" class="btn btn-dark btn-block">สมัครสมาชิก</a>
            <a href="login.php" class="btn btn-outline btn-block">เข้าสู่ระบบ</a>
        </div>
    <?php elseif ($role === 'user'): ?>
        <p class="sidebar-title">เมนูสมาชิก (User)</p>
        <ul class="sidebar-menu">
            <li class="active"><a href="#summary">📊 ภาพรวมของฉัน</a></li>
            <li><a href="#history">🕒 ประวัติการใช้งาน</a></li>
            <li><a href="#chart">📈 กราฟสถิติ</a></li>
            <li><a href="#auto-delete">🗑️ ลบประวัติอัตโนมัติ</a></li>
            <li><a href="#edit-appliances">🔌 เครื่องใช้ไฟฟ้าของฉัน</a></li>
            <li><a href="#change-password">🔑 เปลี่ยนรหัสผ่าน</a></li>
        </ul>
    <?php else: /* admin */ ?>
        <p class="sidebar-title">แผงควบคุมผู้ดูแลระบบ</p>
        <ul class="sidebar-menu">
            <li class="active"><a href="#overview">📊 ภาพรวมระบบ</a></li>
            <li><a href="#manage-users">👥 จัดการผู้ใช้งาน</a></li>
            <li><a href="#manage-appliances">🔌 ฐานข้อมูลเครื่องใช้ไฟฟ้า</a></li>
            <li><a href="#manage-rates">💰 อัตราค่าไฟ &amp; CO₂</a></li>
            <li><a href="#manage-tips">💡 คำแนะนำประหยัดพลังงาน</a></li>
            <li><a href="#stats">📈 สถิติการใช้งานระบบ</a></li>
        </ul>
    <?php endif; ?>
    </aside>

    <main class="main-content dash-main">

<?php if ($role === 'guest'): ?>

    <!-- ================= GUEST ================= -->
    <section class="card" id="calc-permissions">
        <h3>สิทธิ์การใช้งานของคุณ</h3>
        <ul class="perm-list">
            <li class="ok">✔ ใช้งานเครื่องคำนวณการใช้ไฟฟ้าได้ตามปกติ</li>
            <li class="no">✘ ไม่สามารถดูหรือบันทึกประวัติย้อนหลังได้</li>
        </ul>
    </section>

    <section class="grid-2" id="calc">
        <div class="card">
            <h3>🧮 คำนวณการใช้ไฟฟ้า</h3>
            <p class="muted">ทดลองคำนวณได้ทันที โดยไม่ต้องสมัครสมาชิก</p>
            <a href="index.php#calculator" class="btn btn-dark btn-block">ไปที่เครื่องคำนวณ</a>
        </div>

        <div class="card locked-card" id="history-locked">
            <h3>📊 ประวัติการใช้งาน</h3>
            <div class="locked-overlay">
                <span class="lock-icon">🔒</span>
                <p>สมัครสมาชิกหรือเข้าสู่ระบบ เพื่อบันทึกและดูประวัติการใช้ไฟฟ้าย้อนหลัง</p>
                <div class="hero-actions">
                    <a href="login.php" class="btn btn-dark">เข้าสู่ระบบ</a>
                    <a href="register.php" class="btn btn-outline">สมัครสมาชิก</a>
                </div>
            </div>
        </div>
    </section>

<?php elseif ($role === 'user'): ?>

    <!-- ================= USER ================= -->
    <section class="welcome-banner" id="summary">
        <div>
            <h2>สวัสดี, คุณสมชาย 👋</h2>
            <p>นี่คือภาพรวมการใช้ไฟฟ้าและประวัติของคุณ</p>
        </div>
    </section>

    <section class="grid-3">
        <div class="result-box big"><span class="result-icon">⚡</span><span class="result-value"><?php echo array_sum(array_column($_SESSION['history'], 'kwh')); ?></span><span class="result-unit">kWh สัปดาห์นี้</span></div>
        <div class="result-box big"><span class="result-icon">💰</span><span class="result-value"><?php echo number_format(array_sum(array_column($_SESSION['history'], 'cost')), 2); ?></span><span class="result-unit">บาท สัปดาห์นี้</span></div>
        <div class="result-box big"><span class="result-icon">🌫️</span><span class="result-value"><?php echo number_format(array_sum(array_column($_SESSION['history'], 'co2')), 2); ?></span><span class="result-unit">kgCO₂ สัปดาห์นี้</span></div>
    </section>

    <section class="card" id="history">
        <h3>📊 ประวัติการใช้งาน</h3>
        <table class="data-table">
            <thead><tr><th>วันที่</th><th>เครื่องใช้ไฟฟ้า</th><th>หน่วย (kWh)</th><th>ค่าไฟ (บาท)</th><th>CO₂ (kg)</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($_SESSION['history'] as $h): ?>
                <tr>
                    <td><?php echo $h['date']; ?></td>
                    <td><?php echo $h['device']; ?></td>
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
            <?php if (!$_SESSION['history']): ?>
                <tr><td colspan="6" class="muted">ไม่มีประวัติการใช้งาน</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </section>

    <section class="card" id="chart">
        <h3>📈 กราฟและสถิติการใช้พลังงาน</h3>
        <div class="chart-tabs">
            <button class="chart-tab active" data-range="day">รายวัน</button>
            <button class="chart-tab" data-range="week">รายสัปดาห์</button>
            <button class="chart-tab" data-range="month">รายเดือน</button>
        </div>
        <div class="bar-chart" id="usageChart">
            <!-- แท่งกราฟถูกสร้างด้วย JS จากข้อมูลตัวอย่าง -->
        </div>
    </section>

    <section class="grid-2">
        <div class="card" id="auto-delete">
            <h3>🗑️ ลบประวัติอัตโนมัติ</h3>
            <p class="muted">ตั้งค่าให้ระบบลบประวัติการใช้งานที่เก่ากว่าที่กำหนดโดยอัตโนมัติ</p>
            <form method="post" class="radio-form">
                <?php foreach ([3, 7, 15, 30] as $d): ?>
                <label class="radio-pill">
                    <input type="radio" name="auto_delete_days" value="<?php echo $d; ?>" <?php echo $_SESSION['auto_delete_days'] == $d ? 'checked' : ''; ?>>
                    ทุก <?php echo $d; ?> วัน
                </label>
                <?php endforeach; ?>
                <button type="submit" class="btn btn-dark">บันทึกการตั้งค่า</button>
            </form>
        </div>

        <div class="card" id="change-password">
            <h3>🔑 เปลี่ยนรหัสผ่าน</h3>
            <form method="post" class="stacked-form">
                <label>รหัสผ่านเดิม</label>
                <input type="password" name="old_password" placeholder="กรอกรหัสผ่านเดิม (ตัวอย่าง: 1234)" required>
                <label>รหัสผ่านใหม่</label>
                <input type="password" name="new_password" placeholder="กรอกรหัสผ่านใหม่" required>
                <label>ยืนยันรหัสผ่านใหม่</label>
                <input type="password" name="confirm_password" placeholder="ยืนยันรหัสผ่านใหม่" required>
                <button type="submit" name="change_password" value="1" class="btn btn-dark btn-block">เปลี่ยนรหัสผ่าน</button>
            </form>
        </div>
    </section>

    <section class="card" id="edit-appliances">
        <h3>🔌 แก้ไขเครื่องใช้ไฟฟ้าที่บันทึกไว้</h3>
        <table class="data-table">
            <thead><tr><th>ชื่ออุปกรณ์</th><th>กำลังไฟ (วัตต์)</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($_SESSION['my_appliances'] as $a): ?>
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

<?php elseif ($role === 'admin'): ?>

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
            <?php foreach ($_SESSION['users'] as $u): $status = $u['status'] ?? 'active'; ?>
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

<?php endif; ?>

    </main>
</div>

<p class="copyright">© <?php echo date('Y'); ?> EcoTrack AI. All rights reserved.</p>

<script>
const chartData = {
    day:   [4, 6, 5, 8, 7, 9, 6],
    week:  [32, 41, 38, 45, 50, 47, 39],
    month: [210, 198, 230, 245, 260, 255, 240, 233, 248, 250, 260, 270],
};
function renderChart(containerId, range) {
    const el = document.getElementById(containerId);
    if (!el) return;
    const data = chartData[range];
    const max = Math.max(...data);
    el.innerHTML = data.map(v => {
        const h = Math.max(6, Math.round((v / max) * 100));
        return `<div class="bar" style="height:${h}%;" title="${v}"><span>${v}</span></div>`;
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
