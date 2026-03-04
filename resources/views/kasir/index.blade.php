@extends('layouts.app')

@section('title', 'Kasir')
@section('page-title', 'Kasir')
@section('page-subtitle', 'Proses transaksi penjualan')

@section('content')

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

    <!-- Left: Live Item Search -->
    <div class="xl:col-span-2 space-y-4">
        <!-- Live Search Box -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <h3 class="text-base font-bold text-gray-800 mb-4">
                <i class="fas fa-search text-purple-500 mr-2"></i>Cari Item
                <span class="text-xs font-normal text-gray-400 ml-2">— ketik untuk mencari secara langsung</span>
            </h3>
            <div class="relative">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-300 pointer-events-none"></i>
                <input id="liveSearch" type="text" autocomplete="off"
                       placeholder="Ketik nama item... (pencarian otomatis)"
                       class="w-full pl-11 pr-10 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-purple-300 text-sm">
                <!-- Clear button -->
                <button id="clearSearch" onclick="clearSearch()"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-300 hover:text-gray-500 hidden">
                    <i class="fas fa-times-circle"></i>
                </button>
                <!-- Spinner -->
                <span id="searchSpinner" class="absolute right-3 top-1/2 -translate-y-1/2 hidden">
                    <i class="fas fa-spinner fa-spin text-purple-400"></i>
                </span>
            </div>
        </div>

        <!-- Search Results -->
        <div id="searchResults" class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <div id="resultsHeader" class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-4 hidden">
                Hasil Pencarian (<span id="resultCount">0</span> item)
            </div>
            <div id="resultsGrid" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <!-- Initial state -->
                <div id="initialState" class="col-span-2 py-10 text-center text-gray-400">
                    <i class="fas fa-search text-5xl block mb-3 text-gray-200"></i>
                    <p class="font-medium">Ketik untuk mencari item</p>
                    <p class="text-xs mt-1">Hasil akan muncul secara langsung</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Right: Cart -->
    <div class="xl:col-span-1">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 sticky top-6">
            <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-base font-bold text-gray-800">
                    <i class="fas fa-shopping-cart text-purple-500 mr-2"></i>Keranjang
                </h3>
                <span id="cartBadge" class="hidden px-2 py-0.5 rounded-full text-xs font-bold text-white" style="background:linear-gradient(135deg,#667eea,#764ba2)"></span>
            </div>

            <!-- Cart Items -->
            <div id="cartItems" class="p-4 min-h-48 max-h-72 overflow-y-auto space-y-3">
                <div id="cartEmpty" class="py-10 text-center text-gray-400">
                    <i class="fas fa-shopping-cart text-3xl block mb-2 text-gray-200"></i>
                    <p class="text-sm">Keranjang masih kosong</p>
                </div>
            </div>

            <!-- Cart Total & Actions -->
            <div class="p-5 border-t border-gray-100">
                <div class="flex justify-between items-center mb-4">
                    <span class="font-semibold text-gray-700">Total</span>
                    <span id="cartTotal" class="text-xl font-extrabold text-gray-900">Rp 0</span>
                </div>
                <div class="space-y-2">
                    <button id="checkoutBtn" onclick="openPaymentModal()" disabled
                            class="w-full py-3 rounded-xl text-white font-bold disabled:opacity-40 disabled:cursor-not-allowed transition-all"
                            style="background:linear-gradient(135deg,#11998e,#38ef7d)">
                        <i class="fas fa-cash-register mr-2"></i>Proses Bayar
                    </button>
                    <button onclick="clearCart()" id="clearCartBtn"
                            class="w-full py-2 rounded-xl bg-red-50 text-red-500 font-semibold text-sm hover:bg-red-100 transition hidden">
                        <i class="fas fa-trash mr-1"></i>Kosongkan Keranjang
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- =================== PAYMENT MODAL =================== -->
<div id="paymentModal" class="fixed inset-0 z-50 hidden items-center justify-center">
    <!-- Backdrop -->
    <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="closePaymentModal()"></div>

    <!-- Modal Card -->
    <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-md mx-4 overflow-hidden">
        <!-- Modal Header -->
        <div class="p-6 border-b border-gray-100" style="background:linear-gradient(135deg,#667eea12,#764ba218)">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-extrabold text-gray-900">Konfirmasi Pembayaran</h2>
                    <p class="text-sm text-gray-400">Masukkan jumlah uang yang diterima</p>
                </div>
                <button onclick="closePaymentModal()" class="w-8 h-8 rounded-xl bg-gray-100 text-gray-500 hover:bg-gray-200 flex items-center justify-center transition">
                    <i class="fas fa-times text-sm"></i>
                </button>
            </div>
        </div>

        <!-- Modal Body -->
        <div class="p-6 space-y-5">
            <!-- Order Summary -->
            <div id="modalItemList" class="max-h-40 overflow-y-auto space-y-2 pr-1"></div>

            <!-- Divider -->
            <div class="flex items-center justify-between pt-2 border-t border-dashed border-gray-200">
                <span class="text-sm font-semibold text-gray-500">Total Belanja</span>
                <span id="modalTotal" class="text-xl font-extrabold text-gray-900"></span>
            </div>

            <!-- Cash Input -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-money-bill-wave text-green-500 mr-1"></i>Jumlah Bayar (Rp)
                </label>
                <input id="cashInput" type="number" min="0" step="1000"
                       oninput="calcChange()"
                       class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:outline-none focus:border-purple-400 text-lg font-bold text-gray-800"
                       placeholder="0">
                <!-- Quick amount buttons -->
                <div id="quickAmounts" class="flex flex-wrap gap-2 mt-2"></div>
            </div>

            <!-- Change Display -->
            <div id="changeSection" class="rounded-2xl p-4 transition-all" style="background:linear-gradient(135deg,#f0fdf450,#dcfce750)">
                <div class="flex justify-between items-center">
                    <span class="text-sm font-semibold text-gray-600">Kembalian</span>
                    <span id="changeAmount" class="text-2xl font-extrabold text-green-600">Rp 0</span>
                </div>
                <p id="changeNote" class="text-xs text-gray-400 mt-1">Masukkan jumlah bayar terlebih dahulu</p>
            </div>
        </div>

        <!-- Modal Footer -->
        <div class="px-6 pb-6">
            <form id="checkoutForm" method="POST" action="{{ route('kasir.store') }}">
                @csrf
                <div id="cartInputs"></div>
                <button id="confirmPayBtn" type="submit" disabled
                        class="w-full py-3.5 rounded-xl text-white font-extrabold text-base disabled:opacity-40 disabled:cursor-not-allowed transition-all"
                        style="background:linear-gradient(135deg,#11998e,#38ef7d)">
                    <i class="fas fa-check-circle mr-2"></i>Bayar Sekarang
                </button>
            </form>
            <button onclick="closePaymentModal()" class="mt-2 w-full py-2.5 rounded-xl bg-gray-100 text-gray-500 font-semibold hover:bg-gray-200 transition text-sm">
                Batal
            </button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// ============================================================
