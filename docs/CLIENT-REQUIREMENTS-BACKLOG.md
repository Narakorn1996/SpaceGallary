# Client Requirements Backlog — The Collected Space (`THE-SPACE-GALLERY`)

- **Document Role**: Single Source of Truth สำหรับ Client Requirements ใหม่ที่รอดำเนินการหลัง Prototype Checkpoint Milestone 06–08
- **Source**: `Client UI and Back Office Revision Notes — 2026-12-13` (รายละเอียดสรุปและส่งมอบผ่าน SG-BRAND-04 Prompt)
- **Development Direction**: `Prototype First, CI4 Later`
- **Default Implementation Status**: `RECORDED — NOT STARTED` (การบันทึก Requirement ไม่ใช่การอนุมัติให้ Implement ทันที)
- **Last Updated**: `2026-12-13`

---

## 1. Proposed Development Roadmap (Milestone 09–17)

| Milestone | Proposed Task | Scope | Priority Tier | Boundary / Gate |
|---|---|---|---|---|
| **Milestone 09** | `SG-COPY-01` | Naming & Editorial Corrections (`Sansai`, Spaces CTA, Journal Heading) | Prototype UI Priority | `ACCEPTED WITH KNOWN LIMITATIONS` |
| **Milestone 10** | `SG-ARTIST-01` – `SG-ARTIST-09` | Public Artists Directory, Gallery-Artwork Linking & Shared Media Lifecycle | Prototype UI Priority | `COMPLETED — CLIENT DEMO READY` |
| **Post-M10 Enhancement** | `SG-ARTIST-10` | Artist Profile Commerce Integration (Product Detail Modal on `artist.html`) | Prototype UI Priority | `COMPLETED — CLIENT DEMO READY` |
| **Post-M10 Enhancement** | `SG-PAYMENT-01` | Configurable Payment Methods (Website Settings + Bank Transfer Option) | Prototype UI Priority | `COMPLETED — CLIENT DEMO READY — PROTOTYPE` |
| **Milestone 11** | `SG-JOURNAL-01` – `SG-JOURNAL-03` | Journal Article Detail, Social Sharing & Validated Video Embed | Prototype UI Priority | `ACCEPTED WITH KNOWN LIMITATIONS — PROTOTYPE` |
| **Milestone 12** | `SG-PRODUCT-01` | Embedded Artwork Video (`WATCH VIDEO`) & Artwork Video Management | Prototype UI Priority | `IMPLEMENTED — PENDING INDEPENDENT ACCEPTANCE` |
| **Milestone 13** | `SG-CMS-01` | Structured Content Management & Spaces Management | Prototype vs Production Review | No Unrestricted Drag-and-Drop Builder |
| **Milestone 14** | `SG-EVENT-01` | Event Management & Microsoft Forms RSVP Link | Prototype vs Production Review | External Form Sync = Future Integration |
| **Milestone 15** | `SG-ORDER-01` | Product, Order & Off-website Payment Record + Dashboard Currency | Prototype vs Production Review | Keep Public Checkout USD + 3 Methods |
| **Milestone 16** | `SG-MEDIA-01` | Customer Management & Central Media Library | Prototype vs Production Review | OneDrive / Graph API = Future Integration |
| **Milestone 17** | `SG-NFC-01` | Artwork Authentication & Secure NFC Sticker Integration | Pending Technical & Business Decision | No Mock/Fake NFC Verification |

> **CodeIgniter 4 Migration**: เริ่มดำเนินการหลัง Client Acceptance และ Prototype Freeze เท่านั้น (`NOT STARTED`) โดยทุกตารางและบริการใน Phase 05–09 ต้องปฏิบัติตาม [`docs/DATABASE-AUDIT-STANDARD.md`](DATABASE-AUDIT-STANDARD.md) อย่างเคร่งครัด

---

## 2. Proposed Back Office Target Modules & Existing Mapping

| # | Target Back Office Module | Existing Module / File Mapping | Status / Notes |
|---|---|---|---|
| 1 | **Dashboard** | `BackEnd/dashboard.html` | Existing Prototype (Demo KPIs & Counts) |
| 2 | **Content Management** | *New Target Module* (REQ-13-01) | Not Started (Structured CMS) |
| 3 | **Spaces Management** | *New Target Module* (REQ-13-02) | Not Started (`Sansai Art Space`) |
| 4 | **Artist Management** | `BackEnd/manage-artists.html`, `BackEnd/artist-form.html` | Implemented (Milestone 05–06; Pending Manual TC-P04) |
| 5 | **Event Management** | `BackEnd/manage-exhibitions.html` *(preserved as module/submodule)* + Event/RSVP (REQ-14-01/02) | Existing Exhibitions + Future Event/RSVP |
| 6 | **Product Management** | `BackEnd/manage-arts.html` | Existing Artwork Management + Future Video/Shop expansion |
| 7 | **Order and Payment Management** | *New Target Module* (REQ-15-02/03) | Not Started (Off-website orders & manual payment record) |
| 8 | **Customer Management** | `BackEnd/manage-customers.html` | Existing Prototype + Future Customer/Purchase History (REQ-16-01) |
| 9 | **Media Library** | `THE_SPACE_MEDIA_DB` (IndexedDB per-artist prototype) | Future Central Media Library + OneDrive/Hi-Res (REQ-16-02) |
| 10 | **Website Settings** | `BackEnd/website-settings.html` | Implemented (Wine Mode, Age Gate, Social Media) |

---

## 3. Detailed Client Requirements (REQ-09-01 to REQ-17-01)

### Milestone 09 — Naming & Editorial Corrections (`SG-COPY-01`)

#### REQ-09-01 — Sansai Naming Standard
- **Requirement ID**: `REQ-09-01`
- **Title**: Sansai Naming Standard
- **Source**: `Client UI and Back Office Revision Notes — 2026-12-13`
- **Client Requirement**: กำหนดมาตรฐานการเขียนให้เป็น `Sansai`, `Sansai Art Space`, และ `SANSAI ART SPACE` แทน `San Sai` ในทุกจุดที่แสดงต่อผู้ใช้ (Homepage, Spaces, Sansai Microsite, Journal, Events, Shop, Artist Profile, Contact, Checkout, Footer, Back Office, Seed Data, JS-rendered Content, Breadcrumbs, Page Titles, SEO Metadata, Alt Text)
- **Proposed Solution**: ค้นหาและปรับ Display Copy อย่างเป็นระบบ โดยรักษา Primary Key, Internal Identifier (`sansai`), Browser Storage Key, URL, File Name (`sansai.html`), ที่อยู่ทางราชการ, แผนที่, ข้อความกฎหมายที่อ้างอิงตามต้นฉบับ (จัดทำ Exception Inventory) และไม่แก้ไขรูปภาพที่มีข้อความเดิมฝังอยู่
- **Current System Status**: ปัจจุบันใช้ `San Sai` / `San Sai Art Space` ในหลายหน้าและ Seed Data
- **Affected FrontEnd Pages**: `index.html`, `spaces.html`, `sansai.html`, `journal.html`, `events.html`, `exhibition-detail.html`, `shop.html`, `artist.html`, `contact.html`, `checkout.html`, `components/footer.html`, `assets/js/data.js`, `assets/js/main.js`
- **Affected Back Office Modules**: `manage-artists.html`, `manage-arts.html`, `manage-exhibitions.html`, `dashboard.html`
- **Data Model Impact**: Display text ใน Seed Data เท่านั้น (ไม่เปลี่ยน `id` / `slug` / storage keys)
- **Dependency**: None (กำหนด Exception Inventory สำหรับที่อยู่ราชการ/กฎหมายก่อนแก้)
- **Priority**: High (P1)
- **Proposed Milestone**: Milestone 09 (`SG-COPY-01`)
- **Acceptance Criteria**: ทุกจุดแสดงผลสาธารณะและ Back Office ใช้ `Sansai` ตามมาตรฐาน ยกเว้นรายการใน Exception Inventory; ไม่กระทบ Storage Keys, URLs หรือ `30/30` Base64 Images
- **Approval Status**: Accepted (`SG-COPY-02`)
- **Implementation Status**: `ACCEPTED WITH KNOWN LIMITATIONS`
- **Prototype / Production Boundary**: Prototype UI Copy Only (Production CI4 Views/DB Seed จะใช้มาตรฐานเดียวกัน)

