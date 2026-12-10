import './bootstrap';

/* ---------- Pop-up (komponen <x-modal>) ---------- */
document.addEventListener('click', (e) => {
    const opener = e.target.closest('[data-modal-open]');
    if (opener) {
        e.preventDefault();
        if (opener.hasAttribute('data-modal-close')) opener.closest('dialog')?.close();
        document.getElementById(opener.dataset.modalOpen)?.showModal();
        return;
    }

    if (e.target.closest('[data-modal-close]')) {
        e.target.closest('dialog')?.close();
        return;
    }

    // Klik pada area gelap di luar kotak pop-up
    if (e.target.matches('dialog[data-modal]')) {
        e.target.close();
    }
});

// Buka otomatis pop-up yang ditandai (mis. ada error validasi)
document.querySelectorAll('dialog[data-auto-open]').forEach((d) => d.showModal());

/* ---------- Konfirmasi hapus (komponen <x-confirm-delete>) ---------- */
document.addEventListener('click', (e) => {
    const trigger = e.target.closest('[data-confirm-delete]');
    if (!trigger) return;

    e.preventDefault();
    const modal = document.getElementById(trigger.dataset.confirmTarget || 'confirm-delete');
    if (!modal) return;

    modal.querySelector('[data-confirm-form]').action = trigger.dataset.confirmDelete;
    if (trigger.dataset.confirmMessage) {
        modal.querySelector('[data-confirm-text]').textContent = trigger.dataset.confirmMessage;
    }
    modal.showModal();
});

/* ---------- PWA: service worker (aplikasi tetap bisa di-install dari menu browser) ---------- */
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => navigator.serviceWorker.register('/sw.js').catch(() => {}));
}

/* ---------- Notifikasi (Web Push) ---------- */
const csrf = () => document.querySelector('meta[name="csrf-token"]')?.content;
const vapidKey = () => document.querySelector('meta[name="vapid-public-key"]')?.content;

const urlBase64ToUint8Array = (base64) => {
    const padding = '='.repeat((4 - (base64.length % 4)) % 4);
    const raw = atob((base64 + padding).replace(/-/g, '+').replace(/_/g, '/'));
    return Uint8Array.from([...raw].map((c) => c.charCodeAt(0)));
};

const postJson = (url, body = {}) =>
    fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf() },
        body: JSON.stringify(body),
    });

async function refreshPushPanel(panel) {
    const status = panel.querySelector('[data-push-status]');
    const [enable, test, disable] = ['enable', 'test', 'disable'].map((k) => panel.querySelector(`[data-push-${k}]`));
    [enable, test, disable].forEach((b) => (b.hidden = true));

    if (!('serviceWorker' in navigator) || !('PushManager' in window) || !window.isSecureContext) {
        status.textContent = window.isSecureContext
            ? 'Browser ini belum mendukung notifikasi.'
            : 'Notifikasi hanya bisa di alamat HTTPS atau localhost.';
        return;
    }
    if (Notification.permission === 'denied') {
        status.textContent = 'Notifikasi diblokir. Izinkan lewat pengaturan situs di browser.';
        return;
    }

    const reg = await navigator.serviceWorker.ready;
    const sub = await reg.pushManager.getSubscription();
    if (sub) {
        status.textContent = 'Notifikasi aktif di perangkat ini.';
        test.hidden = disable.hidden = false;
    } else {
        status.textContent = 'Notifikasi belum aktif di perangkat ini.';
        enable.hidden = false;
    }
}

document.querySelectorAll('[data-push-panel]').forEach((panel) => {
    const status = panel.querySelector('[data-push-status]');
    refreshPushPanel(panel);

    panel.addEventListener('click', async (e) => {
        const btn = e.target.closest('button');
        if (!btn) return;
        btn.disabled = true;
        try {
            const reg = await navigator.serviceWorker.ready;

            if (btn.matches('[data-push-enable]')) {
                if ((await Notification.requestPermission()) !== 'granted') throw new Error('Izin notifikasi ditolak.');
                const sub = await reg.pushManager.subscribe({
                    userVisibleOnly: true,
                    applicationServerKey: urlBase64ToUint8Array(vapidKey()),
                });
                const res = await postJson('/push/subscribe', sub.toJSON());
                if (!res.ok) throw new Error('Gagal menyimpan langganan notifikasi.');
                await postJson('/push/test');
            }

            if (btn.matches('[data-push-test]')) {
                const { sent } = await (await postJson('/push/test')).json();
                status.textContent = sent ? 'Notifikasi tes terkirim.' : 'Gagal mengirim notifikasi tes.';
                return;
            }

            if (btn.matches('[data-push-disable]')) {
                const sub = await reg.pushManager.getSubscription();
                if (sub) {
                    await postJson('/push/unsubscribe', { endpoint: sub.endpoint });
                    await sub.unsubscribe();
                }
            }

            await refreshPushPanel(panel);
        } catch (err) {
            status.textContent = err.message || 'Terjadi kesalahan.';
        } finally {
            btn.disabled = false;
        }
    });
});
