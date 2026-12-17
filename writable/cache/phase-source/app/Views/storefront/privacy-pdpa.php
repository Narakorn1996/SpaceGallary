<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>นโยบายความเป็นส่วนตัวสำหรับลูกค้า (Customer Privacy Policy) — The Space Gallery</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
<style>
/* QSNCC-inspired Policy Tabs and Accordion Styles */
.policy-tab-bar {
  display: flex;
  border-bottom: 2px solid #ddd5c6;
  gap: 28px;
  margin: 32px 0 28px;
  overflow-x: auto;
}
.policy-tab {
  padding-bottom: 14px;
  font-size: 14px;
  font-weight: 500;
  color: var(--stone);
  cursor: pointer;
  border-bottom: 3px solid transparent;
  white-space: nowrap;
  transition: all .2s ease;
}
.policy-tab.active, .policy-tab:hover {
  color: var(--frame);
  border-color: var(--teak);
}
.policy-control-bar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  background: var(--white);
  padding: 16px 22px;
  border: 1px solid #d9d0bf;
  margin-bottom: 24px;
  border-radius: 4px;
  flex-wrap: wrap;
  gap: 12px;
}
.accordion-item {
  border: 1px solid #d9d0bf;
  margin-bottom: 12px;
  background: var(--paper);
  border-radius: 4px;
  overflow: hidden;
  transition: border-color .2s ease;
}
.accordion-item:hover {
  border-color: #cfc5b3;
}
.accordion-header {
  width: 100%;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 18px 24px;
  background: var(--white);
  border: 0;
  cursor: pointer;
  text-align: left;
  font-family: 'IBM Plex Sans Thai', Inter, sans-serif;
  font-size: 16px;
  font-weight: 500;
  color: var(--frame);
  transition: background .2s ease;
}
.accordion-header:hover {
  background: #FAF8F3;
}
.accordion-icon {
  font-size: 20px;
  font-weight: 400;
  color: var(--teak);
  margin-left: 16px;
  transition: transform .25s ease;
  flex-shrink: 0;
}
.accordion-item.open .accordion-icon {
  transform: rotate(45deg);
}
.accordion-body {
  display: none;
  padding: 24px 28px;
  border-top: 1px solid #e2dbcd;
  font-size: 15px;
  line-height: 1.85;
  color: #4a433e;
}
.accordion-body p {
  margin-bottom: 14px;
}
.accordion-body ul, .accordion-body ol {
  padding-left: 24px;
  margin-bottom: 14px;
}
.accordion-body li {
  margin-bottom: 6px;
}
.accordion-body strong {
  color: #1E1E1E;
}
.sub-policy-view {
  display: none;
}
.sub-policy-view.active {
  display: block;
}
</style>
</head>
<body>

<header><div class="nav">
 <a class="brand brand-logo-link" href="index.html"><img class="site-logo" src="assets/brand/mainlogo-web.png" alt="The Collected Space — Art and Way of Life"></a>
 <nav>
   <a href="index.html">The Space</a>
   <a href="spaces.html">Spaces</a>
   <a href="wine.html" class="">Wine</a>
   <a href="journal.html">Journal</a>
   <a href="artists.html">Artists</a>
   <a href="events.html">Events</a>
   <a href="shop.html">Shop</a>
 </nav>
 <div class="icons">
   <a href="javascript:void(0)" onclick="toggleCart(true)" style="text-decoration: none;"><span>Cart (<b id="cc">0</b>)</span></a>
 </div>
</div></header>

