/* =========================================================
   STORA — RETAIL MANAGEMENT
   Application Logic
   ========================================================= */

const $ = selector => document.querySelector(selector);
const $$ = selector => [...document.querySelectorAll(selector)];

/* =========================================================
   1. FORMAT HELPERS
   ========================================================= */

const rupiah = value =>
    'Rp ' + Number(value || 0).toLocaleString('id-ID', {
        maximumFractionDigits: 0
    });

const number = value =>
    Number(value || 0).toLocaleString('id-ID', {
        maximumFractionDigits: 2
    });

const dateTime = value =>
    new Date(value.replace(' ', 'T')).toLocaleString('id-ID', {
        dateStyle: 'medium',
        timeStyle: 'short'
    });

/* =========================================================
   2. APPLICATION STATE
   ========================================================= */

let products = [];
let categories = [];
let cart = [];

/* =========================================================
   3. API CONNECTION
   ========================================================= */

async function api(action, options = {}) {
    const response = await fetch(
        `api.php?action=${action}${options.query || ''}`,
        {
            method: options.method || 'GET',
            headers: {
                'Content-Type': 'application/json'
            },
            body: options.body
                ? JSON.stringify(options.body)
                : undefined
        }
    );

    let data;

    try {
        data = await response.json();
    } catch {
        throw new Error('Respons server tidak valid.');
    }

    if (!response.ok) {
        throw new Error(data.error || 'Permintaan gagal.');
    }

    return data;
}

/* =========================================================
   4. NOTIFICATION
   ========================================================= */

function toast(message) {
    const element = $('#toast');

    element.textContent = message;
    element.classList.add('show');

    setTimeout(() => {
        element.classList.remove('show');
    }, 2600);
}

/* =========================================================
   4B. CUSTOM DROPDOWN
   Semua <select> dibungkus komponen dropdown bertema.
   <select> asli tetap ada (disembunyikan) sebagai sumber nilai,
   jadi kode lain yang memakai .value / innerHTML / 'change'
   tetap bekerja tanpa perubahan.
   ========================================================= */

const selectValue = Object.getOwnPropertyDescriptor(
    HTMLSelectElement.prototype,
    'value'
);

let openDropdown = null;

function closeDropdown() {
    if (!openDropdown) return;

    openDropdown.close();
    openDropdown = null;
}

