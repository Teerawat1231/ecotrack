<?php
// ===== EcoTrack AI — คำแนะนำการใช้ไฟฟ้า =====
$page_title = 'คำแนะนำ | EcoTrack AI';
$active_page = 'tips';
include 'includes/head.php';
include 'includes/nav.php';

$tips = [
    ["icon" => "❄️", "title" => "ปิดเครื่องใช้ไฟฟ้าเมื่อไม่ได้ใช้งาน", "desc" => "ลดการใช้พลังงานที่ไม่จำเป็นระหว่างวัน"],
    ["icon" => "🔌", "title" => "ถอดปลั๊กอุปกรณ์ที่มีไฟ Standby", "desc" => "อุปกรณ์ที่เสียบปลั๊กทิ้งไว้ยังกินไฟแม้ไม่ได้เปิดใช้งาน"],
    ["icon" => "🌡️", "title" => "ตั้งอุณหภูมิแอร์ที่ 26–27°C", "desc" => "ประหยัดไฟได้ถึง 10–22% เมื่อเทียบกับการตั้งอุณหภูมิต่ำเกินไป"],
    ["icon" => "🏷️", "title" => "เลือกใช้เครื่องใช้ไฟฟ้าเบอร์ 5", "desc" => "อุปกรณ์ที่มีฉลากเบอร์ 5 ประหยัดพลังงานกว่ารุ่นทั่วไป"],
    ["icon" => "💡", "title" => "เปิดไฟเฉพาะบริเวณที่ใช้งาน", "desc" => "หลีกเลี่ยงการเปิดไฟทั้งบ้านเมื่อใช้งานเพียงบางจุด"],
    ["icon" => "☀️", "title" => "ใช้แสงธรรมชาติในช่วงกลางวัน", "desc" => "ลดการพึ่งพาไฟฟ้าแสงสว่างในเวลากลางวัน"],
    ["icon" => "🔋", "title" => "ถอดปลั๊กเครื่องชาร์จเมื่อแบตเตอรี่เต็ม", "desc" => "ป้องกันการใช้ไฟฟ้าเกินความจำเป็นและยืดอายุแบตเตอรี่"],
];
?>

    <div class="page-header">
        <span class="hero-badge">คำแนะนำ</span>
        <h1>คำแนะนำการประหยัดไฟฟ้า</h1>
        <p>เคล็ดลับง่ายๆ ที่ช่วยลดการใช้พลังงานและค่าไฟในชีวิตประจำวัน</p>
    </div>
</section>

<main class="landing-main">

    <section class="section">
        <div class="problem-grid">
            <?php foreach ($tips as $t): ?>
            <div class="problem-card">
                <span class="problem-icon"><?php echo $t['icon']; ?></span>
                <h4><?php echo $t['title']; ?></h4>
                <p><?php echo $t['desc']; ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section" style="text-align:center;">
        <a href="calculator.php" class="btn btn-hero-primary">เริ่มคำนวณการใช้ไฟฟ้า</a>
    </section>

<?php include 'includes/footer.php'; ?>