<section class="page on" id="privacy-pdpa-page">
  <div class="wrap" style="padding-top: 50px;">
    
    <!-- Breadcrumb (แบบ QSNCC) -->
    <div style="margin-bottom: 24px; font-size: 12px; letter-spacing: .12em; text-transform: uppercase;">
      <a href="index.html" style="color: var(--stone); text-decoration: underline;">หน้าแรก (Home)</a>
      <span style="color: #bbb; margin: 0 8px;">/</span>
      <span style="color: var(--stone);">นโยบายความเป็นส่วนตัว</span>
      <span style="color: #bbb; margin: 0 8px;">/</span>
      <span style="color: var(--teak); font-weight: 500;" id="breadcrumb-current">นโยบายความเป็นส่วนตัวสำหรับลูกค้า</span>
    </div>

    <!-- Page Title & Header -->
    <div style="max-width: 900px; margin-bottom: 24px;">
      <div class="eyebrow" id="txt-badge">พระราชบัญญัติคุ้มครองข้อมูลส่วนบุคคล พ.ศ. 2562 (PDPA)</div>
      <h1 id="txt-heading" style="font-family: 'Cormorant Garamond', 'IBM Plex Sans Thai', serif; font-size: clamp(34px, 4.5vw, 56px); font-weight: 500; line-height: 1.15; margin-bottom: 16px;">
        นโยบายความเป็นส่วนตัวสำหรับลูกค้า
      </h1>
      <p class="lead" id="txt-lead" style="font-size: 17px; color: #4a433e; line-height: 1.75;">
        บริษัท เดอะ สเปซ แกลเลอรี จำกัด (ผู้ดูแลและบริหาร San Sai Art Space จังหวัดเชียงใหม่) ตระหนักถึงความสำคัญของการคุ้มครองข้อมูลส่วนบุคคลของท่าน นโยบายฉบับนี้จัดทำขึ้นเพื่อชี้แจงรายละเอียดการเก็บรวบรวม ใช้ และเปิดเผยข้อมูลส่วนบุคคลให้สอดคล้องตามมาตรฐานพระราชบัญญัติคุ้มครองข้อมูลส่วนบุคคล พ.ศ. 2562
      </p>
    </div>

    <!-- Category Tabs Navigation (ตามแบบ QSNCC) -->
    <div class="policy-tab-bar">
      <div class="policy-tab active" onclick="switchPolicyTab('customer', this)">นโยบายความเป็นส่วนตัวสำหรับลูกค้า</div>
      <div class="policy-tab" onclick="switchPolicyTab('cookies', this)">นโยบายการใช้คุกกี้ (Cookies Policy)</div>
      <div class="policy-tab" onclick="switchPolicyTab('cctv', this)">นโยบายกล้องโทรทัศน์วงจรปิด (CCTV Policy)</div>
    </div>

    <!-- Control Toolbar: Expand/Collapse All + Version Date + Language Toggle -->
    <div class="policy-control-bar">
      <div style="font-size: 13px; color: var(--stone);">
        <span style="color: var(--frame); font-weight: 500;">วันที่มีผลบังคับใช้:</span> 1 พฤศจิกายน 2569 (เวอร์ชัน 2.2)
      </div>
      <div style="display: flex; gap: 10px; align-items: center;">
        <button class="btn ghost" id="btn-toggle-all" onclick="toggleAllAccordions()" style="padding: 7px 16px; font-size: 12px; border-color: #cfc5b3;">
          ขยายทั้งหมด (Expand All)
        </button>
        <button class="btn ghost" id="btn-lang" onclick="toggleLanguage()" style="padding: 7px 16px; font-size: 12px; border-color: var(--teak); color: var(--teak);">
          Switch to English
        </button>
      </div>
    </div>

    <!-- VIEW 1: นโยบายความเป็นส่วนตัวสำหรับลูกค้า (Customer Privacy Policy Accordion) -->
    <div class="sub-policy-view active" id="view-customer">
      
      <!-- ข้อ 1 -->
      <div class="accordion-item open">
        <button class="accordion-header" onclick="toggleAccordion(this)">
          <span><strong>ข้อ 1.</strong> บทนำและบุคคลที่นโยบายนี้ครอบคลุม (Introduction & Scope)</span>
          <span class="accordion-icon">+</span>
        </button>
        <div class="accordion-body" style="display: block;">
          <p>
            นโยบายความเป็นส่วนตัวฉบับนี้ใช้บังคับกับลูกค้า ผู้เยี่ยมชม และบุคคลภายนอกที่มีปฏิสัมพันธ์กับแกลเลอรี The Space (San Sai Art Space, Chiang Mai) ผ่านช่องทางต่างๆ ทั้งการซื้อผลงานศิลปะ การเยี่ยมชมสถานที่จริง และการใช้บริการทางออนไลน์ ครอบคลุมถึง:
          </p>
          <ul>
            <li><strong>ลูกค้าบุคคลธรรมดา:</strong> ผู้ซื้อ ผู้สนใจ ผู้สะสมผลงานศิลปะ (Collectors) และผู้ลงทะเบียนเข้าร่วมกิจกรรม</li>
            <li><strong>ผู้แทนและบุคลากรของลูกค้านิติบุคคล:</strong> กรรมการ ผู้มีอำนาจลงนาม ตัวแทน ผู้ประสานงานขององค์กร หรือพิพิธภัณฑ์พันธมิตร</li>
            <li><strong>ผู้ใช้งานและผู้เยี่ยมชมเว็บไซต์:</strong> ผู้เข้าชมเว็บไซต์ <code>thespace.gallery</code> ผู้ลงทะเบียนรับข่าวสาร และผู้ติดต่อสอบถาม</li>
            <li><strong>ผู้เข้าร่วมงานและกิจกรรม:</strong> ผู้จองบัตรเข้าร่วมงานเปิดนิทรรศการ (Vernissage), กิจกรรมชิมไวน์ในสวน (Wine in the garden), และเวทีเสวนาวัฒนธรรม (The Space Dialogue)</li>
          </ul>
        </div>
      </div>

      <!-- ข้อ 2 -->
      <div class="accordion-item">
        <button class="accordion-header" onclick="toggleAccordion(this)">
          <span><strong>ข้อ 2.</strong> ข้อมูลส่วนบุคคลที่เราเก็บรวบรวม (Personal Data Collected)</span>
          <span class="accordion-icon">+</span>
        </button>
        <div class="accordion-body">
          <p>แกลเลอรีอาจเก็บรวบรวมข้อมูลส่วนบุคคลของท่านเท่าที่จำเป็นตามวัตถุประสงค์ ได้แก่:</p>
          <ul>
            <li><strong>ข้อมูลส่วนตัวและระบุตัวตน:</strong> คำนำหน้าชื่อ, ชื่อ-นามสกุล, สัญชาติ, สำเนาบัตรประชาชน หรือหนังสือเดินทาง (เฉพาะกรณีจำเป็นในการออกใบรับรองสิทธิ์ความเป็นเจ้าของผลงานศิลปะ Certificate of Authenticity หรือการขอใบอนุญาตส่งออกงานศิลปะกับกรมศิลปากร)</li>
            <li><strong>ข้อมูลการติดต่อ:</strong> ที่อยู่สำหรับจัดส่งผลงานศิลปะและที่อยู่ออกใบเสร็จ, หมายเลขโทรศัพท์, อีเมล, บัญชี LINE ID หรือ WhatsApp</li>
            <li><strong>ข้อมูลธุรกรรมและการเงิน:</strong> ประวัติการสั่งซื้อผลงานศิลปะ, หมายเลขคำสั่งซื้อ, ยอดเงินชำระ, หลักฐานการโอนเงิน (Slip), หรือข้อมูลการชำระผ่านบัตรเครดิตที่ประมวลผลผ่านเกตเวย์มาตรฐาน</li>
            <li><strong>ข้อมูลการจองและนัดหมาย:</strong> วันและรอบเวลาที่นัดหมายเข้าชม San Sai Art Space, จำนวนผู้ร่วมคณะ, ภาษาที่ต้องการให้บรรยาย, และข้อจำกัดทางโภชนาการ (สำหรับกิจกรรมเสิร์ฟไวน์และอาหารว่าง)</li>
            <li><strong>ข้อมูลภาพถ่ายและกล้องวงจรปิด:</strong> ภาพถ่ายบรรยากาศภายในงานนิทรรศการ และภาพบันทึกจากกล้องโทรทัศน์วงจรปิด (CCTV) เพื่อการรักษาความปลอดภัยในพื้นที่แกลเลอรี</li>
            <li><strong>ข้อมูลทางเทคนิค:</strong> ข้อมูลการใช้งานเว็บไซต์, IP Address, คุกกี้ และพฤติกรรมการเรียกดูหน้าผลงานศิลปะ</li>
          </ul>
        </div>
      </div>

      <!-- ข้อ 3 -->
      <div class="accordion-item">
        <button class="accordion-header" onclick="toggleAccordion(this)">
          <span><strong>ข้อ 3.</strong> แหล่งที่มาของข้อมูลส่วนบุคคล (Sources of Data)</span>
          <span class="accordion-icon">+</span>
        </button>
        <div class="accordion-body">
          <p>แกลเลอรีได้รับข้อมูลส่วนบุคคลจากช่องทางดังต่อไปนี้:</p>
          <ul>
            <li><strong>ได้รับโดยตรงจากท่าน:</strong> เมื่อท่านกรอกข้อมูลสั่งซื้อผลงานในหน้า Shop, ส่งแบบฟอร์มสอบถาม (Enquiry), จองคิวเข้าชมนิทรรศการ (RSVP/Visit), สมัครรับจดหมายข่าว หรือติดต่อเราผ่าน LINE OA, อีเมล และโทรศัพท์</li>
            <li><strong>ได้รับโดยอัตโนมัติ:</strong> เมื่อท่านเข้าชมเว็บไซต์ผ่านคุกกี้และเทคโนโลยีการจัดเก็บข้อมูลเบราว์เซอร์ รวมถึงเมื่อท่านเดินทางเข้ามาในพื้นที่อาคารเรือนไม้และสวนของ San Sai Art Space ผ่านระบบบันทึกภาพ CCTV</li>
          </ul>
        </div>
      </div>

      <!-- ข้อ 4 -->
      <div class="accordion-item">
        <button class="accordion-header" onclick="toggleAccordion(this)">
          <span><strong>ข้อ 4.</strong> วัตถุประสงค์ในการเก็บรวบรวม ใช้ และเปิดเผยข้อมูลส่วนบุคคล (Purposes & Legal Bases)</span>
          <span class="accordion-icon">+</span>
        </button>
        <div class="accordion-body">
          <p>เราดำเนินการประมวลผลข้อมูลส่วนบุคคลของท่านภายใต้ฐานทางกฎหมาย (Lawful Bases) ดังต่อไปนี้:</p>
          <ul>
            <li><strong>ฐานสัญญา (Contract):</strong> เพื่อดำเนินการตามคำสั่งซื้อผลงานศิลปะ, การตรวจสอบการชำระเงิน, การตีลังไม้ป้องกันพิเศษ, การประสานงานจัดส่งผลงานถึงที่พัก, และการออกเอกสารรับรองความแท้ของผลงาน (COA)</li>
            <li><strong>ฐานความยินยอม (Consent):</strong> เพื่อจัดส่งจดหมายข่าวสารศิลปะ, พรีวิวแคตตาล็อกผลงานชุดใหม่ก่อนจัดแสดงสาธารณะ, และการส่งบัตรเชิญร่วมงานนิทรรศการรอบพิเศษ (ท่านมีสิทธิเพิกถอนความยินยอมได้ตลอดเวลา)</li>
            <li><strong>ฐานหน้าที่ตามกฎหมาย (Legal Obligation):</strong> เพื่อการปฏิบัติตามกฎหมายบัญชีและภาษีอากร, การออกใบกำกับภาษี, และการประสานงานขอใบอนุญาตส่งออกผลงานศิลปะกับกรมศิลปากร</li>
            <li><strong>ฐานประโยชน์อันชอบธรรม (Legitimate Interests):</strong> เพื่อการรักษาความปลอดภัยของนักสะสมและผู้เข้าชม, การดูแลรักษาและอนุรักษ์ผลงานศิลปะในอาคารเรือนไม้, และการบันทึกประวัติการถือครองผลงาน (Provenance) ทางวัฒนธรรม</li>
          </ul>
        </div>
      </div>

      <!-- ข้อ 5 -->
      <div class="accordion-item">
        <button class="accordion-header" onclick="toggleAccordion(this)">
          <span><strong>ข้อ 5.</strong> การเปิดเผยข้อมูลส่วนบุคคลแก่บุคคลภายนอก (Data Disclosure)</span>
          <span class="accordion-icon">+</span>
        </button>
        <div class="accordion-body">
          <p>แกลเลอรีจะไม่จำหน่าย ให้เช่า หรือเปิดเผยข้อมูลส่วนบุคคลของท่านแก่บุคคลภายนอก เว้นแต่เป็นการเปิดเผยเพื่อการให้บริการตามความจำเป็น:</p>
          <ul>
            <li><strong>ผู้ให้บริการขนส่งงานศิลปะเฉพาะทาง:</strong> พันธมิตรผู้ให้บริการขนส่งแบบ White-glove Art Courier และบริการตีลังไม้มืออาชีพ</li>
            <li><strong>ผู้ให้บริการระบบชำระเงินและสถาบันการเงิน:</strong> ระบบ PromptPay และเกตเวย์รับชำระบัตรเครดิตที่ได้มาตรฐานความปลอดภัย PCI-DSS</li>
            <li><strong>หน่วยงานราชการตามกฎหมาย:</strong> เช่น กรมสรรพากร, กรมศิลปากร หรือหน่วยงานที่มีอำนาจตามคำสั่งศาล</li>
          </ul>
        </div>
      </div>

      <!-- ข้อ 6 -->
      <div class="accordion-item">
        <button class="accordion-header" onclick="toggleAccordion(this)">
          <span><strong>ข้อ 6.</strong> การส่งหรือโอนข้อมูลส่วนบุคคลไปยังต่างประเทศ (Cross-Border Transfer)</span>
          <span class="accordion-icon">+</span>
        </button>
        <div class="accordion-body">
          <p>
            ในกรณีที่มีการจัดส่งผลงานศิลปะไปยังนักสะสมในต่างประเทศ หรือการสำรองข้อมูลบนระบบคลาวด์ที่มีมาตรฐานสากล แกลเลอรีจะดำเนินการให้มั่นใจว่าประเทศปลายทางหรือผู้รับข้อมูลมีมาตรฐานการคุ้มครองข้อมูลส่วนบุคคลที่เพียงพอตามหลักเกณฑ์ที่คณะกรรมการคุ้มครองข้อมูลส่วนบุคคล (สคส.) กำหนด
          </p>
        </div>
      </div>

      <!-- ข้อ 7 -->
      <div class="accordion-item">
        <button class="accordion-header" onclick="toggleAccordion(this)">
          <span><strong>ข้อ 7.</strong> ระยะเวลาในการเก็บรักษาข้อมูลส่วนบุคคล (Data Retention Period)</span>
          <span class="accordion-icon">+</span>
        </button>
        <div class="accordion-body">
          <ul>
            <li><strong>ข้อมูลทางบัญชี ภาษี และคำสั่งซื้อ:</strong> จัดเก็บเป็นระยะเวลา 7–10 ปี ตามที่ประมวลรัษฎากรและกฎหมายการบัญชีกำหนด</li>
            <li><strong>ข้อมูลทะเบียนประวัติผลงาน (Provenance & COA Record):</strong> จัดเก็บอย่างถาวรในฐานข้อมูลประวัติผลงานศิลปะ เพื่อคุ้มครองสิทธิ์และความแท้ของผลงานศิลปะให้แก่นักสะสมในอนาคต</li>
            <li><strong>ข้อมูลภาพบันทึกจากกล้อง CCTV:</strong> จัดเก็บไว้เป็นเวลา 30–60 วัน นับจากวันที่บันทึก เว้นแต่มีความจำเป็นในการสืบสวนสอบสวนทางกฎหมาย</li>
            <li><strong>ข้อมูลการตลาดและจดหมายข่าว:</strong> จัดเก็บจนกว่าท่านจะแจ้งขอยกเลิกหรือถอนความยินยอม</li>
          </ul>
        </div>
      </div>

      <!-- ข้อ 8 -->
      <div class="accordion-item">
        <button class="accordion-header" onclick="toggleAccordion(this)">
          <span><strong>ข้อ 8.</strong> การรักษาความมั่นคงปลอดภัยของข้อมูล (Data Security Measures)</span>
          <span class="accordion-icon">+</span>
        </button>
        <div class="accordion-body">
          <p>
            แกลเลอรีมีมาตรการรักษาความมั่นคงปลอดภัยทั้งทางเทคนิค (Technical Safeguards) และการบริหารจัดการ (Administrative Safeguards) เช่น การเข้ารหัสข้อมูลผ่านโปรโตคอล SSL/TLS 256-bit, ระบบไฟร์วอลล์, และการจำกัดสิทธิการเข้าถึงข้อมูลเฉพาะภัณฑารักษ์และเจ้าหน้าที่ที่ได้รับมอบหมายเท่านั้น
          </p>
        </div>
      </div>

      <!-- ข้อ 9 -->
      <div class="accordion-item">
        <button class="accordion-header" onclick="toggleAccordion(this)">
          <span><strong>ข้อ 9.</strong> สิทธิของเจ้าของข้อมูลส่วนบุคคล (Data Subject Rights)</span>
          <span class="accordion-icon">+</span>
        </button>
        <div class="accordion-body">
          <p>ภายใต้พระราชบัญญัติคุ้มครองข้อมูลส่วนบุคคล พ.ศ. 2562 ท่านมีสิทธิในการดำเนินการเกี่ยวกับข้อมูลส่วนบุคคลของท่าน ดังนี้:</p>
          <ol>
            <li><strong>สิทธิขอเพิกถอนความยินยอม (Right to Withdraw Consent):</strong> ถอนความยินยอมในการรับข่าวสารได้ตลอดเวลา</li>
            <li><strong>สิทธิขอเข้าถึงและขอรับสำเนา (Right of Access):</strong> ขอรับสำเนาข้อมูลส่วนบุคคลของท่านที่อยู่ในความรับผิดชอบของเรา</li>
            <li><strong>สิทธิขอแก้ไขข้อมูลให้ถูกต้อง (Right to Rectification):</strong> ขอแก้ไขข้อมูลที่ไม่ถูกต้อง ไม่สมบูรณ์ หรือไม่เป็นปัจจุบัน</li>
            <li><strong>สิทธิขอลบหรือทำลายข้อมูล (Right to Erasure):</strong> ขอให้ลบ ทำลาย หรือทำให้ข้อมูลไม่สามารถระบุตัวตนได้เมื่อหมดความจำเป็น</li>
            <li><strong>สิทธิขอให้ระงับการใช้ข้อมูล (Right to Restriction of Processing):</strong> ขอให้ระงับการใช้ข้อมูลในระหว่างการตรวจสอบ</li>
            <li><strong>สิทธิขอคัดค้านการประมวลผล (Right to Object):</strong> คัดค้านการเก็บรวบรวม ใช้ หรือเปิดเผยข้อมูลเพื่อการตลาดตรง</li>
            <li><strong>สิทธิขอรับหรือโอนย้ายข้อมูล (Right to Data Portability):</strong> ขอรับข้อมูลในรูปแบบที่สามารถอ่านได้ทั่วไป</li>
            <li><strong>สิทธิร้องเรียน (Right to Lodge a Complaint):</strong> ยื่นข้อร้องเรียนต่อสำนักงานคณะกรรมการคุ้มครองข้อมูลส่วนบุคคล (สคส.)</li>
          </ol>
        </div>
      </div>

      <!-- ข้อ 10 -->
      <div class="accordion-item">
        <button class="accordion-header" onclick="toggleAccordion(this)">
          <span><strong>ข้อ 10.</strong> การเปลี่ยนแปลงและทบทวนนโยบาย (Policy Updates)</span>
          <span class="accordion-icon">+</span>
        </button>
        <div class="accordion-body">
          <p>
            แกลเลอรีอาจทำการทบทวนและแก้ไขปรับปรุงนโยบายความเป็นส่วนตัวนี้เป็นครั้งคราว เพื่อให้สอดคล้องกับแนวปฏิบัติทางกฎหมายและมาตรฐานการให้บริการ โดยจะประกาศการเปลี่ยนแปลงให้ทราบบนเว็บไซต์นี้อย่างชัดเจน
          </p>
        </div>
      </div>

      <!-- ข้อ 11 -->
      <div class="accordion-item">
        <button class="accordion-header" onclick="toggleAccordion(this)">
          <span><strong>ข้อ 11.</strong> ช่องทางการติดต่อเจ้าหน้าที่คุ้มครองข้อมูลส่วนบุคคล (DPO Contact)</span>
          <span class="accordion-icon">+</span>
        </button>
        <div class="accordion-body">
          <p>หากท่านมีข้อสงสัยเกี่ยวกับนโยบายฉบับนี้ หรือประสงค์จะใช้สิทธิตามกฎหมาย PDPA สามารถติดต่อเราได้ที่:</p>
          <div style="background: var(--white); padding: 22px; border: 1px solid #d9d0bf; border-radius: 4px;">
            <strong style="font-size: 16px; color: var(--teak);">เจ้าหน้าที่คุ้มครองข้อมูลส่วนบุคคล (Data Protection Officer: DPO)</strong><br>
            <strong>บริษัท เดอะ สเปซ แกลเลอรี จำกัด (San Sai Art Space)</strong><br>
            ที่อยู่: อำเภอสันทราย จังหวัดเชียงใหม่ 50210 ประเทศไทย<br>
            อีเมล: <a href="mailto:dpo@thespace.gallery" style="color: var(--teak); text-decoration: underline;">dpo@thespace.gallery</a><br>
            หมายเลขโทรศัพท์: +66 (0) 53 123 456 (วันพุธ – วันอาทิตย์ 10:00 – 18:00 น.)
          </div>
        </div>
      </div>

    </div>

    <!-- VIEW 2: นโยบายการใช้คุกกี้ (Cookies Policy) -->
    <div class="sub-policy-view" id="view-cookies">
      <div style="background: var(--white); padding: 36px; border: 1px solid #d9d0bf; border-radius: 4px; line-height: 1.8;">
        <h2 style="font-size: 28px; margin-bottom: 14px;">นโยบายการใช้คุกกี้ (Cookies Policy)</h2>
        <p>เว็บไซต์ The Space ใช้คุกกี้และเทคโนโลยีที่คล้ายกันในการจัดเก็บข้อมูลเบราว์เซอร์ เพื่อมอบประสบการณ์การเยี่ยมชมนิทรรศการและเลือกซื้อผลงานศิลปะที่ดีที่สุดแก่ท่าน โดยแบ่งประเภทคุกกี้ออกเป็น:</p>
        
        <h3 style="font-size: 18px; margin: 20px 0 8px; color: var(--teak);">1. คุกกี้ที่จำเป็นอย่างยิ่ง (Strictly Necessary Cookies)</h3>
        <p>คุกกี้ประเภทนี้มีความจำเป็นต่อการทำงานพื้นฐานของเว็บไซต์ เช่น การจดจำชิ้นงานศิลปะในตะกร้าสินค้า (Cart Storage) ของท่านในขณะที่สลับเปิดชมห้องต่างๆ ในแกลเลอรี และการรักษาความปลอดภัยของระบบ</p>

        <h3 style="font-size: 18px; margin: 20px 0 8px; color: var(--teak);">2. คุกกี้เพื่อการวิเคราะห์และวัดผล (Analytics Cookies)</h3>
        <p>ช่วยให้เราเข้าใจว่าผู้เข้าชมมีปฏิสัมพันธ์กับเนื้อหาและนิทรรศการใดมากที่สุด เพื่อนำไปพัฒนาการจัดแสดงผลงานและการจัดสรรกิจกรรมทางวัฒนธรรมในอนาคต</p>

        <p style="margin-top: 20px;">
          ท่านสามารถเลือกปฏิเสธหรือลบคุกกี้ได้ผ่านการตั้งค่าในโปรแกรมเบราว์เซอร์ของท่าน ทั้งนี้ การปิดใช้งานคุกกี้บางประเภทอาจส่งผลต่อการทำงานของตะกร้าสินค้าในเว็บไซต์
        </p>
      </div>
    </div>

    <!-- VIEW 3: นโยบายกล้องโทรทัศน์วงจรปิด (CCTV Privacy Notice) -->
    <div class="sub-policy-view" id="view-cctv">
      <div style="background: var(--white); padding: 36px; border: 1px solid #d9d0bf; border-radius: 4px; line-height: 1.8;">
        <h2 style="font-size: 28px; margin-bottom: 14px;">นโยบายการใช้กล้องโทรทัศน์วงจรปิด (CCTV Policy)</h2>
        <p>San Sai Art Space มีการติดตั้งกล้องโทรทัศน์วงจรปิด (CCTV) ภายในอาคารเรือนไม้ โซนจัดแสดงผลงานศิลปะ ห้องชิมไวน์ และบริเวณสวนโดยรอบ เพื่อประโยชน์ดังต่อไปนี้:</p>
        <ul>
          <li>การรักษาความปลอดภัยในชีวิต ร่างกาย และทรัพย์สินของผู้เข้าชมนิทรรศการและบุคลากร</li>
          <li>การดูแลรักษา ป้องกันความเสียหาย การโจรกรรม หรือการสัมผัสทำลายชิ้นงานศิลปะต้นฉบับอันทรงคุณค่า</li>
          <li>การป้องกันอัคคีภัยและการควบคุมดูแลสถานที่ทางสถาปัตยกรรม</li>
        </ul>
        <p>
          ภาพบันทึกจากกล้อง CCTV จะถูกเก็บรักษาไว้เป็นระยะเวลาไม่เกิน 60 วัน และจะถูกลบหรือบันทึกทับโดยอัตโนมัติ เว้นแต่มีความจำเป็นในการใช้เป็นหลักฐานทางคดีหรือการสืบสวนตามที่กฎหมายกำหนด
        </p>
      </div>
    </div>

  </div>
