# คู่มือการสาธิตเว็บไซต์ The Space (`THE-SPACE-GALLERY`)

> **หมายเหตุสำคัญ**: เว็บไซต์นี้เป็น **Development Prototype** สำหรับใช้สาธิตแนวคิดและส่วนติดต่อผู้ใช้งาน (UI/UX) แก่ลูกค้า **ไม่ใช่ Production Website** — ระบบชำระเงินออนไลน์ การส่งอีเมล และฐานข้อมูลยังถูกปิดการใช้งานไว้เพื่อความปลอดภัย

---

## 1. วิธีเปิด Demo (ไม่ต้องเปิด Antigravity)
1. เปิดโฟลเดอร์โครงการ `SpaceGallary` ใน Windows Explorer (เช่น `C:\Dev Projects\SpaceGallary`)
2. **Double Click** ที่ไฟล์ `START-DEMO.bat`
3. ระบบจะตรวจสอบ Python (หรือ PHP สำรอง), เปิด Local Web Server ที่ `127.0.0.1:8765` (Document Root เฉพาะโฟลเดอร์ `FrontEnd/`), และเปิดหน้า `http://127.0.0.1:8765/index.html` ใน Default Browser ให้อัตโนมัติ
4. หากเปิด `START-DEMO.bat` ซ้ำขณะที่ Server ทำงานอยู่แล้ว ระบบจะเปิดหน้าเว็บใน Browser ให้ทันทีโดยไม่สร้าง Process ซ้ำ

## 2. วิธีตรวจสอบ Server Status
- **Double Click** ที่ไฟล์ `CHECK-DEMO.bat`
- หน้าต่างจะแสดง Project Name, Server Status (`Running` / `Stopped`), Runtime, Process ID, Host, Port, Demo URL และ HTTP Response Status

## 3. วิธีปิด Demo
- **Double Click** ที่ไฟล์ `STOP-DEMO.bat`
- ระบบจะตรวจสอบ PID และยืนยันว่าเป็น Demo Server ของ SpaceGallary เท่านั้นก่อนหยุดทำงาน (ไม่กระทบโปรแกรมหรือ Server ของโครงการอื่น) และลบ Temporary PID File ให้เรียบร้อย

## 4. วิธีเปิดเว็บไซต์จาก Browser
- เมื่อ Server ทำงานอยู่ สามารถพิมพ์ URL นี้ใน Browser ได้โดยตรง:
  - `http://127.0.0.1:8765/index.html`

## 5. วิธีเปิด Full Screen ด้วย F11
- กดปุ่ม **`F11`** บนคีย์บอร์ด (Chrome / Edge) เพื่อขยายหน้าเว็บเต็มจอสำหรับการนำเสนอ และกด **`F11`** อีกครั้งเพื่อออกจากโหมดเต็มจอ

## 6. วิธีแสดง Responsive Design ด้วย Chrome DevTools
1. กด **`F12`** (หรือ `Ctrl + Shift + I`) เพื่อเปิด Chrome DevTools
2. กด **`Ctrl + Shift + M`** (Toggle Device Toolbar)
3. เลือกความละเอียดตัวอย่างสำหรับสาธิต:
   - **Mobile**: `390 × 844` (ทดสอบ Mobile Hamburger Menu และ Cart Drawer)
   - **Tablet**: `768 × 1024`
   - **Desktop**: `1366 × 768` หรือ `1920 × 1080`

## 7. วิธีแก้ปัญหา Port ถูกใช้งาน
- หาก Port `8765` ถูกใช้งานโดยโปรแกรมอื่น `START-DEMO.bat` จะแจ้งเตือนและเสนอ Port สำรองที่ว่างอยู่ (เช่น `8766`) ให้กด `Enter` หรือพิมพ์ `Y` เพื่อเปิด Demo บน Port สำรอง โดยไม่ปิดโปรแกรมเดิมของผู้ใช้