// State
// ============================================================
let cart = {};
let searchDebounceTimer = null;
let cartTotal = 0;

// ============================================================
// Live Search
// ============================================================
const liveSearchInput = document.getElementById('liveSearch');
const clearBtn        = document.getElementById('clearSearch');
const spinner         = document.getElementById('searchSpinner');
const resultsGrid     = document.getElementById('resultsGrid');
const resultsHeader   = document.getElementById('resultsHeader');
const resultCount     = document.getElementById('resultCount');
const initialState    = document.getElementById('initialState');

liveSearchInput.addEventListener('input', function () {
    const q = this.value.trim();
    clearBtn.classList.toggle('hidden', !q);
    clearDebounce();

    if (!q) {
        showInitialState();
        return;
    }

    spinner.classList.remove('hidden');
    clearBtn.classList.add('hidden');

    searchDebounceTimer = setTimeout(() => fetchItems(q), 300);
});

function clearDebounce() {
    if (searchDebounceTimer) clearTimeout(searchDebounceTimer);
}

function clearSearch() {
    liveSearchInput.value = '';
    clearBtn.classList.add('hidden');
    showInitialState();
    liveSearchInput.focus();
}

function showInitialState() {
    spinner.classList.add('hidden');
    resultsHeader.classList.add('hidden');
    resultsGrid.innerHTML = '<div id="initialState" class="col-span-2 py-10 text-center text-gray-400"><i class="fas fa-search text-5xl block mb-3 text-gray-200"></i><p class="font-medium">Ketik untuk mencari item</p><p class="text-xs mt-1">Hasil akan muncul secara langsung</p></div>';
}