</section>

<!-- product modal -->
<div class="modal" id="pm" onclick="if(event.target===this)this.classList.remove('on')"><div class="box">
 <div class="l" style="display:flex;flex-direction:column;align-items:center;justify-content:center;">
  <img id="pmC" style="max-width:100%;max-height:70vh;box-shadow:0 14px 30px rgba(40,25,15,.3);cursor:zoom-in;" onclick="openFullscreenArt()" title="Click to view full screen">
  <div style="font-size:11px;color:var(--stone);margin-top:10px;cursor:pointer;" onclick="openFullscreenArt()">🔍 Click image to view full screen</div>
 </div>
 <div class="r"><span class="x" onclick="pm.classList.remove('on')">×</span>
  <div class="eyebrow">Narongchai Pratummat</div><h2 id="pmT" style="font-size:38px;margin-bottom:8px"></h2><div class="price" id="pmP" style="font-size:20px"></div>
  <table id="pmTb"></table>
  <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px;">
    <button class="btn" id="pmB">Add to cart</button>
    <button class="btn ghost" id="pmEnquireBtn" onclick="if(window.currentOpenArtId){window.location.href='enquiry.html?id='+window.currentOpenArtId;}else{window.location.href='enquiry.html';}">Enquire</button>
    <button class="btn ghost" id="pmVideoBtn" onclick="openCurrentArtVideo()">▶ Watch Video</button>
  </div>
  <p class="note">Shown at Sansai Art Space. View in person by appointment.</p></div></div></div>

