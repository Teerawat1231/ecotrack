<?php
// ===== EcoTrack AI — หน้าแรก (Home Page) =====
$year = date("Y");

// อัตราค่าไฟฟ้าเฉลี่ย (บาท/หน่วย) และค่าปล่อย CO2 เฉลี่ยของไทย (kgCO2/kWh)
$rate_per_kwh = 4.18;
$co2_per_kwh  = 0.4999;

// เครื่องใช้ไฟฟ้ายอดนิยม พร้อมกำลังไฟโดยประมาณ (วัตต์) สำหรับเติมอัตโนมัติ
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

// ค่าเริ่มต้นของผลลัพธ์
$kwh_used   = 0.0;
$cost_baht  = 0.0;
$co2_kg     = 0.0;
$selected_device = "";
$watt  = "";
$hours = "";
$days  = "";
$calculated = false;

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
    }
}

function fmt($n) {
    return number_format($n, 2);
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EcoTrack AI | ระบบคำนวณและแนะนำสำหรับการใช้ไฟฟ้า</title>
<link rel="icon" href="assets/logo.png" type="image/png">
<link rel="stylesheet" href="style.css">
</head>
<body>

<!-- ===== Header ===== -->
<header class="site-header">
    <div class="brand">
        <img src="assets/logo.png" alt="EcoTrack AI">
        <div class="brand-text">
            <span class="brand-name">EcoTrack AI</span>
            <span class="brand-tagline">ผู้ช่วยแนะนำการใช้ไฟฟ้า</span>
        </div>
    </div>

    <nav class="main-nav">
        <a href="#home" class="active">🏠 หน้าแรก</a>
        <a href="#calculator">⚡ คำนวณไฟฟ้า</a>
        <a href="#history">📊 ประวัติการใช้งาน</a>
        <a href="#tips">💡 คำแนะนำ</a>
        <a href="#about">ℹ️ เกี่ยวกับเรา</a>
    </nav>

    <div class="header-actions">
        <button class="icon-btn" title="สลับโหมดกลางวัน/กลางคืน">☀️</button>
        <a href="#login" class="btn btn-outline">เข้าสู่ระบบ</a>
        <a href="#register" class="btn btn-dark">สมัครสมาชิก</a>
    </div>
</header>

<div class="layout">

    <!-- ===== Sidebar ===== -->
    <aside class="sidebar">
        <p class="sidebar-title">เมนูหลัก</p>
        <ul class="sidebar-menu">
            <li class="active"><a href="#home">🏠 หน้าแรก</a></li>
            <li><a href="#calculator">⚡ คำนวณไฟฟ้า</a></li>
            <li><a href="#history">📊 ประวัติการใช้งาน</a></li>
            <li><a href="#tips">💡 คำแนะนำการใช้ไฟฟ้า</a></li>
            <li><a href="#devices">🔌 เครื่องใช้ไฟฟ้าของฉัน</a></li>
            <li><a href="#settings">⚙️ ตั้งค่า</a></li>
            <li><a href="#about">ℹ️ เกี่ยวกับเรา</a></li>
        </ul>

        <div class="sidebar-card">
            <p class="sidebar-card-title">เข้าสู่ระบบเพื่อใช้งานเพิ่มเติม</p>
            <ul class="check-list">
                <li>✔ บันทึกประวัติการใช้ไฟฟ้า</li>
                <li>✔ ดูกราฟและสถิติส่วนตัว</li>
                <li>✔ รับคำแนะนำเฉพาะบุคคล</li>
                <li>✔ ตั้งเป้าประหยัดไฟรายเดือน</li>
            </ul>
            <a href="#login" class="btn btn-dark btn-block">เข้าสู่ระบบ</a>
            <a href="#register" class="btn btn-outline btn-block">สมัครสมาชิก</a>
        </div>
    </aside>

    <!-- ===== Main ===== -->
    <main class="main-content" id="home">

        <!-- Hero -->
        <section class="hero">
            <div class="hero-text">
                <h1>EcoTrack AI</h1>
                <h2>ระบบคำนวณและแนะนำสำหรับการใช้ไฟฟ้า</h2>
                <p>คำนวณการใช้ไฟฟ้า ค่าไฟฟ้า และการปล่อย CO₂ พร้อมแนะนำวิธีประหยัดไฟฟ้า
                   ให้คุณใช้พลังงานอย่างมีประสิทธิภาพ</p>
                <div class="hero-actions">
                    <a href="#calculator" class="btn btn-dark">🧮 เริ่มคำนวณการใช้ไฟฟ้า</a>
                    <a href="#tips" class="btn btn-outline">💡 ดูคำแนะนำการใช้ไฟฟ้า</a>
                </div>
            </div>
            <div class="hero-image">
                <img src="assets/logo.png" alt="EcoTrack AI mascot">
            </div>
        </section>

        <!-- Calculator + Summary + Tips -->
        <section class="grid-3" id="calculator">

            <!-- คำนวณการใช้ไฟฟ้า -->
            <div class="card calc-card">
                <h3>🧮 คำนวณการใช้ไฟฟ้า</h3>
                <form method="post" action="#calculator">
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

            <!-- ผลการคำนวณ / สรุปภาพรวมวันนี้ -->
            <div class="card">
                <h3>📋 สรุปภาพรวมวันนี้</h3>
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
                <a href="#history" class="btn btn-green btn-block">ดูประวัติการใช้ทั้งหมด ›</a>
            </div>

            <!-- แนะนำการประหยัดไฟ -->
            <div class="card">
                <h3>💡 แนะนำการประหยัดไฟ</h3>
                <ul class="tip-list">
                    <li><span>❄️</span> ปิดแอร์เมื่อไม่ใช้งาน ช่วยประหยัดไฟได้ถึง 10%</li>
                    <li><span>🌡️</span> ตั้งอุณหภูมิแอร์ที่ 26–27°C ประหยัดไฟ 10–22%</li>
                    <li><span>🔌</span> ถอดปลั๊กเครื่องใช้ไฟฟ้าที่ไม่ใช้งาน</li>
                    <li><span>🏷️</span> เลือกใช้เครื่องใช้ไฟฟ้าเบอร์ 5 ประหยัดพลังงานกว่า 20%</li>
                </ul>
                <a href="#tips" class="btn btn-green btn-block">ดูคำแนะนำทั้งหมด</a>
            </div>
        </section>

        <!-- Features -->
        <section class="grid-4 features">
            <div class="feature">
                <span class="feature-icon">🧮</span>
                <h4>คำนวณค่าไฟ รวดเร็ว</h4>
                <p>คำนวณการใช้ไฟฟ้า และ CO₂ ได้ทันที</p>
            </div>
            <div class="feature">
                <span class="feature-icon">📊</span>
                <h4>ติดตามการใช้ไฟฟ้า</h4>
                <p>ดูกราฟและแนวโน้มย้อนหลังได้</p>
            </div>
            <div class="feature">
                <span class="feature-icon">🔔</span>
                <h4>แจ้งเตือนการใช้ไฟสูง</h4>
                <p>ระบบแจ้งเตือนเมื่อการใช้ไฟฟ้าผิดปกติ</p>
            </div>
            <div class="feature">
                <span class="feature-icon">🛡️</span>
                <h4>ปลอดภัย เป็นส่วนตัว</h4>
                <p>ข้อมูลการใช้ไฟฟ้าของคุณปลอดภัยและเป็นส่วนตัว</p>
            </div>
        </section>

        <!-- How it works -->
        <section class="card how-it-works">
            <h3>วิธีใช้งาน 3 ขั้นตอน</h3>
            <div class="steps">
                <div class="step">
                    <span class="step-icon">🔌</span>
                    <h4>เพิ่มเครื่องใช้ไฟฟ้า</h4>
                    <p>เลือกหรือเพิ่มเครื่องใช้ไฟฟ้าและกรอกข้อมูล</p>
                </div>
                <span class="step-arrow">→</span>
                <div class="step">
                    <span class="step-icon">🧮</span>
                    <h4>คำนวณและติดตาม</h4>
                    <p>ระบบคำนวณการใช้ไฟฟ้า ค่าไฟ และ CO₂ ให้ทันที</p>
                </div>
                <span class="step-arrow">→</span>
                <div class="step">
                    <span class="step-icon">💡</span>
                    <h4>รับคำแนะนำ</h4>
                    <p>รับคำแนะนำการประหยัดไฟที่เหมาะกับคุณ</p>
                </div>
            </div>
        </section>

        <!-- Announcements -->
        <section class="card announcements">
            <h3>📢 ประกาศจากระบบ</h3>
            <ul>
                <?php $buddhist_year = $year + 543; ?>
                <li>
                    <span class="dot">🟢</span>
                    <span>อัตราค่าไฟฟ้าใหม่เริ่มบังคับใช้ตั้งแต่วันที่ 1 มกราคม เป็นต้นไป</span>
                    <span class="date">30 ธ.ค. <?php echo $buddhist_year; ?></span>
                </li>
                <li>
                    <span class="dot">🟡</span>
                    <span>อัปเดตฐานข้อมูลเครื่องใช้ไฟฟ้ารุ่นใหม่เพิ่มเติม</span>
                    <span class="date">28 ธ.ค. <?php echo $buddhist_year; ?></span>
                </li>
            </ul>
            <a href="#news" class="btn btn-link">ดูประกาศทั้งหมด ›</a>
        </section>

    </main>
</div>

<!-- ===== Footer ===== -->
<footer class="site-footer">
    <div class="footer-col brand-col">
        <img src="assets/logo.png" alt="EcoTrack AI">
        <p><strong>EcoTrack AI</strong></p>
        <p>ระบบคำนวณและแนะนำสำหรับการใช้ไฟฟ้า<br>ใช้พลังงานอย่างชาญฉลาด เพื่ออนาคตที่ยั่งยืน</p>
    </div>
    <div class="footer-col">
        <h5>เมนูลัด</h5>
        <a href="#home">หน้าแรก</a>
        <a href="#calculator">คำนวณไฟฟ้า</a>
        <a href="#history">ประวัติการใช้งาน</a>
        <a href="#tips">คำแนะนำการใช้ไฟฟ้า</a>
    </div>
    <div class="footer-col">
        <h5>เกี่ยวกับเรา</h5>
        <a href="#about">เกี่ยวกับระบบ</a>
        <a href="#privacy">นโยบายความเป็นส่วนตัว</a>
        <a href="#terms">ข้อกำหนดการใช้งาน</a>
        <a href="#contact">ติดต่อทีมงาน</a>
    </div>
    <div class="footer-col">
        <h5>ติดต่อเรา</h5>
        <p>✉️ contact@ecotrackai.com</p>
        <p>📞 02-213-4567</p>
        <p>📍 กรุงเทพมหานคร ประเทศไทย</p>
        <div class="socials">
            <a href="#">Facebook</a>
            <a href="#">Messenger</a>
            <a href="#">YouTube</a>
            <a href="#">X</a>
        </div>
    </div>
</footer>
<p class="copyright">© <?php echo $year; ?> EcoTrack AI. All rights reserved.</p>

<script>
function autofillWatt(sel) {
    const opt = sel.options[sel.selectedIndex];
    const watt = opt.getAttribute('data-watt');
    if (watt && watt !== '0') {
        document.getElementById('watt').value = watt;
    }
}

// สลับโหมดกลางวัน/กลางคืน (เก็บสถานะไว้เฉพาะ session นี้)
document.querySelector('.icon-btn').addEventListener('click', function () {
    document.body.classList.toggle('dark-mode');
    this.textContent = document.body.classList.contains('dark-mode') ? '🌙' : '☀️';
});
</script>

</body>
</html>
