# The Space — ลำดับงานพัฒนา CI4 และคู่มือรับช่วงงาน

อัปเดต 17 ธันวาคม 2026 · โครงการ `THE-SPACE-GALLERY` · ตรวจจากสาขา `main` ที่ `5841021`

**เริ่มต่อที่ Phase 05 — ออกแบบ MySQL และสร้าง Migration** งาน Phase 01–04 เสร็จในระดับโครงสร้างเว็บแล้ว ข้อมูลธุรกิจยังเก็บในเบราว์เซอร์ การบันทึกจากหลังบ้านจึงยังไม่ส่งข้อมูลไปให้ผู้ใช้เครื่องอื่น ระบบยังไม่พร้อมเปิดใช้งานจริง

## ลำดับงานทั้ง 9 Phase

| Phase | งาน | สถานะ | ผลลัพธ์ที่ใช้ตรวจรับ |
|---|---|---|---|
| 01 | แยก MVC ตามโมดูลหน้าบ้านและหลังบ้าน | เสร็จส่วน Controller และ View | แยก `Frontend` และ `Backend` แล้ว ส่วน Model อยู่ใน Phase 06 |
| 02 | จัดกลุ่ม Routes และเอา `.html` ออกจาก URL | เสร็จ | หน้าแรกเรียก `Home::index()` โดยตรง ลิงก์เก่าส่งต่อพร้อมพารามิเตอร์ |
| 03 | แยก Layout กลาง | เสร็จ | แก้ Header, Navbar, Footer และ Sidebar ในโฟลเดอร์ `layouts/` ของแต่ละฝั่ง |
| 04 | ปรับ href, src และ JavaScript | เสร็จ | เปิดเว็บจากโฟลเดอร์ย่อยได้ ลิงก์ศิลปินและบทความใช้ slug |
| 05 | ออกแบบ MySQL และสร้าง Migration | **P0 เสร็จแล้ว (เหลือ Phase 05C P1)** | Shared Foundation (`8`) + Artists (`4`) + P0 (`12`) = `24` ตาราง (`333` คอลัมน์, `70` FKs) รันและทดสอบบน `space_gallery_test` & `space_gallery_dev` ผ่านแล้ว ([บันทึกงาน](work-logs/2026-12-18-sg-ci4-p05b.md)) |
| 06 | สร้าง Models และ Services | **Phase 06A เสร็จบางส่วน (Auth/RBAC/Audit + Artists Vertical Slice) — รอ Owner V2 Grants & Admin Provision** | `AuthService`, `RbacService`, `AuditService`, `ArtistModel`, `MediaAssetModel`, `ArtistService`, `Backend\Artists`, `Frontend\Artists` ผ่าน `p06a_acceptance.php` & `smoke.php` ([บันทึกงาน](work-logs/2026-12-18-sg-ci4-p06a.md)); โมดูลอื่นรอ Phase 06B+ |
| 07 | เชื่อม CRUD หลังบ้าน | รอ Phase 06 | ผู้มีสิทธิ์จัดการข้อมูลได้ ตรวจสิทธิ์ที่เซิร์ฟเวอร์และป้องกัน CSRF |
| 08 | เชื่อมข้อมูลหน้าบ้าน | รอ Phase 07 ของโมดูลนั้น | อีกเบราว์เซอร์เห็นข้อมูลที่เผยแพร่แล้ว และเปิดฉบับร่างผ่าน URL ตรงไม่ได้ |
| 09 | ยกเลิก Mock Data และการเก็บข้อมูลธุรกิจในเบราว์เซอร์ | ทำทีละโมดูลหลังตรวจรับ | ข้อมูลธุรกิจอ่านเขียนจาก MySQL เท่านั้น เมื่อ API ล้มเหลวต้องแจ้งผู้ใช้และไม่แสดงผลสำเร็จ |

## ก่อนเริ่มเขียนโค้ด

