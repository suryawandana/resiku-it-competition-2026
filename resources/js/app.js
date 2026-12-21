import '@fortawesome/fontawesome-free/css/all.min.css';

// Sidebar toggle (mobile)
const sidebar = document.getElementById('sidebar');
const sidebarOverlay = document.getElementById('sidebar-overlay');
const sidebarToggle = document.getElementById('sidebar-toggle');

const openSidebar = () => {
    sidebar?.classList.remove('-translate-x-full');
    sidebarOverlay?.classList.remove('hidden');
};

const closeSidebar = () => {
    sidebar?.classList.add('-translate-x-full');
    sidebarOverlay?.classList.add('hidden');
};

sidebarToggle?.addEventListener('click', openSidebar);
sidebarOverlay?.addEventListener('click', closeSidebar);

// Auto dismiss flash messages
document.querySelectorAll('[data-flash]').forEach((element) => {
    setTimeout(() => {
        element.style.transition = 'opacity 0.4s ease';
        element.style.opacity = '0';
        setTimeout(() => element.remove(), 400);
    }, 5000);
});

// Confirmation modal (replaces native browser confirm dialogs)
const confirmModal = document.getElementById('confirm-modal');

if (confirmModal) {
    const confirmTitle = document.getElementById('confirm-title');
    const confirmMessage = document.getElementById('confirm-message');
    const confirmAction = document.getElementById('confirm-action');
    const confirmIconWrap = document.getElementById('confirm-icon');
    const confirmIcon = document.getElementById('confirm-icon-symbol');
    const confirmOk = document.getElementById('confirm-ok');
    const confirmCancel = document.getElementById('confirm-cancel');

    const tones = {
        danger: {
            button: 'bg-rose-600 hover:bg-rose-700 focus:ring-rose-500 shadow-rose-600/20',
            iconWrap: 'bg-rose-50 text-rose-600',
            icon: 'fa-solid fa-triangle-exclamation',
        },
        primary: {
            button: 'bg-emerald-600 hover:bg-emerald-700 focus:ring-emerald-500 shadow-emerald-600/20',
            iconWrap: 'bg-emerald-50 text-emerald-600',
            icon: 'fa-solid fa-circle-question',
        },
        warning: {
            button: 'bg-amber-500 hover:bg-amber-600 focus:ring-amber-400 shadow-amber-500/20',
            iconWrap: 'bg-amber-50 text-amber-600',
            icon: 'fa-solid fa-circle-exclamation',
        },
    };

    let pendingForm = null;

    const closeConfirmModal = () => {
        confirmModal.classList.add('hidden');
        confirmModal.classList.remove('flex');
        pendingForm = null;
    };

    const openConfirmModal = (form) => {
        pendingForm = form;

        const tone = tones[form.dataset.confirmTone] ?? tones.danger;

        confirmTitle.textContent = form.dataset.confirmTitle || 'Konfirmasi';
        confirmMessage.textContent = form.dataset.confirm || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
        confirmAction.textContent = form.dataset.confirmAction || 'Ya, Lanjutkan';
        confirmIconWrap.className = `flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl text-xl ${tone.iconWrap}`;
        confirmIcon.className = tone.icon;
        confirmOk.className = `inline-flex items-center justify-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition focus:outline-none focus:ring-2 focus:ring-offset-2 ${tone.button}`;

        confirmModal.classList.remove('hidden');
        confirmModal.classList.add('flex');
        confirmOk.focus();
    };

    document.addEventListener('submit', (event) => {
        const form = event.target.closest('form[data-confirm]');

        if (!form || form.dataset.confirmed === 'true') {
            return;
        }

        event.preventDefault();
        openConfirmModal(form);
    });

    confirmOk?.addEventListener('click', () => {
        if (!pendingForm) {
            return;
        }

        const form = pendingForm;
        form.dataset.confirmed = 'true';
        closeConfirmModal();
        form.requestSubmit();
    });

    confirmCancel?.addEventListener('click', closeConfirmModal);
    confirmModal.querySelectorAll('[data-confirm-cancel]').forEach((element) => {
        element.addEventListener('click', closeConfirmModal);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !confirmModal.classList.contains('hidden')) {
            closeConfirmModal();
        }
    });
}

// Redeem modal on reward catalog
const redeemModal = document.getElementById('redeem-modal');

