// ========== ГЛОБАЛЬНЫЕ ФУНКЦИИ ДЛЯ ВСЕХ СТРАНИЦ ==========

// Показать уведомление
function showToast(message, type = 'success') {
    let container = document.querySelector('.toast-container');
    if (!container) {
        container = document.createElement('div');
        container.className = 'toast-container';
        document.body.appendChild(container);
    }
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.textContent = message;
    container.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}

// Переключение темы (кнопка-иконка)
function initTheme() {
    const saved = localStorage.getItem('theme');
    if (saved === 'light') {
        document.body.classList.add('light-theme');
    }
    updateThemeIcon();
}
function toggleTheme() {
    if (document.body.classList.contains('light-theme')) {
        document.body.classList.remove('light-theme');
        localStorage.setItem('theme', 'dark');
    } else {
        document.body.classList.add('light-theme');
        localStorage.setItem('theme', 'light');
    }
    updateThemeIcon();
}
function updateThemeIcon() {
    const btn = document.getElementById('theme-toggle-btn');
    if (!btn) return;
    btn.textContent = document.body.classList.contains('light-theme') ? '🌙' : '☀️';
}

// Обновить счётчик корзины
async function updateCartCount() {
    try {
        const res = await fetch('api/cart.php', { method: 'POST', body: 'action=get' });
        const data = await res.json();
        const el = document.getElementById('cart-count');
        if (el && data.success && data.cart) {
            const total = data.cart.reduce((s, i) => s + i.quantity, 0);
            el.textContent = total;
            el.style.display = total > 0 ? 'inline-flex' : 'none';
        }
    } catch(e) { console.error(e); }
}

// Добавление в корзину с переходом на cart.html
async function addToCartAndGoToCart(eventId) {
    try {
        const authRes = await fetch('api/auth.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'action=check'
        });
        const authData = await authRes.json();
        if (!authData.success) {
            showToast('Войдите в аккаунт', 'error');
            setTimeout(() => location.href = 'login.html', 1000);
            return;
        }
        const res = await fetch('api/cart.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `action=add&event_id=${eventId}&quantity=1`
        });
        const data = await res.json();
        if (data.success) {
            showToast(data.message, 'success');
            updateCartCount();
            setTimeout(() => location.href = 'cart.html', 1000);
        } else {
            showToast(data.message, 'error');
        }
    } catch(e) { showToast('Ошибка добавления', 'error'); }
}

// Обновление навбара (показывает кнопки входа или имя пользователя)
async function updateNavbar() {
    try {
        const res = await fetch('api/auth.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'action=check'
        });
        const data = await res.json();
        const navActions = document.querySelector('.nav-actions');
        if (!navActions) return;

        if (data.success && data.user) {
            let adminLink = '';
            if (data.user.role === 'admin' || data.user.role === 'moderator') {
                adminLink = '<a href="admin.html" style="display: block; padding: 8px; color: #a0a0b0; text-decoration: none;">⚙️ Админ-панель</a>';
            }
            navActions.innerHTML = `
                <button id="theme-toggle-btn" class="theme-toggle" onclick="toggleTheme()">☀️</button>
                <a href="cart.html" style="color:#a0a0b0; text-decoration:none; margin-right:15px; position:relative;">🛒<span id="cart-count" style="position:absolute; top:-8px; right:-12px; background:#e63946; color:white; font-size:10px; width:18px; height:18px; border-radius:50%; display:none; align-items:center; justify-content:center;">0</span></a>
                <div style="position:relative;">
                    <span style="cursor:pointer; background:#e63946; padding:8px 15px; border-radius:8px; color:white;" onclick="toggleDropdown()">👤 ${data.user.username}</span>
                    <div id="userDropdown" style="display:none; position:absolute; top:40px; right:0; background:#12121e; border:1px solid #2a2a3a; border-radius:8px; padding:8px; min-width:150px; z-index:100;">
                        <a href="profile.html" style="display:block; padding:8px; color:#a0a0b0; text-decoration:none;">Личный кабинет</a>
                        <a href="booking.html" style="display:block; padding:8px; color:#a0a0b0; text-decoration:none;">Мои бронирования</a>
                        ${adminLink}
                        <hr style="margin:5px 0;">
                        <button onclick="logout()" style="width:100%; padding:8px; background:none; border:none; color:#e63946; cursor:pointer;">Выйти</button>
                    </div>
                </div>
            `;
            updateCartCount();
        } else {
            navActions.innerHTML = `
                <button id="theme-toggle-btn" class="theme-toggle" onclick="toggleTheme()">☀️</button>
                <a href="login.html" style="padding:8px 20px; border-radius:8px; background:transparent; color:#a0a0b0; border:1px solid #2a2a3a;">Войти</a>
                <a href="register.html" style="padding:8px 20px; border-radius:8px; background:linear-gradient(135deg,#e63946,#c1121f); color:white;">Регистрация</a>
            `;
        }
        updateThemeIcon();
    } catch(e) { console.error('Navbar error:', e); }
}

function toggleDropdown() {
    const d = document.getElementById('userDropdown');
    if (d) d.style.display = d.style.display === 'block' ? 'none' : 'block';
}

async function logout() {
    await fetch('api/auth.php', { method: 'POST', body: 'action=logout' });
    window.location.href = 'index.html';
}

// Закрытие дропдауна при клике вне
document.addEventListener('click', function(e) {
    if (!e.target.closest('div[style*="position:relative"]')) {
        const d = document.getElementById('userDropdown');
        if (d) d.style.display = 'none';
    }
});

// Инициализация при загрузке страницы
document.addEventListener('DOMContentLoaded', function() {
    initTheme();
    updateNavbar();
});