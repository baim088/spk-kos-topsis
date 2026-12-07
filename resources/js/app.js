document.addEventListener('DOMContentLoaded', () => {
    initStickyNavbar();
    initUserMenus();
    initInteractiveFlowCards();
    initPasswordToggles();
    initDrawers();
    initConfirmDialogs();
    initPendingForms();
    initWeightControls();
    initCsvDropzone();
    initLiveHaversinePreview();
});

function initStickyNavbar() {
    const header = document.querySelector('[data-sticky-navbar]');
    if (!header) {
        return;
    }

    const isTransparentHero = header.getAttribute('data-transparent-navbar') === 'true';
    const transparentTargets = header.querySelectorAll('[data-nav-surface]');

    const syncScrollState = () => {
        const threshold = isTransparentHero ? 40 : 8;
        const isScrolled = window.scrollY > threshold;

        if (isTransparentHero) {
            header.classList.toggle('bg-transparent', !isScrolled);
            header.classList.toggle('border-transparent', !isScrolled);
            header.classList.toggle('bg-[#003F3B]/95', isScrolled);
            header.classList.toggle('border-[#00534C]', isScrolled);
            header.classList.toggle('backdrop-blur-md', isScrolled);
            header.classList.toggle('shadow-md', isScrolled);

            transparentTargets.forEach((el) => {
                el.classList.toggle('bg-[#003F3B]/55', !isScrolled);
                el.classList.toggle('border-white/30', !isScrolled);
                el.classList.toggle('bg-[#00534C]', isScrolled);
                el.classList.toggle('border-white/25', isScrolled);
            });
        } else {
            header.classList.toggle('bg-[#003F3B]', !isScrolled);
            header.classList.toggle('bg-[#003F3B]/85', isScrolled);
            header.classList.toggle('backdrop-blur-md', isScrolled);
            header.classList.toggle('shadow-sm', isScrolled);
        }

        header.setAttribute('data-scrolled', isScrolled ? 'true' : 'false');
    };

    syncScrollState();
    window.addEventListener('scroll', syncScrollState, { passive: true });
}

function initUserMenus() {
    document.querySelectorAll('[data-user-menu]').forEach((container) => {
        const trigger = container.querySelector('[data-user-menu-trigger]');
        const panel = container.querySelector('[data-user-menu-panel]');
        if (!trigger || !panel) {
            return;
        }

        const setOpen = (open, restoreFocus = false) => {
            panel.classList.toggle('hidden', !open);
            trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
            if (!open && restoreFocus) {
                trigger.focus();
            }
        };

        trigger.addEventListener('click', (event) => {
            event.stopPropagation();
            const isOpen = trigger.getAttribute('aria-expanded') === 'true';
            setOpen(!isOpen, false);
        });

        document.addEventListener('click', (event) => {
            if (!container.contains(event.target)) {
                setOpen(false, false);
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && trigger.getAttribute('aria-expanded') === 'true') {
                setOpen(false, true);
            }
        });
    });
}

function initInteractiveFlowCards() {
    const cards = Array.from(document.querySelectorAll('[data-flow-card]'));
    if (cards.length === 0) {
        return;
    }

    const setCardOpen = (card, open) => {
        card.setAttribute('data-flow-open', open ? 'true' : 'false');
        const trigger = card.querySelector('[data-flow-trigger]');
        if (trigger) {
            trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
        }
    };

    cards.forEach((card) => {
        const trigger = card.querySelector('[data-flow-trigger]');
        if (!trigger) {
            return;
        }

        trigger.addEventListener('click', () => {
            const currentlyOpen = card.getAttribute('data-flow-open') === 'true';
            cards.forEach((other) => {
                if (other !== card) {
                    setCardOpen(other, false);
                }
            });
            setCardOpen(card, !currentlyOpen);
        });
    });
}

