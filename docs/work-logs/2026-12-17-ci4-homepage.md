# 17 ธันวาคม 2026 — ตั้งหน้าแรกของ CI4

ผู้ใช้ต้องการให้หน้าแรกแสดงเนื้อหาจาก frontend/index.html ในรูปแบบ CI4

- ตั้งค่า `app/Config/Routes.php` ให้ `/`, `/frontend/index.html` และ `/index.html` เรียก `Home::index()` ใน `app/Controllers/Home.php`
- ใช้ View เดียวที่ `app/Views/storefront/index.php` ตั้งฐานลิงก์เป็น `/` เพื่อโหลดไฟล์และลิงก์จากเว็บรูท
- ปรับ `tests/smoke.php` และ `docs/CI4-SETUP.md`

รัน `CI4.bat test` ผ่านใน Docker PHP 8.3 ทั้งสาม URL ตอบ HTTP 200 พร้อมเนื้อหาเดียวกัน ตรวจไฟล์ประกอบและระบบหลังบ้านผ่าน ทดสอบที่ระดับ HTTP ยังไม่ได้ตรวจภาพในเบราว์เซอร์ การตั้งค่านี้ใช้กับโฮสต์ที่ชี้เว็บรูทไปยัง `public/`
