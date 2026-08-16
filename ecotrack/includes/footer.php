</main>

<!-- ===== Footer ===== -->
<footer class="site-footer">
    <div class="footer-col brand-col">
        <img src="assets/logo.png" alt="EcoTrack AI">
        <p><strong>EcoTrack AI</strong></p>
        <p>ระบบคำนวณและแนะนำสำหรับการใช้ไฟฟ้า<br>ใช้พลังงานอย่างชาญฉลาด เพื่ออนาคตที่ยั่งยืน</p>
    </div>
    <div class="footer-col">
        <h5>เมนูลัด</h5>
        <a href="calculator.php">คำนวณไฟฟ้า</a>
        <a href="problems.php">ปัญหาที่เราแก้</a>
        <a href="tips.php">คำแนะนำการใช้ไฟฟ้า</a>
        <a href="roles.php">สิทธิ์ผู้ใช้งาน</a>
        <a href="dashboard.php">แดชบอร์ดผู้ใช้งาน</a>
    </div>
    <div class="footer-col">
        <h5>เกี่ยวกับเรา</h5>
        <a href="about.php">เกี่ยวกับระบบ</a>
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
<p class="copyright">© <?php echo date('Y'); ?> EcoTrack AI. All rights reserved.</p>

<script>
function autofillWatt(sel) {
    const opt = sel.options[sel.selectedIndex];
    const watt = opt.getAttribute('data-watt');
    if (watt && watt !== '0') {
        document.getElementById('watt').value = watt;
    }
}

document.querySelectorAll('.theme-toggle-btn').forEach(function (btn) {
    function updateIcon() {
        btn.textContent = document.body.classList.contains('dark-mode') ? '🌙' : '☀️';
    }
    updateIcon();
    btn.addEventListener('click', function () {
        document.body.classList.toggle('dark-mode');
        localStorage.setItem('ecotrack-theme', document.body.classList.contains('dark-mode') ? 'dark' : 'light');
        updateIcon();
    });
});
</script>

</body>
</html>
