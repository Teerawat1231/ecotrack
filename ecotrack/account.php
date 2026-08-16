<?php
// ===== EcoTrack AI — ภาพรวมของฉัน =====
require_once __DIR__ . '/includes/member_guard.php';

$my_history = db_get_usage_for_user($current_user['id'], $current_user['auto_delete_days'] ?? 30);

$weekAgo  = strtotime('-7 days');
$weekRows = array_filter($my_history, fn($h) => strtotime($h['created_at']) >= $weekAgo);
$weekKwh  = array_sum(array_column($weekRows, 'kwh'));
$weekCost = array_sum(array_column($weekRows, 'cost'));
$weekCo2  = array_sum(array_column($weekRows, 'co2'));

$page_title = 'ภาพรวมของฉัน | EcoTrack AI';
$active_member = 'account';
include 'includes/member_top.php';
?>

<section class="welcome-banner" id="summary">
    <img src="<?php echo htmlspecialchars(!empty($current_user['profile_image']) ? $current_user['profile_image'] : 'assets/logo.png'); ?>" alt="" class="welcome-avatar" onerror="this.onerror=null;this.src='assets/logo.png';">
    <div>
        <h2>สวัสดี, <?php echo htmlspecialchars($current_user['name']); ?> 👋</h2>
        <p>นี่คือภาพรวมการใช้ไฟฟ้าและประวัติของคุณ</p>
    </div>
</section>

<section class="grid-3">
    <div class="result-box big"><span class="result-icon">⚡</span><span class="result-value"><?php echo number_format($weekKwh, 2); ?></span><span class="result-unit">kWh สัปดาห์นี้</span></div>
    <div class="result-box big"><span class="result-icon">💰</span><span class="result-value"><?php echo number_format($weekCost, 2); ?></span><span class="result-unit">บาท สัปดาห์นี้</span></div>
    <div class="result-box big"><span class="result-icon">🌫️</span><span class="result-value"><?php echo number_format($weekCo2, 2); ?></span><span class="result-unit">kgCO₂ สัปดาห์นี้</span></div>
</section>

<section class="grid-4 features" style="margin-top:24px;">
    <a href="history.php" class="feature" style="text-decoration:none;">
        <span class="feature-icon">🕒</span>
        <h4>ประวัติการใช้งาน</h4>
        <p><?php echo count($my_history); ?> รายการที่บันทึกไว้</p>
    </a>
    <a href="stats.php" class="feature" style="text-decoration:none;">
        <span class="feature-icon">📈</span>
        <h4>กราฟสถิติ</h4>
        <p>ดูแนวโน้มรายวัน/สัปดาห์/เดือน</p>
    </a>
    <a href="my-appliances.php" class="feature" style="text-decoration:none;">
        <span class="feature-icon">🔌</span>
        <h4>เครื่องใช้ไฟฟ้าของฉัน</h4>
        <p>แก้ไขอุปกรณ์ที่บันทึกไว้</p>
    </a>
    <a href="auto-delete.php" class="feature" style="text-decoration:none;">
        <span class="feature-icon">🗑️</span>
        <h4>ลบประวัติอัตโนมัติ</h4>
        <p>ตั้งค่าทุก <?php echo $current_user['auto_delete_days'] ?? 30; ?> วัน</p>
    </a>
</section>

<section class="card" style="margin-top:24px;">
    <h3>🧮 คำนวณการใช้ไฟฟ้าเพิ่ม</h3>
    <p class="muted">ทุกครั้งที่คำนวณที่หน้าคำนวณไฟฟ้า ผลลัพธ์จะถูกบันทึกมาที่ประวัติของคุณโดยอัตโนมัติ</p>
    <a href="calculator.php" class="btn btn-dark btn-block">ไปที่เครื่องคำนวณ</a>
</section>

<?php include 'includes/member_bottom.php'; ?>
