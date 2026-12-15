const contribution = document.getElementById('monthly-estimate');
const total = document.getElementById('scheme-total');
const rupees = new Intl.NumberFormat('en-IN', { style: 'currency', currency: 'INR' });

if (contribution && total) {
    const months = Number(contribution.dataset.duration);
    const updateEstimate = () => {
        const amount = contribution.valueAsNumber;
        if (!Number.isFinite(amount) || !contribution.validity.valid || amount < 1 || amount > 10000000) {
            total.value = '—';
            return;
        }

        total.value = rupees.format(Math.round(amount * 100) * months / 100);
    };
    contribution.addEventListener('input', updateEstimate);
    updateEstimate();
}