async function fetchItems(q) {
    try {
        const resp = await fetch(`{{ route('kasir.search') }}?q=${encodeURIComponent(q)}`, {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        });
        const items = await resp.json();

        spinner.classList.add('hidden');
        clearBtn.classList.remove('hidden');

        renderSearchResults(items, q);
    } catch (e) {
        spinner.classList.add('hidden');
        resultsGrid.innerHTML = '<div class="col-span-2 py-8 text-center text-red-400"><i class="fas fa-exclamation-circle text-3xl block mb-2"></i><p class="text-sm">Gagal memuat item. Coba lagi.</p></div>';
    }
}

function renderSearchResults(items, q) {
    resultCount.textContent = items.length;
    resultsHeader.classList.toggle('hidden', items.length === 0);

    if (items.length === 0) {
        resultsGrid.innerHTML = `<div class="col-span-2 py-10 text-center text-gray-400">
            <i class="fas fa-box-open text-5xl block mb-3 text-gray-200"></i>
            <p class="font-medium">Tidak ada item ditemukan untuk "<strong>${esc(q)}</strong>"</p>
            <p class="text-xs mt-1">Coba kata kunci yang berbeda</p>
        </div>`;
        return;
    }

    resultsGrid.innerHTML = items.map(item => {
        const inCart = cart[item.id] ? cart[item.id].qty : 0;
        const remaining = item.stock - inCart;
        return `
        <div class="flex items-center justify-between p-4 rounded-xl border border-gray-100 hover:border-purple-200 hover:bg-purple-50 transition group">
            <div class="flex-1 min-w-0">
                <p class="font-semibold text-gray-800 truncate">${esc(item.name)}</p>
                <p class="text-sm text-green-600 font-medium">Rp ${fmt(item.price)}</p>
                <p class="text-xs ${remaining <= 5 ? 'text-yellow-600 font-medium' : 'text-gray-400'}">
                    Stok: ${remaining} unit${inCart > 0 ? ` <span class="text-purple-500">(${inCart} di keranjang)</span>` : ''}
                </p>
            </div>
            <button onclick="addToCart(${item.id}, '${esc(item.name).replace(/'/g, "\\'")}', ${item.price}, ${item.stock})"
                    ${remaining <= 0 ? 'disabled' : ''}
                    class="ml-3 w-9 h-9 rounded-xl text-white flex items-center justify-center flex-shrink-0 hover:shadow-md transition-all disabled:opacity-40 disabled:cursor-not-allowed"
                    style="background:linear-gradient(135deg,#667eea,#764ba2)">
                <i class="fas fa-plus text-sm"></i>
            </button>
        </div>`;
    }).join('');
}

// ============================================================
// Cart Logic
// ============================================================
function addToCart(id, name, price, maxStock) {
    if (cart[id]) {
        if (cart[id].qty >= maxStock) {
            showToast('Stok sudah maksimal!', 'error');
            return;
        }
        cart[id].qty++;
    } else {
        cart[id] = { id, name, price, qty: 1, maxStock };
    }
    renderCart();
    // Refresh search results to update "in cart" badge
    const q = liveSearchInput.value.trim();
    if (q) fetchItems(q);
}

function updateQty(id, qty) {
    qty = parseInt(qty);
    if (isNaN(qty) || qty <= 0) { removeFromCart(id); return; }
    if (cart[id]) {
        cart[id].qty = Math.min(qty, cart[id].maxStock);
    }
    renderCart();
    const q = liveSearchInput.value.trim();
    if (q) fetchItems(q);
}