function enhanceSelect(select) {
    if (select.dataset.enhanced) return;
    select.dataset.enhanced = '1';

    const wrap = document.createElement('div');
    wrap.className = 'dd';

    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'dd-btn';
    button.setAttribute('aria-haspopup', 'listbox');
    button.setAttribute('aria-expanded', 'false');
    button.innerHTML = `
        <span class="dd-label"></span>
        <svg class="dd-chevron" viewBox="0 0 24 24" aria-hidden="true">
            <path d="m6 9 6 6 6-6"/>
        </svg>
    `;

    const menu = document.createElement('div');
    menu.className = 'dd-menu';
    menu.setAttribute('role', 'listbox');

    select.parentNode.insertBefore(wrap, select);
    wrap.append(button, select, menu);

    select.classList.add('dd-native');
    select.tabIndex = -1;
    select.setAttribute('aria-hidden', 'true');

    const label = button.querySelector('.dd-label');
    let items = [];
    let focusIndex = -1;

    const text = option =>
        option.textContent.replace(/\s+/g, ' ').trim();

    /* Samakan label tombol & item terpilih dengan <select> */
    function sync() {
        const selected = select.options[select.selectedIndex];

        label.textContent = selected ? text(selected) : 'Pilih';
        label.classList.toggle(
            'dd-placeholder',
            !selected || selected.value === ''
        );

        button.disabled = select.disabled;

        items.forEach((item, index) => {
            const isSelected = index === select.selectedIndex;

            item.classList.toggle('selected', isSelected);
            item.setAttribute('aria-selected', String(isSelected));
        });
    }

    /* Bangun ulang daftar pilihan dari <option> */
    function build() {
        menu.innerHTML = '';

        items = [...select.options].map((option, index) => {
            const item = document.createElement('div');

            item.className = 'dd-item';
            item.setAttribute('role', 'option');
            item.tabIndex = -1;
            item.dataset.index = index;

            const itemLabel = document.createElement('span');
            itemLabel.textContent = text(option);

            item.appendChild(itemLabel);
            item.insertAdjacentHTML(
                'beforeend',
                '<svg class="dd-check" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>'
            );

            menu.appendChild(item);

            return item;
        });

        sync();
    }

    function place() {
        const rect = button.getBoundingClientRect();
        const gap = 6;
        const maxHeight = 264;

        menu.style.minWidth = rect.width + 'px';
        menu.style.left = rect.left + 'px';

        const below = window.innerHeight - rect.bottom - gap;
        const above = rect.top - gap;
        const openUp = below < Math.min(menu.scrollHeight, maxHeight)
            && above > below;

        menu.style.maxHeight =
            Math.max(120, Math.min(maxHeight, openUp ? above : below) - 8) + 'px';

        if (openUp) {
            menu.style.top = '';
            menu.style.bottom =
                (window.innerHeight - rect.top + gap) + 'px';
        } else {
            menu.style.bottom = '';
            menu.style.top = (rect.bottom + gap) + 'px';
        }
    }

    function focusItem(index) {
        if (!items.length) return;

        focusIndex = Math.max(0, Math.min(items.length - 1, index));

        items.forEach((item, i) =>
            item.classList.toggle('focus', i === focusIndex)
        );

        items[focusIndex].scrollIntoView({ block: 'nearest' });
    }

    function open() {
        if (select.disabled || !items.length) return;

        closeDropdown();
        openDropdown = controller;

        menu.classList.add('open');
        button.setAttribute('aria-expanded', 'true');
        wrap.classList.add('is-open');

        place();
        focusItem(Math.max(0, select.selectedIndex));
    }

    function close() {
        menu.classList.remove('open');
        button.setAttribute('aria-expanded', 'false');
        wrap.classList.remove('is-open');

        items.forEach(item => item.classList.remove('focus'));
    }

    function choose(index) {
        selectValue.set.call(select, select.options[index].value);
        sync();
        closeDropdown();
        button.focus();

        select.dispatchEvent(new Event('change', { bubbles: true }));
    }

    const controller = { close };

    button.addEventListener('click', () => {
        menu.classList.contains('open') ? closeDropdown() : open();
    });

    button.addEventListener('keydown', event => {
        const isOpen = menu.classList.contains('open');

        if (['ArrowDown', 'ArrowUp', 'Enter', ' '].includes(event.key)) {
            event.preventDefault();

            if (!isOpen) {
                open();
                return;
            }

            if (event.key === 'ArrowDown') focusItem(focusIndex + 1);
            if (event.key === 'ArrowUp') focusItem(focusIndex - 1);

            if (event.key === 'Enter' || event.key === ' ') {
                choose(focusIndex);
            }
        }

        if (event.key === 'Home' && isOpen) {
            event.preventDefault();
            focusItem(0);
        }

        if (event.key === 'End' && isOpen) {
            event.preventDefault();
            focusItem(items.length - 1);
        }

        if (event.key === 'Escape' && isOpen) {
            event.stopPropagation();
            closeDropdown();
        }

        if (event.key === 'Tab') closeDropdown();
    });

    menu.addEventListener('pointermove', event => {
        const item = event.target.closest('.dd-item');

        if (item) focusItem(Number(item.dataset.index));
    });

    menu.addEventListener('click', event => {
        /* Menu berada di dalam <label>; tanpa ini klik item
           diteruskan ke tombol dan menu terbuka lagi. */
        event.preventDefault();

        const item = event.target.closest('.dd-item');

        if (item) choose(Number(item.dataset.index));
    });

    /* Nilai diubah lewat kode: select.value = ... */
    Object.defineProperty(select, 'value', {
        configurable: true,
        get() {
            return selectValue.get.call(this);
        },
        set(value) {
            selectValue.set.call(this, value);
            sync();
        }
    });

    /* Opsi diganti lewat kode: select.innerHTML = ... */
    new MutationObserver(build).observe(select, {
        childList: true,
        subtree: true,
        characterData: true
    });

    /* form.reset() mengembalikan nilai awal */
    select.form?.addEventListener('reset', () => {
        setTimeout(sync, 0);
    });

    build();
}

document.addEventListener('pointerdown', event => {
    if (openDropdown && !event.target.closest('.dd')) {
        closeDropdown();
    }
});

window.addEventListener('resize', closeDropdown);

window.addEventListener('scroll', event => {
    if (openDropdown && !event.target.closest?.('.dd-menu')) {
        closeDropdown();
    }
}, true);

/* =========================================================
   5. HTML ESCAPE
   ========================================================= */

function esc(value) {
    return String(value ?? '').replace(/[&<>"']/g, character => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;'
    })[character]);
}

/* =========================================================
   6. PRODUCT STATUS
   ========================================================= */

function status(product) {
    if (Number(product.stock) <= 0) {
        return '<span class="status out">Stok habis</span>';
    }

    if (Number(product.stock) <= Number(product.min_stock)) {
        return '<span class="status low">Stok menipis</span>';
    }

    return '<span class="status ok">Tersedia</span>';
}

