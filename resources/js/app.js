

import Alpine from 'alpinejs';

window.Alpine = Alpine;

function initImagePreview() {
    const fileInput = document.querySelector('input[type="file"][name="image"]');
    const previewContainer = document.querySelector('#image-preview-container');
    const previewImage = document.querySelector('#image-preview');
    const filenameText = document.querySelector('#image-filename');

    if (!fileInput || !previewContainer || !previewImage) {
        return;
    }

    fileInput.addEventListener('change', (event) => {
        const file = event.target.files && event.target.files[0];

        if (!file) {
            previewContainer.classList.add('hidden');
            previewImage.src = '';
            if (filenameText) filenameText.textContent = '';
            return;
        }

        previewImage.src = URL.createObjectURL(file);
        if (filenameText) filenameText.textContent = file.name;
        previewContainer.classList.remove('hidden');
    });
}

Alpine.start();

document.addEventListener('DOMContentLoaded', initImagePreview);
