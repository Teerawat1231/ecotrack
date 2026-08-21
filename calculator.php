<?php
// ===== EcoTrack AI — คำนวณไฟฟ้า =====
$page_title = 'คำนวณไฟฟ้า | EcoTrack AI';
$active_page = 'calculator';
include 'includes/head.php';
include 'includes/nav.php';
require_once __DIR__ . '/includes/db.php';

$rate_per_kwh = 4.18;
$co2_per_kwh  = 0.4999;

$appliances = [
    ""                 => ["label" => "เลือกเครื่องใช้ไฟฟ้า", "watt" => 0],
    "แอร์ 12000 BTU"    => ["label" => "แอร์ 12,000 BTU", "watt" => 1200],
    "ตู้เย็น"           => ["label" => "ตู้เย็น", "watt" => 150],
    "เครื่องซักผ้า"     => ["label" => "เครื่องซักผ้า", "watt" => 500],
    "ทีวี LED 43 นิ้ว"  => ["label" => "ทีวี LED 43 นิ้ว", "watt" => 80],
    "พัดลม"             => ["label" => "พัดลม", "watt" => 60],
    "หม้อหุงข้าว"       => ["label" => "หม้อหุงข้าว", "watt" => 700],
    "ไมโครเวฟ"          => ["label" => "ไมโครเวฟ", "watt" => 1000],
    "คอมพิวเตอร์"       => ["label" => "คอมพิวเตอร์ตั้งโต๊ะ", "watt" => 250],
];

$kwh_used   = 0.0;
$cost_baht  = 0.0;
$co2_kg     = 0.0;
$selected_device = "";
$watt  = "";
$hours = "";
$days  = "";
$calculated = false;
$saved_to_history = false;

$me = !empty($_SESSION['auth_user']) ? auth_current_user() : null;

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["calculate"])) {
    $selected_device = $_POST["device"] ?? "";
    $watt  = floatval($_POST["watt"]  ?? 0);
    $hours = floatval($_POST["hours"] ?? 0);
    $days  = floatval($_POST["days"]  ?? 0);

    if ($watt > 0 && $hours > 0 && $days > 0) {
        $kwh_used  = ($watt * $hours * $days) / 1000;
        $cost_baht = $kwh_used * $rate_per_kwh;
        $co2_kg    = $kwh_used * $co2_per_kwh;
        $calculated = true;

        // สมาชิกที่ล็อกอินอยู่ — บันทึกผลคำนวณลงประวัติการใช้งานจริงทันที
        if ($me) {
            $deviceLabel = $appliances[$selected_device]['label'] ?? null;
            if (!$deviceLabel || $selected_device === '') {
                $deviceLabel = 'เครื่องใช้ไฟฟ้า (กำหนดเอง)';
            }
            db_add_usage($me['id'], $deviceLabel, $watt, $hours, $days, $kwh_used, $cost_baht, $co2_kg);
            $saved_to_history = true;
        }
    }
}

function fmt($n) {
    return number_format($n, 2);
}
?>

    <div class="page-header">
        <span class="hero-badge">คำนวณไฟฟ้า</span>
        <h1>คำนวณการใช้ไฟฟ้าและค่า CO₂</h1>
        <p>กรอกข้อมูลเครื่องใช้ไฟฟ้า ระบบจะคำนวณหน่วยไฟฟ้า ค่าไฟโดยประมาณ และปริมาณ CO₂ ให้ทันที</p>
    </div>
</section>