/* =========================================================
   7. NAVIGATION
   ========================================================= */

function go(page) {
    $$('.page').forEach(element => {
        element.classList.toggle(
            'active',
            element.id === 'page-' + page
        );
    });

    $$('.nav-item').forEach(element => {
        element.classList.toggle(
            'active',
            element.dataset.page === page
        );
    });

    const pageNames = {
        dashboard: 'Dashboard',
        products: 'Manajemen Produk',
        inventory: 'Persediaan',
        pos: 'Kasir & Penjualan POS',
        movements: 'Pergerakan Stok',
        transactions: 'Riwayat Transaksi',
        reports: 'Laporan Penjualan'
    };

    $('#pageCrumb').textContent = pageNames[page] || 'Ringkasan';

    if (page === 'dashboard') loadDashboard();
    if (page === 'products') loadProducts();
    if (page === 'inventory') loadInventory();
    if (page === 'pos') loadPos();
    if (page === 'movements') loadMovements();
    if (page === 'transactions') loadTransactions();
    if (page === 'reports') loadReport();

    history.replaceState(null, '', '#' + page);
}

$$('[data-page]').forEach(button => {
    button.addEventListener('click', () => {
        go(button.dataset.page);
    });
});

$$('[data-go]').forEach(button => {
    button.addEventListener('click', () => {
        go(button.dataset.go);
    });
});

$$('[data-close]').forEach(button => {
    button.addEventListener('click', () => {
        $('#' + button.dataset.close).classList.remove('open');
    });
});

/* =========================================================
   8. CATEGORIES
   ========================================================= */

async function loadCategories() {
    categories = await api('categories');

    const options = categories.map(category => `
        <option value="${esc(category.id)}">
            ${esc(category.name)}
        </option>
    `).join('');

    $('#categoryFilter').innerHTML =
        '<option value="">Semua kategori</option>' + options;

    $('#pCategory').innerHTML =
        '<option value="">Tanpa kategori</option>' + options;
}

/* =========================================================
   9. PRODUCT MANAGEMENT
   ========================================================= */

async function loadProducts() {
    products = await api('products');
    renderProducts();
}

function renderProducts() {
    let q = $('#productSearch').value.toLowerCase();
    let cat = $('#categoryFilter').value;
    let filter = $('#stockFilter').value;

    let rows = products.filter(p =>
        (p.name.toLowerCase().includes(q) ||
        p.sku.toLowerCase().includes(q) ||
        (p.barcode || '').includes(q)) &&
        (!cat || String(p.category_id) === cat) &&
        (!filter ||
            (filter === 'low' &&
            Number(p.stock) > 0 &&
            Number(p.stock) <= Number(p.min_stock)) ||
            (filter === 'out' && Number(p.stock) <= 0))
    );

    $('#productCount').textContent = rows.length + ' produk';

    $('#productRows').innerHTML = rows.length
        ? rows.map(p => `
            <tr>
                <td>
                    <div class="table-product">
                        ${
                            p.image
                            ? `<img src="${esc(p.image)}"
                                alt="${esc(p.name)}"
                                style="width:48px;height:48px;object-fit:cover;border-radius:9px;">`
                            : `<div class="product-thumb">${esc(p.name.slice(0,1).toUpperCase())}</div>`
                        }

                        <div>
                            <strong>${esc(p.name)}</strong>
                            <small>${esc(p.supplier || 'Tanpa pemasok')}</small>
                        </div>
                    </div>
                </td>

                <td>${esc(p.sku)}</td>
                <td>${esc(p.category || '—')}</td>
                <td>${rupiah(p.selling_price)}</td>
                <td>${number(p.stock)} ${esc(p.unit)}</td>
                <td>${status(p)}</td>

                <td>
                    <button class="action-btn" onclick="editProduct(${p.id})">Edit</button>
                    <button class="action-btn action-delete" onclick="deleteProduct(${p.id})">Hapus</button>
                </td>
            </tr>
        `).join('')
        : '<tr><td colspan="7" class="empty">Produk tidak ditemukan.</td></tr>';
}

$('#productSearch').addEventListener('input', renderProducts);
$('#categoryFilter').addEventListener('change', renderProducts);
$('#stockFilter').addEventListener('change', renderProducts);

/* =========================================================
   10. PRODUCT FORM
   ========================================================= */

async function uploadProductImage(productId, file) {
    const formData = new FormData();

    formData.append('product_id', productId);
    formData.append('image', file);

    const response = await fetch(
        'api.php?action=upload-product-image',
        {
            method: 'POST',
            body: formData
        }
    );

    const result = await response.json();

    if (!response.ok) {
        throw new Error(result.error || 'Upload foto gagal.');
    }

    return result;
}

