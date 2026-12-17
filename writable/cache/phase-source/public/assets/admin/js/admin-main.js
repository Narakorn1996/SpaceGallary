/**
 * ไฟล์: public/assets/admin/js/admin-main.js
 * หน้าที่: ควบคุมการทำงานของหน้า UI (User Interface) บน Admin Dashboard และ Shared Admin Dialog Service
 */

(function initSharedAdminDialogService() {
    if (window.THE_SPACE_ADMIN_UI) return;

    let lastFocusedEl = null;
    let activeBackdrop = null;
    let activeResolve = null;
    let activeKind = 'info';

    function getFocusable(container) {
        return [...container.querySelectorAll('button:not([disabled]), [href], input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])')]
            .filter(el => el.offsetParent !== null || getComputedStyle(el).position === 'fixed');
    }

    function closeCurrent(result) {
        if (!activeBackdrop) return;
        const backdrop = activeBackdrop;
        const resolver = activeResolve;
        const prevFocus = lastFocusedEl;
        activeBackdrop = null;
        activeResolve = null;
        lastFocusedEl = null;
        backdrop.remove();
        document.body.style.overflow = '';
        if (prevFocus && typeof prevFocus.focus === 'function' && prevFocus.isConnected) {
            try { prevFocus.focus(); } catch (e) {}
        }
        if (typeof resolver === 'function') resolver(result);
    }

    function onKeyDown(e) {
        if (!activeBackdrop) return;
        if (e.key === 'Escape') {
            e.preventDefault();
            closeCurrent(false);
            return;
        }
        if (e.key === 'Tab') {
            const focusables = getFocusable(activeBackdrop);
            if (!focusables.length) return;
            const first = focusables[0];
            const last = focusables[focusables.length - 1];
            if (e.shiftKey && document.activeElement === first) {
                e.preventDefault();
                last.focus();
            } else if (!e.shiftKey && document.activeElement === last) {
                e.preventDefault();
                first.focus();
            }
        }
    }

    document.addEventListener('keydown', onKeyDown);

    function openDialog(kind, opts) {
        if (activeBackdrop) closeCurrent(false);
        const o = opts || {};
        activeKind = kind;
        lastFocusedEl = document.activeElement;

        const backdrop = document.createElement('div');
        backdrop.className = 'admin-dialog-backdrop';
        backdrop.setAttribute('role', kind === 'error' || kind === 'confirm' ? 'alertdialog' : 'dialog');
        backdrop.setAttribute('aria-modal', 'true');
        backdrop.setAttribute('aria-labelledby', 'admin-dialog-title');
        backdrop.setAttribute('aria-describedby', 'admin-dialog-message');

        const card = document.createElement('div');
        card.className = `admin-dialog-card admin-dialog-${kind}`;

        const header = document.createElement('div');
        header.className = 'admin-dialog-header';

        const badge = document.createElement('span');
        badge.className = 'admin-dialog-badge';
        badge.textContent = kind === 'success' ? '✓' : (kind === 'error' ? '!' : (kind === 'warning' ? '⚠' : '?'));

        const titleEl = document.createElement('h3');
        titleEl.id = 'admin-dialog-title';
        titleEl.className = 'admin-dialog-title';
        titleEl.textContent = o.title || (kind === 'success' ? 'Saved successfully' : (kind === 'error' ? 'Save failed' : (kind === 'warning' ? 'Attention' : 'Please confirm')));

        header.appendChild(badge);
        header.appendChild(titleEl);
        card.appendChild(header);

        const msgEl = document.createElement('p');
        msgEl.id = 'admin-dialog-message';
        msgEl.className = 'admin-dialog-message';
        msgEl.textContent = o.message || '';
        card.appendChild(msgEl);

        if (Array.isArray(o.details) && o.details.length) {
            const list = document.createElement('dl');
            list.className = 'admin-dialog-details';
            o.details.forEach(item => {
                if (item && typeof item === 'object') {
                    const row = document.createElement('div');
                    row.className = 'admin-dialog-detail-row';
                    const dt = document.createElement('dt');
                    dt.textContent = String(item.label || '');
                    const dd = document.createElement('dd');
                    dd.textContent = String(item.value ?? '');
                    row.appendChild(dt);
                    row.appendChild(dd);
                    list.appendChild(row);
                } else {
                    const row = document.createElement('div');
                    row.className = 'admin-dialog-detail-row';
                    const dd = document.createElement('dd');
                    dd.textContent = String(item || '');
                    row.appendChild(dd);
                    list.appendChild(row);
                }
            });
            card.appendChild(list);
        } else if (typeof o.details === 'string' && o.details.trim()) {
            const note = document.createElement('div');
            note.className = 'admin-dialog-note';
            note.textContent = o.details.trim();
            card.appendChild(note);
        }

        const actions = document.createElement('div');
        actions.className = 'admin-dialog-actions';

        return new Promise((resolve) => {
            activeBackdrop = backdrop;
            activeResolve = resolve;

            if (kind === 'confirm') {
                const cancelBtn = document.createElement('button');
                cancelBtn.type = 'button';
                cancelBtn.className = 'btn btn-small admin-dialog-btn-cancel';
                cancelBtn.textContent = o.cancelLabel || 'Cancel';
                cancelBtn.addEventListener('click', () => closeCurrent(false));

                const confirmBtn = document.createElement('button');
                confirmBtn.type = 'button';
                confirmBtn.className = 'btn btn-small ' + (o.danger ? 'btn-dark' : '');
                confirmBtn.textContent = o.confirmLabel || 'Confirm';
                confirmBtn.addEventListener('click', () => closeCurrent(true));

                actions.appendChild(cancelBtn);
                actions.appendChild(confirmBtn);
                card.appendChild(actions);
                backdrop.appendChild(card);
                backdrop.addEventListener('click', (e) => {
                    if (e.target === backdrop) closeCurrent(false);
                });
                document.body.appendChild(backdrop);
                document.body.style.overflow = 'hidden';
                cancelBtn.focus();
            } else {
                const okBtn = document.createElement('button');
                okBtn.type = 'button';
                okBtn.className = 'btn btn-small';
                okBtn.textContent = o.okLabel || 'OK';
                okBtn.addEventListener('click', () => {
                    closeCurrent(true);
                    if (typeof o.onClose === 'function') o.onClose();
                });

                actions.appendChild(okBtn);
                card.appendChild(actions);
                backdrop.appendChild(card);
                backdrop.addEventListener('click', (e) => {
                    if (e.target === backdrop) {
                        closeCurrent(true);
                        if (typeof o.onClose === 'function') o.onClose();
                    }
                });
                document.body.appendChild(backdrop);
                document.body.style.overflow = 'hidden';
                okBtn.focus();
            }
        });
    }

    function setSaving(button, isSaving, savingLabel) {
        if (!button) return;
        if (isSaving) {
            if (!button.dataset.origHtml) {
                button.dataset.origHtml = button.innerHTML;
            }
            button.disabled = true;
            button.setAttribute('aria-busy', 'true');
            button.classList.add('is-saving');
            button.innerHTML = '';
            const spinner = document.createElement('span');
            spinner.className = 'admin-btn-spinner';
            spinner.setAttribute('aria-hidden', 'true');
            button.appendChild(spinner);
            button.appendChild(document.createTextNode(' ' + (savingLabel || 'Saving...')));
        } else {
            button.disabled = false;
            button.removeAttribute('aria-busy');
            button.classList.remove('is-saving');
            if (button.dataset.origHtml !== undefined) {
                button.innerHTML = button.dataset.origHtml;
                delete button.dataset.origHtml;
            }
        }
    }

    window.THE_SPACE_ADMIN_UI = {
        showSuccess: (options) => openDialog('success', options),
        showError: (options) => openDialog('error', options),
        showWarning: (options) => openDialog('warning', options),
        confirm: (options) => openDialog('confirm', options),
        setSaving
    };
})();