#### REQ-09-02 — Spaces CTA
- **Requirement ID**: `REQ-09-02`
- **Title**: Spaces CTA (`Visit Microsite` -> `Visit this Space`)
- **Source**: `Client UI and Back Office Revision Notes — 2026-12-13`
- **Client Requirement**: เปลี่ยนปุ่ม `Visit Microsite` เป็น `Visit this Space` โดยรักษา URL และ Navigation Behavior เดิม
- **Proposed Solution**: อัปเดต Label ปุ่มใน `FrontEnd/spaces.html` และจุดที่ Render Card ของ Spaces
- **Current System Status**: แสดงคำว่า `Visit Microsite`
- **Affected FrontEnd Pages**: `FrontEnd/spaces.html` (และจุดอ้างอิงที่เกี่ยวข้อง)
- **Affected Back Office Modules**: None
- **Data Model Impact**: None
- **Dependency**: None
- **Priority**: Medium (P2)
- **Proposed Milestone**: Milestone 09 (`SG-COPY-01`)
- **Acceptance Criteria**: ปุ่มแสดง `Visit this Space` และยังคงนำทางไปยัง `sansai.html` ตามเดิม
- **Approval Status**: Accepted (`SG-COPY-02`)
- **Implementation Status**: `ACCEPTED WITH KNOWN LIMITATIONS`
- **Prototype / Production Boundary**: Prototype UI Copy

#### REQ-09-03 — Journal Heading
- **Requirement ID**: `REQ-09-03`
- **Title**: Journal Heading (`Art, public policy, way of life and health` -> `Art and way of life`)
- **Source**: `Client UI and Back Office Revision Notes — 2026-12-13`
- **Client Requirement**: เปลี่ยนหัวข้อ Journal จาก `Art, public policy, way of life and health` เป็น `Art and way of life` โดยรักษา Category Filters, Article Data และ Wine Visibility Logic เดิม
- **Proposed Solution**: อัปเดตข้อความ Heading ใน `FrontEnd/journal.html` โดยไม่แตะ Filter Logic และ Wine Visibility
- **Current System Status**: แสดง `Art, public policy, way of life and health`
- **Affected FrontEnd Pages**: `FrontEnd/journal.html`
- **Affected Back Office Modules**: None
- **Data Model Impact**: None
- **Dependency**: None
- **Priority**: Medium (P2)
- **Proposed Milestone**: Milestone 09 (`SG-COPY-01`)
- **Acceptance Criteria**: Heading แสดง `Art and way of life`; Category Filters และ Wine Mode Logic ทำงานเหมือนเดิม
- **Approval Status**: Accepted (`SG-COPY-02`)
- **Implementation Status**: `ACCEPTED WITH KNOWN LIMITATIONS`
- **Prototype / Production Boundary**: Prototype UI Copy

---

### Milestone 10 — Artists Directory (`SG-ARTIST-01`)

#### REQ-10-01 — Main Navigation Artists
- **Requirement ID**: `REQ-10-01`
- **Title**: Main Navigation `ARTISTS` Menu
- **Source**: `Client UI and Back Office Revision Notes — 2026-12-13`
- **Client Requirement**: เพิ่มเมนู `Artists` ใน Public Main Navigation และ Mobile Navigation ตำแหน่ง `THE SPACE | SPACES | JOURNAL | ARTISTS | EVENTS | SHOP` พร้อมรักษา Responsive Layout
- **Proposed Solution**: อัปเดต `FrontEnd/components/header.html`, Navigation ในทุกหน้า FrontEnd และ Mobile Drawer ใน `FrontEnd/assets/js/main.js`
- **Current System Status**: Main Navigation มี `THE SPACE | SPACES | JOURNAL | EVENTS | SHOP` (ยังไม่มี `ARTISTS`)
- **Affected FrontEnd Pages**: `components/header.html` และทุกหน้า FrontEnd HTML (19 หน้า)
- **Affected Back Office Modules**: None
- **Data Model Impact**: None
- **Dependency**: `REQ-10-02` (`artists.html`)
- **Priority**: High (P1)
- **Proposed Milestone**: Milestone 10 (`SG-ARTIST-01`)
- **Acceptance Criteria**: เมนู `ARTISTS` แสดงในตำแหน่งที่กำหนดทั้ง Desktop และ Mobile Drawer โดยไม่เกิด Header Wrap/Overflow
- **Approval Status**: Pending Remaining Acceptance (`SG-ARTIST-05`: Gallery Multi-upload/Reorder/Unpublish/Remove `PASS`; Edit Artwork & Exhibition Union `PASS`; Replace/Invalid-ID/Artwork Upload `BLOCKED` on MCP tool — see `Review/SG-ARTIST-05/REMAINING-MANUAL-TESTS.md`)
- **Implementation Status**: `PENDING MANUAL ACCEPTANCE`
- **Prototype / Production Boundary**: Prototype UI Navigation (CI4 Shared Layout Partial ในอนาคต)

#### REQ-10-02 — Public Artists Directory
- **Requirement ID**: `REQ-10-02`
- **Title**: Public Artists Directory (`artists.html`)
- **Source**: `Client UI and Back Office Revision Notes — 2026-12-13`
- **Client Requirement**: สร้างหน้า `artists.html` แสดง Artist Portrait, Artist Name, Specialty, Currently Exhibiting Status และปุ่ม/ลิงก์ View Profile ไปยัง `artist.html?artist={slug}` โดยแสดงเฉพาะ Published Artists แม้ยังไม่มีผลงานเปิดขายใน Shop (`Narongchai Pratummat` เป็น Default Public Artist; Demo Artist 02 & 03 Hidden by default)
- **Proposed Solution**: สร้าง `FrontEnd/artists.html` อ่านข้อมูลจาก `THE_SPACE_CATALOGUE_SERVICE` และ Media จาก `THE_SPACE_MEDIA_DB` ตาม Architecture ปัจจุบัน
- **Current System Status**: มี `FrontEnd/artist.html` (Profile รายคน) แต่ยังไม่มีหน้า Directory (`artists.html`)
- **Affected FrontEnd Pages**: *New* `FrontEnd/artists.html`, `FrontEnd/assets/js/main.js`, `FrontEnd/assets/css/style.css`
- **Affected Back Office Modules**: `BackEnd/manage-artists.html` (ใช้ข้อมูลร่วมกัน)
- **Data Model Impact**: ใช้ Artist Master Schema เดิม (ไม่ต้องสร้างซ้ำ)
- **Dependency**: Existing `THE_SPACE_CATALOGUE_SERVICE`
- **Priority**: High (P1)
- **Proposed Milestone**: Milestone 10 (`SG-ARTIST-01`)
- **Acceptance Criteria**: แสดงเฉพาะ Published Artists ครบ Portrait/Placeholder, Name, Specialty, Currently Exhibiting, ลิงก์ไปยัง `artist.html?artist={slug}` และทำงานได้แม้ Artist ยังไม่มี Artwork ใน Shop
- **Approval Status**: Pending Remaining Acceptance (`SG-ARTIST-05`: Gallery Multi-upload/Reorder/Unpublish/Remove `PASS`; Edit Artwork & Exhibition Union `PASS`; Replace/Invalid-ID/Artwork Upload `BLOCKED` on MCP tool — see `Review/SG-ARTIST-05/REMAINING-MANUAL-TESTS.md`)
- **Implementation Status**: `PENDING MANUAL ACCEPTANCE`
- **Prototype / Production Boundary**: Prototype Static Page + Browser Storage -> Production CI4 Controller/View

