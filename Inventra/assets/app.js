'use strict';

document.querySelectorAll('.delete-form').forEach(form => {
    form.addEventListener('submit', event => {
        if (!confirm('Hapus data ini?')) {
            event.preventDefault();
        }
    });
});
