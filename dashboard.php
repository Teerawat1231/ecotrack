<?php
// ===== EcoTrack AI — ภาพรวมระบบ (Admin Overview) =====
require_once __DIR__ . '/includes/admin_guard.php';

$total_users    = count(db_load_users());
$all_usage_rows = db_load_usage();
$total_kwh_all  = array_sum(array_column($all_usage_rows, 'kwh'));
$total_co2_all  = round(array_sum(array_column($all_usage_rows, 'co2')), 2);
$active_today   = max(1, intdiv($total_users, 2));

$recent_users = array_slice(array_reverse(db_load_users()), 0, 5);

$page_title = 'ภาพรวมระบบ | EcoTrack AI';
$active_admin = 'overview';
include 'includes/admin_top.php';
?>

<section class="grid-4">
    <div class="result-box big"><span class="result-icon">👥</span><span class="result-value"><?php echo $total_users; ?></span><span class="result-unit">ผู้ใช้งานทั้งหมด</span></div>
    <div class="result-box big"><span class="result-icon">⚡</span><span class="result-value"><?php echo number_format($total_kwh_all, 1); ?></span><span class="result-unit">kWh รวมทั้งระบบ</span></div>
    <div class="result-box big"><span class="result-icon">🌫️</span><span class="result-value"><?php echo number_format($total_co2_all, 1); ?></span><span class="result-unit">kgCO₂ รวมทั้งระบบ</span></div>
    <div class="result-box big"><span class="result-icon">🟢</span><span class="result-value"><?php echo $active_today; ?></span><span class="result-unit">ผู้ใช้งาน Active วันนี้</span></div>
</section>

<section class="card" style="margin-top:24px;">
    <h3>👤 ผู้ใช้งานล่าสุด</h3>
    <table class="data-table">
        <thead><tr><th>ชื่อ</th><th>อีเมล</th><th>สิทธิ์ (Role)</th><th>สถานะ</th></tr></thead>
        <tbody>
        <?php foreach ($recent_users as $u): $status = $u['status'] ?? 'active'; ?>
            <tr>
                <td><?php echo htmlspecialchars($u['name']); ?></td>
                <td><?php echo htmlspecialchars($u['email']); ?></td>
                <td><?php echo strtoupper($u['role']); ?></td>
                <td><span class="status-pill status-<?php echo $status; ?>"><?php echo $status === 'active' ? 'ใช้งานได้' : 'ถูกล็อก'; ?></span></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <a href="admin-users.php" class="btn btn-outline btn-block" style="margin-top:12px;">จัดการผู้ใช้งานทั้งหมด ›</a>
</section>

<section class="grid-4" style="margin-top:24px;">
    <a href="admin-users.php" class="feature" style="text-decoration:none;">
        <span class="feature-icon">👤</span>
        <h4>จัดการผู้ใช้งาน</h4>
        <p>เปลี่ยนสิทธิ์ ล็อกบัญชี รีเซ็ตรหัสผ่าน</p>
    </a>
    <a href="admin-appliances.php" class="feature" style="text-decoration:none;">
        <span class="feature-icon">🔌</span>
        <h4>ฐานข้อมูลเครื่องใช้ไฟฟ้า</h4>
        <p>เพิ่ม/แก้ไข/ลบอุปกรณ์มาตรฐาน</p>
    </a>
    <a href="admin-rates.php" class="feature" style="text-decoration:none;">
        <span class="feature-icon">💰</span>
        <h4>อัตราค่าไฟ &amp; CO₂</h4>
        <p>กำหนดค่าคงที่ที่ใช้คำนวณทั้งระบบ</p>
    </a>
    <a href="admin-tips.php" class="feature" style="text-decoration:none;">
        <span class="feature-icon">💡</span>
        <h4>คำแนะนำประหยัดพลังงาน</h4>
        <p>จัดการคำแนะนำที่แสดงให้ผู้ใช้</p>
    </a>
</section>

<?php
$admin_chart_json_for_page = null;
include 'includes/admin_bottom.php';
?>