function initPasswordToggles() {
    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const targetId = button.getAttribute('data-password-toggle');
            const input = targetId ? document.getElementById(targetId) : null;
            if (!input) {
                return;
            }

            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            button.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
            button.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');

            const labelShow = button.querySelector('[data-eye-show]');
            const labelHide = button.querySelector('[data-eye-hide]');
            if (labelShow && labelHide) {
                labelShow.classList.toggle('hidden', isHidden);
                labelHide.classList.toggle('hidden', !isHidden);
            }
        });
    });
}

function initDrawers() {
    document.querySelectorAll('[data-drawer-open]').forEach((openBtn) => {
        const drawerId = openBtn.getAttribute('data-drawer-open');
        const drawer = drawerId ? document.getElementById(drawerId) : null;
        if (!drawer) {
            return;
        }

        const closeButtons = drawer.querySelectorAll('[data-drawer-close]');
        const backdrop = drawer.querySelector('[data-drawer-backdrop]');
        let previousFocus = null;

        const close = (restoreFocus = true) => {
            drawer.classList.add('hidden');
            openBtn.setAttribute('aria-expanded', 'false');
            document.body.classList.remove('overflow-hidden');
            if (restoreFocus && previousFocus && typeof previousFocus.focus === 'function') {
                previousFocus.focus();
            }
        };

        const open = () => {
            previousFocus = document.activeElement;
            drawer.classList.remove('hidden');
            openBtn.setAttribute('aria-expanded', 'true');
            document.body.classList.add('overflow-hidden');
            const firstFocusable = drawer.querySelector('a[href], button:not(:disabled)');
            if (firstFocusable) {
                firstFocusable.focus();
            }
        };

        openBtn.addEventListener('click', open);
        closeButtons.forEach((btn) => btn.addEventListener('click', () => close(true)));
        drawer.querySelectorAll('a[href*="#"]').forEach((anchor) => {
            anchor.addEventListener('click', () => close(false));
        });
        if (backdrop) {
            backdrop.addEventListener('click', () => close(true));
        }

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !drawer.classList.contains('hidden')) {
                close(true);
            }
        });

        const desktopMq = window.matchMedia('(min-width: 1024px)');
        desktopMq.addEventListener('change', (event) => {
            if (event.matches && !drawer.classList.contains('hidden')) {
                close(false);
            }
        });
    });
}

function initConfirmDialogs() {
    const dialog = document.getElementById('spk-confirm-dialog');
    if (!dialog) {
        return;
    }

    const titleEl = dialog.querySelector('[data-confirm-title]');
    const messageEl = dialog.querySelector('[data-confirm-message]');
    const cancelBtn = dialog.querySelector('[data-confirm-cancel]');
    const submitBtn = dialog.querySelector('[data-confirm-submit]');
    let pendingForm = null;
    let lastTrigger = null;

    const close = () => {
        dialog.classList.add('hidden');
        dialog.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('overflow-hidden');
        pendingForm = null;
        if (lastTrigger && typeof lastTrigger.focus === 'function') {
            lastTrigger.focus();
        }
    };

    document.querySelectorAll('[data-confirm-trigger]').forEach((trigger) => {
        trigger.addEventListener('click', (event) => {
            const form = trigger.closest('form');
            if (!form) {
                return;
            }
            event.preventDefault();
            pendingForm = form;
            lastTrigger = trigger;

            if (titleEl) {
                titleEl.textContent = trigger.getAttribute('data-confirm-title') || 'Konfirmasi Hapus';
            }
            if (messageEl) {
                messageEl.textContent =
                    trigger.getAttribute('data-confirm-message') ||
                    'Apakah Anda yakin ingin menghapus data ini?';
            }
            if (submitBtn) {
                submitBtn.textContent = trigger.getAttribute('data-confirm-action') || 'Hapus';
            }

            dialog.classList.remove('hidden');
            dialog.setAttribute('aria-hidden', 'false');
            document.body.classList.add('overflow-hidden');
            if (cancelBtn) {
                cancelBtn.focus();
            }
        });
    });

    if (cancelBtn) {
        cancelBtn.addEventListener('click', close);
    }

    const backdrop = dialog.querySelector('[data-confirm-backdrop]');
    if (backdrop) {
        backdrop.addEventListener('click', close);
    }

    if (submitBtn) {
        submitBtn.addEventListener('click', () => {
            if (!pendingForm) {
                return;
            }
            submitBtn.disabled = true;
            submitBtn.textContent = 'Memproses...';
            pendingForm.submit();
        });
    }

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !dialog.classList.contains('hidden')) {
            close();
        }
    });
}