#### REQ-10-03 — Artist Directory Management
- **Requirement ID**: `REQ-10-03`
- **Title**: Artist Directory Management Integration
- **Source**: `Client UI and Back Office Revision Notes — 2026-12-13`
- **Client Requirement**: ใช้ Artist Management และ Artist Profile Form เดิมในการกำหนดภาพศิลปินและสถานะเผยแพร่ โดยไม่สร้าง Artist Master Data ซ้ำ และรักษา Adaptive Artist Selector ใน Shop เดิม
- **Proposed Solution**: เชื่อมสถานะ `published` และ Portrait จาก `manage-artists.html` / `artist-form.html` กับหน้า `artists.html` โดยแยก `showInShop` (แสดงใน Shop) ออกจาก `published` (แสดงใน Directory)
- **Current System Status**: `manage-artists.html` และ `artist-form.html` รองรับ `published`, `showInShop`, `currentlyExhibiting`, และ Portrait แล้ว
- **Affected FrontEnd Pages**: `FrontEnd/artists.html`, `FrontEnd/shop.html`
- **Affected Back Office Modules**: `BackEnd/manage-artists.html`, `BackEnd/artist-form.html`
- **Data Model Impact**: ใช้ Fields เดิม (`published`, `showInShop`, `currentlyExhibiting`, `portraitMediaId`)
- **Dependency**: `REQ-10-02`
- **Priority**: Medium (P2)
- **Proposed Milestone**: Milestone 10 (`SG-ARTIST-01`)
- **Acceptance Criteria**: การเปลี่ยน `published` ใน Back Office ส่งผลต่อ `artists.html` ทันทีโดยไม่กระทบ Adaptive Artist Selector ใน `shop.html`
- **Approval Status**: Pending Remaining Acceptance (`SG-ARTIST-05`: Gallery Multi-upload/Reorder/Unpublish/Remove `PASS`; Edit Artwork & Exhibition Union `PASS`; Replace/Invalid-ID/Artwork Upload `BLOCKED` on MCP tool — see `Review/SG-ARTIST-05/REMAINING-MANUAL-TESTS.md`)
- **Implementation Status**: `PENDING MANUAL ACCEPTANCE`
- **Prototype / Production Boundary**: Prototype Local Persistence -> Production MySQL

---

### Milestone 11 — Journal & Social Sharing (`SG-JOURNAL-01`)

#### REQ-11-01 — Journal Article Detail
- **Requirement ID**: `REQ-11-01`
- **Title**: Journal Article Detail & Unique URL
- **Source**: `Client UI and Back Office Revision Notes — 2026-12-13`
- **Client Requirement**: แต่ละบทความต้องมีหน้ารายละเอียดและ Unique URL
- **Proposed Solution**: Prototype ใช้ `journal-detail.html?slug=article-slug` (Static + JS Routing); Production ใช้ `/journal/article-slug` (CI4 Route)
- **Current System Status**: บทความ Journal แสดงเฉพาะ Card/Modal บน `journal.html` ยังไม่มีหน้า Detail แยกต่อ URL
- **Affected FrontEnd Pages**: *New* `FrontEnd/journal-detail.html`, `FrontEnd/journal.html`, `FrontEnd/index.html`, `FrontEnd/assets/js/main.js`
- **Affected Back Office Modules**: Future Journal Content Management (`REQ-11-04`)
- **Data Model Impact**: เพิ่ม `slug`, `summary`, `content`, `coverImage`, `author`, `publishedDate`, `status`, `videoLinks`, `seoMeta` ใน Journal Data Model
- **Dependency**: None
- **Priority**: High (P1)
- **Proposed Milestone**: Milestone 11 (`SG-JOURNAL-01`)
- **Acceptance Criteria**: เปิดบทความผ่าน `journal-detail.html?slug=...` ได้ครบทุกบทความ รองรับ Invalid Slug fallback
- **Approval Status**: Pending Milestone 11 Approval
- **Implementation Status**: `RECORDED — NOT STARTED`
- **Prototype / Production Boundary**: Prototype Query-string URL -> Production Clean URL & Server-side OG Tags

#### REQ-11-02 — Journal Social Sharing
- **Requirement ID**: `REQ-11-02`
- **Title**: Journal Social Sharing
- **Source**: `Client UI and Back Office Revision Notes — 2026-12-13`
- **Client Requirement**: รองรับการแชร์บทความไปยัง Facebook, Copy Article Link, Device-native Share (`navigator.share`) และนำ URL ไปเผยแพร่ต่อใน Instagram ตามช่องทางที่รองรับ
- **Proposed Solution**: สร้าง Share Toolbar บน `journal-detail.html` (Facebook Share Dialog URL, Copy Link to Clipboard, Web Share API Fallback, Copy Link guidance สำหรับ Instagram) โดยไม่สร้าง Auto-post ไปยัง Instagram Feed (Auto-posting & Social API Integration เป็น Future Requirement แยกต่างหาก)
- **Current System Status**: ยังไม่มี Social Sharing บนบทความ Journal
- **Affected FrontEnd Pages**: `FrontEnd/journal-detail.html`
- **Affected Back Office Modules**: Optional Share/OG Preview metadata (`REQ-11-04`)
- **Data Model Impact**: SEO / Open Graph fields (`ogTitle`, `ogDescription`, `ogImage`)
- **Dependency**: `REQ-11-01`
- **Priority**: Medium (P2)
- **Proposed Milestone**: Milestone 11 (`SG-JOURNAL-01`)
- **Acceptance Criteria**: ปุ่ม Facebook Share, Copy Link, และ Native Share ทำงานได้บน Desktop/Mobile; ไม่มีการอ้างสิทธิ์ Auto-post Instagram
- **Approval Status**: Pending Milestone 11 Approval
- **Implementation Status**: `RECORDED — NOT STARTED`
- **Prototype / Production Boundary**: Prototype Client-side Share Links -> Production Server-rendered OG Tags สำหรับ Social Crawlers

