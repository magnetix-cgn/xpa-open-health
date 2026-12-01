'use strict';

// Open the mobile app on phones and iPads, including iPadOS desktop mode.
const mobileWhatsApp = /Android|iPhone|iPad|iPod/i.test(navigator.userAgent)
    || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
if (mobileWhatsApp) {
    document.querySelectorAll('[data-whatsapp-app]').forEach((link) => {
        link.href = link.dataset.whatsappApp;
        link.removeAttribute('target');
    });
}

// Keep language tracks independently selectable without overlapping narration.
document.querySelectorAll('audio').forEach((selected) => {
    selected.addEventListener('play', () => {
        document.querySelectorAll('audio').forEach((other) => {
            if (other !== selected) other.pause();
        });
    });
});