<!-- account modal -->
<div class="modal" id="am" onclick="if(event.target===this)this.classList.remove('on')"><div class="box" style="grid-template-columns:1fr;max-width:460px">
 <div class="r"><span class="x" onclick="am.classList.remove('on')">×</span><h3>Your account</h3>
  <div class="tabs"><b class="on" onclick="atab(0,this)">Sign in</b><b onclick="atab(1,this)">Create account</b><b onclick="atab(2,this)">My orders</b></div>
  <div class="at"><input class="f" placeholder="Email"><input class="f" type="password" placeholder="Password"><button class="btn" style="width:100%" onclick="toast('Connect to Shopify customer accounts or Supabase Auth')">Sign in</button><p class="note">Or continue with Google / LINE login.</p></div>
  <div class="at" style="display:none"><input class="f" placeholder="Full name"><input class="f" placeholder="Email"><input class="f" placeholder="Phone"><input class="f" type="password" placeholder="Password"><label style="font-size:13px"><input type="checkbox"> I agree to the Privacy Policy (PDPA) and Terms of Sale</label><br><label style="font-size:13px"><input type="checkbox"> Send me news from The Space (optional)</label><br><br><button class="btn" style="width:100%" onclick="toast('Account creation: backend required')">Create account</button></div>
  <div class="at" style="display:none"><p class="note">Order history, saved addresses, certificates of authenticity and event tickets appear here once signed in.</p></div>
 </div></div></div>

