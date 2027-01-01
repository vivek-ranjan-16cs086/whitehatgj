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
                button.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 4 6v6c0 5 8 9 8 9s8-4 8-9V6z"></path><path d="m8 12 3 3 5-6"></path></svg>';
                button.onclick = () => {
                    const customerId = url.replace('#kyc-popup-', '');
                    if (typeof window.openKycCustomer === 'function') window.openKycCustomer(customerId);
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
            button.textContent = ({ Edit: '✎', Delete: '×', Block: '⊘', Reactivate: '↻', KYC: '◈', Receipt: '▣' })[label] || '•';
            button.textContent = label === 'Edit' ? '✎' : label === 'Delete' ? '×' : label;
            button.textContent = ({ Edit: '✎', Delete: '×', Block: '⊘', Reactivate: '↻', KYC: '◈', Receipt: '▣' })[label] || '•';
            if (label === 'KYC') button.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 4.5 6v5.5c0 4.8 7.5 9.5 7.5 9.5s7.5-4.7 7.5-9.5V6z"/><path d="m8.5 12 2.3 2.3 4.7-5"/></svg>';
            if (label === 'Edit') button.innerHTML = '<i class="bi bi-pencil-square" aria-hidden="true"></i>';
            if (label === 'KYC') button.innerHTML = '<i class="bi bi-shield-check" aria-hidden="true"></i>';
            if (label === 'Block') button.innerHTML = '<i class="bi bi-slash-circle" aria-hidden="true"></i>';
            if (label === 'Reactivate') button.innerHTML = '<i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>';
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
