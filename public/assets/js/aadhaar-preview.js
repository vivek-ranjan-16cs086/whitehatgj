document.querySelectorAll('#aadhaar-upload .card-upload').forEach(panel => {
    const input = panel.querySelector('input[type=file]');
    const preview = panel.querySelector('img');
    input.addEventListener('change', () => {
        if (preview.hasAttribute('src')) {
            URL.revokeObjectURL(preview.src);
            preview.removeAttribute('src');
        }
        preview.hidden = true;
        input.setCustomValidity('');
        const image = input.files[0];
        if (!image) return;
        if (image.size > 4 * 1024 * 1024 || !['image/jpeg', 'image/png'].includes(image.type)) {
            input.setCustomValidity('Choose a JPEG or PNG up to 4 MB.');
            input.reportValidity();
            return;
        }
        preview.src = URL.createObjectURL(image);
        preview.hidden = false;
    });
});
