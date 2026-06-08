// Глобальные функции для всего сайта

async function checkAuth() {
    try {
        const res = await fetch('api/auth.php', { method: 'POST', body: 'action=check' });
        const data = await res.json();
        const navActions = document.querySelector('.nav-actions');
        if (!navActions) return;
        
        if (data.success && data.user) {
            const user = data.user;
            navActions.innerHTML = `
                <a href="cart.html" class="cart-btn" style="position:relative; font-size:22px;">🛒
                    <span id="cart-count" style="position:absolute; top:-8px; right:-12px; background:#e63946; color:white; font-size:10px; width:18px; height:18px; border-radius:50%; display:none; align-items:center; justify-content:center;">0</span>
                </a>
                <div class="user-wrap" style="position:relative;">
                    <div class="user-avatar" style="width:38px; height:38px; border-radius:50%; background:linear-gradient(135deg,#e63946,#c1121f); display:flex; align-items:center; justify-content:center; cursor:pointer;">${user.username.charAt(0).toUpperCase()}</div>
                    <div class="dropdown" style="position:absolute; top:45px; right:0; background:#12121e; border:1px solid #2a2a3a; border-radius:12px; padding:8px; min-width:180px; display:none; z-index:1001;">
                        <a href="profile.html" style="display:block; padding:8px 12px; color:#a0a0b0; text-decoration:none;">👤 Личный кабинет</a>
                        <a href="booking.html" style="display:block; padding:8px 12px; color:#a0a0b0; text-decoration:none;">📅 Мои бронирования</a>
                        ${user.role === 'admin' || user.role === 'moderator' ? '<a href="admin.html" style="display:block; padding:8px 12px; color:#a0a0b0; text-decoration:none;">⚙️ Админ-панель</a>' : ''}
                        <div style="height:1px; background:#2a2a3a; margin:6px 0;"></div>
                        <button onclick="logout()" style="display:block; width:100%; padding:8px 12px; background:none; border:none; color:#a0a0b0; text-align:left; cursor:pointer;">🚪 Выйти</button>
                    </div>
                </div>
            `;
            updateCartCount();
            const avatar = document.querySelector('.user-avatar');
            const dropdown = document.querySelector('.dropdown');
            if (avatar && dropdown) {
                avatar.addEventListener('click', (e) => {
                    e.stopPropagation();
                    dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
                });
                document.addEventListener('click', () => {
                    dropdown.style.display = 'none';
                });
            }
        } else {
            navActions.innerHTML = `<a href="login.html" style="padding:8px 20px; border-radius:8px; background:transparent; color:#a0a0b0; border:1px solid #2a2a3a; text-decoration:none;">Войти</a><a href="register.html" style="padding:8px 20px; border-radius:8px; background:linear-gradient(135deg,#e63946,#c1121f); color:white; text-decoration:none;">Регистрация</a>`;
        }
    } catch(e) { console.error('Auth error:', e); }
}

async function logout() {
    await fetch('api/auth.php', { method: 'POST', body: 'action=logout' });
    showToast('Вы вышли из системы', 'warning');
    setTimeout(() => location.reload(), 1000);
}

function showToast(message, type = 'success') {
    let container = document.querySelector('.toast-container');
    if (!container) {
        container = document.createElement('div');
        container.className = 'toast-container';
        document.body.appendChild(container);
    }
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.innerHTML = `<span>${type === 'success' ? '✓' : (type === 'error' ? '✕' : '⚠')}</span> ${message}`;
    container.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}

async function updateCartCount() {
    try {
        const res = await fetch('api/cart.php', { method: 'POST', body: 'action=get' });
        const data = await res.json();
        const el = document.getElementById('cart-count');
        if (el && data.success && data.cart) {
            const total = data.cart.reduce((s, i) => s + i.quantity, 0);
            el.textContent = total;
            el.style.display = total > 0 ? 'flex' : 'none';
        }
    } catch(e) { console.error(e); }
}

async function addToCart(eventId) {
    try {
        const res = await fetch('api/cart.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `action=add&event_id=${eventId}`
        });
        const data = await res.json();
        showToast(data.message || 'Добавлено в корзину', data.success ? 'success' : 'error');
        if (data.success) updateCartCount();
    } catch(e) { showToast('Ошибка добавления', 'error'); }
}

async function requireAuth() {
    const res = await fetch('api/auth.php', { method: 'POST', body: 'action=check' });
    const data = await res.json();
    if (!data.success) {
        showToast('Войдите в аккаунт', 'error');
        setTimeout(() => location.href = 'login.html', 1200);
        return false;
    }
    return true;
}

document.addEventListener('DOMContentLoaded', () => {
    window.addEventListener('scroll', () => {
        document.querySelector('.navbar')?.classList.toggle('scrolled', window.scrollY > 50);
    });
    const hamburger = document.querySelector('.hamburger');
    if (hamburger) {
        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('active');
            document.querySelector('.nav-menu')?.classList.toggle('show');
        });
    }
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.user-wrap')) {
            document.querySelectorAll('.dropdown').forEach(d => d.style.display = 'none');
        }
    });
    checkAuth();
});