#### REQ-11-03 — Journal Video Embed
- **Requirement ID**: `REQ-11-03`
- **Title**: Journal Video Embed (YouTube & TikTok)
- **Source**: `Client UI and Back Office Revision Notes — 2026-12-13`
- **Client Requirement**: รองรับการฝังวิดีโอ YouTube และ TikTok ในบทความ Journal
- **Proposed Solution**: ใช้ Strict URL Allowlist Validation (YouTube / TikTok เท่านั้น), Responsive 16:9 / Vertical Embed แบบ Click-to-load พร้อม External Link Fallback และปฏิเสธ Arbitrary HTML Embed
- **Current System Status**: Journal ยังไม่มี Video Embed
- **Affected FrontEnd Pages**: `FrontEnd/journal-detail.html`, `FrontEnd/assets/css/style.css`
- **Affected Back Office Modules**: `REQ-11-04`
- **Data Model Impact**: `videoLinks[]` array บน Journal Item
- **Dependency**: `REQ-11-01`
- **Priority**: Medium (P2)
- **Proposed Milestone**: Milestone 11 (`SG-JOURNAL-01`)
- **Acceptance Criteria**: Validated YouTube/TikTok URL เล่นแบบ Click-to-load ได้โดยไม่ Overflow บน Mobile; Arbitrary HTML/Script ถูกบล็อก
- **Approval Status**: Pending Milestone 11 Approval
- **Implementation Status**: `RECORDED — NOT STARTED`
- **Prototype / Production Boundary**: Prototype Client Validation -> Production Server Sanitization & CSP

#### REQ-11-04 — Journal Content Management
- **Requirement ID**: `REQ-11-04`
- **Title**: Journal Content Management
- **Source**: `Client UI and Back Office Revision Notes — 2026-12-13`
- **Client Requirement**: รองรับการจัดการ Article ID, Slug, Title, Summary, Content, Category, Cover Image, Author, Published Date, Publication Status, Video Links และ SEO / Open Graph Fields ใน Back Office
- **Proposed Solution**: เพิ่ม Journal Management UI ภายใต้ Back Office (เชื่อม Shared Service) ในระยะ Prototype และเชื่อมต่อ Database ใน Production (ไม่เชื่อม External Social Media APIs)
- **Current System Status**: บทความ Journal ถูก Hardcode อยู่ใน `FrontEnd/assets/js/data.js` / `main.js`
- **Affected FrontEnd Pages**: `FrontEnd/journal.html`, `FrontEnd/journal-detail.html`
- **Affected Back Office Modules**: Content Management (`REQ-13-01` / Journal submodule)
- **Data Model Impact**: Journal Entity Schema (`id`, `slug`, `title`, `summary`, `content`, `category`, `coverImage`, `author`, `publishedDate`, `status`, `videoLinks`, `seo`)
- **Dependency**: `REQ-11-01`
- **Priority**: Medium (P2)
- **Proposed Milestone**: Milestone 11 (`SG-JOURNAL-01`)
- **Acceptance Criteria**: สร้าง/แก้ไข/Publish บทความพร้อม Video & SEO Fields ได้ใน Prototype
- **Approval Status**: Pending Milestone 11 Approval
- **Implementation Status**: `RECORDED — NOT STARTED`
- **Prototype / Production Boundary**: Prototype localStorage/IndexedDB -> Production CI4 + MySQL (แยกความสามารถ Server-side OG Preview)

---

### Milestone 12 — Artwork Video Integration (`SG-PRODUCT-01`)

#### REQ-12-01 — Embedded Artwork Video
- **Requirement ID**: `REQ-12-01`
- **Title**: Embedded Artwork Video (`WATCH VIDEO` in Artwork Detail)
- **Source**: `Client UI and Back Office Revision Notes — 2026-12-13`
- **Client Requirement**: เปลี่ยน `WATCH VIDEO` ให้สามารถเล่นวิดีโอ YouTube ภายใน Artwork Detail ได้โดยตรง
- **Proposed Solution**: ใช้ Responsive Embed แบบ Click-to-load ภายใน Artwork Detail Modal (ห้าม Auto-play และต้องไม่เกิด Horizontal Overflow บน Mobile) แสดงเฉพาะผลงานที่มี Video URL ถูกต้อง
- **Current System Status**: `WATCH VIDEO` ใน Artwork Detail เป็นลิงก์/ปุ่มหรือยังไม่มี YouTube Inline Embed
- **Affected FrontEnd Pages**: `FrontEnd/shop.html`, `FrontEnd/artist.html`, `FrontEnd/assets/js/main.js`, `FrontEnd/assets/css/style.css`
- **Affected Back Office Modules**: `BackEnd/manage-arts.html` (`REQ-12-02`)
- **Data Model Impact**: ใช้/ขยาย `videoUrl`, `videoTitle`, `videoDescription` บน Artwork Record
- **Dependency**: Validated YouTube URL parser
- **Priority**: Medium (P2)
- **Proposed Milestone**: Milestone 12 (`SG-PRODUCT-01`)
- **Acceptance Criteria**: คลิก `WATCH VIDEO` แล้วโหลด YouTube Player ภายใน Artwork Detail ได้บน Desktop/Mobile โดยไม่มี Auto-play หรือ Overflow
- **Approval Status**: Accepted with Known Limitations — Prototype (`SG-PRODUCT-02`)
- **Implementation Status**: `ACCEPTED WITH KNOWN LIMITATIONS — PROTOTYPE`
- **Prototype / Production Boundary**: Prototype YouTube Embed -> Production Server-validated Video Metadata

#### REQ-12-02 — Artwork Video Management
- **Requirement ID**: `REQ-12-02`
- **Title**: Artwork Video Management
- **Source**: `Client UI and Back Office Revision Notes — 2026-12-13`
- **Client Requirement**: เพิ่มการจัดการ Video URL, Video Title และ Description ใน Artwork / Product Management โดยแยกจาก Artist Profile Video และแสดง Video Section เฉพาะผลงานที่มี Video URL ถูกต้อง
- **Proposed Solution**: เพิ่ม Video Fields ในฟอร์มแก้ไขผลงานของ `BackEnd/manage-arts.html` พร้อม Validation ให้เฉพาะ Valid YouTube URL
- **Current System Status**: `manage-arts.html` ยังไม่มีฟอร์ม Video Title / Description แยกเฉพาะต่อ Artwork
- **Affected FrontEnd Pages**: `FrontEnd/shop.html`, `FrontEnd/artist.html`
- **Affected Back Office Modules**: `BackEnd/manage-arts.html` (Product Management)
- **Data Model Impact**: Artwork Entity (`videoUrl`, `videoTitle`, `videoDescription`) แยกจาก Artist `videos[]`
- **Dependency**: `REQ-12-01`
- **Priority**: Medium (P2)
- **Proposed Milestone**: Milestone 12 (`SG-PRODUCT-01`)
- **Acceptance Criteria**: บันทึกและแก้ไข Video URL/Title/Description ต่อ Artwork ได้จริง และไม่ปะปนกับ Artist Profile Video
- **Approval Status**: Accepted with Known Limitations — Prototype (`SG-PRODUCT-02`)
- **Implementation Status**: `ACCEPTED WITH KNOWN LIMITATIONS — PROTOTYPE`
- **Prototype / Production Boundary**: Prototype Admin Form -> Production CI4 CRUD

---

### Milestone 13 — Content & Spaces Management (`SG-CMS-01`)

