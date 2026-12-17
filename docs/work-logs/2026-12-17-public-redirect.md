# 17 ธันวาคม 2026 — เปิดเว็บรูทไปยังหน้า Frontend

ตั้งค่า `public/.htaccess` ให้ Apache ใช้ index.php และปรับ `app/Config/Routes.php` ให้ CI4 ส่ง HTTP 302 จาก `/` ไป `/frontend/index.html` ตามคำขอ ปรับ `tests/smoke.php` และ `docs/CI4-SETUP.md` ให้ตรงกัน

ทดสอบ `CI4.bat test` ผ่าน เปิดคอนเทนเนอร์ `space-gallery-ci4-local` ที่ 127.0.0.1:8080 และตรวจด้วย curl จากเครื่องจริง เปลี่ยนเส้นทางครั้งเดียวถึงหน้าเป้าหมาย HTTP 200 และ CSS ตอบ 200 ทดสอบผ่าน PHP development server ยังไม่ได้ทดสอบบน Apache

หยุดเซิร์ฟเวอร์ด้วย `docker stop space-gallery-ci4-local` เมื่อใช้งานเสร็จ
