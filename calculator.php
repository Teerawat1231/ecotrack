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

function fmt($n) {
    return number_format($n, 2);
}

// รหัสอุปกรณ์แบบคงที่ ตามลำดับในรายการเครื่องใช้ไฟฟ้าหลัก (ไม่นับตัวเลือก "เลือกเครื่องใช้ไฟฟ้า")
function appliance_id_for($key, $appliances) {
    if ($key === '') return null;
    $i = 1;
    foreach ($appliances as $k => $info) {
        if ($k === '') continue;
        if ($k === $key) return $i;
        $i++;
    }
    return null;
}

function appliance_options_html($appliances, $selected = '') {
    $html = '';
    foreach ($appliances as $key => $info) {
        $sel = ($selected === $key) ? 'selected' : '';
        $html .= '<option value="' . htmlspecialchars($key) . '" data-watt="' . (int)$info['watt'] . '" ' . $sel . '>'
               . htmlspecialchars($info['label']) . '</option>';
    }
    return $html;
}

$total_kwh  = 0.0;
$total_cost = 0.0;
$total_co2  = 0.0;
$breakdown  = [];   // รายการที่คำนวณสำเร็จแต่ละแถว
$calculated = false;
$saved_count = 0;

$me = !empty($_SESSION['auth_user']) ? auth_current_user() : null;

// ค่าที่กรอกไว้เดิม (สำหรับแสดงกลับในฟอร์มถ้ามีแถวเดียวและคำนวณไม่ผ่าน)
$posted_devices = $_POST['device'] ?? [''];
$posted_watts   = $_POST['watt']   ?? [''];
$posted_hours   = $_POST['hours']  ?? [''];
$posted_days    = $_POST['days']   ?? [''];

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["calculate"])) {
    $devices = $_POST['device'] ?? [];
    $watts   = $_POST['watt']   ?? [];
    $hoursArr = $_POST['hours'] ?? [];
    $daysArr  = $_POST['days']  ?? [];

    $count = max(count($devices), count($watts), count($hoursArr), count($daysArr));

    for ($i = 0; $i < $count; $i++) {
        $deviceKey = $devices[$i] ?? '';
        $watt  = floatval($watts[$i]   ?? 0);
        $hours = floatval($hoursArr[$i] ?? 0);
        $days  = floatval($daysArr[$i]  ?? 0);

        if ($watt > 0 && $hours > 0 && $days > 0) {
            $kwh  = ($watt * $hours * $days) / 1000;
            $cost = $kwh * $rate_per_kwh;
            $co2  = $kwh * $co2_per_kwh;

            $deviceLabel = $appliances[$deviceKey]['label'] ?? '';
            if ($deviceKey === '' || $deviceLabel === '' || $deviceLabel === 'เลือกเครื่องใช้ไฟฟ้า') {
                $deviceLabel = 'เครื่องใช้ไฟฟ้า (กำหนดเอง)';
            }

            $breakdown[] = ['device' => $deviceLabel, 'watt' => $watt, 'kwh' => $kwh, 'cost' => $cost, 'co2' => $co2];
            $total_kwh  += $kwh;
            $total_cost += $cost;
            $total_co2  += $co2;

            // สมาชิกที่ล็อกอินอยู่ — บันทึกผลคำนวณของแต่ละเครื่องลงประวัติการใช้งานจริงทันที
            if ($me) {
                $applianceId = appliance_id_for($deviceKey, $appliances);
                db_add_usage($me['id'], $deviceLabel, $watt, $hours, $days, $kwh, $cost, $co2, $applianceId);
                $saved_count++;
            }
        }
    }
    $calculated = count($breakdown) > 0;
}
?>

    <div class="page-header">
        <span class="hero-badge">คำนวณไฟฟ้า</span>
        <h1>คำนวณการใช้ไฟฟ้าและค่า CO₂</h1>
        <p>เพิ่มเครื่องใช้ไฟฟ้าได้หลายรายการพร้อมกัน ระบบจะคำนวณหน่วยไฟฟ้า ค่าไฟโดยประมาณ และปริมาณ CO₂ รวมให้ทันที</p>
    </div>
</section>