function openProduct(product) {
    $('#productForm').reset();

    $('#pId').value = product?.id || '';

    $('#productModalTitle').textContent = product
        ? 'Edit produk'
        : 'Tambah produk';

    $('#pName').value = product?.name || '';
    $('#pSku').value = product?.sku || '';
    $('#pBarcode').value = product?.barcode || '';
    $('#pCategory').value = product?.category_id || '';
    $('#pCost').value = product?.cost_price || 0;
    $('#pPrice').value = product?.selling_price || 0;
    $('#pStock').value = product?.stock || 0;
    $('#pUnit').value = product?.unit || 'pcs';
    $('#pMin').value = product?.min_stock ?? 5;
    $('#pExpiry').value = product?.expiry_date || '';
    $('#pSupplier').value = product?.supplier || '';

    $('#productModal').classList.add('open');
}

$('#addProductBtn').onclick = () => openProduct();

window.editProduct = id => {
    const product = products.find(item => Number(item.id) === id);

    if (product) openProduct(product);
};

/* Dialog konfirmasi bertema (pengganti confirm() bawaan browser) */
function confirmDialog({ title, message, confirmText = 'Hapus' }) {
    return new Promise(resolve => {
        const modal = $('#confirmModal');
        const ok = $('#confirmOk');
        const cancel = $('#confirmCancel');

        $('#confirmTitle').textContent = title;
        $('#confirmMessage').textContent = message;
        ok.textContent = confirmText;

        const finish = answer => {
            modal.classList.remove('open');
            ok.removeEventListener('click', onOk);
            cancel.removeEventListener('click', onCancel);
            modal.removeEventListener('click', onBackdrop);
            document.removeEventListener('keydown', onKey, true);
            resolve(answer);
        };

        const onOk = () => finish(true);
        const onCancel = () => finish(false);
        const onBackdrop = event => {
            if (event.target === modal) finish(false);
        };
        const onKey = event => {
            if (event.key === 'Escape') {
                event.stopPropagation();
                finish(false);
            }
        };

        ok.addEventListener('click', onOk);
        cancel.addEventListener('click', onCancel);
        modal.addEventListener('click', onBackdrop);
        document.addEventListener('keydown', onKey, true);

        modal.classList.add('open');

        /* Fokus awal di "Batal" supaya Enter tidak langsung menghapus */
        cancel.focus();
    });
}

window.deleteProduct = async id => {
    const product = products.find(item => Number(item.id) === id);

    const confirmed = await confirmDialog({
        title: 'Hapus produk?',
        message: `${product ? '"' + product.name + '"' : 'Produk ini'} akan dihapus dari katalog. ` +
            'Produk yang sudah memiliki transaksi tidak dapat dihapus.',
        confirmText: 'Hapus produk'
    });

    if (!confirmed) return;

    try {
        await api('products', {
            method: 'DELETE',
            query: '&id=' + encodeURIComponent(id)
        });

        toast('Produk dihapus.');
        await refresh();

    } catch (error) {
        toast(error.message);
    }
};

$('#productForm').onsubmit = async e => {
    e.preventDefault();

    const id = $('#pId').value;
    const imageFile = $('#pImage').files[0];

    if (imageFile) {
        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(imageFile.type)) {
            toast('Format foto harus JPG, PNG, atau WEBP.');
            return;
        }

        if (imageFile.size > 3 * 1024 * 1024) {
            toast('Ukuran foto maksimal 3 MB.');
            return;
        }
    }

    const body = {
        id: Number(id),
        name: $('#pName').value,
        sku: $('#pSku').value,
        barcode: $('#pBarcode').value,
        category_id: $('#pCategory').value,
        cost_price: Number($('#pCost').value),
        selling_price: Number($('#pPrice').value),
        stock: Number($('#pStock').value),
        unit: $('#pUnit').value,
        min_stock: Number($('#pMin').value),
        expiry_date: $('#pExpiry').value,
        supplier: $('#pSupplier').value
    };

    try {
        const result = await api('products', {
            method: id ? 'PUT' : 'POST',
            body
        });

        const productId = id || result.id;

        if (imageFile) {
            await uploadProductImage(productId, imageFile);
        }

        $('#productModal').classList.remove('open');

        toast(
            id
                ? 'Produk berhasil diperbarui.'
                : 'Produk berhasil ditambahkan.'
        );

        await refresh();

    } catch (error) {
        toast(error.message);
    }
};

/* =========================================================
   11. DASHBOARD
   ========================================================= */