1. ตรวจสาขาและไฟล์ที่แก้ค้างด้วย `git status -sb` แล้วอ่าน [สถานะล่าสุด](PROJECT-STATUS.md) และ [วิธีติดตั้ง CI4](CI4-SETUP.md) หากสถานะเปลี่ยนหลังวันที่ข้างต้น ให้ยึดสถานะล่าสุดและโค้ดจริง
2. ใช้ PHP 8.3 ใน Docker สำหรับเครื่องพัฒนา Windows นี้ รัน `.\CI4.bat install` เมื่อติดตั้งครั้งแรก และ `.\CI4.bat test` เพื่อตรวจระบบก่อนแก้ไข
3. เปิด [หน้าแรก](http://php8.local/SpaceGallary/public/) และ [หลังบ้าน](http://php8.local/SpaceGallary/public/backend/login) หรือใช้ `.\CI4.bat serve` ที่ `http://localhost:8080/` ข้อมูลเดโมของสองโฮสต์แยกกัน
4. อ่าน [รายการข้อมูลที่ต้องย้าย](PRODUCTION-DATA-MIGRATION-INVENTORY.md), [ข้อกำหนด Services และ API](CI4-MYSQL-INTEGRATION-HANDOFF.md) และ [มาตรฐาน Database Audit](DATABASE-AUDIT-STANDARD.md) *(ข้อกำหนดบังคับถาวรสำหรับ Phase 05–09)* ก่อนกำหนดตารางและชื่อฟิลด์

## Phase 05 — ชุดงานแรกที่ส่งต่อได้

แนะนำให้เริ่มจาก **Artists** เพื่อทดสอบเส้นทางตั้งแต่การสร้างข้อมูลในหลังบ้านจนถึงการแสดงโปรไฟล์สาธารณะ แล้วจึงขยายไปยังโมดูลที่อ้างถึงศิลปิน

- [ ] เทียบฟิลด์จาก `THE_SPACE_CATALOG_SERVICE` ใน [main.js](../public/assets/js/main.js) กับ [ฟอร์มศิลปิน](../app/Views/backend/artists/form.php) และ [หน้าโปรไฟล์](../app/Views/frontend/artists/detail.php)
- [ ] ทำแผนผังความสัมพันธ์และตารางจับคู่ฟิลด์เดิมกับ MySQL ระบุชนิดข้อมูล ค่าว่างได้หรือไม่ สถานะเผยแพร่ การเก็บข้อมูลเก่า และวิธีรักษา ID กับ slug เดิม
- [ ] สร้าง Migration ใน `app/Database/Migrations/` และ Seeder ข้อมูลสมมติใน `app/Database/Seeds/` ใช้ InnoDB และ utf8mb4 ตรวจชื่อไทยและอังกฤษ รวมถึงกรณี slug ซ้ำ
- [ ] ตั้งค่าฐานข้อมูลทดสอบแยกใน `.env` ตรวจปลายทางก่อนรัน `php spark migrate` และ `php spark migrate:status` ด้วย PHP 8.3 ห้ามใส่รหัสผ่านหรือข้อมูลลูกค้าจริงใน Git
- [ ] ทดสอบบนฐานข้อมูลทดสอบว่าง รัน Migration ซ้ำแล้วไม่มีรายการค้าง ตรวจความสัมพันธ์และจำนวนข้อมูลหลังใส่ข้อมูลตัวอย่าง บันทึกผลและวิธีกู้คืนก่อนย้ายข้อมูลจริง

**หลักฐานปิดงานชุดแรก** ควรมีแผนผังข้อมูล ไฟล์ Migration และ Seeder ผลทดสอบ และรายการข้อสงสัยที่ต้องตัดสินใจก่อนทำ Model ชุดนี้ยังไม่ถือว่าปิด Phase 05 ของทุกโมดูล

## แนวทางทำ Phase 06–09 ต่อทีละโมดูล

| ลำดับแนะนำ | โมดูล | จุดตรวจสำคัญ |
|---|---|---|
| 1 | Artists, Artworks, Exhibitions | ความสัมพันธ์ศิลปินกับผลงานและนิทรรศการ ลิงก์เดิม และสถานะเผยแพร่ |
| 2 | Media, Content, Spaces | เก็บไฟล์ฝั่งเซิร์ฟเวอร์ ตรวจชนิดและขนาดไฟล์ รักษาการอ้างอิงรูปเมื่อย้ายจาก IndexedDB |
| 3 | Journal, Website Settings | ตรวจ slug สถานะร่าง และการตั้งค่าที่อนุญาตให้แสดงสาธารณะ |
| 4 | Customers, Enquiries, Newsletter, Orders | ทำตามขอบเขต P1 ตรวจความยินยอมและสิทธิ์เข้าถึง หลีกเลี่ยงธุรกรรมชำระเงินจริง |

เมื่อเริ่มแต่ละโมดูล ให้แยกการเข้าถึงตารางไว้ใน `app/Models/` และกฎธุรกิจไว้ใน `app/Services/` เชื่อม [Routes](../app/Config/Routes.php) กับ Controller ของโมดูล แล้วทดสอบทั้งผู้ใช้ที่มีสิทธิ์และไม่มีสิทธิ์ เมื่อย้ายข้อมูลแล้วให้เทียบจำนวนและความสัมพันธ์ก่อนปิดการเขียนข้อมูลเดิม เก็บเฉพาะสถานะ UI ที่ไม่อ่อนไหวในเบราว์เซอร์ เช่น ภาษาและตะกร้า

## ก่อนส่งงานให้คนถัดไป

- รัน `.\CI4.bat test` และชุดทดสอบฐานข้อมูลของโมดูลที่เพิ่ม การทดสอบ HTTP เดิมครอบคลุม 36 หน้า แต่ยังไม่ได้ตรวจการบันทึก MySQL
- ทดสอบด้วยสองเบราว์เซอร์ สร้างฉบับร่าง เผยแพร่ แก้ไข และถอนการเผยแพร่ ตรวจผลจากฝั่งผู้เยี่ยมชมทุกครั้ง
- อัปเดต [PROJECT-STATUS.md](PROJECT-STATUS.md) และเขียน [บันทึกงาน](work-logs/) ระบุไฟล์ที่แก้ ผลทดสอบ ข้อจำกัด และงานชิ้นถัดไป ดู [ตัวอย่าง Phase 01–04](work-logs/2026-12-17-ci4-phases-1-4.md)
- ก่อนเปิดใช้จริง ตรวจ RBAC, HTTPS, การสำรองและกู้คืนข้อมูลตาม [Production MVP Roadmap](PRODUCTION-MVP-ROADMAP.md) โดย Phase 05–06 ตรงกับ SG-PROD-02 และ Phase 07–09 อยู่ในงานเชื่อมระบบ SG-PROD-03 ส่วนการตรวจรับก่อนเปิดจริงเป็น SG-PROD-04

## Mandatory Future Release Milestones (`SG-CI4-P07B` – `P07D`)

- **`SG-CI4-P07B` — Actual Hosting Verification & Restricted Staging Deployment**: Verify actual target HostNeverDie DirectAdmin PHP `8.2+` (`8.3` target), extensions, MariaDB `10.6.28+`, HTTPS, document root isolation, V4 least-privilege grants, and post-deployment smoke checks.
- **`SG-CI4-P07C` — Stakeholder UAT**: Complete structured stakeholder acceptance testing on the restricted staging environment.
- **`SG-CI4-P07D` — Git Release & Deployment Handoff**:
  - **Official Repository**: `https://github.com/Narakorn1996/SpaceGallary`
  - **Remote**: `https://github.com/Narakorn1996/SpaceGallary.git`
  - **Mandatory Controls**: Preserve repository history, verify remote baseline, perform secret scanning, review the full `git diff`, create an approved release commit, and record the immutable commit SHA and release tag for the installation team.
  - **Authorization Gate**: Do **NOT** perform this Git release prior to successful hosting verification, stakeholder UAT, Independent Acceptance, and explicit Project Owner authorization.
