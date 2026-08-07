<?php
// ===== EcoTrack AI — สิทธิ์ผู้ใช้งาน =====
$page_title = 'สิทธิ์ผู้ใช้งาน | EcoTrack AI';
$active_page = 'roles';
include 'includes/head.php';
include 'includes/nav.php';
?>

    <div class="page-header">
        <span class="hero-badge">สิทธิ์ผู้ใช้งาน</span>
        <h1>สิทธิ์การใช้งานตามระดับผู้ใช้</h1>
        <p>EcoTrack AI แบ่งสิทธิ์การใช้งานออกเป็น 3 ระดับ เลือกดูตัวอย่างแดชบอร์ดของแต่ละสิทธิ์ได้ด้านล่าง</p>
    </div>
</section>

<main class="landing-main">

    <section class="section">
        <div class="roles-grid">
            <div class="role-card">
                <div class="role-card-top">
                    <span class="role-badge badge-guest">เริ่มต้นฟรี</span>
                    <span class="radio"></span>
                </div>
                <h4>Guest — ผู้ใช้งานทั่วไป</h4>
                <ul>
                    <li>✔ ใช้เครื่องคำนวณการใช้ไฟฟ้าได้ตามปกติ</li>
                    <li class="no">✘ ไม่สามารถดูหรือบันทึกประวัติย้อนหลังได้</li>
                </ul>
                <a href="calculator.php" class="btn btn-outline btn-block">เริ่มใช้งานฟรี</a>
            </div>
            <div class="role-card featured">
                <div class="role-card-top">
                    <span class="role-badge badge-user">ยอดนิยม</span>
                    <span class="radio radio-checked"></span>
                </div>
                <h4>User — สมาชิก</h4>
                <ul>
                    <li>✔ บันทึกและดูประวัติการใช้ไฟฟ้าย้อนหลัง</li>
                    <li>✔ ดูกราฟสถิติรายวัน สัปดาห์ และเดือน</li>
                    <li>✔ ตั้งค่าลบประวัติอัตโนมัติทุก 3/7/15/30 วัน</li>
                    <li>✔ แก้ไขข้อมูลเครื่องใช้ไฟฟ้าที่บันทึกไว้</li>
                    <li>✔ เปลี่ยนรหัสผ่านของตนเอง</li>
                </ul>
                <a href="dashboard.php?role=user" class="btn btn-hero-primary btn-block">ดูตัวอย่างสมาชิก</a>
            </div>
            <div class="role-card">
                <div class="role-card-top">
                    <span class="role-badge badge-admin">มืออาชีพ</span>
                    <span class="radio"></span>
                </div>
                <h4>Admin — ผู้ดูแลระบบ</h4>
                <ul>
                    <li>✔ จัดการบัญชีผู้ใช้งานและสิทธิ์ (Role) ทั้งหมด</li>
                    <li>✔ รีเซ็ตรหัสผ่านและลบบัญชีผู้ใช้งาน</li>
                    <li>✔ จัดการฐานข้อมูลเครื่องใช้ไฟฟ้าและอัตราค่าไฟ</li>
                    <li>✔ จัดการคำแนะนำด้านการประหยัดพลังงาน</li>
                    <li>✔ ตรวจสอบสถิติการใช้งานระบบภาพรวม</li>
                </ul>
                <a href="dashboard.php?role=admin" class="btn btn-outline btn-block">ดูตัวอย่างแอดมิน</a>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
