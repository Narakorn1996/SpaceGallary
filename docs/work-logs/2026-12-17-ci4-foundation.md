# 2026-12-17 — SG-PROD-01 โครงสร้าง CodeIgniter 4

## คำขอและงานที่ทำ

จัดโครงการ The Space บน CI4 ที่ราก Git โดยคงต้นฉบับ HTML และเดโมเดิมไว้ ติดตั้ง AppStarter และ Framework 4.7.7 ตั้งเว็บรูทเป็น `public/` และกำหนดเส้นทางตามรายการหน้าที่อนุญาต เพิ่มการล็อกอินแอดมินหนึ่งบัญชีด้วย session, CSRF และจำกัดคำขอเข้าสู่ระบบ ไม่กำหนดรหัสผ่านเริ่มต้น

## ไฟล์และโฟลเดอร์

- โครง CI4 ใน `app/`, `public/`, `writable/`, `spark`, `env`, `LICENSE-CI4`, `composer.json`, `composer.lock` และ `.gitignore`
- เส้นทางและสิทธิ์ใน `app/Config/Routes.php`, `app/Config/SitePages.php`, `app/Config/Filters.php`, `app/Config/Security.php`, `app/Controllers/`, `app/Filters/AdminAuthFilter.php` และ `app/Views/`
- เครื่องมือใน `CI4.bat`, `tools/ci4/` และ `tests/smoke.php` สำหรับสร้าง Views และไฟล์สถิตจาก `FrontEnd/` และ `BackEnd/` และทดสอบ HTTP
- ปรับ `README.md`, `docs/PROJECT-CONTEXT.md`, `docs/PROJECT-STATUS.md` และเพิ่ม [คู่มือ](../CI4-SETUP.md)

## ผลตรวจ

- Docker PHP 8.3.32 ผ่าน Composer install และ check-platform-reqs รวม intl และ mbstring ส่วน Composer image เดี่ยวขาด intl จึงใช้ Composer กับอิมเมจ PHP 8.3 ของเครื่อง
- `php spark routes` แสดง routes และ filters ของ CI4
- `CI4.bat sync` และ `CI4.bat test` ผ่าน ตรวจ HTTP หน้าสาธารณะ 21 หน้า การจำกัดสิทธิ์ demo-settings และหลังบ้าน 14 หน้า ไฟล์สถิต หน้า 404 การปฏิเสธคำขอที่ไม่มี CSRF และรหัสผิด การล็อกอินและออกจากระบบด้วยบัญชีชั่วคราว
- `git diff --check` ผ่านสำหรับไฟล์ที่ Git ติดตามอยู่

## งานคงเหลือ

ยังไม่ได้ทดสอบภาพหรือ JavaScript ในเบราว์เซอร์ ยังไม่มีการย้ายข้อมูลจาก localStorage และ IndexedDB เข้า MySQL หรือเปิดใช้ API การชำระเงินและการจองจริง ยังต้องพัฒนา RBAC และตรวจ deployment ก่อนขึ้นระบบจริง ไม่มีการแก้ไขฐานข้อมูลหรือ Commit
