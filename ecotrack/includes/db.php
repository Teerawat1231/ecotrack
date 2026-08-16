<?php
// ===== EcoTrack AI — includes/db.php =====
// เก็บบัญชีผู้ใช้งานแบบถาวรด้วยไฟล์ JSON (แทนฐานข้อมูล MySQL ไปก่อน)
// เพื่อให้ระบบ login / สมัครสมาชิก / เปลี่ยนรหัสผ่าน / รูปโปรไฟล์ ใช้งานได้จริง
// และข้อมูลไม่หายเมื่อปิดเบราว์เซอร์ (ต่างจาก session อย่างเดียว)
//
// หมายเหตุ: โฟลเดอร์ /data และ /assets/uploads ต้องเขียนไฟล์ได้
// (บน XAMPP ปกติเขียนได้อยู่แล้ว ถ้าเขียนไม่ได้ให้ตั้งสิทธิ์โฟลเดอร์เป็น 755/777)

define('DB_USERS_FILE', __DIR__ . '/../data/users.json');

function db_ensure_seeded() {
    if (file_exists(DB_USERS_FILE)) return;

    $seed = [
        [
            'id' => 1,
            'name' => 'ผู้ดูแลระบบ',
            'email' => 'admin@ecotrackai.com',
            'password_hash' => password_hash('admin1234', PASSWORD_DEFAULT),
            'role' => 'admin',
            'status' => 'active',
            'profile_image' => null,
            'auto_delete_days' => 30,
            'created_at' => date('Y-m-d'),
        ],
        [
            'id' => 2,
            'name' => 'สมชาย ใจดี',
            'email' => 'user@ecotrackai.com',
            'password_hash' => password_hash('user1234', PASSWORD_DEFAULT),
            'role' => 'user',
            'status' => 'active',
            'profile_image' => null,
            'auto_delete_days' => 30,
            'created_at' => date('Y-m-d'),
        ],
    ];
    db_save_users($seed);
}

function db_load_users() {
    db_ensure_seeded();
    $json = @file_get_contents(DB_USERS_FILE);
    $data = json_decode($json, true);
    return is_array($data) ? $data : [];
}

function db_save_users($users) {
    $dir = dirname(DB_USERS_FILE);
    if (!is_dir($dir)) { @mkdir($dir, 0777, true); }
    return file_put_contents(DB_USERS_FILE, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) !== false;
}

function db_find_by_email($email) {
    $email = strtolower(trim($email));
    foreach (db_load_users() as $u) {
        if (strtolower($u['email']) === $email) return $u;
    }
    return null;
}

function db_find_by_id($id) {
    foreach (db_load_users() as $u) {
        if ((int)$u['id'] === (int)$id) return $u;
    }
    return null;
}

function db_create_user($name, $email, $password, $role = 'user') {
    $users = db_load_users();
    $newId = 1;
    foreach ($users as $u) { if ($u['id'] >= $newId) $newId = $u['id'] + 1; }

    $user = [
        'id' => $newId,
        'name' => $name,
        'email' => $email,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        'role' => $role,
        'status' => 'active',
        'profile_image' => null,
        'auto_delete_days' => 30,
        'created_at' => date('Y-m-d'),
    ];
    $users[] = $user;
    db_save_users($users);
    return $user;
}

function db_update_user($id, $fields) {
    $users = db_load_users();
    $updated = null;
    foreach ($users as &$u) {
        if ((int)$u['id'] === (int)$id) {
            $u = array_merge($u, $fields);
            $updated = $u;
        }
    }
    unset($u);
    db_save_users($users);
    return $updated;
}

function db_delete_user($id) {
    $users = db_load_users();
    $users = array_values(array_filter($users, fn($u) => (int)$u['id'] !== (int)$id));
    db_save_users($users);
}

// ซิงก์ข้อมูลใน session ให้ตรงกับไฟล์ล่าสุด (เผื่อถูกแก้จากหน้า Admin)
function auth_current_user() {
    if (empty($_SESSION['auth_user']['id'])) return null;
    $fresh = db_find_by_id($_SESSION['auth_user']['id']);
    if ($fresh) {
        unset($fresh['password_hash']);
        $_SESSION['auth_user'] = $fresh;
    }
    return $_SESSION['auth_user'] ?? null;
}

/* ================= ประวัติการใช้งาน (Usage History) ================= */
define('DB_USAGE_FILE', __DIR__ . '/../data/usage.json');

function db_load_usage() {
    if (!file_exists(DB_USAGE_FILE)) return [];
    $data = json_decode(@file_get_contents(DB_USAGE_FILE), true);
    return is_array($data) ? $data : [];
}