## 8. วิธีแก้ปัญหา Runtime ไม่พร้อมใช้งาน
- หากขึ้นข้อความว่าไม่พบ Python หรือ PHP:
  1. ตรวจสอบว่าติดตั้ง **Python 3** (แนะนำ) หรือ **PHP 8** แล้ว
  2. ตรวจสอบว่าเพิ่มคำสั่ง `python` หรือ `php` ใน Windows PATH แล้ว จากนั้นกด Double Click `START-DEMO.bat` ใหม่อีกครั้ง

## 9. ข้อจำกัดของ Demo
- **Payment Integration Disabled (`integrationEnabled: false`)**: ไม่มีการรับชำระเงินจริงหรือเชื่อม Stripe / PayPal / Shopify
- **Artwork Prices (`NP-01`–`NP-13`)**: ผลงานทุกชิ้นยังแสดงเป็น `Price on request` (`TBC`) และปิดปุ่มชำระเงินไว้จนกว่าจะยืนยันราคาขาย USD
- **Wine Suspension (`wineEnabled: false`, `wineEventsEnabled: false`)**: เมนูและส่วนจำหน่ายไวน์ รวมถึงกิจกรรมชิมไวน์ ถูกระงับชั่วคราว (ยังคงบทความ Wine ใน Journal และ Cultural Pillars ทั้ง 5 ไว้)
- **Offline Usage**: โครงสร้างหน้าเว็บ รูปภาพผลงานทั้งหมด (Base64 30 ภาพ) และตะกร้าสินค้า (`localStorage`) ทำงาน Offline ได้ แต่ **Google Fonts**, **YouTube Video Embeds** และ **Google Maps** ต้องใช้อินเทอร์เน็ตในการโหลด
- **Forms / Newsletter / Account**: เป็น UI Prototype (`localStorage` / Toast แจ้งเตือน) ไม่มีการส่งข้อมูลไปยัง Server จริง
- **Directory Listing (`first Version/`)**: Demo Server (`tools/demo/demo-server.py` บน Python 3) ปิดการแสดงรายการไฟล์ (Directory Listing) และบล็อกการเข้าถึง `.git/`, `BackEnd/api/`, `All Document/`, `first Version/` และ `FirstVersion/` (*หมายเหตุ: Custom `/backend/*` Routing และ Security Rules รองรับบน Python 3 Runtime; PHP built-in fallback ยังไม่ได้ทดสอบสำหรับ Custom Routing*)
- **Public & Back Office Separation**:
  - Public Demo URL: `http://127.0.0.1:8765/index.html` (ไม่มีปุ่ม Admin บนหน้าเว็บไซต์ลูกค้า)
  - Admin Demo URL: `http://127.0.0.1:8765/backend/adminsetting.html` (เปิดผ่าน `START-ADMIN.bat` หรือพิมพ์ URL โดยตรง)
  - Launcher Files: `START-DEMO.bat`, `START-ADMIN.bat`, `CHECK-DEMO.bat`, `STOP-DEMO.bat`
- **Admin Demo Security & Persistence**: Back Office ใน Local Demo ใช้ `localStorage` (`THE_SPACE_CATALOG_V1`, `THE_SPACE_SITE_SETTINGS_V1`) และ `IndexedDB` (`THE_SPACE_MEDIA_DB` สำหรับภาพศิลปินใน `/backend/artist-form.html` และ `/artist.html`) บน Browser เดียวกัน ข้อมูลและภาพที่ Upload ใน Browser **ไม่ได้ถูกสำรองโดย Git Commit** (`Git does not back up uploaded artist images`) และ **ยังไม่มี Production Authentication** (`Production Readiness: NOT APPROVED` — ห้ามนำไป Deploy Production โดยไม่มีระบบ Login/RBAC ที่ฝั่ง Server)
- **Draft Profile Preview**: ปุ่ม `Preview Profile` ใน `/backend/artist-form.html` เปิดตัวอย่างแบบ In-page Modal (`Preview — Not Published`) โดยไม่แก้ไขสถานะเผยแพร่บนหน้าเว็บสาธารณะ (`artist.html`)
- **Social Media Integration (`STAY CONNECTED`)**: ตั้งค่าลิงก์ Facebook และ Instagram ของ Newsletter Popup ได้ที่ `/backend/website-settings.html` (รองรับเฉพาะ HTTPS URL ของ `facebook.com` และ `instagram.com` เท่านั้น; ค่าเริ่มต้นปิดไว้จนกว่าจะกำหนด URL จริง)
- **Brand Logo (`the collected space — Art and Way of Life`)**: โลโก้หลักของ Demo ใช้ไฟล์ภายนอก `FrontEnd/assets/brand/mainlogo-web.png` (พื้นสว่าง) และ `FrontEnd/assets/brand/mainlogo-light.png` (Footer และ Back Office Sidebar) โดยไม่เปลี่ยนตาม Wine Mode