async function loadDashboard() {
    const data = await api('dashboard');

    $('#salesToday').textContent = rupiah(data.today.sales);

    $('#transactionCount').innerHTML = `
        ${data.today.transactions || 0}
        <small class="metric-unit">Trx</small>
    `;

    $('#totalProducts').innerHTML = `
        ${data.counts.total_products || 0}
        <small class="metric-unit">SKU</small>
    `;

    $('#lowStock').innerHTML = `
        ${data.counts.low_stock || 0}
        <small class="metric-unit">Produk</small>
    `;

    $('#outStockSummary').textContent =
        `${data.counts.out_stock || 0} produk stok habis`;

    $('#categorySummary').textContent =
        'Produk terdaftar dalam katalog';

    $('#recentTransactions').innerHTML = data.recent.length
        ? data.recent.map(transaction => `
            <tr>
                <td><strong>${esc(transaction.invoice_no)}</strong></td>
                <td>${dateTime(transaction.created_at)}</td>
                <td>${esc(transaction.payment_method)}</td>
                <td class="right">${rupiah(transaction.total)}</td>
                <td><span class="status ok">Selesai</span></td>
            </tr>
        `).join('')
        : `
            <tr>
                <td colspan="5" class="empty">
                    Belum ada transaksi.
                </td>
            </tr>
        `;

    const sales = await api('report');

    renderChart(sales.sales);
    renderPayments(
        data.payments || [],
        Number(data.today.transactions || 0)
    );

    renderBest(data.best || []);
}

/* =========================================================
   12. PAYMENT CHART
   ========================================================= */

function renderPayments(rows, total) {
    const colors = [
        '#DDB45D',
        '#76594C',
        '#66836A',
        '#B9A58C'
    ];

    const sum = rows.reduce(
        (amount, row) => amount + Number(row.amount),
        0
    );

    $('#paymentTotal').textContent = total;

    if (!rows.length) {
        $('#paymentDonut').style.background = '#EEE8DF';

        $('#paymentLegend').innerHTML = `
            <div class="empty">
                Belum ada transaksi hari ini.
            </div>
        `;

        return;
    }

    let offset = 0;
    const stops = [];

    rows.forEach((row, index) => {
        const percentage = sum
            ? Number(row.amount) / sum * 100
            : 0;

        stops.push(
            `${colors[index % colors.length]} ${offset}% ${offset + percentage}%`
        );

        offset += percentage;
    });

    $('#paymentDonut').style.background =
        `conic-gradient(${stops.join(',')})`;

    $('#paymentLegend').innerHTML = rows.map((row, index) => `
        <div class="payment-row">
            <span class="payment-label">
                <i style="background:${colors[index % colors.length]}"></i>

                <span>
                    ${esc(row.payment_method)}
                    <small>${Number(row.transactions)} transaksi</small>
                </span>
            </span>

            <strong>${rupiah(row.amount)}</strong>
        </div>
    `).join('');
}

/* =========================================================
   13. BEST SELLING PRODUCTS
   ========================================================= */

function renderBest(rows) {
    $('#bestProducts').innerHTML = rows.length
        ? rows.map((product, index) => `
            <div class="best-row">
                <span class="best-rank">${index + 1}</span>

                <div class="best-product">
                    <strong>${esc(product.product_name)}</strong>
                    <small>${number(product.qty)} unit terjual</small>
                </div>

                <strong class="best-revenue">
                    ${rupiah(product.revenue)}
                </strong>
            </div>
        `).join('')
        : `
            <div class="empty">
                Belum ada data penjualan.
            </div>
        `;
}

/* =========================================================
   14. SALES CHART
   ========================================================= */

function renderChart(rows) {
    const normalized = rows || [];

    const max = Math.max(
        1,
        ...normalized.map(row => Number(row.total))
    );

    if (!normalized.length) {
        $('#salesChart').innerHTML = `
            <div class="empty-chart">
                Belum ada data penjualan. Transaksi akan tampil di sini.
            </div>
        `;

        return;
    }

    $('#salesChart').innerHTML = normalized.map((row, index) => `
        <div class="chart-column">

            <div class="chart-value">
                ${Number(row.total) > 0 ? rupiah(row.total) : ''}
            </div>

            <div
                class="chart-bar ${index === normalized.length - 1 ? 'today' : ''}"
                style="height:${Math.max(2, Number(row.total) / max * 82)}%"
            ></div>

            <span>
                ${new Date(row.day + 'T00:00:00').toLocaleDateString(
                    'id-ID',
                    { weekday: 'short' }
                )}
            </span>

        </div>
    `).join('');
}

/* =========================================================
   15. INVENTORY
   ========================================================= */