function db_save_usage($rows) {
    $dir = dirname(DB_USAGE_FILE);
    if (!is_dir($dir)) { @mkdir($dir, 0777, true); }
    return file_put_contents(DB_USAGE_FILE, json_encode($rows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) !== false;
}

// บันทึกผลคำนวณลงประวัติของผู้ใช้คนนั้น — เรียกจาก calculator.php ทุกครั้งที่คำนวณสำเร็จขณะล็อกอินอยู่
function db_add_usage($user_id, $device, $watt, $hours, $days, $kwh, $cost, $co2) {
    $rows = db_load_usage();
    $newId = 1;
    foreach ($rows as $r) { if ($r['id'] >= $newId) $newId = $r['id'] + 1; }
    $rows[] = [
        'id' => $newId,
        'user_id' => (int)$user_id,
        'device' => $device,
        'watt' => $watt,
        'hours' => $hours,
        'days' => $days,
        'kwh' => round($kwh, 2),
        'cost' => round($cost, 2),
        'co2' => round($co2, 2),
        'created_at' => date('Y-m-d H:i:s'),
    ];
    db_save_usage($rows);
    return $newId;
}

// ลบประวัติที่เก่ากว่าจำนวนวันที่ผู้ใช้ตั้งค่าไว้จริง (ทำงานทุกครั้งที่โหลดประวัติของผู้ใช้)
function db_purge_old_usage($user_id, $days) {
    if (!$days) return;
    $cutoff = strtotime("-{$days} days");
    $rows = db_load_usage();
    $filtered = array_values(array_filter($rows, function ($r) use ($user_id, $cutoff) {
        if ((int)$r['user_id'] !== (int)$user_id) return true; // ไม่แตะประวัติของคนอื่น
        return strtotime($r['created_at']) >= $cutoff;
    }));
    if (count($filtered) !== count($rows)) db_save_usage($filtered);
}

// ดึงประวัติของผู้ใช้คนเดียว (ใหม่สุดก่อน) พร้อมล้างประวัติเก่าตาม auto_delete_days ให้อัตโนมัติ
function db_get_usage_for_user($user_id, $auto_delete_days = null) {
    if ($auto_delete_days) db_purge_old_usage($user_id, $auto_delete_days);
    $rows = array_values(array_filter(db_load_usage(), fn($r) => (int)$r['user_id'] === (int)$user_id));
    usort($rows, fn($a, $b) => strtotime($b['created_at']) <=> strtotime($a['created_at']));
    return $rows;
}

function db_delete_usage($id, $user_id) {
    $rows = db_load_usage();
    $rows = array_values(array_filter($rows, fn($r) => !((int)$r['id'] === (int)$id && (int)$r['user_id'] === (int)$user_id)));
    db_save_usage($rows);
}

/* ================= เครื่องใช้ไฟฟ้าส่วนตัว (User Appliances) ================= */
define('DB_APPLIANCES_FILE', __DIR__ . '/../data/appliances.json');

function db_load_appliances() {
    if (!file_exists(DB_APPLIANCES_FILE)) return [];
    $data = json_decode(@file_get_contents(DB_APPLIANCES_FILE), true);
    return is_array($data) ? $data : [];
}

function db_save_appliances($rows) {
    $dir = dirname(DB_APPLIANCES_FILE);
    if (!is_dir($dir)) { @mkdir($dir, 0777, true); }
    return file_put_contents(DB_APPLIANCES_FILE, json_encode($rows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) !== false;
}

// ดึงเครื่องใช้ไฟฟ้าที่บันทึกไว้ของผู้ใช้คนนั้น — ถ้ายังไม่มีเลยจะสร้างค่าเริ่มต้นให้ 2 รายการ
function db_get_appliances_for_user($user_id) {
    $rows = array_values(array_filter(db_load_appliances(), fn($a) => (int)$a['user_id'] === (int)$user_id));
    if (empty($rows)) {
        $all = db_load_appliances();
        $newId = 1;
        foreach ($all as $a) { if ($a['id'] >= $newId) $newId = $a['id'] + 1; }
        $defaults = [
            ['id' => $newId,   'user_id' => (int)$user_id, 'name' => 'แอร์ห้องนอน', 'watt' => 1200],
            ['id' => $newId+1, 'user_id' => (int)$user_id, 'name' => 'ตู้เย็นครัว', 'watt' => 150],
        ];
        db_save_appliances(array_merge($all, $defaults));
        $rows = $defaults;
    }
    return $rows;
}

function db_update_appliance($id, $user_id, $fields) {
    $rows = db_load_appliances();
    foreach ($rows as &$a) {
        if ((int)$a['id'] === (int)$id && (int)$a['user_id'] === (int)$user_id) {
            $a = array_merge($a, $fields);
        }
    }
    unset($a);
    db_save_appliances($rows);
}

/* ================= Helpers ================= */

// แปลงวันที่เป็นรูปแบบไทยแบบย่อ เช่น "20 ก.ค. 2569"
function thai_date_short($datetime) {
    $months = ['', 'ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
    $ts = strtotime($datetime);
    return date('j', $ts) . ' ' . $months[(int)date('n', $ts)] . ' ' . (date('Y', $ts) + 543);
}

// สร้างข้อมูลกราฟรายวัน/รายสัปดาห์/รายเดือน จากประวัติการใช้ไฟฟ้า (ใช้แสดงในกราฟแท่ง)
function build_chart_data($rows) {
    $day = []; $week = []; $month = [];
    for ($i = 6; $i >= 0; $i--) { $day[date('j/n', strtotime("-$i days"))] = 0; }
    for ($i = 5; $i >= 0; $i--) { $week['สัปดาห์ ' . date('W', strtotime("-$i weeks"))] = 0; }
    for ($i = 5; $i >= 0; $i--) { $month[date('n/y', strtotime("-$i months"))] = 0; }
    foreach ($rows as $r) {
        $ts = strtotime($r['created_at']);
        $dLabel = date('j/n', $ts);
        if (isset($day[$dLabel])) $day[$dLabel] += $r['kwh'];
        $wLabel = 'สัปดาห์ ' . date('W', $ts);
        if (isset($week[$wLabel])) $week[$wLabel] += $r['kwh'];
        $mLabel = date('n/y', $ts);
        if (isset($month[$mLabel])) $month[$mLabel] += $r['kwh'];
    }
    return [
        'day'   => array_map(fn($v) => round($v, 2), array_values($day)),
        'week'  => array_map(fn($v) => round($v, 2), array_values($week)),
        'month' => array_map(fn($v) => round($v, 2), array_values($month)),
    ];
}
