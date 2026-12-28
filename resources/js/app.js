const formatNumber = (value) => new Intl.NumberFormat('id-ID').format(value);
const formatRupiah = (value) => `Rp ${formatNumber(value)}`;

function initSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    const toggle = document.getElementById('sidebar-toggle');

    toggle?.addEventListener('click', () => {
        sidebar?.classList.remove('-translate-x-full');
        overlay?.classList.remove('hidden');
    });

    overlay?.addEventListener('click', () => {
        sidebar?.classList.add('-translate-x-full');
        overlay?.classList.add('hidden');
    });
}

function initFlashMessages() {
    document.querySelectorAll('[data-flash]').forEach((element) => {
        setTimeout(() => {
            element.style.transition = 'opacity 0.4s ease';
            element.style.opacity = '0';
            setTimeout(() => element.remove(), 400);
        }, 5000);
    });
}

function initConfirmModal() {
    const modal = document.getElementById('confirm-modal');

    if (!modal) {
        return;
    }

    const title = document.getElementById('confirm-title');
    const message = document.getElementById('confirm-message');
    const action = document.getElementById('confirm-action');
    const iconWrap = document.getElementById('confirm-icon');
    const confirmButton = document.getElementById('confirm-ok');
    const cancelButton = document.getElementById('confirm-cancel');

    const tones = {
        danger: {
            button: 'bg-rose-700 hover:bg-rose-800 focus:ring-rose-600 shadow-rose-700/20',
            iconWrap: 'bg-rose-50 text-rose-700',
            icon: 'danger',
        },
        primary: {
            button: 'bg-forest hover:bg-forest-deep focus:ring-forest shadow-forest/20',
            iconWrap: 'bg-butter text-forest-deep',
            icon: 'primary',
        },
    };

    let pendingForm = null;

    const close = () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        pendingForm = null;
    };

    const open = (form) => {
        pendingForm = form;

        const tone = tones[form.dataset.confirmTone] ?? tones.danger;

        title.textContent = form.dataset.confirmTitle || 'Konfirmasi';
        message.textContent = form.dataset.confirm || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
        action.textContent = form.dataset.confirmAction || 'Ya, Lanjutkan';
        iconWrap.className = `flex h-11 w-11 shrink-0 items-center justify-center rounded-xl text-base ${tone.iconWrap}`;
        iconWrap.querySelectorAll('[data-confirm-icon]').forEach((element) => {
            element.classList.toggle('hidden', element.dataset.confirmIcon !== tone.icon);
        });
        confirmButton.className = `inline-flex items-center justify-center gap-2 rounded-full px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition focus:outline-none focus:ring-2 focus:ring-offset-2 ${tone.button}`;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        confirmButton.focus();
    };

    document.addEventListener('submit', (event) => {
        const form = event.target.closest('form[data-confirm]');

        if (!form || form.dataset.confirmed === 'true') {
            return;
        }

        event.preventDefault();
        open(form);
    });

    confirmButton.addEventListener('click', () => {
        if (!pendingForm) {
            return;
        }

        const form = pendingForm;
        form.dataset.confirmed = 'true';
        close();
        form.requestSubmit();
    });

    cancelButton?.addEventListener('click', close);
    modal.querySelectorAll('[data-confirm-cancel]').forEach((element) => {
        element.addEventListener('click', close);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
            close();
        }
    });
}

function setRewardPreview(button, image, icon) {
    if (button.dataset.rewardImage) {
        image.src = button.dataset.rewardImage;
        image.classList.remove('hidden');
        icon.classList.add('hidden');
    } else {
        image.classList.add('hidden');
        image.removeAttribute('src');
        icon.classList.remove('hidden');
    }
}

function bindModalDismiss(modal, closeSelector, close) {
    modal.querySelectorAll(closeSelector).forEach((element) => {
        element.addEventListener('click', close);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
            close();
        }
    });
}

const MAX_ORDER_QUANTITY = 10;

function parseQuantity(input) {
    const raw = input.value.trim();

    if (raw === '') {
        return null;
    }

    const quantity = Number(raw);

    return Number.isFinite(quantity) ? quantity : null;
}