## 10. ลำดับการนำเสนอลูกค้า (15 ขั้นตอน)
1. **Homepage — The Space** (`index.html`): แนะนำภาพรวมเครือข่ายวัฒนธรรมและ San Sai Art Space
2. **Five Cultural Pillars**: แสดง 5 เสาหลัก (*Art · Wine · Public Policy · Way of Life · Health*) — กด `Wine` จะพาไปยังบทความวัฒนธรรมใน Journal
3. **Spaces** (`spaces.html`): ภาพรวมพื้นที่ในเครือข่ายและโครงการในอนาคต
4. **San Sai Art Space** (`sansai.html`): Microsite ของพื้นที่หลัก พร้อมแถบนำทางย่อย (`Overview`, `Exhibition`, `Visit`, `Events`)
5. **Exhibition Detail** (`exhibition-detail.html`): รายละเอียดนิทรรศการ, แท็บข้อมูล, และวิดีโอศิลปิน
6. **Artwork Shop** (`shop.html`): แกลเลอรีผลงานศิลปะ 13 ชิ้น พร้อมตัวกรองหมวดหมู่
7. **Artwork Product Detail**: คลิกการ์ดผลงานเพื่อเปิด Modal ดูรายละเอียดและกดดูภาพเต็มจอ (`Fullscreen`)
8. **Price on request**: ชี้ให้ลูกค้าเห็นการแสดงราคา `Price on request` และปุ่ม `Enquire about this work`
9. **Artwork Enquiry** (`enquiry.html`): หน้าสอบถามผลงานเฉพาะชิ้น *(UI Prototype)*
10. **Journal** (`journal.html`): บทความเชิงวัฒนธรรมครบทั้ง 5 หมวด รวมถึงหมวด `Wine`
11. **Events** (`events.html`): รายการกิจกรรมที่เปิดให้บริการ (ซ่อนกิจกรรมชิมไวน์ชั่วคราวตาม Flag)
12. **Book a Visit** (`book-visit.html`): ฟอร์มจองเข้าชมแกลเลอรี *(UI Prototype)*
13. **Contact** (`contact.html`): ข้อมูลติดต่อและแผนที่ *(แผนที่ Google Maps ต้องใช้อินเทอร์เน็ต)*
14. **Mobile Responsive Navigation**: เปิด DevTools (`390×844`) เพื่อสาธิต Hamburger Menu Drawer และ Layout มือถือ
15. **Payment Interface Preview**:
    - กด `Add to cart` ที่ผลงานใน `shop.html` แล้วเปิด **Cart Drawer** เพื่อแสดง `Total (USD)`, `All prices in USD` และตัวเลือกชำระเงิน 3 ช่องทาง (`Credit / Debit Card`, `PayPal`, `Stripe Checkout`)
    - กด `Proceed to Checkout` เพื่อแสดงหน้า `checkout.html` (สรุปรายการ, การป้องกันรายการที่ยังไม่กำหนดราคา `Price on request`, และปุ่มลิงก์ไปหน้า Enquiry)
    - *หมายเหตุ*: ปุ่มชำระเงินจะถูกปิดไว้สำหรับผลงาน `TBC` และเมื่อ `integrationEnabled: false` ระบบจะไม่อนุญาตให้ทำธุรกรรมจริง
