<?php
// ===== EcoTrack AI — กราฟสถิติ =====
require_once __DIR__ . '/includes/member_guard.php';

$my_history = db_get_usage_for_user($current_user['id'], $current_user['auto_delete_days'] ?? 30);

$chart_json = json_encode(build_chart_data($my_history));

$page_title = 'กราฟสถิติ | EcoTrack AI';
$active_member = 'stats';
include 'includes/member_top.php';
?>

<section class="card">
    <h3>📈 กราฟและสถิติการใช้พลังงาน</h3>
    <div class="chart-tabs">
        <button class="chart-tab active" data-range="day">รายวัน</button>
        <button class="chart-tab" data-range="week">รายสัปดาห์</button>
        <button class="chart-tab" data-range="month">รายเดือน</button>
    </div>
    <div class="bar-chart" id="usageChart"></div>
    <p class="muted" style="margin-top:12px;">ข้อมูลคำนวณจากประวัติการใช้ไฟฟ้าจริงของคุณ (หน่วย kWh)</p>
</section>

<script>
const chartDataUser = <?php echo $chart_json; ?>;
function renderChart(containerId, range) {
    const el = document.getElementById(containerId);
    if (!el) return;
    const data = chartDataUser[range];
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
        renderChart(tabs.nextElementSibling.id, e.target.dataset.range);
    });
});
</script>

<?php include 'includes/member_bottom.php'; ?>
