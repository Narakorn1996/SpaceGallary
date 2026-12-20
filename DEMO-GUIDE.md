# คู่มือการทดสอบและสาธิตระบบ (UAT / E2E Guide) — The Space (`THE-SPACE-GALLERY`)

คู่มือนี้ใช้สำหรับสาธิตและตรวจรับระบบ **CodeIgniter 4 + MariaDB** บนเครื่อง Local (`http://localhost:8080`) แทนคู่มือ Static HTML5 / `localStorage` Prototype เดิม

> **หลักการสำคัญ**: ข้อมูลทั้งหมดอ่านและเขียนจาก **MariaDB** โดยตรงผ่าน CI4 Controllers/Services ไม่ใช้ `localStorage`, `IndexedDB` หรือ `data.js` สำหรับข้อมูลธุรกิจ

---

## 1. การเริ่มต้นระบบ Local Development

```powershell
# ตรวจสอบสถานะ Migration (ใช้ sg_migrator เสมอ)
php tools\ci4\migrate.php --group=migration_dev --confirm-db=space_gallery_dev --action=status

# เปิด Local Server
php spark serve --port=8080
```

- **Public Storefront**: `http://localhost:8080/`
- **Back Office Login**: `http://localhost:8080/backend/login` (ใช้ `email` หรือ `actor_code` ของบัญชี `super_admin` ที่เปิดใช้งานในตาราง `users`)

---

## 2. ลำดับการสาธิต Public Storefront (Incognito Mode)

1. **Homepage (`/`)**: ตรวจสอบ Hero, Cultural Threads, Featured Space, Recent Journal และ Upcoming Exhibitions ที่โหลดจาก MariaDB โดยซ่อนลิงก์และข้อความ **Wine** ทั้งหมดเมื่อ `wineEnabled = false`
2. **Wine Mode Gate (`/wine`, `/wine-detail`)**: เปิดโดยตรงเพื่อยืนยันว่าระบบตอบกลับ HTTP **`404`** เมื่อปิด Wine Mode
3. **Spaces & Sansai (`/spaces`, `/sansai`)**: ตรวจสอบข้อมูลสถานที่ เวลาเปิดทำการ ช่องทางติดต่อ และ Gallery ที่เชื่อมจาก `spaces` และ `website_content_sections`
4. **Artists (`/artists`, `/artists/{slug}`)**: ตรวจสอบรายชื่อศิลปินที่เผยแพร่ (`is_published = 1`), ประวัติ, ภาพ, วิดีโอ, **Current Exhibitions** และ **Awards & Recognition**
5. **Shop (`/shop`)**: ตรวจสอบผลงานที่มี `is_published = 1` และ `show_in_shop = 1`, ตัวกรองศิลปิน, สถานะ (`Available`/`Reserved`/`Sold`), รูปแบบราคา (`USD` หรือ `Price on request` เมื่อ `is_price_tbc = 1`), Product Modal และ Cart Drawer (Payment methods แสดงจาก MariaDB `site_config_v1`)
6. **Exhibitions & Events (`/events`, `/exhibition-detail?id=...`)**: ตรวจสอบรายการนิทรรศการที่เผยแพร่ ป้าย `Currently Exhibiting` และรายการผลงานที่ผูกไว้ (`exhibition_artworks`)
7. **Journal (`/journal`, `/journal/{slug}`)**: ตรวจสอบการกรองหมวดหมู่ (`pillar`), ป้าย `Featured`, เนื้อหา TH/EN, รูปภาพประกอบ, Video Embed และ SEO/OG meta tags
8. **Contact & Newsletter (`/contact` และ Splash Modal บน `/`)**: ทดสอบส่งข้อความติดต่อ (`POST /contact/submit` → ตาราง `enquiries`) และสมัครรับข่าวสารพร้อม PDPA Consent (`POST /newsletter/subscribe` → ตาราง `newsletter_subscriptions` และ `consent_events`)

---

## 3. ลำดับการสาธิต Back Office (`/backend/*`)

| เส้นทาง | โมดูล | สิ่งที่ตรวจรับได้ |
|---|---|---|
| `/backend` & `/backend/entry` | Dashboard | Live KPI counts จาก MariaDB และ Latest Artworks |
| `/backend/settings` | Website Settings | Wine Mode locks, Social Media links (Newsletter Popup), Payment Methods (`USD` fail-closed) |
| `/backend/artists` & `/backend/artists/form` | Artists | Quick-toggle `is_published` / `show_in_shop`, 5-tab editor, Awards, Current Exhibitions |
| `/backend/artworks` | Artworks | 24 inputs, Main/Extra images, Artist Gallery picker, Video embed preview, TBC/USD toggle |
| `/backend/exhibitions` | Exhibitions | `space_id` link, multi-artwork selector, cover upload, `Currently Exhibiting` toggle |
| `/backend/spaces` | Spaces | 19 inputs, Hero & multi-image Gallery upload/reorder |
| `/backend/content` | Content (M13) | Search/filter, `page_key` select, Hero upload, Preview modal |
| `/backend/journal` & `/backend/journal/form` | Journal | Search/filter/archive/pagination, 5-tab editor, images, video embed, SEO/OG |
| `/backend/customers` | Customers (P1) | 4 tabs, 2 modals (6 profile tabs), duplicate merge (`customer_merge_history`), PDPA `consent_events` |
| `/backend/orders` | Orders (P1) | Enquiries inbox, Orders lifecycle, Reservations, append-only `payment_records` ledger |
| `/backend/data-portability` | Data Portability | `super_admin`-only export, dry-run validate, transactional import, SHA-256 media audit |

---

## 4. ชุดทดสอบอัตโนมัติ (Verified)

```powershell
php tests\p06a1_acceptance.php   # PASS=35 FAIL=0
php tests\p06b_acceptance.php    # PASS=14 FAIL=0
php tests\smoke.php              # PASS (รวม 404 check บน /wine และ /wine-detail)
```

---

## 5. ข้อควรระวังด้านความปลอดภัย

- ห้ามระบุรหัสผ่าน, Token หรือเนื้อหาไฟล์ `.env` ในเอกสารหรือ Log
- ใช้ `cookie.secure = true` และ `CI_ENVIRONMENT = production` เมื่อติดตั้งบน HTTPS Production
- ตั้ง Web Server `DocumentRoot` ไปที่โฟลเดอร์ `public/` เท่านั้น