#### REQ-13-01 — Content Management
- **Requirement ID**: `REQ-13-01`
- **Title**: Structured Content Management Module
- **Source**: `Client UI and Back Office Revision Notes — 2026-12-13`
- **Client Requirement**: รองรับ Navigation Management, Homepage Text Management, Image Management, Section Visibility, Section Ordering และ Controlled Layout Options
- **Proposed Solution**: ออกแบบเป็น Structured Content Management Schema (Form-based sections + order/visibility toggles) แทน Unrestricted Drag-and-drop Page Builder ในระยะ Prototype
- **Current System Status**: ข้อความและลำดับ Section บน Homepage/Navigation อยู่ใน Static HTML/JS
- **Affected FrontEnd Pages**: `index.html`, `components/header.html`, `components/footer.html`
- **Affected Back Office Modules**: *New Target Module*: Content Management
- **Data Model Impact**: Site Content / Section Configuration Schema
- **Dependency**: Review Prototype vs Production Architecture before start
- **Priority**: Medium (P2)
- **Proposed Milestone**: Milestone 13 (`SG-CMS-01`)
- **Acceptance Criteria**: ผู้ดูแลเปิด/ปิด Section, จัดลำดับ และแก้ไขข้อความ/ภาพหลักได้ผ่าน Structured Form โดยไม่ทำลาย Layout
- **Approval Status**: Pending Milestone 13 Scope Review
- **Implementation Status**: `RECORDED — NOT STARTED`
- **Prototype / Production Boundary**: Structured Form Prototype -> Production CI4 CMS Tables

#### REQ-13-02 — Spaces Management
- **Requirement ID**: `REQ-13-02`
- **Title**: Spaces Management (`Sansai Art Space` & Future Spaces)
- **Source**: `Client UI and Back Office Revision Notes — 2026-12-13`
- **Client Requirement**: รองรับการเพิ่ม ลบ แก้ไข และเผยแพร่ข้อมูล Space / Microsite (ปัจจุบันคือ `Sansai Art Space`) พร้อม Space ID, Slug, Name, Description, Hero Image, Address, Opening Hours, Contact, Gallery Images, Related Artists, Related Exhibitions, Related Events และ Publication Status รวมถึง Archive / Dependency Protection เมื่อลบรายการที่มีความสัมพันธ์
- **Proposed Solution**: สร้าง Space Master Data Service และ Spaces Management UI ใน Back Office พร้อม Dependency Check ก่อน Archive/Delete
- **Current System Status**: `spaces.html` และ `sansai.html` เป็น Static Pages
- **Affected FrontEnd Pages**: `spaces.html`, `sansai.html` (และ Dynamic Space Detail ในอนาคต)
- **Affected Back Office Modules**: *New Target Module*: Spaces Management
- **Data Model Impact**: Space Entity Schema + Foreign Key Relations to Artists/Exhibitions/Events
- **Dependency**: Milestone 09 (`Sansai` naming), Review Prototype vs Production Architecture
- **Priority**: Medium (P2)
- **Proposed Milestone**: Milestone 13 (`SG-CMS-01`)
- **Acceptance Criteria**: จัดการข้อมูล Space และความสัมพันธ์กับ Artist/Exhibition/Event ได้พร้อม Archive Protection
- **Approval Status**: Pending Milestone 13 Scope Review
- **Implementation Status**: `RECORDED — NOT STARTED`
- **Prototype / Production Boundary**: Prototype Shared Service -> Production CI4 Relational DB

---

### Milestone 14 — Event Management & RSVP (`SG-EVENT-01`)

#### REQ-14-01 — Event Management
- **Requirement ID**: `REQ-14-01`
- **Title**: Event Management Module
- **Source**: `Client UI and Back Office Revision Notes — 2026-12-13`
- **Client Requirement**: รองรับ Create, Edit, Archive/Delete และ Publish Events พร้อม Event Title, Category, Description, Space, Date, Time, Image, Video URL และ Publication Status โดยรักษา Wine Mode และ Wine Events Logic เดิม
- **Proposed Solution**: ขยาย Event Catalogue Service ใน Back Office โดยรักษาการเชื่อมโยงกับ `manage-exhibitions.html` และ `isWineEventsEnabled()` Guard *(Gap Analysis from SG-ARTIST-05: เพิ่มความสามารถ Edit Exhibition, Remove Artwork from Exhibition, Reorder Artworks, และ Archive Exhibition ใน Milestone 14)*
- **Current System Status**: Events อยู่ใน `FrontEnd/assets/js/data.js` (`events`)
- **Affected FrontEnd Pages**: `index.html` (`#homeE`), `events.html`, `exhibition-detail.html`, `book-event.html`
- **Affected Back Office Modules**: Event Management (เชื่อมกับ `manage-exhibitions.html`)
- **Data Model Impact**: Event Entity Schema (`id`, `title`, `category`, `description`, `spaceId`, `date`, `time`, `image`, `videoUrl`, `rsvpUrl`, `status`, `isWineEvent`)
- **Dependency**: Preserve `THE_SPACE_FEATURES.wineEventsEnabled`
- **Priority**: Medium (P2)
- **Proposed Milestone**: Milestone 14 (`SG-EVENT-01`)
- **Acceptance Criteria**: สร้าง/แก้ไข/Archive/Publish Event ได้ใน Back Office และ Wine Event ยังคงถูกซ่อนเมื่อ Wine Mode/Wine Events ปิดอยู่
- **Approval Status**: Pending Milestone 14 Scope Review
- **Implementation Status**: `RECORDED — NOT STARTED`
- **Prototype / Production Boundary**: Prototype Local CRUD -> Production CI4 DB

#### REQ-14-02 — Microsoft Forms RSVP
- **Requirement ID**: `REQ-14-02`
- **Title**: Microsoft Forms RSVP URL per Event
- **Source**: `Client UI and Back Office Revision Notes — 2026-12-13`
- **Client Requirement**: แต่ละ Event สามารถกำหนด RSVP URL ของ Microsoft Forms จาก Back Office ได้ และเมื่อผู้ใช้กด RSVP / Book ให้เปิดลิงก์ที่ได้รับอนุมัติ (การ Sync ข้อมูลผู้ตอบกลับเข้าสู่ระบบเป็น Future Integration แยกต่างหาก)
- **Proposed Solution**: เพิ่ม Validated HTTPS Microsoft Forms URL (`forms.office.com` / `forms.microsoft.com` allowlist) ต่อ Event และอัปเดตปุ่ม RSVP/Book บน Public Event UI ให้เปิดลิงก์ดังกล่าวเมื่อตั้งค่าไว้
- **Current System Status**: `book-event.html` เป็น Prototype Form ภายในเว็บไซต์
- **Affected FrontEnd Pages**: `events.html`, `exhibition-detail.html`, `book-event.html`
- **Affected Back Office Modules**: Event Management (`REQ-14-01`)
- **Data Model Impact**: `rsvpUrl` field บน Event Schema
- **Dependency**: `REQ-14-01`
- **Priority**: Medium (P2)
- **Proposed Milestone**: Milestone 14 (`SG-EVENT-01`)
- **Acceptance Criteria**: กำหนด/แก้ไข Microsoft Forms RSVP URL ต่อ Event ได้และปุ่ม RSVP นำทางไปยัง URL ที่อนุมัติ (ไม่มีการสร้าง API Sync จริงใน Prototype)
- **Approval Status**: Pending Milestone 14 Scope Review
- **Implementation Status**: `RECORDED — NOT STARTED`
- **Prototype / Production Boundary**: External Link Handoff (Prototype) vs Microsoft Graph/Forms Webhook Sync (Future Production)

---

### Milestone 15 — Product, Order & Payment Management (`SG-ORDER-01`)