function removeFromCart(id) {
    delete cart[id];
    renderCart();
    const q = liveSearchInput.value.trim();
    if (q) fetchItems(q);
}

function clearCart() {
    cart = {};
    renderCart();
    const q = liveSearchInput.value.trim();
    if (q) fetchItems(q);
}

function renderCart() {
    const items = Object.values(cart);
    const emptyEl = document.getElementById('cartEmpty');
    const badgeEl = document.getElementById('cartBadge');
    const checkoutBtn = document.getElementById('checkoutBtn');
    const clearBtn2 = document.getElementById('clearCartBtn');

    cartTotal = items.reduce((s, i) => s + i.price * i.qty, 0);

    document.getElementById('cartTotal').textContent = 'Rp ' + fmt(cartTotal);
    document.getElementById('cartInputs').innerHTML = items.map((item, idx) =>
        `<input type="hidden" name="items[${idx}][id]" value="${item.id}">
         <input type="hidden" name="items[${idx}][qty]" value="${item.qty}">`
    ).join('');

    if (items.length === 0) {
        document.getElementById('cartItems').innerHTML = `<div id="cartEmpty" class="py-10 text-center text-gray-400">
            <i class="fas fa-shopping-cart text-3xl block mb-2 text-gray-200"></i>
            <p class="text-sm">Keranjang masih kosong</p>
        </div>`;
        checkoutBtn.disabled = true;
        clearBtn2.classList.add('hidden');
        badgeEl.classList.add('hidden');
        return;
    }

    checkoutBtn.disabled = false;
    clearBtn2.classList.remove('hidden');
    badgeEl.classList.remove('hidden');
    badgeEl.textContent = items.reduce((s, i) => s + i.qty, 0);

    document.getElementById('cartItems').innerHTML = items.map(item => `
        <div class="flex items-start gap-3 p-3 rounded-xl bg-gray-50">
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-gray-800 truncate">${esc(item.name)}</p>
                <p class="text-xs text-green-600">Rp ${fmt(item.price)} × ${item.qty} = <strong>Rp ${fmt(item.price * item.qty)}</strong></p>
            </div>
            <div class="flex items-center gap-1 flex-shrink-0">
                <button onclick="updateQty(${item.id}, ${item.qty - 1})" class="w-6 h-6 rounded-lg bg-gray-200 text-gray-600 text-xs hover:bg-red-100 hover:text-red-600 transition">-</button>
                <input type="number" value="${item.qty}" min="1" max="${item.maxStock}"
                       onchange="updateQty(${item.id}, this.value)"
                       class="w-9 text-center text-sm font-bold border border-gray-200 rounded-lg outline-none bg-white py-0.5">
                <button onclick="updateQty(${item.id}, ${item.qty + 1})" class="w-6 h-6 rounded-lg bg-gray-200 text-gray-600 text-xs hover:bg-green-100 hover:text-green-600 transition">+</button>
                <button onclick="removeFromCart(${item.id})" class="ml-1 text-red-400 hover:text-red-600 transition">
                    <i class="fas fa-times text-xs"></i>
                </button>
            </div>
        </div>
    `).join('');
}