<!-- cart -->
<div class="drawer" id="cart"><span class="x" onclick="toggleCart(false)">×</span><h3>Your cart</h3>
 <div id="lines"></div>
 <p style="margin:16px 0 4px;display:flex;justify-content:space-between"><span>Total (USD)</span><b id="tot">$0.00</b></p>
 <p id="cart-usd-note" class="pay-currency-note">All prices in USD</p>
 <div id="co">
  <div class="eyebrow" style="margin-top:14px">Delivery</div>
  <select class="f"><option value="0">Collect at Sansai Art Space — $0.00</option><option value="quote">Insured delivery — Quote on confirmation</option><option value="quote">International shipping — Quote on confirmation</option></select>
  <div class="eyebrow">Payment</div>
  <div class="pay-cards"></div>
  <button class="btn" style="width:100%" onclick="window.location.href='checkout.html'">Proceed to Checkout</button>
 </div></div>

<!-- footer -->
<footer><div class="wrap">
 <div><div class="brand brand-logo-footer"><img class="site-logo site-logo-footer" src="assets/brand/mainlogo-light.png" alt="The Collected Space — Art and Way of Life"></div><p style="margin-top:16px">A cultural project from Thailand. Space No. 01: Sansai Art Space, Chiang Mai.</p></div>
 <div><h4>Explore</h4><a href="spaces.html">Spaces</a><br><a href="wine.html">Wine</a><br><a href="journal.html">Journal</a><br><a href="artists.html">Artists</a><br><a href="events.html">Events</a><br><a href="shop.html">Shop</a></div>
 <div><h4>Help</h4><a href="terms-of-sale.html">Terms of sale</a><br><a href="shipping-returns.html">Shipping & returns</a><br><a href="privacy-pdpa.html">Privacy (PDPA)</a><br><a href="contact.html">Contact</a></div>
 <div><h4>Newsletter</h4><input class="f" placeholder="Email" style="background:transparent;color:#fff;border-color:#555"><button class="btn ghost" style="color:#fff" onclick="toast('Connect to newsletter service')">Subscribe</button></div>