16. **สาธิตการเปิด–ปิด Wine Mode และ Age Gate (8 ขั้นตอนผ่าน Back Office)**:
    1. เปิด `START-DEMO.bat` (Public Demo URL: `http://127.0.0.1:8765/index.html`)
    2. เปิด `START-ADMIN.bat` หรือเข้า `http://127.0.0.1:8765/backend/adminsetting.html` แล้วไปที่ **Website Settings** (`/backend/website-settings.html`) — *ใช้เฉพาะ Local Demo เท่านั้น ไม่ใช่ Authenticated Production Admin*
    3. เปิดเว็บไซต์ `http://127.0.0.1:8765/index.html` ในอีก Tab หนึ่ง
    4. ในหน้า **Website Settings** ให้เปิด **Wine Mode** (`ON`) และกด **Save Settings**
    5. กลับมาที่ `index.html` กดลิงก์ `Wine` แล้วกด **YES, I AM 20 OR OLDER** เพื่อยืนยันอายุผ่าน **Age Gate**
    6. แสดง Wine Content (5 Pillars `Five threads`, `Spaces`, `Journal`, `wine.html` Preview โดย **Wine Online Sales ยังคง Disabled**)
    7. กลับไปที่ `/backend/website-settings.html` ปิด **Wine Mode** (`OFF` หรือกด **Reset to Defaults**) แล้วกด Save
    8. กลับมาตรวจสอบที่ `index.html` ว่า Wine Content และลิงก์ Wine ถูกซ่อนกลับมาเป็น 4 Pillars (`Four threads`) เรียบร้อยแล้ว

