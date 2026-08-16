ไฟล์ users.json จะถูกสร้างขึ้นเองโดยอัตโนมัติเมื่อเปิดเว็บครั้งแรก
(พร้อมบัญชีตัวอย่าง admin@ecotrackai.com / admin1234 และ user@ecotrackai.com / user1234)

หากสมัครสมาชิกแล้วไม่มีอะไรเกิดขึ้น หรือขึ้น error เกี่ยวกับการเขียนไฟล์
ให้ตรวจสอบว่าโฟลเดอร์ data/ นี้ (และ assets/uploads/) มีสิทธิ์เขียนไฟล์ได้
- Windows (XAMPP): โดยปกติเขียนได้อยู่แล้ว
- Mac/Linux (XAMPP/MAMP): อาจต้องรัน  chmod -R 755 data assets/uploads