<main class="landing-main">

    <section class="section grid-3">

        <!-- คำนวณการใช้ไฟฟ้า -->
        <div class="card calc-card">
            <h3>🧮 คำนวณการใช้ไฟฟ้า</h3>
            <form method="post" action="calculator.php#calc-result" id="calcForm">
                <div id="applianceRows">
                    <div class="appliance-row">
                        <label>เลือกเครื่องใช้ไฟฟ้า</label>
                        <select name="device[]" class="device-select" onchange="autofillWatt(this)">
                            <?php echo appliance_options_html($appliances, $posted_devices[0] ?? ''); ?>
                        </select>

                        <div class="field-row">
                            <div>
                                <label>กำลังไฟ (วัตต์)</label>
                                <input type="number" step="1" min="0" name="watt[]" class="watt-input" value="<?php echo htmlspecialchars($posted_watts[0] ?? ''); ?>" placeholder="0">
                            </div>
                            <div>
                                <label>ชั่วโมงที่ใช้ต่อวัน</label>
                                <input type="number" step="0.1" min="0" name="hours[]" value="<?php echo htmlspecialchars($posted_hours[0] ?? ''); ?>" placeholder="0">
                            </div>
                            <div>
                                <label>จำนวนวัน</label>
                                <input type="number" step="1" min="0" name="days[]" value="<?php echo htmlspecialchars($posted_days[0] ?? ''); ?>" placeholder="0">
                            </div>
                        </div>
                    </div>
                </div>

                <button type="button" class="btn btn-link" id="addApplianceBtn">+ เพิ่มเครื่องใช้ไฟฟ้า</button>
                <button type="submit" name="calculate" value="1" class="btn btn-dark btn-block">คำนวณ</button>
            </form>
            <p class="note">*อัตราค่าไฟและ CO₂ อ้างอิงค่าเฉลี่ยประเทศไทย</p>
        </div>

        <!-- ผลการคำนวณ -->
        <div class="card" id="calc-result">
            <h3>📋 ผลการคำนวณ<?php echo $calculated && count($breakdown) > 1 ? ' (' . count($breakdown) . ' รายการ)' : ''; ?></h3>
            <div class="result-grid">
                <div class="result-box">
                    <span class="result-icon">⚡</span>
                    <span class="result-value"><?php echo fmt($total_kwh); ?></span>
                    <span class="result-unit">kWh</span>
                </div>
                <div class="result-box">
                    <span class="result-icon">💰</span>
                    <span class="result-value"><?php echo fmt($total_cost); ?></span>
                    <span class="result-unit">บาท</span>
                </div>
                <div class="result-box">
                    <span class="result-icon">🌫️</span>
                    <span class="result-value"><?php echo fmt($total_co2); ?></span>
                    <span class="result-unit">kgCO₂</span>
                </div>
                <div class="result-box">
                    <span class="result-icon">📈</span>
                    <span class="result-value"><?php echo $calculated ? '+100' : '0'; ?>%</span>
                    <span class="result-unit">เทียบเมื่อวาน</span>
                </div>
            </div>

            <?php if ($calculated && count($breakdown) > 1): ?>
            <ul class="tip-list" style="margin:14px 0;">
                <?php foreach ($breakdown as $b): ?>
                <li><span>🔌</span> <?php echo htmlspecialchars($b['device']); ?> — <?php echo fmt($b['kwh']); ?> kWh / <?php echo fmt($b['cost']); ?> บาท</li>
                <?php endforeach; ?>
            </ul>
            <?php endif; ?>

            <a href="account.php" class="btn btn-green btn-block">ดูประวัติการใช้ทั้งหมด ›</a>
            <?php if ($saved_count > 0): ?>
                <p class="note">✅ บันทึกผลคำนวณ <?php echo $saved_count; ?> รายการลงในประวัติการใช้งานของคุณแล้ว</p>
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

<template id="applianceRowTemplate">
    <div class="appliance-row">
        <button type="button" class="remove-row-btn" title="ลบรายการนี้">✕ ลบรายการนี้</button>
        <label>เลือกเครื่องใช้ไฟฟ้า</label>
        <select name="device[]" class="device-select" onchange="autofillWatt(this)">
            <?php echo appliance_options_html($appliances); ?>
        </select>
        <div class="field-row">
            <div>
                <label>กำลังไฟ (วัตต์)</label>
                <input type="number" step="1" min="0" name="watt[]" class="watt-input" placeholder="0">
            </div>
            <div>
                <label>ชั่วโมงที่ใช้ต่อวัน</label>
                <input type="number" step="0.1" min="0" name="hours[]" placeholder="0">
            </div>
            <div>
                <label>จำนวนวัน</label>
                <input type="number" step="1" min="0" name="days[]" placeholder="0">
            </div>
        </div>
    </div>
</template>

<script>
function autofillWatt(sel) {
    const opt = sel.options[sel.selectedIndex];
    const watt = opt.getAttribute('data-watt');
    const row = sel.closest('.appliance-row');
    const wattInput = row ? row.querySelector('.watt-input') : null;
    if (wattInput && watt && watt !== '0') {
        wattInput.value = watt;
    }
}

document.getElementById('addApplianceBtn').addEventListener('click', function () {
    const template = document.getElementById('applianceRowTemplate');
    const clone = template.content.cloneNode(true);
    const row = clone.querySelector('.appliance-row');
    row.querySelector('.remove-row-btn').addEventListener('click', function () {
        row.remove();
    });
    document.getElementById('applianceRows').appendChild(clone);
});
</script>

<?php include 'includes/footer.php'; ?>
