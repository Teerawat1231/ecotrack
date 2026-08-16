<?php
// ===== EcoTrack AI — ปัญหาที่เราแก้ =====
$page_title = 'ปัญหาที่เราแก้ | EcoTrack AI';
$active_page = 'problems';
include 'includes/head.php';
include 'includes/nav.php';

$problems = [
    ["icon" => "❓", "title" => "ไม่ทราบปริมาณการใช้ไฟของตนเอง", "desc" => "ต้องรอใบแจ้งค่าไฟจากการไฟฟ้า จึงไม่สามารถติดตามพฤติกรรมการใช้ไฟได้อย่างต่อเนื่อง"],
    ["icon" => "⏱️", "title" => "ไม่เห็นข้อมูลแบบเรียลไทม์", "desc" => "ไม่รู้ว่าช่วงเวลาใดใช้ไฟสูงผิดปกติ จึงแก้ไขพฤติกรรมไม่ทันและอาจเสียค่าไฟเพิ่มโดยไม่รู้ตัว"],
    ["icon" => "🔌", "title" => "ไม่รู้ว่าอุปกรณ์ไหนใช้ไฟสูง", "desc" => "รู้แค่ยอดค่าไฟรวมของบ้าน แต่ไม่รู้ว่าเครื่องใช้ไฟฟ้าชิ้นไหนเป็นสาเหตุหลัก"],
    ["icon" => "💡", "title" => "ไม่มีคำแนะนำการประหยัดไฟ", "desc" => "อยากลดค่าไฟแต่ไม่รู้จะเริ่มจากจุดไหน หรือควรปรับพฤติกรรมอย่างไรให้เหมาะกับตนเอง"],
    ["icon" => "🌍", "title" => "ไม่ทราบผลกระทบด้านสิ่งแวดล้อม", "desc" => "มองแค่ค่าไฟ แต่ไม่เห็นว่าการใช้พลังงานเกินจำเป็นส่งผลต่อการปล่อย CO₂ และภาวะโลกร้อน"],
];
?>

    <div class="page-header">
        <span class="hero-badge">ปัญหาที่เราแก้</span>
        <h1>ปัญหาที่ EcoTrack AI ช่วยแก้ไข</h1>
        <p>ปัญหาที่ผู้ใช้ไฟฟ้าทั่วไปมักเจอ และเป็นเหตุผลที่เราสร้างระบบนี้ขึ้นมา</p>
    </div>
</section>

<main class="landing-main">

    <section class="section">
        <div class="problem-grid">
            <?php foreach ($problems as $p): ?>
            <div class="problem-card">
                <span class="problem-icon"><?php echo $p['icon']; ?></span>
                <h4><?php echo $p['title']; ?></h4>
                <p><?php echo $p['desc']; ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section" style="text-align:center;">
        <a href="calculator.php" class="btn btn-hero-primary">เริ่มคำนวณการใช้ไฟฟ้า</a>
    </section>

<?php include 'includes/footer.php'; ?>
