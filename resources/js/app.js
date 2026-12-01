import './bootstrap';
import Cropper from 'cropperjs';
import 'cropperjs/dist/cropper.css';
import Sortable from 'sortablejs';

document.addEventListener('DOMContentLoaded', () => {
    const mobileMenu = document.querySelector('[data-mobile-menu]');
    const menuBackdrop = document.querySelector('[data-menu-backdrop]');
    const menuButtons = document.querySelectorAll('[data-menu-toggle]');

    const setMenuOpen = (isOpen) => {
        if (!mobileMenu) return;
        mobileMenu.classList.toggle('hidden', !isOpen);
        menuBackdrop?.classList.toggle('hidden', !isOpen);
        document.body.classList.toggle('menu-open', isOpen);
        menuButtons.forEach((button) => {
            button.setAttribute('aria-expanded', String(isOpen));
            button.querySelector('[data-menu-open-icon]')?.classList.toggle('hidden', isOpen);
            button.querySelector('[data-menu-close-icon]')?.classList.toggle('hidden', !isOpen);
            if (button.hasAttribute('aria-label') && button.querySelector('[data-menu-open-icon]')) {
                button.setAttribute('aria-label', isOpen ? 'Close navigation' : 'Open navigation');
            }
        });
    };

    menuButtons.forEach((button) => button.addEventListener('click', () => setMenuOpen(mobileMenu?.classList.contains('hidden'))));
    menuBackdrop?.addEventListener('click', () => setMenuOpen(false));
    mobileMenu?.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => setMenuOpen(false)));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && mobileMenu && !mobileMenu.classList.contains('hidden')) setMenuOpen(false);
    });
    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1024) setMenuOpen(false);
    });
    window.addEventListener('pageshow', () => {
        document.querySelectorAll('form[data-dirty-form] [type="submit"][disabled]').forEach((button) => {
            button.disabled = false;
            if (button.dataset.originalText) button.textContent = button.dataset.originalText;
        });
    });

    const themeToggles = document.querySelectorAll('[data-theme-toggle]');
    if (themeToggles.length) {
        const root = document.documentElement;
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)');
        const activeTheme = () => root.getAttribute('data-theme') || (prefersDark.matches ? 'dark' : 'light');

        const syncToggles = () => {
            const label = activeTheme() === 'dark' ? 'Switch to light theme' : 'Switch to dark theme';
            themeToggles.forEach((button) => {
                button.setAttribute('aria-label', label);
                button.setAttribute('title', label);
            });
        };

        themeToggles.forEach((button) => button.addEventListener('click', () => {
            const next = activeTheme() === 'dark' ? 'light' : 'dark';
            root.setAttribute('data-theme', next);
            try { localStorage.setItem('theme', next); } catch (error) { /* private mode: keep it session-only */ }
            syncToggles();
        }));

        // Follow the OS while the visitor has not made an explicit choice.
        prefersDark.addEventListener('change', () => {
            if (!root.hasAttribute('data-theme')) syncToggles();
        });
        syncToggles();
    }

    document.querySelectorAll('[data-toast]').forEach((toast) => {
        toast.querySelector('[data-toast-dismiss]')?.addEventListener('click', () => toast.remove());
    });

    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        const input = document.getElementById(button.dataset.passwordToggle);
        if (!input) return;
        button.addEventListener('click', () => {
            const willShow = input.type === 'password';
            input.type = willShow ? 'text' : 'password';
            button.textContent = willShow ? 'Hide' : 'Show';
            button.setAttribute('aria-pressed', String(willShow));
        });
    });

    document.querySelectorAll('form[data-dirty-form]').forEach((form) => {
        const status = form.querySelector('[data-form-status]');
        const submitButton = form.querySelector('[type="submit"]');
        let isDirty = false;

        const markDirty = () => {
            if (isDirty) return;
            isDirty = true;
            if (status) {
                status.textContent = form.dataset.dirtyStatus || 'You have unsaved changes.';
                status.classList.add('text-accent');
            }
        };

        form.addEventListener('input', markDirty);
        form.addEventListener('change', markDirty);
        form.addEventListener('submit', () => {
            isDirty = false;
            if (status) status.textContent = form.dataset.submitStatus || 'Saving changes...';
            if (submitButton) {
                submitButton.disabled = true;
                submitButton.dataset.originalText = submitButton.textContent;
                submitButton.textContent = form.dataset.submitLabel || 'Saving...';
            }
        });
    });

    const counters = document.querySelectorAll('[data-count-to]');
    if (counters.length) {
        // The final value is server-rendered, so if this never runs the numbers stay correct.
        const skipMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const paint = (element, value) => {
            element.textContent = value + (element.dataset.countSuffix || '');
        };

        const countUp = (element) => {
            const target = Number(element.dataset.countTo) || 0;
            if (skipMotion || target === 0) return;

            const duration = 900;
            const startedAt = performance.now();
            const step = (now) => {
                const progress = Math.min((now - startedAt) / duration, 1);
                paint(element, Math.round(target * (1 - Math.pow(1 - progress, 3))));
                if (progress < 1) requestAnimationFrame(step);
            };
            requestAnimationFrame(step);
        };

        const countObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                countObserver.unobserve(entry.target);
                countUp(entry.target);
            });
        }, { threshold: 0.4 });

        counters.forEach((element) => countObserver.observe(element));
    }

    const reveal = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                reveal.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });
    document.querySelectorAll('.reveal').forEach((element) => reveal.observe(element));

    const projectGallery = document.querySelector('[data-project-gallery]');
    const galleryDialog = document.querySelector('[data-gallery-preview]');

    if (projectGallery && galleryDialog) {
        const galleryItems = Array.from(projectGallery.querySelectorAll('[data-gallery-item]'));
        const previewImage = galleryDialog.querySelector('[data-gallery-preview-image]');
        const previewCaption = galleryDialog.querySelector('[data-gallery-caption]');
        const previewCounter = galleryDialog.querySelector('[data-gallery-counter]');
        const previousButton = galleryDialog.querySelector('[data-gallery-previous]');
        const nextButton = galleryDialog.querySelector('[data-gallery-next]');
        const closeButton = galleryDialog.querySelector('[data-gallery-close]');
        let activeIndex = 0;
        let returnFocus = null;

        const normalizeIndex = (index) => (index + galleryItems.length) % galleryItems.length;

        const renderPreview = (index) => {
            if (!galleryItems.length || !previewImage) return;

            activeIndex = normalizeIndex(index);
            const item = galleryItems[activeIndex];
            const caption = item.dataset.galleryCaption || '';

            previewImage.src = item.dataset.gallerySrc;
            previewImage.alt = item.dataset.galleryAlt || '';
            if (previewCaption) {
                previewCaption.textContent = caption;
                previewCaption.hidden = !caption;
            }
            if (previewCounter) previewCounter.textContent = `Image ${activeIndex + 1} of ${galleryItems.length}`;

            const hasMultipleImages = galleryItems.length > 1;
            if (previousButton) previousButton.hidden = !hasMultipleImages;
            if (nextButton) nextButton.hidden = !hasMultipleImages;

            if (hasMultipleImages) {
                [normalizeIndex(activeIndex - 1), normalizeIndex(activeIndex + 1)].forEach((nearbyIndex) => {
                    const preload = new Image();
                    preload.src = galleryItems[nearbyIndex].dataset.gallerySrc;
                });
            }
        };

        const closePreview = () => {
            if (galleryDialog.open) galleryDialog.close();
        };

        galleryItems.forEach((item, index) => item.addEventListener('click', () => {
            returnFocus = item;
            renderPreview(index);
            if (!galleryDialog.open) galleryDialog.showModal();
            document.body.classList.add('gallery-preview-open');
            closeButton?.focus();
        }));

        previousButton?.addEventListener('click', () => renderPreview(activeIndex - 1));
        nextButton?.addEventListener('click', () => renderPreview(activeIndex + 1));
        closeButton?.addEventListener('click', closePreview);

        galleryDialog.addEventListener('click', (event) => {
            if (event.target === galleryDialog) closePreview();
        });
        galleryDialog.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowLeft') {
                event.preventDefault();
                renderPreview(activeIndex - 1);
            }
            if (event.key === 'ArrowRight') {
                event.preventDefault();
                renderPreview(activeIndex + 1);
            }
            if (event.key === 'Home') {
                event.preventDefault();
                renderPreview(0);
            }
            if (event.key === 'End') {
                event.preventDefault();
                renderPreview(galleryItems.length - 1);
            }
        });
        galleryDialog.addEventListener('close', () => {
            document.body.classList.remove('gallery-preview-open');
            previewImage?.removeAttribute('src');
            returnFocus?.focus();
            returnFocus = null;
        });
    }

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
