import Alpine from 'alpinejs';
window.Alpine = Alpine;
Alpine.start();

import 'trix';
import 'trix/dist/trix.css';

// Rich text: text formatting only. Image/file attachments are disabled (images go through Media and the image fields).
document.addEventListener('trix-file-accept', (e) => e.preventDefault());

// Confirm destructive actions: <form data-confirm="Delete this?">
document.addEventListener('submit', (e) => {
    const msg = e.target.dataset?.confirm;
    if (msg && !window.confirm(msg)) e.preventDefault();
});
