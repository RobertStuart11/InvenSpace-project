import QRCode from 'qrcode';

const loginQr = document.getElementById('login-access-qr');

if (loginQr instanceof HTMLCanvasElement) {
    const url = loginQr.dataset.qrValue;

    if (url) {
        QRCode.toCanvas(loginQr, url, {
            width: 112,
            margin: 1,
            errorCorrectionLevel: 'M',
            color: {
                dark: '#0f172a',
                light: '#ffffff',
            },
        }).catch((error) => {
            console.error('Gagal membuat QR code untuk halaman login.', error);
            document.getElementById('login-access-qr-fallback')?.classList.remove('hidden');
        });
    } else {
        console.error('URL halaman login untuk QR code tidak tersedia.');
        document.getElementById('login-access-qr-fallback')?.classList.remove('hidden');
    }
}

const paymentQr = document.getElementById('whatsapp-payment-qr');

if (paymentQr instanceof HTMLCanvasElement) {
    const phone = paymentQr.dataset.phone;
    const paymentLink = document.querySelector('[data-whatsapp-payment-link]');
    const fallback = paymentQr.parentElement?.querySelector('[data-qr-fallback]');

    const renderPaymentQr = ({ plan, total } = {}) => {
        if (!phone) {
            console.error('Nomor WhatsApp untuk QR pembayaran tidak tersedia.');
            fallback?.classList.remove('hidden');

            return;
        }

        const selectedPlan = plan || paymentQr.dataset.plan || 'InvenSpace';
        const selectedTotal = total || paymentQr.dataset.total;
        const message = `Halo, saya ingin berkonsultasi mengenai paket ${selectedPlan} InvenSpace${selectedTotal ? ` dengan total Rp${selectedTotal}` : ''}.`;
        const url = `https://wa.me/${phone}?text=${encodeURIComponent(message)}`;

        if (paymentLink instanceof HTMLAnchorElement) {
            paymentLink.href = url;
        }

        QRCode.toCanvas(paymentQr, url, {
            width: 144,
            margin: 1,
            errorCorrectionLevel: 'M',
            color: {
                dark: '#0f172a',
                light: '#ffffff',
            },
        }).catch((error) => {
            console.error('Gagal membuat QR code WhatsApp untuk pembayaran.', error);
            fallback?.classList.remove('hidden');
        });
    };

    renderPaymentQr();
    window.addEventListener('payment:plan-selected', (event) => renderPaymentQr(event.detail));
}