function setSubmitState(button, disabled) {
    button.disabled = disabled;
    button.classList.toggle('opacity-50', disabled);
    button.classList.toggle('cursor-not-allowed', disabled);
}

function initRedeemModal() {
    const modal = document.getElementById('redeem-modal');

    if (!modal) {
        return;
    }

    const userPoints = Number(modal.dataset.userPoints || 0);
    const quantityInput = document.getElementById('redeem-quantity');
    const submitButton = document.getElementById('redeem-submit');
    const warning = document.getElementById('redeem-warning');
    const totalOutput = document.getElementById('redeem-total');
    const nameOutput = document.getElementById('redeem-name');
    const iconOutput = document.getElementById('redeem-icon');
    const imageOutput = document.getElementById('redeem-image');
    const descriptionOutput = document.getElementById('redeem-description');
    const stockOutput = document.getElementById('redeem-stock');
    const pointsOutput = document.getElementById('redeem-user-points');
    const rewardIdInput = document.getElementById('redeem-reward-id');

    let selectedCost = 0;
    let selectedStock = 1;

    const updateTotal = () => {
        const quantity = parseQuantity(quantityInput);
        const validQuantity = quantity !== null && Number.isInteger(quantity) && quantity >= 1;
        const total = validQuantity ? quantity * selectedCost : 0;

        totalOutput.textContent = `${formatNumber(total)} poin`;
        pointsOutput.textContent = `${formatNumber(userPoints)} poin`;

        let warningMessage = '';

        if (quantity === null) {
            warningMessage = 'Masukkan jumlah terlebih dahulu.';
        } else if (!Number.isInteger(quantity) || quantity < 1) {
            warningMessage = 'Jumlah minimal 1 produk.';
        } else if (quantity > selectedStock) {
            warningMessage = `Jumlah melebihi stok yang tersedia. Sisa stok: ${selectedStock}.`;
        } else if (quantity > MAX_ORDER_QUANTITY) {
            warningMessage = `Maksimal ${MAX_ORDER_QUANTITY} produk per penukaran.`;
        } else if (total > userPoints) {
            warningMessage = 'Poin Anda tidak mencukupi untuk jumlah ini. Kurangi jumlah atau pilih hadiah lain.';
        }

        warning.textContent = warningMessage;
        warning.classList.toggle('hidden', warningMessage === '');
        setSubmitState(submitButton, warningMessage !== '');
    };

    const close = () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    };

    document.querySelectorAll('.js-redeem').forEach((button) => {
        button.addEventListener('click', () => {
            selectedCost = Number(button.dataset.rewardCost);
            selectedStock = Number(button.dataset.rewardStock);

            rewardIdInput.value = button.dataset.rewardId;
            nameOutput.textContent = button.dataset.rewardName;
            descriptionOutput.textContent = button.dataset.rewardDescription;
            stockOutput.textContent = `Sisa stok: ${button.dataset.rewardStock}`;
            setRewardPreview(button, imageOutput, iconOutput);

            quantityInput.max = Math.min(selectedStock, MAX_ORDER_QUANTITY);
            quantityInput.value = 1;
            updateTotal();

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        });
    });

    quantityInput?.addEventListener('input', updateTotal);
    quantityInput?.addEventListener('blur', () => {
        if (quantityInput.value.trim() === '') {
            quantityInput.value = 1;
            updateTotal();
        }
    });
    bindModalDismiss(modal, '[data-close-redeem]', close);
}