</div></footer>

<!-- toast -->
<div class="toast" id="toast"></div>

<script src="assets/js/data.js"></script>
<script src="assets/js/main.js"></script>
<script>
let allExpanded = false;
let isEnglish = false;

// Accordion Toggle
function toggleAccordion(headerBtn) {
  const item = headerBtn.closest('.accordion-item');
  const body = item.querySelector('.accordion-body');
  const isOpen = item.classList.contains('open');

  if (isOpen) {
    item.classList.remove('open');
    body.style.display = 'none';
  } else {
    item.classList.add('open');
    body.style.display = 'block';
  }
}

// QSNCC Style: Expand All / Collapse All Toggle
function toggleAllAccordions() {
  allExpanded = !allExpanded;
  const items = document.querySelectorAll('#view-customer .accordion-item');
  const btn = $('btn-toggle-all');

  items.forEach(item => {
    const body = item.querySelector('.accordion-body');
    if (allExpanded) {
      item.classList.add('open');
      body.style.display = 'block';
    } else {
      item.classList.remove('open');
      body.style.display = 'none';
    }
  });

  if (btn) {
    if (isEnglish) {
      btn.textContent = allExpanded ? 'Collapse All' : 'Expand All';
    } else {
      btn.textContent = allExpanded ? 'ยุบทั้งหมด (Collapse All)' : 'ขยายทั้งหมด (Expand All)';
    }
  }
}

