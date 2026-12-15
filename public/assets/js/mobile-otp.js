(() => {
    const dialog = document.querySelector('#customer-access');
    if (!dialog) return;
    const send = dialog.querySelector('#send-code');
    const mobile = send.elements.phone;
    const error = dialog.querySelector('#access-error');
    const title = dialog.querySelector('#access-title');
    let timer;
    let busy = false;
    {
        mobile.addEventListener('input', () => {
            let digits = mobile.value.replace(/\D/g, '');
            if (digits.length === 12 && digits.startsWith('91')) digits = digits.slice(2);
            if (digits.length === 11 && digits.startsWith('0')) digits = digits.slice(1);
            if (mobile.value !== digits) mobile.value = digits;
        });
    }

    const original = document.querySelector('#otp');
    const form = original.form;
    const row = document.createElement('div');
    row.className = 'code-digits';
    row.setAttribute('role', 'group');
    row.setAttribute('aria-labelledby', 'code-label');
    const boxes = Array.from({length: 6}, (_, index) => {
        const box = document.createElement('input');
        box.id = 'digit-' + index;
        box.type = 'text';
        box.inputMode = 'numeric';
        box.enterKeyHint = 'done';
        box.autocomplete = index ? 'off' : 'one-time-code';
        box.required = true;
        box.pattern = '[0-9]';
        box.maxLength = 6;
        box.setAttribute('aria-label', 'Digit ' + (index + 1) + ' of 6');
        row.append(box);
        return box;
    });
    const sync = () => { original.value = boxes.map(box => box.value).join(''); };
    function fill(index, value) {
        const digits = value.replace(/\D/g, '').slice(0, 6);
        if (digits.length === 6) index = 0;
        for (const digit of digits) {
            boxes[index++].value = digit;
            if (index === 6) break;
        }
        sync();
        boxes[Math.min(index, 5)].focus();
        boxes[Math.min(index, 5)].select();
        if (!busy && digits.length && boxes.every(box => /^[0-9]$/.test(box.value))) {
            form.requestSubmit();
        }
    }
    boxes.forEach((box, i) => {
        box.addEventListener('focus', () => box.select());
        box.addEventListener('click', () => box.select());
        box.addEventListener('paste', event => {
            event.preventDefault();
            fill(i, event.clipboardData.getData('text'));
        });
        box.addEventListener('input', () => {
            if (!/\d/.test(box.value)) {
                box.value = '';
                sync();
                return;
            }
            fill(i, box.value);
        });
        box.addEventListener('keydown', event => {
            if (event.key === 'Backspace' && !box.value && i) {
                event.preventDefault();
                boxes[i - 1].value = '';
                boxes[i - 1].focus();
                sync();
            } else if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
                event.preventDefault();
                boxes[i + (event.key === 'ArrowLeft' ? -1 : 1)]?.focus();
            } else if (event.key === 'Enter') {
                event.preventDefault();
                form.requestSubmit();
            }
        });
    });
    original.after(row);
    dialog.querySelector('#code-label').htmlFor = boxes[0].id;
    const resend = dialog.querySelector('#resend');
    function countdown(seconds) {
        clearInterval(timer);
        const until = Date.now() + seconds * 1000;
        const tick = () => {
            const left = Math.ceil((until - Date.now()) / 1000);
            resend.disabled = left > 0;
            resend.textContent = left > 0 ? 'Resend in ' + left + 's' : 'Resend code';
            if (left <= 0) clearInterval(timer);
        };
        timer = setInterval(tick, 1000);
        tick();
    }

    function resetDigits() {
        boxes.forEach(box => { box.value = ''; });
        sync();
    }

    function step(verify) {
        send.hidden = verify;
        form.hidden = !verify;
        title.textContent = verify ? 'Enter your code' : 'Your account';
        error.hidden = true;
        resetDigits();
        if (dialog.open) (verify ? boxes[0] : mobile).focus();
    }

    let selection = null;
    const summary = dialog.querySelector('#chosen-scheme');
    function openAccount(plan = null) {
        selection = plan;
        summary.hidden = !plan;
        if (plan) {
            const amount = Number(document.getElementById('monthly-estimate').value);
            summary.textContent = plan.dataset.planName + ' · ₹' + amount.toLocaleString('en-IN') + ' per month';
        }
        if (!dialog.open) dialog.showModal();
        step(!form.hidden);
    }
    document.querySelector('[data-scheme-selection]')?.addEventListener('submit', event => {
        event.preventDefault();
        openAccount(event.currentTarget);
    });
    document.querySelectorAll('[data-account-open]').forEach(link => {
        link.addEventListener('click', event => {
            event.preventDefault();
            openAccount();
        });
    });
    dialog.querySelector('[data-close]').onclick = () => dialog.close();
    dialog.addEventListener('click', event => {
        if (event.target === dialog) dialog.close();
    });
    dialog.addEventListener('close', resetDigits);
    dialog.querySelector('[data-change]').onclick = () => {
        if (!busy) step(false);
    };

    async function submit(target) {
        if (busy) return;
        busy = true;
        error.hidden = true;
        const verifying = target === form;
        const button = target.querySelector('[type=submit]');
        let navigating = false;
        if (verifying) boxes.forEach(box => { box.readOnly = true; });
        button.disabled = true;
        dialog.setAttribute('aria-busy', 'true');
        try {
            const body = new FormData(target);
            if (verifying && selection) {
                const chosen = new FormData(selection);
                body.set('scheme_id', chosen.get('scheme_id'));
                if (chosen.has('monthly_amount')) body.set('monthly_amount', chosen.get('monthly_amount'));
            }
            const response = await fetch(target.action, {
                method: 'POST',
                body,
                headers: {Accept: 'application/json'}
            });
            if (response.redirected) {
                location.assign(response.url);
                navigating = true;
                return;
            }
            const data = await response.json().catch(() => ({}));
            if (!response.ok) {
                const message = Object.values(data.errors || {}).flat()[0];
                if (response.status === 429) throw Error('Please wait a minute before trying again.');
                if (response.status === 419) throw Error('Your session expired. Refresh this page and try again.');
                throw Error(message || 'Please try again in a moment.');
            }
            if (verifying) {
                location.assign(data.redirect);
                navigating = true;
                return;
            }
            form.elements.phone.value = mobile.value;
            dialog.querySelector('#account-phone').textContent = '+91 ' + mobile.value;
            step(true);
            countdown(data.resend_after);
        } catch (failure) {
            error.textContent = failure instanceof TypeError ? 'Connection interrupted. Please try again.' : failure.message;
            error.hidden = false;
            if (verifying) {
                resetDigits();
                boxes[0].focus();
            }
        } finally {
            if (!navigating) {
                boxes.forEach(box => { box.readOnly = false; });
                button.disabled = false;
                busy = false;
                dialog.removeAttribute('aria-busy');
            }
        }
    }
    send.onsubmit = event => { event.preventDefault(); submit(send); };
    form.onsubmit = event => { event.preventDefault(); sync(); submit(form); };
    resend.onclick = () => submit(send);
    if (location.hash === '#account') {
        history.replaceState(history.state, '', location.pathname + location.search);
        openAccount();
    }
})();