document.addEventListener("DOMContentLoaded", function() {
    // 0. Unified Back Office Sidebar Navigation & Demo Security Banner
    const isDemoBackendRoute = /^\/backend\//i.test(window.location.pathname);
    const publicIndexHref = isDemoBackendRoute ? '/index.html' : '../index.html';
    const currentFile = (window.location.pathname.split('/').pop() || 'adminsetting.html').toLowerCase();

    const sidebarEl = document.querySelector('.sidebar');
    if (sidebarEl) {
        const navItems = [
            { href: 'dashboard.html', label: 'Dashboard', match: ['dashboard.html', 'adminsetting.html'] },
            { href: 'manage-artists.html', label: 'Artists', match: ['manage-artists.html', 'artist-form.html'] },
            { href: 'manage-arts.html', label: 'Artworks', match: ['manage-arts.html'] },
            { href: 'manage-exhibitions.html', label: 'Exhibitions', match: ['manage-exhibitions.html'] },
            { href: 'manage-journal.html', label: 'Journal', match: ['manage-journal.html', 'journal-form.html'] },
            { href: 'manage-content.html', label: 'Content', match: ['manage-content.html'] },
            { href: 'manage-spaces.html', label: 'Spaces', match: ['manage-spaces.html'] },
            { href: 'manage-orders.html', label: 'Orders', match: ['manage-orders.html'] },
            { href: 'manage-customers.html', label: 'Customers', match: ['manage-customers.html'] },
            { href: 'data-portability.html', label: 'Data Portability', match: ['data-portability.html'] },
            { href: 'website-settings.html', label: 'Website Settings', match: ['website-settings.html'] }
        ];
        sidebarEl.innerHTML = `
            <div class="admin-brand-block">
                <img class="admin-sidebar-logo" src="../assets/brand/mainlogo-light.png" alt="The Collected Space — Art and Way of Life">
                <div class="admin-brand-sub">BACK OFFICE</div>
            </div>
            ${navItems.map(item => {
                const isActive = item.match.includes(currentFile) ? ' class="active"' : '';
                return `<a href="${item.href}"${isActive}>${item.label}</a>`;
            }).join('')}
            <a href="${publicIndexHref}" class="back-link">← View Public Website</a>
        `;
    }

    const contentEl = document.querySelector('.content');
    if (contentEl && !document.getElementById('admin-demo-security-banner')) {
        const banner = document.createElement('div');
        banner.id = 'admin-demo-security-banner';
        banner.style.cssText = 'background:#FFF8E1;border:1px solid #E9B872;color:#4A2E22;padding:10px 14px;border-radius:6px;font-size:12.5px;margin-bottom:18px;display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;';
        banner.innerHTML = '<span><strong>Admin Demo Preview — Not Authenticated Production Admin</strong> · Browser-local Demo Persistence only. Production deployment requires server-side authentication (/backend/login.html), RBAC, and session security.</span><a href="adminsetting.html" style="color:#9C4A24;font-weight:600;text-decoration:underline;">Back Office Entry</a>';
        contentEl.insertBefore(banner, contentEl.firstChild);
    }

    // 1. ฟังก์ชันสำหรับการสลับหน้าต่าง (Tabs / Sections)
    window.showSection = function(sectionId, element) {
        // ซ่อนเนื้อหาของทุกหน้า
        const sections = document.querySelectorAll('.section-container');
        sections.forEach(function(sec) {
            sec.classList.remove('active');
        });
        
        // เอาแถบสี (active state) ออกจากทุกเมนู
        const navLinks = document.querySelectorAll('.sidebar .nav-link');
        navLinks.forEach(function(link) {
            link.classList.remove('active');
        });
        
        // แสดงเนื้อหาหน้าที่เลือก
        const targetSection = document.getElementById(sectionId);
        if (targetSection) {
            targetSection.classList.add('active');
        }
        
        // ไฮไลท์เมนูที่ถูกคลิก
        if (element) {
            element.classList.add('active');
        }
    };

    // 2. ตัวอย่างฟังก์ชันสำหรับปุ่ม "บันทึก & เผยแพร่" ในหน้าเพิ่ม/แก้ไขงานศิลปะ
    const saveArtBtn = document.getElementById('save-art-btn');
    if (saveArtBtn) {
        saveArtBtn.addEventListener('click', function(e) {
            e.preventDefault(); // ป้องกันการ reload หน้าเว็บ
            
            // ดึงข้อมูลเบื้องต้น
            const artTitle = document.getElementById('art-title').value;
            const sendEmail = document.getElementById('send-email-checkbox').checked;
            
            if(!artTitle) {
                alert('กรุณากรอกชื่องานศิลปะก่อนบันทึก');
                return;
            }

            // ในระบบจริง จะต้องยิง fetch() ไปหา PHP API เพื่อบันทึกข้อมูลและส่งอีเมล
            console.log("กำลังบันทึกข้อมูลงานศิลปะ: " + artTitle);
            console.log("ส่งอีเมลแจ้งลูกค้าเก่า: " + (sendEmail ? "Yes" : "No"));
            
            // จำลองการโหลดและแจ้งเตือน
            saveArtBtn.innerText = "กำลังบันทึก...";
            saveArtBtn.disabled = true;
            
            setTimeout(() => {
                alert('บันทึกข้อมูลสำเร็จ!');
                saveArtBtn.innerText = "บันทึก & เผยแพร่";
                saveArtBtn.disabled = false;
                
                // หลังจากบันทึกเสร็จ อาจจะสลับกลับไปหน้า "จัดการงานศิลปะ" (Art Management)
                const manageArtMenu = document.querySelector('.sidebar a[onclick="showSection(\'art-management\', this)"]');
                if (manageArtMenu) {
                    showSection('art-management', manageArtMenu);
                }
            }, 1000);
        });
    }
});
