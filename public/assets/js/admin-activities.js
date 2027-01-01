(() => {
    const find = selector => document.querySelector('.activity ' + selector);
    const table = find('table');
    const result = find('#result');
    const retry = find('#retry');
    const labels = [...table.querySelectorAll('th')].map(th => th.textContent);
    const columns = ['id', 'activity', 'ip_address', 'city', 'user_agent', 'created_at'];
    const day = find('#day');
    const search = find('#query');
    const title = table.dataset.title;
    const audit = table.closest('.audit-table') !== null;
    const filters = document.querySelector('.payment-filters');

    function renderActions(actions, type) {
        if (type !== 'display') return '';
        const group = document.createElement('div');
        group.className = 'record-actions';
        for (const [label, url, method = 'GET'] of actions) {
            if (label === 'KYC' && url.startsWith('#kyc-popup-')) {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'mini-button kyc-action-button';
                button.title = 'Review KYC';
                button.setAttribute('aria-label', 'Review KYC');
                button.textContent = 'KYC';
                button.onclick = () => {
                    const dialog = document.getElementById('kyc-popup');
                    const customerId = url.replace('#kyc-popup-', '');
                    const card = dialog?.querySelector(`[data-kyc-customer="${customerId}"]`);
                    if (!card || typeof Swal === 'undefined') return;
                    Swal.fire({
                        html: card.innerHTML,
                        width: 900,
                        showConfirmButton: false,
                        showCloseButton: true,
                        customClass: { popup: 'admin-kyc-swal', htmlContainer: 'admin-kyc-swal-content' },
                        didOpen: () => {
                            const popup = Swal.getPopup();
                            popup.querySelectorAll('form').forEach(form => {
                                form.addEventListener('submit', () => Swal.showLoading(), {once: true});
                            });
                        }
                    });
                };
                group.append(button);
                continue;
            }
            const form = document.createElement('form');
            form.action = url;
            form.method = method === 'GET' ? 'get' : 'post';
            if (method !== 'GET') {
                for (const [name, value] of Object.entries({
                    _token: document.querySelector('meta[name=csrf-token]').content, _method: method
                })) {
                    const input = document.createElement('input');
                    Object.assign(input, {type: 'hidden', name, value});
                    form.append(input);
                }
                if (method === 'DELETE') form.onsubmit = () => confirm('Delete this record?');
            }
            const button = document.createElement('button');
            button.className = 'mini-button' + (method === 'DELETE' ? ' danger-button' : '');
            button.title = label;
            button.setAttribute('aria-label', label);
            button.textContent = label === 'Edit' ? '✎' : label === 'Delete' ? '×' : label;
            form.append(button);
            group.append(form);
        }
        return group;
    }

    function pageButtons(api, info) {
        const pages = find('#pages');
        pages.replaceChildren();
        let last = -1;
        const start = Math.max(0, Math.min(info.page - 2, info.pages - 5));
        const range = Array.from({length: Math.min(5, info.pages)}, (_, i) => start + i);
        if (!range.length) return;
        for (const i of new Set([0, ...range, info.pages - 1])) {
            if (i > last + 1) pages.append('…');
            last = i;
            const button = document.createElement('button');
            button.textContent = i + 1;
            if (i === info.page) button.setAttribute('aria-current','page');
            button.onclick = () => api.page(i).draw('page');
            pages.append(button);
        }
    }
    let pending;

    const grid = new DataTable(table, {
        layout: { topStart: null, topEnd: null, bottomStart: null, bottomEnd: null },
        serverSide: true,
        autoWidth: false,
        columnDefs: [{ targets: 'actions', orderable: false, searchable: false }],
        order: [[0, 'desc']],
        pageLength: Number(find('#limit').value),
        columns: audit ? columns.map(data => ({
            data,
            render: DataTable.render.text(),
            createdCell(cell, value, row) {
                if (data === 'activity' && row.actor) {
                    const actor = document.createElement('small');
                    actor.textContent = 'By ' + row.actor;
                    cell.append(actor);
                }
            }
        }))
            : labels.map((label, data) => ({
                data,
                render: label === 'Action' ? renderActions : DataTable.render.text(),
                className: label === 'Status' ? 'record-status' : label === 'Action' ? 'actions' : '',
                createdCell(cell, value) {
                    if (label !== 'Status') return;
                    const badge = document.createElement('span');
                    badge.className = 'status status-' + String(value).toLowerCase();
                    badge.textContent = value;
                    cell.replaceChildren(badge);
                }
            })),
        language: { emptyTable: 'No records yet', zeroRecords: 'No matching records' },
        ajax: {
            url: table.dataset.url,
            data(params) {
                params.date = day.value;
                if (filters) Object.assign(params, Object.fromEntries(new FormData(filters)));
                retry.hidden = true;
                result.textContent = 'Loading records…';
                find('#downloads').inert = true;
            },
            error(xhr) {
                if (xhr.status === 401 || xhr.status === 419) {
                    location.reload();
                    return;
                }
                result.textContent = 'Could not load records.';
                retry.hidden = false;
            }
        },
        drawCallback() {
            const info = this.api().page.info();
            find('#prev').disabled = info.page === 0;
            find('#next').disabled = info.page + 1 >= info.pages;
            if (info.serverSide && !this.api().ajax.json()) return;
            pageButtons(this.api(), info);
            find('#downloads').inert = false;
            result.textContent = info.recordsDisplay
                ? 'Showing ' + (info.start + 1) + '–' + info.end + ' of ' + info.recordsDisplay
                : 'No matching records';
            if (info.recordsDisplay !== info.recordsTotal) {
                result.textContent += ' (filtered from ' + info.recordsTotal + ')';
            }
        }
    });

    const exportOptions = { columns: audit ? [0, 1, 2] : (idx, data, node) => !node.classList.contains('actions') && grid.column(idx).visible(), escapeExcelFormula: true };
    const download = (extend, text) => ({
        extend, text, title, orientation: audit ? 'portrait' : 'landscape', filename: audit ? 'recent-activities' : 'records', exportOptions,
        titleAttr: audit ? 'Export serial number, activity and IP address for this page' : 'Export visible columns'
    });
    const buttons = new DataTable.Buttons(grid, {
        buttons: [
            download('copyHtml5', 'Copy'),
            download('excelHtml5', 'Excel'),
            download('pdfHtml5', 'PDF'),
            {
                text: 'Print',
                action: () => {
                    const visible = grid.columns().visible().toArray();
                    try {
                        if (audit) grid.columns(exportOptions.columns).visible(true, false);
                        window.print();
                    } finally {
                        visible.forEach((show, index) => grid.column(index).visible(show, false));
                    }
                }
            },
            { ...download('csvHtml5', 'CSV'), bom: true }
        ]
    });
    buttons.container().appendTo('#downloads');

    labels.forEach((label, index) => {
        const item = document.createElement('label');
        const input = document.createElement('input');
        input.type = 'checkbox';
        input.checked = true;
        input.onchange = () => {
            grid.column(index).visible(input.checked);
            const onlyOne = grid.columns(':visible').count() === 1;
            find('#columns').querySelectorAll('input').forEach(box => box.disabled = onlyOne && box.checked);
        };
        item.append(input, label);
        find('#columns').append(item);
    });
    const filter = () => grid.search(search.value.trim()).draw();
    search.oninput = () => {
        clearTimeout(pending);
        pending = setTimeout(filter, 250);
    };
    day.onchange = filter;
    if (filters) {
        filters.onsubmit = event => {
            if (event.submitter?.name === 'csv') return;
            event.preventDefault();
            filter();
        };
        filters.onreset = event => {
            event.preventDefault();
            for (const field of filters.querySelectorAll('select,input')) field.value = '';
            filter();
        };
    }
    find('#limit').onchange = event => grid.page.len(Number(event.target.value)).draw();
    find('#prev').onclick = () => grid.page('previous').draw('page');
    find('#next').onclick = () => grid.page('next').draw('page');
    retry.onclick = () => grid.ajax.reload();
})();
