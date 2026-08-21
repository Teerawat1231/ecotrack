<?php
// ===== EcoTrack AI — สถิติการใช้งานระบบ (Admin) =====
require_once __DIR__ . '/includes/admin_guard.php';

$all_usage_rows = db_load_usage();
$admin_chart_json = json_encode(build_chart_data($all_usage_rows));

$page_title = 'สถิติการใช้งานระบบ | EcoTrack AI';
$active_admin = 'stats';
include 'includes/admin_top.php';
?>

<section class="card">
    <h3>📊 สถิติการใช้งานระบบโดยรวม</h3>
    <div class="chart-tabs">
        <button class="chart-tab active" data-range="day">รายวัน</button>
        <button class="chart-tab" data-range="week">รายสัปดาห์</button>
        <button class="chart-tab" data-range="month">รายเดือน</button>
    </div>
    <div class="bar-chart" id="adminChart"></div>
    <p class="muted" style="margin-top:12px;">ข้อมูลรวมการใช้พลังงานของผู้ใช้งานทั้งหมดในระบบ (หน่วย kWh) ใช้สำหรับวิเคราะห์แนวโน้มการใช้ไฟฟ้าภาพรวม</p>
</section>

<?php
$admin_chart_json_for_page = $admin_chart_json;
include 'includes/admin_bottom.php';
?>