async function loadInventory() {
    products = await api('products');

    const data = await api('dashboard');

    $('#inventoryValue').textContent =
        rupiah(data.counts.inventory_value);

    $('#inventoryLow').textContent =
        data.counts.low_stock || 0;

    $('#inventoryOut').textContent =
        data.counts.out_stock || 0;

    $('#inventoryRows').innerHTML = products.map(product => `
        <tr>
            <td><strong>${esc(product.name)}</strong></td>
            <td>${esc(product.sku)}</td>
            <td>${number(product.stock)} ${esc(product.unit)}</td>
            <td>${number(product.min_stock)} ${esc(product.unit)}</td>
            <td>${status(product)}</td>
        </tr>
    `).join('');

    $('#stockActionBtn').onclick = async () => {
        await loadProducts();

        $('#stockProduct').innerHTML = products.map(product => `
            <option value="${Number(product.id)}">
                ${esc(product.name)} — stok
                ${number(product.stock)} ${esc(product.unit)}
            </option>
        `).join('');

        $('#stockForm').reset();
        $('#stockModal').classList.add('open');
    };

    $('#stockForm').onsubmit = async event => {
        event.preventDefault();

        try {
            await api('stock', {
                method: 'POST',
                body: {
                    product_id: Number($('#stockProduct').value),
                    type: $('#stockType').value,
                    quantity: Number($('#stockQty').value),
                    note: $('#stockNote').value
                }
            });

            $('#stockModal').classList.remove('open');

            toast('Pergerakan stok tersimpan.');

            await refresh();

        } catch (error) {
            toast(error.message);
        }
    };
}


/* =========================================================
   16. POINT OF SALE — PRODUCT CATALOG
   ========================================================= */

let activePosCategory = 'all';

/* Load POS products */
async function loadPos() {
    products = await api('products');
    renderPosProducts();
}

/* Render product catalog */
function renderPosProducts() {
    const query = $('#posSearch').value.toLowerCase();

    const list = products.filter(p => {
        const matchesSearch =
            p.name.toLowerCase().includes(query) ||
            p.sku.toLowerCase().includes(query) ||
            (p.barcode || '').includes(query);

        const matchesCategory =
            activePosCategory === 'all' ||
            p.category === activePosCategory;

        return Number(p.stock) > 0 &&
            matchesSearch &&
            matchesCategory;
    });

    $('#posProductCount').textContent = `${list.length} produk`;

    $('#posProductGrid').innerHTML = list.length
        ? list.map(p => `
            <button
                type="button"
                class="pos-product"
                onclick="addCart(${Number(p.id)})"
            >
                <div class="pos-product-image">
                    ${
                        p.image
                        ? `<img
                            src="${esc(p.image)}"
                            alt="${esc(p.name)}"
                            loading="lazy"
                            onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"
                        >
                        <div class="pos-product-placeholder" style="display:none">
                            ${esc(p.name.charAt(0).toUpperCase())}
                        </div>`
                        : `<div class="pos-product-placeholder">
                            ${esc(p.name.charAt(0).toUpperCase())}
                        </div>`
                    }

                    <span class="pos-stock-badge ${
                        Number(p.stock) <= Number(p.min_stock) ? 'low' : ''
                    }">
                        ${number(p.stock)} ${esc(p.unit)}
                    </span>
                </div>

                <strong>${esc(p.name)}</strong>

                <small>
                    ${esc(p.sku)} · ${number(p.stock)} ${esc(p.unit)}
                </small>

                <b>${rupiah(p.selling_price)}</b>
            </button>
        `).join('')
        : '<div class="empty">Produk tidak ditemukan atau stok habis.</div>';
}

/* Product search */
$('#posSearch').addEventListener(
    'input',
    renderPosProducts
);

$$('#posCategoryList .pos-category').forEach(button => {
    button.addEventListener('click', () => {
        $$('#posCategoryList .pos-category').forEach(item => {
            item.classList.remove('active');
        });

        button.classList.add('active');
        activePosCategory = button.dataset.category;

        renderPosProducts();
    });
});

/* Category filter */
$$('#posCategoryList .pos-category').forEach(button => {
    button.addEventListener('click', () => {

        $$('#posCategoryList .pos-category').forEach(item => {
            item.classList.remove('active');
        });

        button.classList.add('active');

        activePosCategory = button.dataset.category;

        renderPosProducts();
    });
});


$('#posSearch').addEventListener('input', renderPosProducts);

/* =========================================================
   17. CART MANAGEMENT
   ========================================================= */

window.addCart = id => {
    const product = products.find(
        item => Number(item.id) === id
    );

    if (!product) return;

    const item = cart.find(
        entry => entry.product_id === id
    );

    if (item) {
        if (item.quantity + 1 > Number(product.stock)) {
            toast('Jumlah melebihi stok tersedia.');
            return;
        }

        item.quantity++;

    } else {
        cart.push({
            product_id: id,
            quantity: 1
        });
    }

    renderCart();
};