#### REQ-15-01 — Product Management
- **Requirement ID**: `REQ-15-01`
- **Title**: Expanded Product Management
- **Source**: `Client UI and Back Office Revision Notes — 2026-12-13`
- **Client Requirement**: ขยาย Artwork Management เดิมให้รองรับการบริหารรายการที่เสนอขายบนเว็บไซต์ พร้อมรักษา Artist Relationship, Original Artwork Images, USD Pricing และ `Price on request`
- **Proposed Solution**: ต่อยอด `BackEnd/manage-arts.html` ให้รองรับ Product visibility, pricing status (`USD` / `Price on request`), และ inventory flags
- **Current System Status**: `BackEnd/manage-arts.html` จัดการ Artworks + Artist Assignment + USD/TBC อยู่แล้ว
- **Affected FrontEnd Pages**: `FrontEnd/shop.html`, `FrontEnd/artist.html`
- **Affected Back Office Modules**: `BackEnd/manage-arts.html` (Product Management)
- **Data Model Impact**: ขยาย Artwork/Product Schema โดยรักษา `NP-01`–`NP-13` และ `30/30` Base64 Images
- **Dependency**: Milestone 05 (`manage-arts.html`), Milestone 12 (`REQ-12-02`)
- **Priority**: Medium (P2)
- **Proposed Milestone**: Milestone 15 (`SG-ORDER-01`)
- **Acceptance Criteria**: จัดการสถานะการขายและราคา USD / `Price on request` ได้โดยไม่กระทบ Original Artwork Images
- **Approval Status**: Pending Milestone 15 Scope Review
- **Implementation Status**: `RECORDED — NOT STARTED`
- **Prototype / Production Boundary**: Prototype Catalog UI -> Production CI4 Inventory

#### REQ-15-02 — Order Management
- **Requirement ID**: `REQ-15-02`
- **Title**: Off-website Order & Enquiry Lifecycle Management
- **Source**: `Client UI and Back Office Revision Notes — 2026-12-13`
- **Client Requirement**: รองรับการบันทึกคำสั่งซื้อที่เกิดจากการติดต่อและเจรจาซื้อขายนอกเว็บไซต์ พร้อมสถานะ: `Enquiry`, `Quotation`, `Pending Confirmation`, `Reserved`, `Awaiting Payment`, `Payment Confirmed`, `Delivery / Collection`, `Completed`, `Cancelled`
- **Proposed Solution**: สร้าง Order Management Module ใน Back Office เพื่อบันทึก Enquiry/Order และติดตาม Status Workflow
- **Current System Status**: Enquiries ถูกแสดงแบบจำลองใน `manage-customers.html` ยังไม่มี Order Lifecycle Management เต็มรูปแบบ
- **Affected FrontEnd Pages**: `enquiry.html`, `checkout.html` (Future status integration)
- **Affected Back Office Modules**: *New Target Module*: Order and Payment Management
- **Data Model Impact**: Order Entity Schema (`orderId`, `customerId`, `artworkId`, `artistId`, `amountUsd`, `status`, `notes`, `timestamps`)
- **Dependency**: `REQ-15-01`, `REQ-16-01`
- **Priority**: Medium (P2)
- **Proposed Milestone**: Milestone 15 (`SG-ORDER-01`)
- **Acceptance Criteria**: สร้างและเปลี่ยนสถานะ Order ครบทั้ง 9 สถานะได้ใน Back Office
- **Approval Status**: Pending Milestone 15 Scope Review
- **Implementation Status**: `RECORDED — NOT STARTED`
- **Prototype / Production Boundary**: Prototype Order Log -> Production CI4 Transactional DB

#### REQ-15-03 — Off-website Payment
- **Requirement ID**: `REQ-15-03`
- **Title**: Off-website Manual Payment Record (Back Office Only)
- **Source**: `Client UI and Back Office Revision Notes — 2026-12-13`
- **Client Requirement**: ระยะปัจจุบันใช้การพูดคุยและซื้อขายนอกเว็บไซต์ (อาจชำระผ่านการโอนเงินธนาคาร) ก่อนเชื่อม Payment Service ในอนาคต
- **Proposed Solution**: สร้าง **Manual Payment Record** เฉพาะใน Back Office (`Order and Payment Management`) สำหรับบันทึกหลักฐาน/สถานะการชำระเงินนอกเว็บไซต์ โดย **ห้าม** นำ Bank Transfer หรือ PromptPay กลับมาใน Public Checkout (`checkout.html` ต้องคง `USD`, `integrationEnabled: false`, และ 3 ช่องทาง: `Credit / Debit Card`, `PayPal`, `Stripe Checkout`)
- **Current System Status**: Public Checkout แสดงเฉพาะ 3 ช่องทาง (`integrationEnabled: false`, `USD`); ยังไม่มี Back Office Manual Payment Record
- **Affected FrontEnd Pages**: None (ห้ามเปลี่ยน Public Checkout)
- **Affected Back Office Modules**: *New Target Module*: Order and Payment Management
- **Data Model Impact**: Payment Record Schema (`paymentId`, `orderId`, `channel`, `referenceNo`, `paidAmountUsd`, `verifiedBy`, `verifiedAt`)
- **Dependency**: `REQ-15-02`
- **Priority**: Medium (P2)
- **Proposed Milestone**: Milestone 15 (`SG-ORDER-01`)
- **Acceptance Criteria**: Back Office บันทึก Manual Payment จากการเจรจานอกเว็บไซต์ได้; Public Checkout ยังคงแสดงเฉพาะ 3 วิธีในสกุล USD
- **Approval Status**: Pending Milestone 15 Scope Review
- **Implementation Status**: `RECORDED — NOT STARTED`
- **Prototype / Production Boundary**: Back Office Manual Log (Prototype) vs Payment Gateway Webhook (Production)

#### REQ-15-04 — Dashboard Currency Consistency
- **Requirement ID**: `REQ-15-04`
- **Title**: Dashboard Currency Consistency & Demo/Verified Data Separation
- **Source**: `Client UI and Back Office Revision Notes — 2026-12-13`
- **Client Requirement**: ตรวจสอบยอดขายจำลองที่ยังแสดง `THB 125,000` บน Dashboard
- **Proposed Solution**: แยก Demo Sales ออกจาก Verified Sales Data อย่างชัดเจนใน Dashboard โดย **ห้าม** เปลี่ยน Currency Symbol จาก `THB` เป็น `USD` ด้วยตัวเลขเดิม (`125,000`)
- **Current System Status**: `BackEnd/dashboard.html` แสดงยอดขายจำลอง `THB 125,000` (Deferred Finding V09)
- **Affected FrontEnd Pages**: None
- **Affected Back Office Modules**: `BackEnd/dashboard.html`
- **Data Model Impact**: แยก `demoSales` flag ออกจาก `verifiedSalesUsd`
- **Dependency**: `REQ-15-02`, `REQ-15-03`
- **Priority**: Low (P3)
- **Proposed Milestone**: Milestone 15 (`SG-ORDER-01`)
- **Acceptance Criteria**: Dashboard ระบุป้าย Demo Data ชัดเจนและไม่แปลงตัวเลข THB เดิมเป็น USD ตรงๆ
- **Approval Status**: Pending Milestone 15 Scope Review
- **Implementation Status**: `RECORDED — NOT STARTED`
- **Prototype / Production Boundary**: Prototype KPI Clarification -> Production Real Order Aggregation

---

### Milestone 16 — Customer Management & Media Library (`SG-MEDIA-01`)

