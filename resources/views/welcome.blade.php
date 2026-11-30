<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Merchandise Store — Client REST API</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">

    <!-- Navbar -->
    <nav class="bg-indigo-600 text-white shadow">
        <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center">
            <div>
                <h1 class="text-xl font-bold tracking-wide">Merchandise REST API Client</h1>
                <p class="text-xs text-indigo-200">Interoperabilitas Frontend (Fetch API) & Laravel Sanctum</p>
            </div>
            <div id="user-nav" class="hidden flex items-center gap-4">
                <span id="user-badge" class="text-sm bg-indigo-700 px-3 py-1 rounded-full"></span>
                <button onclick="logout()" class="bg-rose-500 hover:bg-rose-600 text-white text-sm px-4 py-1.5 rounded-lg transition">
                    Logout
                </button>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 py-8">
        <!-- Alert Notifikasi -->
        <div id="alert-box" class="hidden mb-6 p-4 rounded-lg text-sm font-medium"></div>

        <!-- Section 1: Auth (Login & Register) -->
        <div id="auth-section" class="max-w-md mx-auto bg-white p-6 rounded-xl shadow-md">
            <div class="flex border-b mb-5">
                <button id="tab-login" onclick="switchTab('login')" class="w-1/2 pb-2 font-semibold border-b-2 border-indigo-600 text-indigo-600">Login</button>
                <button id="tab-register" onclick="switchTab('register')" class="w-1/2 pb-2 font-semibold text-slate-400">Register</button>
            </div>

            <!-- Form Login -->
            <form id="form-login" onsubmit="handleLogin(event)" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Email</label>
                    <input type="email" id="login-email" required placeholder="user@example.com" class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Password</label>
                    <input type="password" id="login-password" required placeholder="••••••••" class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 rounded-lg transition">
                    Masuk & Dapatkan Token
                </button>
            </form>

            <!-- Form Register -->
            <form id="form-register" onsubmit="handleRegister(event)" class="hidden space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Nama Lengkap</label>
                    <input type="text" id="reg-name" required placeholder="Farrelino Putra" class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Email</label>
                    <input type="email" id="reg-email" required placeholder="lino@example.com" class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Password</label>
                    <input type="password" id="reg-password" required placeholder="Minimal 8 karakter" class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Konfirmasi Password</label>
                    <input type="password" id="reg-password-confirm" required placeholder="Ulangi password" class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2 rounded-lg transition">
                    Daftar & Masuk
                </button>
            </form>
        </div>

        <!-- Section 2: Dashboard CRUD Merchandise -->
        <div id="dashboard-section" class="hidden grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Form Tambah Produk -->
            <div class="bg-white p-6 rounded-xl shadow-md h-fit">
                <h2 class="text-lg font-bold mb-4 text-slate-700">Tambah Merchandise Baru</h2>
                <form id="form-product" onsubmit="createProduct(event)" class="space-y-3">
                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-500 mb-1">Nama Produk</label>
                        <input type="text" id="prod-name" required placeholder="Official Lightstick Ver. 2" class="w-full border rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold uppercase text-slate-500 mb-1">Harga (Rp)</label>
                            <input type="number" id="prod-price" required placeholder="650000" class="w-full border rounded-lg px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase text-slate-500 mb-1">Stok</label>
                            <input type="number" id="prod-stock" required placeholder="25" class="w-full border rounded-lg px-3 py-2 text-sm">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold uppercase text-slate-500 mb-1">Category ID</label>
                            <input type="number" id="prod-category" required value="1" class="w-full border rounded-lg px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase text-slate-500 mb-1">Idol ID</label>
                            <input type="number" id="prod-idol" required value="1" class="w-full border rounded-lg px-3 py-2 text-sm">
                        </div>
                    </div>
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 rounded-lg text-sm transition">
                        + Simpan ke API
                    </button>
                </form>

                <div class="mt-6 pt-4 border-t">
                    <p class="text-xs font-semibold text-slate-500 mb-1">Bearer Token Aktif:</p>
                    <code id="token-preview" class="block bg-slate-100 p-2 rounded text-[11px] break-all text-slate-600"></code>
                </div>
            </div>

            <!-- Daftar Produk -->
            <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-md">
                <div class="flex flex-col sm:flex-row justify-between items-center gap-3 mb-4">
                    <h2 class="text-lg font-bold text-slate-700">Katalog Merchandise (GET /api/products)</h2>
                    <div class="flex gap-2 w-full sm:w-auto">
                        <input type="text" id="search-input" onkeyup="loadProducts()" placeholder="Cari produk..." class="border rounded-lg px-3 py-1.5 text-sm w-full">
                        <button onclick="loadProducts()" class="bg-slate-200 hover:bg-slate-300 px-3 py-1.5 rounded-lg text-sm font-medium">Refresh</button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="border-b bg-slate-50 text-slate-600">
                                <th class="py-2.5 px-3">ID</th>
                                <th class="py-2.5 px-3">Nama Merchandise</th>
                                <th class="py-2.5 px-3">Harga</th>
                                <th class="py-2.5 px-3">Stok</th>
                                <th class="py-2.5 px-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="products-table-body">
                            <tr><td colspan="5" class="text-center py-6 text-slate-400">Memuat data...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <script>
        const API_BASE = '/api';

        function extractToken(payload) {
            if (!payload || typeof payload !== 'object') return null;
            return payload.access_token
                || payload.token
                || payload.plainTextToken
                || payload.data?.access_token
                || payload.data?.token
                || null;
        }

        function showAlert(message, isError = false) {
            const box = document.getElementById('alert-box');
            box.textContent = message;
            box.className = `mb-6 p-4 rounded-lg text-sm font-medium ${isError ? 'bg-rose-100 text-rose-700 border border-rose-200' : 'bg-emerald-100 text-emerald-700 border border-emerald-200'}`;
            box.classList.remove('hidden');
            setTimeout(() => box.classList.add('hidden'), 5000);
        }

        function switchTab(tab) {
            const isLogin = tab === 'login';
            document.getElementById('form-login').classList.toggle('hidden', !isLogin);
            document.getElementById('form-register').classList.toggle('hidden', isLogin);
            document.getElementById('tab-login').className = isLogin ? 'w-1/2 pb-2 font-semibold border-b-2 border-indigo-600 text-indigo-600' : 'w-1/2 pb-2 font-semibold text-slate-400';
            document.getElementById('tab-register').className = !isLogin ? 'w-1/2 pb-2 font-semibold border-b-2 border-indigo-600 text-indigo-600' : 'w-1/2 pb-2 font-semibold text-slate-400';
        }

        function checkAuth() {
            const token = localStorage.getItem('api_token');
            const user = localStorage.getItem('api_user');
            if (token && token !== 'undefined' && token !== 'null') {
                document.getElementById('auth-section').classList.add('hidden');
                document.getElementById('dashboard-section').classList.remove('hidden');
                document.getElementById('user-nav').classList.remove('hidden');
                document.getElementById('user-badge').textContent = user || 'Authenticated User';
                document.getElementById('token-preview').textContent = token;
                loadProducts();
            } else {
                localStorage.removeItem('api_token');
                document.getElementById('auth-section').classList.remove('hidden');
                document.getElementById('dashboard-section').classList.add('hidden');
                document.getElementById('user-nav').classList.add('hidden');
            }
        }

        async function handleLogin(e) {
            e.preventDefault();
            try {
                const res = await fetch(`${API_BASE}/login`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({
                        email: document.getElementById('login-email').value,
                        password: document.getElementById('login-password').value
                    })
                });
                const data = await res.json();
                const token = extractToken(data);

                if (res.ok && token) {
                    localStorage.setItem('api_token', token);
                    localStorage.setItem('api_user', data.user?.name || data.data?.user?.name || document.getElementById('login-email').value);
                    showAlert('Login berhasil! Token Sanctum disimpan.');
                    checkAuth();
                } else {
                    const firstErr = data.errors ? Object.values(data.errors)[0][0] : null;
                    showAlert(firstErr || data.message || `Gagal login (Status ${res.status})`, true);
                }
            } catch (err) {
                showAlert('Terjadi kesalahan jaringan saat menghubungi API.', true);
            }
        }

        async function handleRegister(e) {
            e.preventDefault();
            try {
                const res = await fetch(`${API_BASE}/register`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({
                        name: document.getElementById('reg-name').value,
                        email: document.getElementById('reg-email').value,
                        password: document.getElementById('reg-password').value,
                        password_confirmation: document.getElementById('reg-password-confirm').value
                    })
                });
                const data = await res.json();
                const token = extractToken(data);

                if (res.ok && token) {
                    localStorage.setItem('api_token', token);
                    localStorage.setItem('api_user', data.user?.name || data.data?.user?.name || document.getElementById('reg-name').value);
                    showAlert('Registrasi berhasil! Otomatis masuk ke dashboard.');
                    checkAuth();
                } else {
                    const firstErr = data.errors ? Object.values(data.errors)[0][0] : null;
                    showAlert(firstErr || data.message || `Registrasi gagal (Status ${res.status})`, true);
                }
            } catch (err) {
                showAlert('Terjadi kesalahan jaringan saat menghubungi API.', true);
            }
        }

        async function logout() {
            const token = localStorage.getItem('api_token');
            await fetch(`${API_BASE}/logout`, {
                method: 'POST',
                headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' }
            });
            localStorage.removeItem('api_token');
            localStorage.removeItem('api_user');
            showAlert('Berhasil logout dan token dicabut.');
            checkAuth();
        }

        async function loadProducts() {
            const token = localStorage.getItem('api_token');
            const search = document.getElementById('search-input').value;
            const res = await fetch(`${API_BASE}/products?search=${encodeURIComponent(search)}`, {
                headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' }
            });
            const json = await res.json();
            const tbody = document.getElementById('products-table-body');

            if (!res.ok) {
                tbody.innerHTML = `<tr><td colspan="5" class="text-center py-6 text-rose-500">${json.message || 'Gagal memuat data'}</td></tr>`;
                return;
            }

            const items = Array.isArray(json) ? json : (Array.isArray(json.data) ? json.data : (json.data?.data || []));
            if (items.length === 0) {
                tbody.innerHTML = `<tr><td colspan="5" class="text-center py-6 text-slate-400">Belum ada data produk. Pastikan Category ID & Idol ID tersedia di database.</td></tr>`;
                return;
            }

            tbody.innerHTML = items.map(item => `
                <tr class="border-b hover:bg-slate-50">
                    <td class="py-2.5 px-3 font-mono text-xs text-slate-500">#${item.id}</td>
                    <td class="py-2.5 px-3 font-medium">${item.name}</td>
                    <td class="py-2.5 px-3">Rp ${Number(item.price).toLocaleString('id-ID')}</td>
                    <td class="py-2.5 px-3">${item.stock} pcs</td>
                    <td class="py-2.5 px-3 text-right">
                        <button onclick="deleteProduct(${item.id})" class="text-rose-600 hover:underline text-xs font-semibold">Hapus</button>
                    </td>
                </tr>
            `).join('');
        }

        async function createProduct(e) {
            e.preventDefault();
            const token = localStorage.getItem('api_token');
            const res = await fetch(`${API_BASE}/products`, {
                method: 'POST',
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    name: document.getElementById('prod-name').value,
                    price: Number(document.getElementById('prod-price').value),
                    stock: Number(document.getElementById('prod-stock').value),
                    category_id: Number(document.getElementById('prod-category').value),
                    idol_id: Number(document.getElementById('prod-idol').value)
                })
            });
            const data = await res.json();
            if (res.ok) {
                showAlert('Produk berhasil ditambahkan via POST /api/products!');
                document.getElementById('form-product').reset();
                loadProducts();
            } else {
                const firstErr = data.errors ? Object.values(data.errors)[0][0] : null;
                showAlert(firstErr || data.message || 'Gagal menambah produk.', true);
            }
        }

        async function deleteProduct(id) {
            if (!confirm('Yakin hapus produk ini?')) return;
            const token = localStorage.getItem('api_token');
            const res = await fetch(`${API_BASE}/products/${id}`, {
                method: 'DELETE',
                headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' }
            });
            if (res.ok) {
                showAlert('Produk berhasil dihapus via DELETE /api/products/' + id);
                loadProducts();
            } else {
                showAlert('Gagal menghapus produk.', true);
            }
        }

        checkAuth();
    </script>
</body>
</html>