// ============================================================
// Payment Modal
// ============================================================
function openPaymentModal() {
    if (Object.values(cart).length === 0) return;

    // Populate modal item list
    const items = Object.values(cart);
    document.getElementById('modalItemList').innerHTML = items.map(item => `
        <div class="flex justify-between text-sm">
            <span class="text-gray-600 truncate max-w-48">${esc(item.name)} <span class="text-gray-400">×${item.qty}</span></span>
            <span class="font-semibold text-gray-800 ml-2 flex-shrink-0">Rp ${fmt(item.price * item.qty)}</span>
        </div>
    `).join('');

    document.getElementById('modalTotal').textContent = 'Rp ' + fmt(cartTotal);

    // Generate quick amount buttons (round up to nice numbers)
    generateQuickAmounts(cartTotal);

    // Reset cash input and change
    document.getElementById('cashInput').value = '';
    calcChange();

    // Show modal
    const modal = document.getElementById('paymentModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';

    setTimeout(() => document.getElementById('cashInput').focus(), 100);
}

function closePaymentModal() {
    const modal = document.getElementById('paymentModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.style.overflow = '';
}

function generateQuickAmounts(total) {
    // Generate 4 quick-pay amounts: exact, and round-ups
    const bases = [1000, 2000, 5000, 10000, 20000, 50000, 100000];
    const amounts = new Set([total]);
    for (const base of bases) {
        const rounded = Math.ceil(total / base) * base;
        if (rounded >= total && amounts.size < 5) amounts.add(rounded);
    }

    document.getElementById('quickAmounts').innerHTML = [...amounts].slice(0, 5).map(a => `
        <button type="button" onclick="setQuickAmount(${a})"
                class="px-3 py-1.5 rounded-xl border border-gray-200 text-xs font-semibold text-gray-700 hover:border-purple-400 hover:bg-purple-50 hover:text-purple-700 transition">
            Rp ${fmt(a)}
        </button>
    `).join('');
}

function setQuickAmount(amount) {
    document.getElementById('cashInput').value = amount;
    calcChange();
}

function calcChange() {
    const cashRaw = parseFloat(document.getElementById('cashInput').value) || 0;
    const change = cashRaw - cartTotal;
    const changeEl = document.getElementById('changeAmount');
    const noteEl = document.getElementById('changeNote');
    const changeSection = document.getElementById('changeSection');
    const confirmBtn = document.getElementById('confirmPayBtn');

    if (cashRaw === 0) {
        changeEl.textContent = 'Rp 0';
        noteEl.textContent = 'Masukkan jumlah bayar terlebih dahulu';
        changeSection.style.background = 'linear-gradient(135deg,#f9f9f9,#f3f4f6)';
        changeEl.className = 'text-2xl font-extrabold text-gray-400';
        confirmBtn.disabled = true;
        return;
    }

    if (change < 0) {
        changeEl.textContent = '- Rp ' + fmt(Math.abs(change));
        noteEl.textContent = `Kurang Rp ${fmt(Math.abs(change))} lagi`;
        changeSection.style.background = 'linear-gradient(135deg,#fff0f050,#fee2e250)';
        changeEl.className = 'text-2xl font-extrabold text-red-500';
        confirmBtn.disabled = true;
    } else {
        changeEl.textContent = 'Rp ' + fmt(change);
        noteEl.textContent = change === 0 ? 'Pembayaran pas, tidak ada kembalian' : `Kembalikan Rp ${fmt(change)} kepada pembeli`;
        changeSection.style.background = 'linear-gradient(135deg,#f0fdf450,#dcfce750)';
        changeEl.className = 'text-2xl font-extrabold text-green-600';
        confirmBtn.disabled = false;
    }
}

// Close modal with Escape key
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closePaymentModal();
});

// ============================================================
// Utilities
// ============================================================
function fmt(n) {
    return new Intl.NumberFormat('id-ID').format(Math.round(n));
}

function esc(str) {
    const d = document.createElement('div');
    d.textContent = str;
    return d.innerHTML;
}

function showToast(msg, type = 'info') {
    const t = document.createElement('div');
    t.className = `fixed bottom-6 right-6 z-50 px-5 py-3 rounded-xl shadow-lg text-white text-sm font-semibold transition ${type === 'error' ? 'bg-red-500' : 'bg-purple-600'}`;
    t.textContent = msg;
    document.body.appendChild(t);
    setTimeout(() => t.remove(), 2500);
}

// On load, show all items immediately
window.addEventListener('DOMContentLoaded', () => {
    renderCart();
    // Pre-load all items (no query)
    fetchItems('');
    liveSearchInput.addEventListener('focus', () => {
        if (!liveSearchInput.value.trim()) fetchItems('');
    });
});
</script>
@endpush