function renderCart() {
    const subtotal = cart.reduce((sum, item) => {
        const product = products.find(
            entry => Number(entry.id) === item.product_id
        );

        return sum +
            Number(product?.selling_price || 0) * item.quantity;
    }, 0);

    const discount = Number($('#discountInput').value || 0);
    const total = Math.max(0, subtotal - discount);

    const isCash = $('#paymentMethod').value === 'Tunai';
    const paid = isCash ? Number($('#paidInput').value || 0) : total;

    $('#paidInput').classList.toggle(
        'is-short',
        isCash && cart.length > 0 && $('#paidInput').value !== '' && paid < total
    );

    $('#cartCount').textContent =
        cart.reduce((sum, item) => sum + item.quantity, 0) + ' item';

    $('#cartSubtotal').textContent = rupiah(subtotal);
    $('#cartTotal').textContent = rupiah(total);

    $('#changeAmount').textContent =
        rupiah(Math.max(0, paid - total));

    $('#cartItems').innerHTML = cart.length
        ? cart.map(item => {
            const product = products.find(
                entry => Number(entry.id) === item.product_id
            );

            if (!product) return '';

            return `
                <div class="cart-item">

                    <div>
                        <strong>${esc(product.name)}</strong>

                        <small>
                            ${rupiah(product.selling_price)}
                            / ${esc(product.unit)}
                        </small>
                    </div>

                    <div class="qty-control">

                        <button onclick="qtyCart(${Number(product.id)}, -1)">
                            −
                        </button>

                        <span>${number(item.quantity)}</span>

                        <button onclick="qtyCart(${Number(product.id)}, 1)">
                            +
                        </button>

                    </div>

                </div>
            `;
        }).join('')
        : `
            <div class="cart-empty">
                Keranjang masih kosong.<br>
                <small>Pilih produk untuk memulai transaksi.</small>
            </div>
        `;
}

window.qtyCart = (id, delta) => {
    const item = cart.find(
        entry => entry.product_id === id
    );

    const product = products.find(
        entry => Number(entry.id) === id
    );

    if (!item || !product) return;

    item.quantity += delta;

    if (item.quantity <= 0) {
        cart = cart.filter(
            entry => entry.product_id !== id
        );

    } else if (item.quantity > Number(product.stock)) {
        item.quantity = Number(product.stock);

        toast('Jumlah dibatasi stok tersedia.');
    }

    renderCart();
};

/* =========================================================
   18. CART INPUT EVENTS
   ========================================================= */

$('#discountInput').addEventListener('input', renderCart);
$('#paidInput').addEventListener('input', renderCart);

$('#clearCart').onclick = () => {
    cart = [];
    renderCart();
};

/* =========================================================
   19. CHECKOUT
   ========================================================= */

/* Tampilkan/sembunyikan kolom uang diterima sesuai metode */
function syncPaymentMethod() {
    const isCash = $('#paymentMethod').value === 'Tunai';

    $('#paidField').hidden = !isCash;

    if (!isCash) $('#paidInput').value = '';

    renderCart();
}

$('#paymentMethod').addEventListener('change', syncPaymentMethod);

const wait = ms => new Promise(resolve => setTimeout(resolve, ms));

/* Popup struk */
function showReceipt(result) {
    $('#receiptInvoice').textContent = result.invoice_no;
    $('#receiptMethod').textContent = result.payment_method;
    $('#receiptTotal').textContent = rupiah(result.total);
    $('#receiptPaid').textContent = rupiah(result.paid);
    $('#receiptChange').textContent = rupiah(result.change);

    $('#receiptModal').classList.add('open');
    $('#receiptClose').focus();
}

function closeReceipt() {
    $('#receiptModal').classList.remove('open');
}

$('#receiptClose').addEventListener('click', closeReceipt);

$('#receiptModal').addEventListener('click', event => {
    if (event.target === event.currentTarget) closeReceipt();
});

document.addEventListener('keydown', event => {
    if (event.key === 'Escape') closeReceipt();
});

let isPaying = false;

