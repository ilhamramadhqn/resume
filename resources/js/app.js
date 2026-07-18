import './bootstrap';
import Cropper from 'cropperjs';
import 'cropperjs/dist/cropper.css';
import Sortable from 'sortablejs';

document.addEventListener('DOMContentLoaded', () => {
    const mobileMenu = document.querySelector('[data-mobile-menu]');
    document.querySelectorAll('[data-menu-toggle]').forEach((menuButton) => menuButton.addEventListener('click', () => {
        const willOpen = mobileMenu?.classList.contains('hidden');
        document.querySelectorAll('[data-menu-toggle]').forEach((button) => button.setAttribute('aria-expanded', String(willOpen)));
        mobileMenu?.classList.toggle('hidden');
    }));

    const reveal = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                reveal.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });
    document.querySelectorAll('.reveal').forEach((element) => reveal.observe(element));

    document.querySelectorAll('[data-present-toggle]').forEach((toggle) => {
        const endDate = toggle.closest('form')?.querySelector('[data-end-date]');
        if (!endDate) return;

        const syncEndDate = () => {
            endDate.disabled = toggle.checked;
            endDate.classList.toggle('opacity-45', toggle.checked);
            endDate.setAttribute('aria-disabled', String(toggle.checked));
            if (toggle.checked) endDate.value = '';
        };

        toggle.addEventListener('change', syncEndDate);
        syncEndDate();
    });

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
    document.querySelectorAll('[data-sortable]').forEach((container) => {
        const status = document.querySelector('[data-sort-status]');

        Sortable.create(container, {
            animation: 180,
            handle: '[data-drag-handle]',
            draggable: '[data-sort-row]',
            ghostClass: 'sortable-ghost',
            chosenClass: 'sortable-chosen',
            onEnd: async ({ oldIndex, newIndex }) => {
                if (oldIndex === newIndex) return;

                const start = Number(container.dataset.sortStart || 0);
                const rows = Array.from(container.children).filter((element) => element.matches('[data-sort-row]'));
                const items = rows.map((row, index) => ({ id: Number(row.dataset.id), sort_order: start + index + 1 }));

                if (status) {
                    status.textContent = 'Saving new order...';
                    status.className = 'mt-2 min-h-5 text-xs font-semibold text-accent';
                }

                try {
                    const response = await fetch(container.dataset.sortUrl, {
                        method: 'PUT',
                        headers: {
                            Accept: 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({ items }),
                    });

                    if (!response.ok) throw new Error('Unable to save order');
                    if (status) status.textContent = 'Order saved.';
                } catch (error) {
                    if (status) {
                        status.textContent = 'Could not save the order. Reloading...';
                        status.className = 'mt-2 min-h-5 text-xs font-semibold text-red-400';
                    }
                    window.setTimeout(() => window.location.reload(), 1000);
                }
            },
        });
    });

    const cropDialog = document.querySelector('[data-crop-dialog]');
    const cropImage = document.querySelector('[data-crop-image]');
    const cropApply = document.querySelector('[data-crop-apply]');
    const cropCancel = document.querySelector('[data-crop-cancel]');
    const cropTitle = document.querySelector('[data-crop-title]');
    const cropDescription = document.querySelector('[data-crop-description]');
    const cropInputs = document.querySelectorAll('[data-crop-input]');

    if (cropInputs.length && cropDialog && cropImage && cropApply && cropCancel) {
        let cropper = null;
        let sourceUrl = null;
        const previewUrls = new WeakMap();
        let activeInput = null;

        const destroyCropper = () => {
            cropper?.destroy();
            cropper = null;
            if (sourceUrl) URL.revokeObjectURL(sourceUrl);
            sourceUrl = null;
            cropImage.removeAttribute('src');
            cropApply.disabled = false;
            cropApply.textContent = 'Apply crop';
        };

        const cancelCrop = () => {
            if (activeInput) activeInput.value = '';
            destroyCropper();
            cropDialog.close();
            activeInput = null;
        };

        cropInputs.forEach((input) => input.addEventListener('change', () => {
            const file = input.files?.[0];
            if (!file || !file.type.startsWith('image/')) return;

            activeInput = input;
            const aspectRatio = Number(input.dataset.cropAspect || 1);
            const outputWidth = Number(input.dataset.cropWidth || 1200);
            const outputHeight = Number(input.dataset.cropHeight || outputWidth);

            if (cropTitle) cropTitle.textContent = input.dataset.cropTitle || 'Crop image';
            if (cropDescription) {
                cropDescription.textContent = `Drag to reposition and scroll or pinch to zoom. Output: ${outputWidth}\u00d7${outputHeight} px.`;
            }

            sourceUrl = URL.createObjectURL(file);
            cropImage.addEventListener('load', () => {
                cropper = new Cropper(cropImage, {
                    aspectRatio,
                    viewMode: 1,
                    autoCropArea: 0.9,
                    background: false,
                    responsive: true,
                });
            }, { once: true });
            cropImage.src = sourceUrl;
            cropDialog.showModal();
        }));

        cropCancel.addEventListener('click', cancelCrop);
        cropDialog.addEventListener('cancel', (event) => {
            event.preventDefault();
            cancelCrop();
        });

        cropApply.addEventListener('click', () => {
            if (!cropper || !activeInput) return;
            cropApply.disabled = true;
            cropApply.textContent = 'Cropping...';

            const input = activeInput;
            const outputWidth = Number(input.dataset.cropWidth || 1200);
            const outputHeight = Number(input.dataset.cropHeight || outputWidth);
            const canvas = cropper.getCroppedCanvas({
                width: outputWidth,
                height: outputHeight,
                imageSmoothingEnabled: true,
                imageSmoothingQuality: 'high',
            });

            canvas.toBlob((blob) => {
                if (!blob) {
                    cropApply.disabled = false;
                    cropApply.textContent = 'Apply crop';
                    return;
                }

                const baseName = input.files?.[0]?.name.replace(/\.[^.]+$/, '') || 'image';
                const croppedFile = new File([blob], `${baseName}-cropped.webp`, { type: 'image/webp', lastModified: Date.now() });
                const transfer = new DataTransfer();
                transfer.items.add(croppedFile);
                input.files = transfer.files;

                const currentPreviewUrl = previewUrls.get(input);
                if (currentPreviewUrl) URL.revokeObjectURL(currentPreviewUrl);
                const previewUrl = URL.createObjectURL(croppedFile);
                previewUrls.set(input, previewUrl);
                const preview = document.getElementById(input.dataset.cropPreview);
                const placeholder = document.getElementById(input.dataset.cropPlaceholder);
                if (preview) {
                    preview.src = previewUrl;
                    preview.classList.remove('hidden');
                }
                placeholder?.classList.add('hidden');

                destroyCropper();
                cropDialog.close();
                activeInput = null;
            }, 'image/webp', 0.9);
        });
    }
});
