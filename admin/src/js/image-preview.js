function previewImage(input, previewId) {
    const file = input.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = e => document.getElementById(previewId).src = e.target.result;
        reader.readAsDataURL(file);
    }
}

// Also preview from URL input
document.querySelectorAll('input[name="logo_url"], input[name="cover_url"]').forEach(el => {
    el.addEventListener('input', function () {
        if (this.value.trim()) {
            const id = this.name.includes('logo') ? 'logoPreview' : 'coverPreview';
            document.getElementById(id).src = this.value;
        }
    });
});