#### REQ-16-01 — Customer Management
- **Requirement ID**: `REQ-16-01`
- **Title**: Customer & Collector Management Expansion
- **Source**: `Client UI and Back Office Revision Notes — 2026-12-13`
- **Client Requirement**: รองรับ Newsletter Subscribers, Artwork Enquiries, Customer Profiles, Purchase History, Artwork Purchased, Purchase Date และ Communication Preferences โดยแยกข้อมูลส่วนบุคคลออกจาก Public Information
- **Proposed Solution**: ขยาย `BackEnd/manage-customers.html` (และแก้ไข DOM XSS risk ของ `sub.email` ตาม Security Audit เดิม) ให้รองรับ Customer Profile + Purchase History Tab
- **Current System Status**: `manage-customers.html` แสดงรายการลูกค้า/Subscribers ตัวอย่างแบบจำกัด
- **Affected FrontEnd Pages**: `enquiry.html`, `contact.html`, `#splashModal` (Newsletter)
- **Affected Back Office Modules**: `BackEnd/manage-customers.html`
- **Data Model Impact**: Customer Entity + Purchase History Relation (`artworkId`, `purchaseDate`, `orderId`, `preferences`)
- **Dependency**: `REQ-15-02`
- **Priority**: Medium (P2)
- **Proposed Milestone**: Milestone 16 (`SG-MEDIA-01`)
- **Acceptance Criteria**: จัดการข้อมูลลูกค้า ประวัติการซื้อ และ Communication Preferences ได้โดยไม่เปิดเผย PII ต่อ Public Website
- **Approval Status**: Pending Milestone 16 Scope Review
- **Implementation Status**: `RECORDED — NOT STARTED`
- **Prototype / Production Boundary**: Prototype Masked Demo Data -> Production PDPA-compliant Encrypted DB + RBAC

#### REQ-16-02 — Media Library
- **Requirement ID**: `REQ-16-02`
- **Title**: Central Media Library & Hi-Res Asset Governance
- **Source**: `Client UI and Back Office Revision Notes — 2026-12-13`
- **Client Requirement**: รองรับคลังสื่อส่วนกลางสำหรับ Artist Portraits, Artwork Images, Exhibition Images, Space Images, Journal Images, High-resolution Images, Videos และ Documents (เชื่อม Microsoft OneDrive / Private Storage สำหรับ Hi-Res Originals, Web-optimized Assets สำหรับ Public Website, YouTube สำหรับ External Video)
- **Proposed Solution**: ออกแบบ Media Metadata Registry ที่แยก `publicWebUrl` ออกจาก `privateHiResRef` (OneDrive / Graph API = Future Production Integration เท่านั้น ห้ามใช้ Public Link สำหรับ Hi-Res โดยไม่มี Access Control)
- **Current System Status**: มี `THE_SPACE_MEDIA_DB` (IndexedDB) เฉพาะ Artist Profile Images ในระดับ Prototype
- **Affected FrontEnd Pages**: All image-consuming pages (ผ่าน Web-optimized Assets)
- **Affected Back Office Modules**: *New Target Module*: Media Library
- **Data Model Impact**: Central Media Asset Schema (`mediaId`, `type`, `entityType`, `entityId`, `webAssetRef`, `hiResStorageRef`, `accessLevel`, `alt`, `credit`)
- **Dependency**: Production Storage Architecture Decision
- **Priority**: Medium (P2)
- **Proposed Milestone**: Milestone 16 (`SG-MEDIA-01`)
- **Acceptance Criteria**: มี Metadata Registry สำหรับจำแนกสื่อและ Access Control Boundary ชัดเจน (ไม่เชื่อม OneDrive API จริงใน Prototype)
- **Approval Status**: Pending Milestone 16 Scope Review
- **Implementation Status**: `RECORDED — NOT STARTED`
- **Prototype / Production Boundary**: Prototype Metadata UI -> Production Microsoft Graph / OneDrive Private Storage + CDN

---

### Milestone 17 — Artwork Authentication & Secure NFC (`SG-NFC-01`)

#### REQ-17-01 — Secure NFC Sticker Integration
- **Requirement ID**: `REQ-17-01`
- **Title**: Artwork Authentication & Tamper-evident Secure NFC Sticker
- **Source**: `Client UI and Back Office Revision Notes — 2026-12-13`
- **Client Requirement**: เชื่อมระบบผลงานและประวัติการซื้อกับ Tamper-evident Secure NFC Sticker
- **Proposed Solution**: ออกแบบความสัมพันธ์ `Artist -> Artwork -> Certificate of Authenticity -> NFC Reference -> Order / Ownership Record` โดยแยก Public Verification Information (ความแท้ของผลงาน) ออกจาก Customer Personal Information และต้องศึกษาผู้ผลิต NFC, Verification API, Security Model และ Data Ownership ก่อน Implement (**ห้าม** สร้าง Fake NFC Authentication หรือ Mock Verification)
- **Current System Status**: ยังไม่มี NFC หรือ COA Verification ในระบบ
- **Affected FrontEnd Pages**: Future Public Verification Route (`/verify/...`)
- **Affected Back Office Modules**: Order / Artwork / COA Management
- **Data Model Impact**: `COA` Entity & `NFC Tag UID / Cryptographic Challenge` Schema
- **Dependency**: Vendor selection, NFC Verification API study, Security Model & Legal/Data Ownership approval
- **Priority**: Future / R&D
- **Proposed Milestone**: Milestone 17 (`SG-NFC-01`)
- **Acceptance Criteria**: ได้ข้อสรุปผู้ผลิต NFC, Verification API, Security Model และ Data Ownership ก่อนเริ่มพัฒนา; ไม่มีการ Mock ผลตรวจความแท้ของผลงาน
- **Approval Status**: `PENDING TECHNICAL AND BUSINESS DECISION`
- **Implementation Status**: `RECORDED — NOT STARTED`
- **Prototype / Production Boundary**: Production-only Cryptographic Verification (Not suitable for Client-side Mock)

---

## 4. Previous Deferred Requirements Cross-Reference

