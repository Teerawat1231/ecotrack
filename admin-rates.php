<?php
// ===== EcoTrack AI — อัตราค่าไฟฟ้า & ค่า CO2 (Admin) =====
require_once __DIR__ . '/includes/admin_guard.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_rates'])) {
    $_SESSION['electricity_rate'] = floatval($_POST['electricity_rate']);
    $_SESSION['co2_factor'] = floatval($_POST['co2_factor']);
    $flash = "บันทึกอัตราค่าไฟฟ้าและค่าสัมประสิทธิ์ CO₂ เรียบร้อยแล้ว";
}

$page_title = 'อัตราค่าไฟ & CO₂ | EcoTrack AI';
$active_admin = 'rates';
include 'includes/admin_top.php';
?>

<section class="card" style="max-width:480px;">
    <h3>💰 อัตราค่าไฟฟ้า &amp; ค่า CO₂</h3>
    <p class="muted">ค่าเหล่านี้ใช้เป็นค่าคงที่ในการคำนวณค่าไฟและ CO₂ ทั่วทั้งระบบ (หน้าคำนวณไฟฟ้าของผู้ใช้ทุกคน)</p>
    <form method="post" class="stacked-form">
        <label>อัตราค่าไฟฟ้า (บาท/หน่วย)</label>
        <input type="number" step="0.01" name="electricity_rate" value="<?php echo $_SESSION['electricity_rate']; ?>">
        <label>ค่าสัมประสิทธิ์การปล่อย CO₂ (kgCO₂/kWh)</label>
        <input type="number" step="0.0001" name="co2_factor" value="<?php echo $_SESSION['co2_factor']; ?>">
        <button type="submit" name="save_rates" value="1" class="btn btn-dark btn-block">บันทึก</button>
    </form>
</section>

<?php
$admin_chart_json_for_page = null;
include 'includes/admin_bottom.php';
?>
