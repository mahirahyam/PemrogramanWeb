const input = document.querySelector('#foto');
const preview = document.querySelector('#preview');
const original = preview?.getAttribute('src');
let url;

input?.addEventListener('change', () => {
    if (url) URL.revokeObjectURL(url);
    if (original) preview.src = original;
    else preview.removeAttribute('src');
    preview.hidden = !original;

    const file = input.files[0];
    if (!file) return;
    if (!['image/jpeg', 'image/png'].includes(file.type) || file.size > 2097152) {
        input.value = '';
        alert('Pilih JPG atau PNG maksimal 2 MB.');
        return;
    }
    url = URL.createObjectURL(file);
    preview.src = url;
    preview.hidden = false;
});
