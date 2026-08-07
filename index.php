<?php
// ===== EcoTrack AI — หน้าแรก (Home Page) =====
$page_title = 'EcoTrack AI | ระบบคำนวณและแนะนำสำหรับการใช้ไฟฟ้า';
$active_page = 'home';
include 'includes/head.php';
include 'includes/nav.php';
?>

    <div class="hero-body">
        <div class="hero-text">
            <span class="hero-badge">AI ผู้ช่วยจัดการพลังงาน</span>
            <h1><span class="accent">EcoTrack AI</span> ไปพร้อมกัน</h1>
            <p>เริ่มต้นด้วยการคำนวณค่าไฟฟ้าและ CO₂ แบบเรียลไทม์ แล้วรับคำแนะนำการประหยัดพลังงาน
               ที่ปรับให้เหมาะกับพฤติกรรมการใช้ไฟของคุณโดยเฉพาะ</p>
            <div class="hero-actions">
                <a href="calculator.php" class="btn btn-hero-primary">เริ่มคำนวณการใช้ไฟฟ้า</a>
                <a href="dashboard.php" class="btn btn-hero-outline">ดูตัวอย่างแดชบอร์ด</a>
            </div>
            <div class="hero-trust">
                <div class="avatar-stack">
                    <img src="assets/logo.png" alt="">
                    <img src="assets/logo.png" alt="">
                    <img src="assets/logo.png" alt="">
                </div>
                <span>ผู้ใช้งานหลายพันคนไว้ใจ <strong>EcoTrack AI</strong></span>
            </div>
        </div>

        <div class="hero-visual">
            <div class="hero-card-float card-1"><span class="dot dot-green"></span> คำนวณเสร็จแล้ว <strong>แอร์ห้องนอน</strong></div>
            <div class="hero-card-float card-2"><span class="dot dot-green"></span> แจ้งเตือนใหม่ <strong>ประหยัดไฟได้ 10%</strong></div>
            <div class="hero-card-float card-3"><span class="dot dot-amber"></span> กำลังวิเคราะห์ <strong>ข้อมูลรายเดือน</strong></div>
            <img src="assets/logo.png" alt="EcoTrack AI mascot" class="hero-mascot">
        </div>
    </div>
</section>

<main class="landing-main">

    <!-- ===== Features ===== -->
    <section class="section grid-4 features">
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

    <!-- ===== How it works ===== -->
    <section class="section card how-it-works">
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

    <!-- ===== Announcements ===== -->
    <section class="section card announcements">
        <h3>📢 ประกาศจากระบบ</h3>
        <ul>
            <?php $buddhist_year = date('Y') + 543; ?>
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
    </section>

<?php include 'includes/footer.php'; ?>
