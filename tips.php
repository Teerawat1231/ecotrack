<?php
// ===== EcoTrack AI — คำแนะนำการใช้ไฟฟ้า =====
$page_title = 'คำแนะนำ | EcoTrack AI';
$active_page = 'tips';
include 'includes/head.php';
include 'includes/nav.php';
require_once __DIR__ . '/includes/db.php';

// ไอคอนประจำแต่ละหมวดหมู่ (จัดกลุ่มตามคำแนะนำจริงที่ผู้ดูแลระบบเพิ่ม/แก้ไขไว้)
$category_icons = [
    'เครื่องปรับอากาศ'     => '🌡️',
    'อุปกรณ์ไฟฟ้าทั่วไป'   => '🏷️',
    'แสงสว่าง'             => '💡',
    'พฤติกรรมการใช้ไฟ'    => '🔌',
    'อื่นๆ'                => '🌱',
];

$tips = db_load_tips();
usort($tips, fn($a, $b) => strtotime($b['updated_at'] ?? $b['created_at']) <=> strtotime($a['updated_at'] ?? $a['created_at']));
?>

    <div class="page-header">
        <span class="hero-badge">คำแนะนำ</span>
        <h1>คำแนะนำการประหยัดไฟฟ้า</h1>
        <p>เคล็ดลับง่ายๆ ที่ช่วยลดการใช้พลังงานและค่าไฟในชีวิตประจำวัน จัดการโดยทีมผู้ดูแลระบบและอัปเดตอยู่เสมอ</p>
    </div>
</section>

<main class="landing-main">

    <section class="section">
        <?php if (!empty($tips)): ?>
        <div class="problem-grid">
            <?php foreach ($tips as $t): ?>
            <div class="problem-card">
                <span class="problem-icon"><?php echo $category_icons[$t['category'] ?? ''] ?? '🌱'; ?></span>
                <h4><?php echo htmlspecialchars($t['text']); ?></h4>
                <p><?php echo htmlspecialchars($t['category'] ?? 'อื่นๆ'); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
            <p class="muted" style="text-align:center;">ยังไม่มีคำแนะนำในระบบขณะนี้</p>
        <?php endif; ?>
    </section>

    <section class="section" style="text-align:center;">
        <a href="calculator.php" class="btn btn-dark">เริ่มคำนวณการใช้ไฟฟ้า</a>
    </section>

<?php include 'includes/footer.php'; ?>