function initPendingForms() {
    document.querySelectorAll('form[data-prevent-double-submit]').forEach((form) => {
        form.addEventListener('submit', () => {
            const submitButton = form.querySelector('button[type="submit"]');
            if (!submitButton || submitButton.disabled) {
                return;
            }
            submitButton.disabled = true;
            const loadingText = submitButton.getAttribute('data-loading-text');
            if (loadingText) {
                submitButton.textContent = loadingText;
            }
        });
    });
}

function initWeightControls() {
    const form = document.querySelector('[data-weight-form]');
    if (!form) {
        return;
    }

    const numberInputs = Array.from(form.querySelectorAll('[data-weight-input]'));
    const totalEl = form.querySelector('[data-weight-total]');
    const statusEl = form.querySelector('[data-weight-status]');
    const submitBtn = form.querySelector('button[type="submit"]');
    const configValid = form.getAttribute('data-config-valid') !== '0';

    const formatWeight = (rawValue) => {
        const parsed = parseFloat(rawValue);
        if (Number.isNaN(parsed)) {
            return '0.00';
        }
        const trimmed = parsed.toFixed(4).replace(/0+$/, '');
        const [intPart, decPart = ''] = trimmed.split('.');
        return `${intPart}.${decPart.padEnd(2, '0')}`;
    };

    const updateSummary = () => {
        let total = 0;
        let hasNegative = false;

        numberInputs.forEach((input) => {
            const val = parseFloat(input.value);
            if (!Number.isNaN(val)) {
                if (val < 0) {
                    hasNegative = true;
                }
                total += val;
            }
        });

        const persen = Math.round(total * 100);
        if (totalEl) {
            totalEl.textContent = `${persen}%`;
        }

        if (statusEl) {
            if (hasNegative) {
                statusEl.textContent = 'Bobot tidak boleh bernilai negatif.';
                statusEl.className = 'mt-1.5 text-xs font-medium text-[#991B1B]';
            } else if (total <= 0) {
                statusEl.textContent = 'Total bobot harus lebih dari 0% agar perhitungan dapat dijalankan.';
                statusEl.className = 'mt-1.5 text-xs font-medium text-[#991B1B]';
            } else if (Math.abs(total - 1.0) > 0.005) {
                statusEl.textContent = 'Total bobot berbeda dari 100%. Sistem akan menormalisasi otomatis saat menghitung.';
                statusEl.className = 'mt-1.5 text-xs font-medium text-[#1E40AF]';
            } else {
                statusEl.textContent = 'Total bobot sudah seimbang (100%).';
                statusEl.className = 'mt-1.5 text-xs font-medium text-[#087A4D]';
            }
        }

        if (submitBtn) {
            submitBtn.disabled = !configValid || hasNegative || total <= 0;
        }
    };

    numberInputs.forEach((input) => {
        const sliderId = input.getAttribute('data-sync-slider');
        const slider = sliderId ? document.getElementById(sliderId) : null;

        input.addEventListener('input', () => {
            if (slider && input.value !== '') {
                const parsed = parseFloat(input.value);
                if (!Number.isNaN(parsed)) {
                    slider.value = String(Math.min(1, Math.max(0, parsed)));
                }
            }
            updateSummary();
        });

        if (slider) {
            slider.addEventListener('input', () => {
                input.value = parseFloat(slider.value).toFixed(2);
                updateSummary();
            });
        }
    });

    const resetBtn = form.querySelector('[data-reset-weights]');
    if (resetBtn) {
        resetBtn.addEventListener('click', () => {
            numberInputs.forEach((input) => {
                const def = input.getAttribute('data-default-weight');
                if (def !== null) {
                    input.value = formatWeight(def);
                    const sliderId = input.getAttribute('data-sync-slider');
                    const slider = sliderId ? document.getElementById(sliderId) : null;
                    if (slider) {
                        slider.value = String(Math.min(1, Math.max(0, parseFloat(def) || 0)));
                    }
                }
            });
            updateSummary();
        });
    }

    updateSummary();
}