<main class="landing-main">

    <section class="section grid-3">

        <!-- คำนวณการใช้ไฟฟ้า -->
        <div class="card calc-card">
            <h3>🧮 คำนวณการใช้ไฟฟ้า</h3>
            <form method="post" action="calculator.php">
                <label for="device">เลือกเครื่องใช้ไฟฟ้า</label>
                <select name="device" id="device" onchange="autofillWatt(this)">
                    <?php foreach ($appliances as $key => $info): ?>
                        <option value="<?php echo htmlspecialchars($key); ?>"
                            data-watt="<?php echo (int)$info['watt']; ?>"
                            <?php echo ($selected_device === $key) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($info['label']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <div class="field-row">
                    <div>
                        <label for="watt">กำลังไฟ (วัตต์)</label>
                        <input type="number" step="1" min="0" id="watt" name="watt" value="<?php echo htmlspecialchars($watt); ?>" placeholder="0">
                    </div>
                    <div>
                        <label for="hours">ชั่วโมงที่ใช้ต่อวัน</label>
                        <input type="number" step="0.1" min="0" id="hours" name="hours" value="<?php echo htmlspecialchars($hours); ?>" placeholder="0">
                    </div>
                    <div>
                        <label for="days">จำนวนวัน</label>
                        <input type="number" step="1" min="0" id="days" name="days" value="<?php echo htmlspecialchars($days); ?>" placeholder="0">
                    </div>
                </div>

                <button type="button" class="btn btn-link">+ เพิ่มเครื่องใช้ไฟฟ้า</button>
                <button type="submit" name="calculate" value="1" class="btn btn-dark btn-block">คำนวณ</button>
            </form>
            <p class="note">*อัตราค่าไฟและ CO₂ อ้างอิงค่าเฉลี่ยประเทศไทย</p>
        </div>

        <!-- ผลการคำนวณ -->
        <div class="card">
            <h3>📋 ผลการคำนวณ</h3>
            <div class="result-grid">
                <div class="result-box">
                    <span class="result-icon">⚡</span>
                    <span class="result-value"><?php echo fmt($kwh_used); ?></span>
                    <span class="result-unit">kWh</span>
                </div>
                <div class="result-box">
                    <span class="result-icon">💰</span>
                    <span class="result-value"><?php echo fmt($cost_baht); ?></span>
                    <span class="result-unit">บาท</span>
                </div>
                <div class="result-box">
                    <span class="result-icon">🌫️</span>
                    <span class="result-value"><?php echo fmt($co2_kg); ?></span>
                    <span class="result-unit">kgCO₂</span>
                </div>
                <div class="result-box">
                    <span class="result-icon">📈</span>
                    <span class="result-value"><?php echo $calculated ? '+100' : '0'; ?>%</span>
                    <span class="result-unit">เทียบเมื่อวาน</span>
                </div>
            </div>
            <a href="account.php" class="btn btn-green btn-block">ดูประวัติการใช้ทั้งหมด ›</a>
            <?php if ($saved_to_history): ?>
                <p class="note">✅ บันทึกผลคำนวณนี้ลงในประวัติการใช้งานของคุณแล้ว</p>
            <?php elseif ($calculated && !$me): ?>
                <p class="note">ℹ️ <a href="login.php" class="auth-link">เข้าสู่ระบบ</a> เพื่อบันทึกผลคำนวณนี้ลงในประวัติการใช้งานของคุณ</p>
            <?php endif; ?>
        </div>

        <!-- แนะนำการประหยัดไฟ -->
        <div class="card">
            <h3>💡 แนะนำการประหยัดไฟ</h3>
            <ul class="tip-list">
                <li><span>❄️</span> ปิดเครื่องใช้ไฟฟ้าเมื่อไม่ได้ใช้งาน</li>
                <li><span>🔌</span> ถอดปลั๊กอุปกรณ์ที่มีไฟ Standby</li>
                <li><span>🌡️</span> ตั้งอุณหภูมิแอร์ที่ 26–27°C ประหยัดไฟ 10–22%</li>
                <li><span>🏷️</span> เลือกใช้เครื่องใช้ไฟฟ้าเบอร์ 5</li>
                <li><span>🔋</span> ถอดปลั๊กเครื่องชาร์จเมื่อแบตเตอรี่เต็ม</li>
            </ul>
            <a href="tips.php" class="btn btn-outline btn-block">ดูคำแนะนำทั้งหมด</a>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