function initBuyModal() {
    const modal = document.getElementById('buy-modal');

    if (!modal) {
        return;
    }

    const quantityInput = document.getElementById('buy-quantity');
    const submitButton = document.getElementById('buy-submit');
    const warning = document.getElementById('buy-warning');
    const totalOutput = document.getElementById('buy-total');
    const nameOutput = document.getElementById('buy-name');
    const iconOutput = document.getElementById('buy-icon');
    const imageOutput = document.getElementById('buy-image');
    const descriptionOutput = document.getElementById('buy-description');
    const stockOutput = document.getElementById('buy-stock');
    const rewardIdInput = document.getElementById('buy-reward-id');

    let selectedPrice = 0;
    let selectedStock = 1;

    const updateTotal = () => {
        const quantity = parseQuantity(quantityInput);
        const validQuantity = quantity !== null && Number.isInteger(quantity) && quantity >= 1;
        const total = validQuantity ? quantity * selectedPrice : 0;

        totalOutput.textContent = formatRupiah(total);

        let warningMessage = '';

        if (quantity === null) {
            warningMessage = 'Masukkan jumlah terlebih dahulu.';
        } else if (!Number.isInteger(quantity) || quantity < 1) {
            warningMessage = 'Jumlah minimal 1 produk.';
        } else if (quantity > selectedStock) {
            warningMessage = `Jumlah melebihi stok yang tersedia. Sisa stok: ${selectedStock}.`;
        } else if (quantity > MAX_ORDER_QUANTITY) {
            warningMessage = `Maksimal ${MAX_ORDER_QUANTITY} produk per pesanan.`;
        }

        warning.textContent = warningMessage;
        warning.classList.toggle('hidden', warningMessage === '');
        setSubmitState(submitButton, warningMessage !== '');
    };

    const close = () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    };

    document.querySelectorAll('.js-buy').forEach((button) => {
        button.addEventListener('click', () => {
            selectedPrice = Number(button.dataset.rewardPrice);
            selectedStock = Number(button.dataset.rewardStock);

            rewardIdInput.value = button.dataset.rewardId;
            nameOutput.textContent = button.dataset.rewardName;
            descriptionOutput.textContent = button.dataset.rewardDescription;
            stockOutput.textContent = `Stok tersedia: ${button.dataset.rewardStock}`;
            setRewardPreview(button, imageOutput, iconOutput);

            quantityInput.max = Math.min(selectedStock, MAX_ORDER_QUANTITY);
            quantityInput.value = 1;
            updateTotal();

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        });
    });

    quantityInput?.addEventListener('input', updateTotal);
    quantityInput?.addEventListener('blur', () => {
        if (quantityInput.value.trim() === '') {
            quantityInput.value = 1;
            updateTotal();
        }
    });
    bindModalDismiss(modal, '[data-close-buy]', close);
}

function initTimezoneDetection() {
    let browserTimezone = null;

    try {
        browserTimezone = Intl.DateTimeFormat().resolvedOptions().timeZone || null;
    } catch (error) {
        browserTimezone = null;
    }

    if (!browserTimezone) {
        return;
    }

    document.querySelectorAll('input[data-auto-timezone]').forEach((input) => {
        if (!input.value) {
            input.value = browserTimezone;
        }
    });

    document.cookie = `resiku_timezone=${encodeURIComponent(browserTimezone)}; path=/; max-age=31536000; SameSite=Lax`;

    const serverTimezone = document.documentElement.dataset.timezone;

    if (serverTimezone && serverTimezone !== browserTimezone && !sessionStorage.getItem('resiku_timezone_synced')) {
        sessionStorage.setItem('resiku_timezone_synced', '1');
        window.location.reload();
    }
}

function initDepositForm() {
    const form = document.getElementById('deposit-form');

    if (!form) {
        return;
    }

    const weightInput = document.getElementById('weight');
    const estimateOutput = document.getElementById('estimated-points');
    const categoryInputs = form.querySelectorAll('input[name="waste_category_id"]');

    const updateEstimate = () => {
        const selected = form.querySelector('input[name="waste_category_id"]:checked');

        if (!selected) {
            estimateOutput.textContent = '0';
            return;
        }

        const weight = Number(weightInput.value) || 0;
        const points = Math.floor(weight * Number(selected.dataset.points));
        estimateOutput.textContent = formatNumber(points);
    };

    categoryInputs.forEach((input) => input.addEventListener('change', updateEstimate));
    weightInput?.addEventListener('input', updateEstimate);
    updateEstimate();
}

initSidebar();
initFlashMessages();
initConfirmModal();
initRedeemModal();
initBuyModal();
initDepositForm();
initTimezoneDetection();