$('#payButton').onclick = async () => {
    if (isPaying) return;

    if (!cart.length) {
        toast('Keranjang masih kosong.');
        return;
    }

    const subtotal = cart.reduce((sum, item) => {
        const product = products.find(
            entry => Number(entry.id) === item.product_id
        );

        return sum +
            Number(product?.selling_price || 0) * item.quantity;
    }, 0);

    const discount = Number($('#discountInput').value || 0);

    if (!Number.isFinite(discount) || discount < 0) {
        toast('Diskon tidak boleh negatif.');
        return;
    }

    if (discount > subtotal) {
        toast('Diskon tidak boleh melebihi subtotal.');
        return;
    }

    const total = subtotal - discount;
    const method = $('#paymentMethod').value;
    const isCash = method === 'Tunai';

    const paid = isCash
        ? Number($('#paidInput').value || 0)
        : total;

    if (isCash && (!Number.isFinite(paid) || paid < total)) {
        toast(
            paid > 0
                ? `Uang diterima kurang ${rupiah(total - paid)}.`
                : 'Masukkan uang yang diterima.'
        );
        $('#paidInput').focus();
        return;
    }

    const button = $('#payButton');
    const label = button.textContent;

    isPaying = true;
    button.disabled = true;
    button.textContent = 'Memproses…';

    try {
        const result = await api('checkout', {
            method: 'POST',
            body: {
                items: cart,
                discount,
                payment_method: method,
                paid
            }
        });

        cart = [];

        $('#discountInput').value = 0;
        $('#paidInput').value = '';

        renderCart();

        button.textContent = 'Mencetak struk…';

        /* Jeda singkat, lalu popup muncul setelah data ter-refresh */
        await Promise.all([refresh(), wait(900)]);

        go('pos');
        showReceipt(result);

    } catch (error) {
        toast(error.message);

    } finally {
        isPaying = false;
        button.disabled = false;
        button.textContent = label;
    }
};

/* =========================================================
   20. STOCK MOVEMENTS
   ========================================================= */

async function loadMovements() {
    const rows = await api('movements');

    $('#movementRows').innerHTML = rows.length
        ? rows.map(movement => `
            <tr>
                <td>${dateTime(movement.created_at)}</td>
                <td><strong>${esc(movement.name)}</strong></td>
                <td>${esc(movement.sku)}</td>
                <td>${esc(movement.movement_type)}</td>
                <td>
                    ${number(movement.quantity)}
                    ${esc(movement.unit)}
                </td>
                <td>${esc(movement.note || '—')}</td>
            </tr>
        `).join('')
        : `
            <tr>
                <td colspan="6" class="empty">
                    Belum ada pergerakan stok.
                </td>
            </tr>
        `;
}

/* =========================================================
   21. TRANSACTION HISTORY
   ========================================================= */

async function loadTransactions() {
    const rows = await api('transactions');

    $('#transactionRows').innerHTML = rows.length
        ? rows.map(transaction => `
            <tr>
                <td><strong>${esc(transaction.invoice_no)}</strong></td>
                <td>${dateTime(transaction.created_at)}</td>
                <td>${esc(transaction.payment_method)}</td>
                <td class="right">${rupiah(transaction.total)}</td>
                <td class="right">${rupiah(transaction.paid)}</td>
                <td class="right">${rupiah(transaction.change_amount)}</td>
            </tr>
        `).join('')
        : `
            <tr>
                <td colspan="6" class="empty">
                    Belum ada transaksi.
                </td>
            </tr>
        `;
}

/* =========================================================
   22. SALES REPORT
   ========================================================= */

async function loadReport() {
    const data = await api('report');

    const max = Math.max(
        1,
        ...data.sales.map(item => Number(item.total))
    );

    $('#reportContent').innerHTML = data.sales.length
        ? data.sales.map(item => `
            <div class="report-row">

                <span>
                    ${new Date(item.day + 'T00:00:00')
                        .toLocaleDateString('id-ID', {
                            day: '2-digit',
                            month: 'short'
                        })}
                </span>

                <div class="report-track">
                    <span style="width:${Number(item.total) / max * 100}%"></span>
                </div>

                <strong>${rupiah(item.total)}</strong>

            </div>
        `).join('')
        : 'Belum ada transaksi dalam 7 hari terakhir.';
}

/* =========================================================
   23. REFRESH DATA
   ========================================================= */

async function refresh() {
    await loadProducts();
    await loadDashboard();

    if ($('#page-inventory').classList.contains('active')) {
        await loadInventory();
    }

    if ($('#page-pos').classList.contains('active')) {
        renderPosProducts();
    }
}

/* =========================================================
   24. APPLICATION INITIALIZATION
   ========================================================= */

async function init() {
    const now = new Date();

    $('#todayLabel').textContent = now.toLocaleDateString('id-ID', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    });

    await loadCategories();
    await loadProducts();
    await loadDashboard();

    const initialPage = location.hash.slice(1);

    if (initialPage && $('#page-' + initialPage)) {
        go(initialPage);
    }

    renderCart();
}

$$('select').forEach(enhanceSelect);
syncPaymentMethod();

init().catch(error => {
    toast(error.message);
});