function initCsvDropzone() {
    const dropzone = document.querySelector('[data-csv-dropzone]');
    if (!dropzone) {
        return;
    }

    const fileInput = dropzone.querySelector('input[type="file"]');
    const fileLabel = dropzone.querySelector('[data-csv-filename]');
    if (!fileInput) {
        return;
    }

    const updateFileLabel = (files) => {
        if (!fileLabel) {
            return;
        }
        if (files && files.length > 0) {
            fileLabel.textContent = `Berkas dipilih: ${files[0].name}`;
            fileLabel.classList.remove('text-[#526461]');
            fileLabel.classList.add('text-[#087A4D]', 'font-medium');
        } else {
            fileLabel.textContent = 'Belum ada berkas CSV dipilih.';
            fileLabel.classList.add('text-[#526461]');
            fileLabel.classList.remove('text-[#087A4D]', 'font-medium');
        }
    };

    fileInput.addEventListener('change', () => updateFileLabel(fileInput.files));

    ['dragenter', 'dragover'].forEach((evt) => {
        dropzone.addEventListener(evt, (event) => {
            event.preventDefault();
            dropzone.classList.add('border-[#087A4D]', 'bg-[#E8F6EF]/40');
        });
    });

    ['dragleave', 'drop'].forEach((evt) => {
        dropzone.addEventListener(evt, (event) => {
            event.preventDefault();
            if (evt === 'dragleave' && event.relatedTarget instanceof Node && dropzone.contains(event.relatedTarget)) {
                return;
            }
            dropzone.classList.remove('border-[#087A4D]', 'bg-[#E8F6EF]/40');
        });
    });

    dropzone.addEventListener('drop', (event) => {
        const files = event.dataTransfer?.files;
        if (files && files.length > 0) {
            fileInput.files = files;
            updateFileLabel(files);
        }
    });
}

function initLiveHaversinePreview() {
    const container = document.querySelector('[data-haversine-preview]');
    if (!container) {
        return;
    }

    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');
    const outputEl = container.querySelector('[data-haversine-output]');
    const campusLat = parseFloat(container.getAttribute('data-campus-lat') || '');
    const campusLng = parseFloat(container.getAttribute('data-campus-lng') || '');

    if (!latInput || !lngInput || !outputEl || Number.isNaN(campusLat) || Number.isNaN(campusLng)) {
        return;
    }

    const toRad = (deg) => (deg * Math.PI) / 180;

    const recalc = () => {
        const lat = parseFloat(latInput.value);
        const lng = parseFloat(lngInput.value);
        if (Number.isNaN(lat) || Number.isNaN(lng) || lat < -90 || lat > 90 || lng < -180 || lng > 180) {
            outputEl.textContent = 'Menunggu koordinat valid';
            return;
        }

        const dLat = toRad(campusLat - lat);
        const dLng = toRad(campusLng - lng);
        const a =
            Math.sin(dLat / 2) ** 2 +
            Math.cos(toRad(lat)) * Math.cos(toRad(campusLat)) * Math.sin(dLng / 2) ** 2;
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(Math.max(0, 1 - a)));
        const km = 6371.0 * c;
        outputEl.textContent = `${km.toFixed(4).replace('.', ',')} km`;
    };

    latInput.addEventListener('input', recalc);
    lngInput.addEventListener('input', recalc);

    if (latInput.value !== '' && lngInput.value !== '') {
        recalc();
    }
}
