# 17 ธันวาคม 2026 — เปิด public ผ่าน Home::index โดยตรง

แก้ `app/Config/Routes.php` ให้เส้นทางรากเรียก `Home::index` ตามคำขอ คง URL เดิมทั้งสองแบบไว้ ปรับ `tests/smoke.php`, `docs/CI4-SETUP.md` และ `docs/PROJECT-STATUS.md`

ตรวจด้วย curl บน php8.local และ localhost:8080 ทั้งเส้นทางราก, index.html และ frontend/index.html ตอบ HTTP 200 โดยไม่มี redirect ทั้งหกกรณี รัน CI4.bat test ผ่าน ตรวจระดับ HTTP ไม่ได้ตรวจภาพในเบราว์เซอร์