// Policy Tab Switcher
function switchPolicyTab(tabId, tabEl) {
  document.querySelectorAll('.policy-tab').forEach(t => t.classList.remove('active'));
  document.querySelectorAll('.sub-policy-view').forEach(v => v.classList.remove('active'));

  tabEl.classList.add('active');
  const targetView = $('view-' + tabId);
  if (targetView) targetView.classList.add('active');

  const breadcrumb = $('breadcrumb-current');
  if (breadcrumb) {
    breadcrumb.textContent = tabEl.textContent;
  }
}

// Bilingual Toggle (TH / EN)
function toggleLanguage() {
  isEnglish = !isEnglish;
  const btn = $('btn-lang');
  const heading = $('txt-heading');
  const badge = $('txt-badge');
  const lead = $('txt-lead');
  const btnToggle = $('btn-toggle-all');

  if (isEnglish) {
    btn.textContent = 'เปลี่ยนเป็น ภาษาไทย';
    heading.textContent = 'Customer Privacy Policy';
    badge.textContent = 'Personal Data Protection Act B.E. 2562 (2019)';
    lead.textContent = 'The Space Gallery Co., Ltd. (San Sai Art Space, Chiang Mai) places top priority on safeguarding your personal data in accordance with Thailand Personal Data Protection Act B.E. 2562 (PDPA).';
    if (btnToggle) btnToggle.textContent = allExpanded ? 'Collapse All' : 'Expand All';
  } else {
    btn.textContent = 'Switch to English';
    heading.textContent = 'นโยบายความเป็นส่วนตัวสำหรับลูกค้า';
    badge.textContent = 'พระราชบัญญัติคุ้มครองข้อมูลส่วนบุคคล พ.ศ. 2562 (PDPA)';
    lead.textContent = 'บริษัท เดอะ สเปซ แกลเลอรี จำกัด (ผู้ดูแลและบริหาร San Sai Art Space จังหวัดเชียงใหม่) ตระหนักถึงความสำคัญของการคุ้มครองข้อมูลส่วนบุคคลของท่าน นโยบายฉบับนี้จัดทำขึ้นเพื่อชี้แจงรายละเอียดการเก็บรวบรวม ใช้ และเปิดเผยข้อมูลส่วนบุคคลให้สอดคล้องตามมาตรฐานพระราชบัญญัติคุ้มครองข้อมูลส่วนบุคคล พ.ศ. 2562';
    if (btnToggle) btnToggle.textContent = allExpanded ? 'ยุบทั้งหมด (Collapse All)' : 'ขยายทั้งหมด (Expand All)';
  }
}
</script>
</body>
</html>