| # | Previous Deferred Item | Cross-Reference / Target | Status |
|---|---|---|---|
| 1 | Contact Social Channels Hardcoded Links (`FrontEnd/contact.html` `href="#"`) | Deferred Finding V10 + Milestone 07 (`THE_SPACE_SETTINGS_SERVICE`) | Deferred — Pending Milestone Alignment |
| 2 | Shared Social Media Settings across Contact/Footer | Milestone 07 Follow-up / Milestone 13 (`REQ-13-01`) | Deferred |
| 3 | Brand Naming Consistency (`THE SPACE` vs `The Collected Space`) | Deferred Finding V10 + Milestone 09 (`REQ-09-01`..`03`) | Recorded in Milestone 09 / Deferred |
| 4 | Navigation `THE SPACE` / `HOME` | Deferred Finding V10 + Milestone 10 (`REQ-10-01`) / Milestone 13 (`REQ-13-01`) | Deferred |
| 5 | Browser `<title>` and SEO Metadata | Deferred Finding V10 + Milestone 09 (`REQ-09-01`) + Milestone 11 (`REQ-11-04`) | Deferred |
| 6 | Terms of Sale Multi-Artist References (`Narongchai Pratummat` COA) | Deferred Finding V11 (`FrontEnd/terms-of-sale.html`) | Deferred — Requires Legal/Business Approval |
| 7 | Banking Transfer References (`48 hours to permit banking transfers`) | Deferred Finding V11 + Milestone 15 (`REQ-15-03` Clarification) | Deferred — Requires Legal/Business Approval |
| 8 | Copyright Ownership References | Deferred Finding V11 (`FrontEnd/terms-of-sale.html`) | Deferred — Requires Legal/Business Approval |
| 9 | Official Facebook / Instagram URLs | Milestone 07 (Disabled/Empty by default) | Waiting for Gallery Owner Confirmation |
| 10 | Manual Gallery Upload Test `TC-P04` (3+ Images) | Milestone 06 (`BackEnd/artist-form.html`) | `AUTOMATED E2E PASS (SG-ARTIST-08A/08B/08C — 42/42)` — Ready for Final Acceptance |
| 11 | Shared Back Office Dialog Standard (`THE_SPACE_ADMIN_UI`) | Milestone 06–17 & Future CI4 Back Office (`BackEnd/assets/js/admin-main.js`) | `IMPLEMENTED` (`SG-ARTIST-06` — Mandatory standard for future Back Office save/confirm/error UI) |
| 12 | Gallery-to-Artwork Media Linking & Shared Reference Guard | Milestone 06–10 & Milestone 16 (`SG-ARTIST-07` / `SG-ARTIST-08C`) | `COMPLETED` (`THE_SPACE_MEDIA_DB.isMediaReferenced` & `auditMediaReferences` verified) |
| 13 | `PA-01` Async Media Audit Evidence (`MEDIA-SAVE-FAILURE-INTEGRITY.json` empty audit object in `SG-PRODUCT-04A`) | Milestone 16B (`SG-MEDIA-01B` — Central Media Library) | `DEFERRED` — `SG-MEDIA-01B` acceptance must `await auditMediaReferences()` and assert missing refs, referenced records, and orphan blobs |
| 14 | `PA-02` Legacy Storage Full-field Compatibility | Future Phase (Production Data Migration) | `DEFERRED` — Retain as Production Data Migration verification requirement |
| 15 | `PA-03` Owner Browser Data Verification (`OWNER DATA VERIFICATION PENDING`) | Before `SG-RELEASE-01` (Client UAT Hosting Release) | `PENDING OWNER` — Do not clear/overwrite/auto-migrate Owner browser storage; resolve or explicitly accept before Hosting Release |
| 16 | `PA-04` External Video Playback (`NOT VERIFIED — EXTERNAL PROVIDER`) | Known Limitation (Prototype & UAT) | `DEFERRED` — Retain `NOT VERIFIED — EXTERNAL PROVIDER` |
| 17 | `PA-05` Network Failed Request Audit (failed requests & network error classification) | `SG-RELEASE-01` (Client UAT Release Readiness Gate) | `DEFERRED` — Include in Client UAT Release Readiness Gate |

---

## 5. Additional Client Requirements Registered in `SG-ARTIST-09` (`RECORDED — NOT STARTED`)

### REQ-ARTIST-10 (`SG-ARTIST-10`) — Artist Profile Commerce Integration
- **Status**: `COMPLETED — CLIENT DEMO READY` (`2026-12-13`, `TC-PC01`–`20` 20/20 PASS + `TC-CLOSE-01`–`12` 12/12 PASS)
- **Client Requirement**: เมื่อผู้ใช้เปิด Artist Profile (เช่น `artist.html?artist=demo-artist-02`) และกดภาพในส่วน `Selected Artworks` ต้องสามารถเปิด Product Detail Modal ได้ทันทีในหน้า Artist Profile โดยใช้รูปแบบเดียวกับ Shop
- **Proposed Solution**:
  - Reuse Shared Product Detail Modal / Renderer (`#pm` / `openArt()`) ระหว่าง `artist.html` และ `shop.html` (ไม่สร้าง Modal Logic ซ้ำ)
  - ใช้ Artwork ID และ `THE_SPACE_CATALOG_SERVICE` พร้อม Main Image + Additional Images จาก `THE_SPACE_MEDIA_DB`
  - รองรับ Fullscreen Image Viewer, Artist Name, Title, Theme, Medium, Size, Year, Location, Ref., Price, `Add to Cart` (ตามสิทธิ์ขายและเผยแพร่), `Enquire about this work`, `Watch Video` และตรวจสถานะ `Available` / `Reserved` / `Sold` / `Draft` / `Unpublished`
  - ไม่ทำให้ Artist Gallery ทุกภาพกลายเป็นสินค้าโดยอัตโนมัติ; แก้ข้อความ `Click image to view full screen` ที่แสดงซ้ำ; รองรับ Mobile, Tablet, Desktop

### REQ-PAYMENT-01 (`SG-PAYMENT-01`) — Configurable Payment Methods
- **Status**: `COMPLETED — CLIENT DEMO READY — PROTOTYPE` (`2026-12-13`, `SG-PAYMENT-02` Closeout on `main`)
- **Client Requirement**: ให้ผู้ดูแลระบบสามารถเปิดหรือปิดช่องทางชำระเงินผ่าน Website Settings และเพิ่มช่องทาง `Bank Transfer` จากเดิม 3 ช่องทางเป็นสูงสุด 4 ช่องทาง (`Credit / Debit Card`, `PayPal`, `Stripe Checkout`, `Bank Transfer`)
- **Proposed Solution**:
  - Individual Enabled / Disabled configuration และ Display Order ใน Shared Website Settings Service
  - Checkout แสดงเฉพาะช่องทางที่เปิดใช้งาน (รองรับ 1–4 ช่องทาง และกรณีไม่มีช่องทางเปิดใช้งาน)
  - Bank Transfer Settings รองรับ Bank Name, Account Name, Account Number และ Transfer Instructions (ไม่สร้างข้อมูลบัญชีธนาคารจริงขึ้นเอง)
  - Online Payment Integration ยัง `Disabled` และ `Wine Online Sales` ยัง `Disabled`; ทบทวนความทับซ้อนทางเทคนิคระหว่าง Card กับ Stripe Checkout ใน Production Phase

### Authoritative Approved Roadmap (Post-Owner UAT V1 Approval `2026-12-16`, Baseline `50ca0b2`)
> **Owner Approval Record:** Gallery Owner Approval `APPROVED` (`2026-12-16`) | Client UAT V1 `OWNER APPROVED` | Deployment Authorization `APPROVED BY GALLERY OWNER` | Actual Hosting Deployment `NOT INDEPENDENTLY VERIFIED` | Actual Hosting Security `VERIFICATION PENDING` | Production Architecture `NOT STARTED` | Production Technical Readiness `NOT APPROVED`.

1. `SG-MEDIA-01A-R1` — Architecture Corrections (`COMPLETED`)
2. `SG-MEDIA-01A.1` — Customer Management Implementation & Integration (`COMPLETED`)
3. `SG-MEDIA-01A.1A` — Targeted Integrity Verification, Test Coverage Correction & Regression Closure (`COMPLETED`)
4. `SG-MEDIA-01A.1B` — Critical Transaction Integrity Hotfix & Acceptance Closure (`COMPLETED`)
5. `SG-MEDIA-01A.1C` — Prototype Data Safety Simplification & Final Integrity Closure (`COMPLETED`)
6. `SG-MEDIA-01A.1D` — Bounded Catalogue Writer Enforcement & Final Evidence Correction (`COMPLETED`)
7. `SG-MEDIA-01A.2` — Independent Acceptance & Closeout (`COMPLETED` @ `2691d58`)
8. `SG-CMS-01` — Milestone 13: Content & Spaces Management (`IMPLEMENTED — PENDING ACCEPTANCE`)
9. `SG-PROD-01`..`SG-PROD-04` — Accelerated CodeIgniter 4 + MySQL Production MVP *(Target: Sunday, 20 December 2026)*
10. Deferred Post-MVP: `SG-MEDIA-01B` (Milestone 16B), `SG-EVENT-01` (Milestone 14), `SG-NFC-01` (Milestone 17)
9. Prototype Final Acceptance
10. Production Architecture and CI4/MySQL Migration
