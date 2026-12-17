/**
 * ไฟล์: assets/js/shopify-checkout.js
 * หน้าที่: จัดการข้อมูลลูกค้าก่อนส่งไปบันทึกที่ PHP Backend และ Redirect ไปหน้าชำระเงินของ Shopify
 */

// 1. ตั้งค่าการเชื่อมต่อกับ Shopify Storefront API
// (ข้อควรระวัง: ต้องแนบ <script src="https://sdks.shopifycdn.com/js-buy-sdk/v2/latest/index.umd.min.js"></script> ใน <head> ของ index.html, shop.html, spaces.html ด้วย)
const shopifyClient = ShopifyBuy.buildClient({
    domain: 'your-shop-name.myshopify.com', // เปลี่ยนเป็น Domain ร้านค้า Shopify ของคุณ
    storefrontAccessToken: 'your-storefront-access-token' // เปลี่ยนเป็น Token ของคุณ (สร้างจากเมนู Headless ใน Shopify Admin)
});

// 2. ฟังก์ชันหลักสำหรับบันทึกข้อมูลและพาลูกค้าไปหน้าชำระเงิน
// ฟังก์ชันนี้จะถูกเรียกเมื่อลูกค้ากดปุ่ม "Proceed to Payment" ใน Cart Drawer
async function submitCustomerInfoAndCheckout() {
    // ดึงค่าจากฟอร์มใน Cart Drawer
    const firstName = document.getElementById('cust-fname') ? document.getElementById('cust-fname').value.trim() : '';
    const lastName = document.getElementById('cust-lname') ? document.getElementById('cust-lname').value.trim() : '';
    const email = document.getElementById('cust-email') ? document.getElementById('cust-email').value.trim() : '';
    const interest = document.getElementById('cust-interest') ? document.getElementById('cust-interest').value : '';
    const consent = document.getElementById('cust-consent') ? document.getElementById('cust-consent').checked : false;

    // ตรวจสอบความถูกต้องของข้อมูลเบื้องต้น (Validation)
    if (!firstName || !lastName || !email) {
        alert('กรุณากรอกข้อมูล ชื่อ นามสกุล และอีเมล ให้ครบถ้วนเพื่อความสมบูรณ์ของการสั่งซื้อ');
        return;
    }

    // เปลี่ยนข้อความปุ่มเพื่อป้องกันการกดซ้ำระหว่างโหลด
    const btn = document.getElementById('checkout-btn');
    const originalBtnText = btn.innerText;
    btn.innerText = 'กำลังประมวลผล... (Processing)';
    btn.disabled = true;
    btn.style.opacity = '0.7';

    try {
        // ==========================================
        // STEP 1: ส่งข้อมูลไปเก็บที่ระบบหลังบ้าน (PHP 8.5)
        // ==========================================
        const customerData = {
            first_name: firstName,
            last_name: lastName,
            email: email,
            interest: interest,
            marketing_consent: consent,
            source: 'website_cart'
        };

        // ยิง API แบบ POST ไปที่ไฟล์ PHP ของคุณ
        const backendResponse = await fetch('../BackEnd/api/save_customer.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(customerData)
        });

        // ตรวจสอบสถานะการทำงานของ PHP (สมมติว่า PHP return HTTP 200 เมื่อบันทึกสำเร็จ)
        if (!backendResponse.ok) {
            console.warn('การบันทึกข้อมูลลงฐานข้อมูล PHP ล้มเหลว หรือ เซิร์ฟเวอร์ไม่ตอบสนอง');
            // คุณสามารถเลือกได้ว่าจะข้ามข้อผิดพลาดนี้ไปให้ลูกค้าซื้อของต่อ หรือบล็อกไว้
        } else {
            console.log("บันทึกประวัติลูกค้าลงฐานข้อมูล The Space สำเร็จ เตรียมสร้างออเดอร์ใน Shopify...");
        }

        // ==========================================
        // STEP 2: สร้างตะกร้าสินค้าใน Shopify และ Redirect
        // ==========================================
        
        // ข้อมูลสินค้า (ในระบบจริง คุณต้องดึง Array นี้มาจาก State ตะกร้าสินค้าที่ลูกค้ากด Add to Cart)
        // ข้อมูลตัวอย่างสำหรับงาน "Silence in Red"
        const lineItemsToAdd = [
            {
                // variantId ของสินค้าจาก Shopify (ต้องเข้ารหัสแบบ Base64 ของ GraphQL ID เสมอ)
                // รูปแบบดั้งเดิมคือ gid://shopify/ProductVariant/123456789 -> เข้ารหัส Base64 จะได้ค่าด้านล่าง
                variantId: 'Z2lkOi8vc2hvcGlmeS9Qcm9kdWN0VmFyaWFudC8xMjM0NTY3ODk=', 
                quantity: 1,
                // แนบข้อมูลส่วนตัวของลูกค้าไปกับออเดอร์นี้ใน Shopify ด้วย เพื่อให้ปรากฏในบิล
                customAttributes: [
                    { key: "Interest", value: interest || "None" },
                    { key: "Marketing Consent", value: consent ? "Yes" : "No" }
                ]
            }
        ];

        // 2.1 สร้าง Checkout Session ใหม่เอี่ยม
        const checkout = await shopifyClient.checkout.create();
        const checkoutId = checkout.id;

        // 2.2 ผูกอีเมลลูกค้าเข้ากับ Checkout นี้ (ลูกค้าจะได้ไม่ต้องพิมพ์อีเมลซ้ำในหน้าจ่ายเงิน)
        await shopifyClient.checkout.updateEmail(checkoutId, email);

        // 2.3 นำสินค้า (Line Items) ใส่ลงไปใน Checkout
        const updatedCheckout = await shopifyClient.checkout.addLineItems(checkoutId, lineItemsToAdd);

        // 2.4 นำ URL หน้าต่างชำระเงินที่ได้จาก Shopify มาทำการ Redirect
        const checkoutUrl = updatedCheckout.webUrl;
        
        // พาผู้ใช้ไปหน้าชำระเงินของ Shopify ทันที
        window.location.href = checkoutUrl;

    } catch (error) {
        console.error("Shopify Checkout Error: ", error);
        alert("ขออภัย ระบบไม่สามารถเชื่อมต่อช่องทางการชำระเงินได้ในขณะนี้ กรุณาลองใหม่อีกครั้ง");
        
        // คืนสถานะปุ่มกลับมาเหมือนเดิมหากเกิด Error
        btn.innerText = originalBtnText;
        btn.disabled = false;
        btn.style.opacity = '1';
    }
}