if (redeemModal) {
    const userPoints = Number(redeemModal.dataset.userPoints || 0);
    const quantityInput = document.getElementById('redeem-quantity');
    const submitButton = document.getElementById('redeem-submit');
    const warning = document.getElementById('redeem-warning');
    const totalOutput = document.getElementById('redeem-total');
    const nameOutput = document.getElementById('redeem-name');
    const iconOutput = document.getElementById('redeem-icon');
    const descriptionOutput = document.getElementById('redeem-description');
    const stockOutput = document.getElementById('redeem-stock');
    const pointsOutput = document.getElementById('redeem-user-points');
    const rewardIdInput = document.getElementById('redeem-reward-id');
    let selectedCost = 100;
    let selectedStock = 1;

    const formatNumber = (value) => new Intl.NumberFormat('id-ID').format(value);

    const updateTotal = () => {
        const quantity = Math.max(1, Math.min(selectedStock, Number(quantityInput.value) || 1));
        quantityInput.value = quantity;
        const total = quantity * selectedCost;
        totalOutput.textContent = `${formatNumber(total)} poin`;
        pointsOutput.textContent = `${formatNumber(userPoints)} poin`;

        if (total > userPoints) {
            warning.classList.remove('hidden');
            submitButton.disabled = true;
            submitButton.classList.add('opacity-50', 'cursor-not-allowed');
        } else {
            warning.classList.add('hidden');
            submitButton.disabled = false;
            submitButton.classList.remove('opacity-50', 'cursor-not-allowed');
        }
    };

    const closeModal = () => {
        redeemModal.classList.add('hidden');
        redeemModal.classList.remove('flex');
    };

    document.querySelectorAll('.js-redeem').forEach((button) => {
        button.addEventListener('click', () => {
            selectedCost = Number(button.dataset.rewardCost);
            selectedStock = Number(button.dataset.rewardStock);
            rewardIdInput.value = button.dataset.rewardId;
            nameOutput.textContent = button.dataset.rewardName;
            iconOutput.className = `${button.dataset.rewardIcon} text-2xl`;
            descriptionOutput.textContent = button.dataset.rewardDescription;
            stockOutput.textContent = `Sisa stok: ${button.dataset.rewardStock}`;
            quantityInput.max = Math.min(selectedStock, 10);
            quantityInput.value = 1;
            updateTotal();
            redeemModal.classList.remove('hidden');
            redeemModal.classList.add('flex');
        });
    });

    quantityInput?.addEventListener('input', updateTotal);
    redeemModal.querySelectorAll('[data-close-redeem]').forEach((element) => {
        element.addEventListener('click', closeModal);
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeModal();
        }
    });
}

// Buy with money modal on reward catalog
const buyModal = document.getElementById('buy-modal');

if (buyModal) {
    const quantityInput = document.getElementById('buy-quantity');
    const submitButton = document.getElementById('buy-submit');
    const warning = document.getElementById('buy-warning');
    const totalOutput = document.getElementById('buy-total');
    const nameOutput = document.getElementById('buy-name');
    const iconOutput = document.getElementById('buy-icon');
    const descriptionOutput = document.getElementById('buy-description');
    const stockOutput = document.getElementById('buy-stock');
    const rewardIdInput = document.getElementById('buy-reward-id');
    let selectedPrice = 0;
    let selectedStock = 1;

    const formatRupiah = (value) => `Rp ${new Intl.NumberFormat('id-ID').format(value)}`;

    const updateBuyTotal = () => {
        const rawQuantity = Number(quantityInput.value) || 1;
        const quantity = Math.max(1, Math.min(selectedStock, 10, rawQuantity));
        const exceedsStock = rawQuantity > Math.min(selectedStock, 10);
        quantityInput.value = quantity;
        totalOutput.textContent = formatRupiah(quantity * selectedPrice);

        if (exceedsStock) {
            warning.classList.remove('hidden');
            submitButton.disabled = true;
            submitButton.classList.add('opacity-50', 'cursor-not-allowed');
        } else {
            warning.classList.add('hidden');
            submitButton.disabled = false;
            submitButton.classList.remove('opacity-50', 'cursor-not-allowed');
        }
    };

    const closeBuyModal = () => {
        buyModal.classList.add('hidden');
        buyModal.classList.remove('flex');
    };

    document.querySelectorAll('.js-buy').forEach((button) => {
        button.addEventListener('click', () => {
            selectedPrice = Number(button.dataset.rewardPrice);
            selectedStock = Number(button.dataset.rewardStock);
            rewardIdInput.value = button.dataset.rewardId;
            nameOutput.textContent = button.dataset.rewardName;
            iconOutput.className = `${button.dataset.rewardIcon} text-2xl`;
            descriptionOutput.textContent = button.dataset.rewardDescription;
            stockOutput.textContent = `Stok tersedia: ${button.dataset.rewardStock}`;
            quantityInput.max = Math.min(selectedStock, 10);
            quantityInput.value = 1;
            updateBuyTotal();
            buyModal.classList.remove('hidden');
            buyModal.classList.add('flex');
        });
    });

    quantityInput?.addEventListener('input', updateBuyTotal);
    buyModal.querySelectorAll('[data-close-buy]').forEach((element) => {
        element.addEventListener('click', closeBuyModal);
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeBuyModal();
        }
    });
}

// Estimated points on deposit form
const depositForm = document.getElementById('deposit-form');

if (depositForm) {
    const weightInput = document.getElementById('weight');
    const estimateOutput = document.getElementById('estimated-points');
    const unitOutput = document.getElementById('estimated-unit');
    const categoryInputs = depositForm.querySelectorAll('input[name="waste_category_id"]');

    const updateEstimate = () => {
        const selected = depositForm.querySelector('input[name="waste_category_id"]:checked');
        if (!selected) {
            estimateOutput.textContent = '0';
            return;
        }

        const weight = Number(weightInput.value) || 0;
        const points = Math.floor(weight * Number(selected.dataset.points));
        estimateOutput.textContent = new Intl.NumberFormat('id-ID').format(points);
        unitOutput.textContent = selected.dataset.unit;
    };

    categoryInputs.forEach((input) => input.addEventListener('change', updateEstimate));
    weightInput?.addEventListener('input', updateEstimate);
    updateEstimate();
}