## 11. วิธีเปิด Demo โดยไม่ต้องใช้งาน Antigravity
- ปิดโปรแกรม Antigravity ได้เลย
- ไปที่โฟลเดอร์ `C:\Dev Projects\SpaceGallary` (หรือโฟลเดอร์ที่ย้ายไป) แล้ว Double Click `START-DEMO.bat` เพื่อเริ่มสาธิต และ Double Click `STOP-DEMO.bat` เมื่อนำเสนอเสร็จ
- สามารถเปิดหน้ารวมศิลปินได้ที่ `http://127.0.0.1:8765/artists.html` (หรือกดเมนู `Artists` ในแถบนำทางหลัก) ซึ่งเชื่อมโยงกับข้อมูลศิลปินที่เผยแพร่จาก `/backend/manage-artists.html`
- **Gallery & Artwork Linking Demo**: ใน `/backend/artist-form.html` แท็บ `3. Photos & Videos` สามารถกด `Create Artwork from Image` หรือ `Link to Existing Artwork` เพื่อนำภาพจาก Artist Photo Gallery ไปใช้งานใน `/backend/manage-arts.html` (หรือกด `Select from Artist Gallery` ใน Artwork Editor) โดยระบบจะรักษา Media Blob ร่วมกันและแสดงเฉพาะ Series/Theme ของศิลปินที่เลือกบน `shop.html`
- **Closeout Status (`SG-ARTIST-09`)**: Milestone 06 (`ACCEPTED WITH KNOWN LIMITATIONS — PROTOTYPE`) และ Milestone 10 (`COMPLETED — CLIENT DEMO READY`) ผ่านการทดสอบ Automated E2E Sets 1–3 (`42/42 PASS`) เรียบร้อยแล้ว (`Production Readiness: NOT APPROVED`)
- **Artist Profile Commerce (`SG-ARTIST-10` / `SG-ARTIST-11`)**: `REQ-ARTIST-10` ปิดงานระดับ `COMPLETED — CLIENT DEMO READY` แล้ว (`20cf2a4`); ใน `artist.html` สามารถคลิกผลงานในส่วน `Selected Artworks` เพื่อเปิด Product Detail Modal, ดูภาพเพิ่มเติม, Fullscreen และ `Add to cart` ร่วมกับ `shop.html` และ `checkout.html` โดยภาพที่อัปโหลดใน IndexedDB แสดงตรงกันทุกหน้าจอ
- **Configurable Payment Methods (`SG-PAYMENT-01` / `SG-PAYMENT-02` / `SG-PAYMENT-02A`)**: `REQ-PAYMENT-01` (`COMPLETED — CLIENT DEMO READY — PROTOTYPE`, `ba26cd9`) สามารถเปิด/ปิดช่องทางชำระเงิน 0–4 ช่องทาง (`Credit / Debit Card`, `PayPal`, `Stripe Checkout`, `Bank Transfer`) และตั้งค่าข้อมูล Bank Transfer ได้ที่ `/backend/website-settings.html` โดยแสดงเฉพาะช่องทางที่เปิดใช้งานใน Cart Drawer และ Checkout พร้อมตรวจราคาล่าสุดจาก Catalogue ก่อนดำเนินการ (Currency ยังคงเป็น `USD` และ `integrationEnabled: false` ตลอดระยะ Prototype)
- **Journal & Social Sharing (`SG-JOURNAL-01` – `SG-JOURNAL-03`, Milestone 11)**: `ACCEPTED WITH KNOWN LIMITATIONS — PROTOTYPE` (`919b83d`) — จัดการบทความได้ที่ `/backend/manage-journal.html` และ `/backend/journal-form.html` (5 แท็บ พร้อมภาพประกอบใน `IndexedDB`, YouTube/YouTube Shorts/TikTok/Vimeo, Draft Preview); หน้าสาธารณะ `journal.html` และ `index.html` เชื่อมโยงไปยัง Unique URL `journal-detail.html?article=<slug>` พร้อมปุ่ม `Share on Facebook`, `Copy Preview Link`, `Copy Public Link`, `Copy Social Caption` และ `Share via Device` (ใช้ `localStorage` และ `IndexedDB` สำหรับ Client Demo เท่านั้น; `Production Readiness: NOT APPROVED`)
- **Artwork Embedded Video (`SG-PRODUCT-01`, Milestone 12)**: `IMPLEMENTED — PENDING INDEPENDENT ACCEPTANCE` — กำหนด Video URL (`YouTube Watch`, `youtu.be`, `YouTube Shorts`, `Vimeo`) และ Video Title ของผลงานแต่ละชิ้นได้ที่ `/backend/manage-arts.html`; เมื่อเปิด Product Detail Modal (`shop.html` หรือ `artist.html`) กดปุ่ม `▶ Watch Video` เพื่อเปิดเล่นวิดีโอแบบ Inline ภายใน Modal (`Hide Video` หรือปิด Modal เพื่อหยุดและลบ player ทันที)


---

## Milestone 15 — Orders, Enquiries & Manual Payment Records (`BackEnd/manage-orders.html`)

- **Enquiries Inbox**: Enquiries from `FrontEnd/enquiry.html` (`THE_SPACE_ORDERS_V1`) appear in Back Office (`Orders -> Enquiries Inbox`) with USD Quotation, Contact Log, and Convert to Order.
- **Checkout Purchase Requests**: Submitting `FrontEnd/checkout.html` records a prototype `Pending / Unpaid` Order without processing real payment (`"Your purchase request has been recorded in this prototype. No payment has been processed."`).
- **Reservations & Explicit Sale Confirmation**: Explicit Back Office reservation changes artwork status to `Reserved`; full manually recorded payment plus **Confirm Sale (Mark Sold)** changes artwork status to `Sold`.
- **Dashboard Metrics**: `BackEnd/dashboard.html` calculates USD prototype metrics directly from `THE_SPACE_ORDER_SERVICE` (no hardcoded THB mockup).
- **Client UAT Data Portability (`SG-RELEASE-02`):** Use `/backend/data-portability.html` (`THE_SPACE_UAT_BUNDLE_V1`) in **Client UAT Export (Default)** mode (safe, non-transactional) or **Full Private Backup** mode (admin recovery only, never upload to public web root), validate via structured Dry-run Preview, and import onto the hosted UAT origin (`Release/UAT-V1-FINAL/THE-COLLECTED-SPACE-UAT-V1.zip`).
