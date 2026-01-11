// Simple auth + cart for a static site using localStorage

const Storage = {
  getUsers() {
    try { return JSON.parse(localStorage.getItem('users') || '{}'); } catch { return {}; }
  },
  setUsers(users) { localStorage.setItem('users', JSON.stringify(users)); },
  getCurrentUser() { return sessionStorage.getItem('currentUser'); },
  setCurrentUser(username) { sessionStorage.setItem('currentUser', username); },
  clearCurrentUser() { sessionStorage.removeItem('currentUser'); sessionStorage.removeItem('currentRole'); },
  getCurrentRole() { return sessionStorage.getItem('currentRole') || 'user'; },
  setCurrentRole(role) { sessionStorage.setItem('currentRole', role); },
  getCartKey() {
    const user = this.getCurrentUser();
    return user ? `cart_${user}` : 'cart_guest';
  },
  getCart() {
    try { return JSON.parse(localStorage.getItem(this.getCartKey()) || '[]'); } catch { return []; }
  },
  setCart(items) { localStorage.setItem(this.getCartKey(), JSON.stringify(items)); },
  cartCount() { return this.getCart().reduce((n, i) => n + (i.quantity || 0), 0); },
  registerUser(username, email, password) {
    // 注册功能已移至独立的table.php页面
    // 保留此方法以维持向后兼容性
    console.log('Register user function called - registration is now handled externally');
    return false;
  },
  
  // Forum-related methods
  getPosts() {
    try { return JSON.parse(localStorage.getItem('forum_posts') || '[]'); } catch { return []; }
  },
  setPosts(posts) { localStorage.setItem('forum_posts', JSON.stringify(posts)); },
  addPost(post) {
    const posts = this.getPosts();
    const newPost = {
      id: Date.now(),
      ...post,
      createdAt: new Date().toISOString()
    };
    posts.unshift(newPost); // Add to beginning
    this.setPosts(posts);
    return newPost;
  }
};

function ensureDemoAccount() {
  const users = Storage.getUsers();
  if (!users['admin']) {
    users['admin'] = { password: 'admin123', email: 'admin@example.com', first_name: 'Admin', last_name: '', role: 'admin' };
    Storage.setUsers(users);
  }
}

function showError(el, text) {
  if (!el) return;
  el.className = 'error-message';
  el.innerHTML = text;
}

function showSuccess(el, html) {
  if (!el) return;
  el.className = 'success-message';
  el.innerHTML = html;
}

const Backend = {
  enabled: false,
  async detect() {
    const proto = (typeof location !== 'undefined' ? location.protocol : '');
    if (proto !== 'http:' && proto !== 'https:') { this.enabled = false; return; }
    try {
      const r = await fetch('server/api/ping.php', { credentials: 'include' });
      let ok = false;
      const ct = r.headers.get('content-type') || '';
      if (ct.includes('application/json')) {
        const j = await r.json();
        ok = !!(j && (j.ok || j.status === 'ok'));
      }
      this.enabled = ok;
    } catch { this.enabled = false; }
  },
  async register({ username, email, first_name, last_name, password }) {
    // 注册功能已移至独立的table.php页面
    // 保留此方法以维持向后兼容性
    console.log('Register API called - registration is now handled externally');
    throw new Error('Registration is now handled through our secure portal. Please use the registration link instead.');
  },
  async login({ username, password }) {
    // 修改为使用JSON格式发送请求，以适应新的login.php实现
    const r = await fetch('server/api/login.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({ username, password }),
      credentials: 'include'
    });
    const j = await r.json(); 
    if (!r.ok || !j.success) throw new Error(j.message || '登录失败'); 
    return j; // j.user.role 供前端用
  },
  async getForumPosts() {
    const r = await fetch('server/api/forum_posts_list.php', { credentials: 'include' });
    const j = await r.json();
    if (!r.ok) throw new Error(j.error || '获取帖子失败');
    return j.posts || [];
  },
  async createForumPost(title, content) {
    const r = await fetch('server/api/forum_posts_create.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded'
      },
      body: `title=${encodeURIComponent(title)}&content=${encodeURIComponent(content)}`,
      credentials: 'include'
    });
    const j = await r.json();
    if (!r.ok) throw new Error(j.error || '创建帖子失败');
    return j.post;
  },
  async logout() {
    const r = await fetch('server/api/logout.php', { method: 'POST', credentials: 'include' });
    return r.ok;
  },
  async me() {
    const r = await fetch('server/api/me.php', { credentials: 'include' });
    const j = await r.json(); if (!r.ok || j.error) throw new Error(j.error || '未登录'); return j.user;
  },
  async updateProfile({ first_name, last_name, email }) {
    const fd = new FormData(); if (first_name !== undefined) fd.append('first_name', first_name); if (last_name !== undefined) fd.append('last_name', last_name); if (email !== undefined) fd.append('email', email);
    const r = await fetch('server/api/update_profile.php', { method: 'POST', body: fd, credentials: 'include' });
    const j = await r.json(); if (!r.ok || j.error) throw new Error(j.error || '更新失败'); return j;
  },
  // Admin endpoints
  async adminStats() {
    const r = await fetch('server/api/admin_stats.php', { credentials: 'include' });
    const j = await r.json(); if (!r.ok || j.error) throw new Error(j.error || '统计加载失败'); return j;
  },
  async usersList() {
    const r = await fetch('server/api/users_list.php', { credentials: 'include' });
    const j = await r.json(); if (!r.ok || j.error) throw new Error(j.error || '用户列表加载失败'); return j.users;
  },
  async userCreate(payload) {
    const fd = new FormData(); Object.entries(payload).forEach(([k,v])=>fd.append(k, v));
    const r = await fetch('server/api/users_create.php', { method: 'POST', body: fd, credentials: 'include' });
    const j = await r.json(); if (!r.ok || j.error) throw new Error(j.error || '创建失败'); return j;
  },
  async userUpdate(payload) {
    const fd = new FormData(); Object.entries(payload).forEach(([k,v])=>fd.append(k, v));
    const r = await fetch('server/api/users_update.php', { method: 'POST', body: fd, credentials: 'include' });
    const j = await r.json(); if (!r.ok || j.error) throw new Error(j.error || '更新失败'); return j;
  },
  async userDelete(id) {
    const fd = new FormData(); fd.append('id', id);
    const r = await fetch('server/api/users_delete.php', { method: 'POST', body: fd, credentials: 'include' });
    const j = await r.json(); if (!r.ok || j.error) throw new Error(j.error || '删除失败'); return j;
  },
  // Analytics endpoints
  async analyticsSales() {
    const r = await fetch('server/api/analytics_sales.php', { credentials: 'include' });
    const j = await r.json(); if (!r.ok || j.error) throw new Error(j.error || '销售分析加载失败'); return j;
  },
  async analyticsSatisfaction() {
    const r = await fetch('server/api/analytics_satisfaction.php', { credentials: 'include' });
    const j = await r.json(); if (!r.ok || j.error) throw new Error(j.error || '满意度分析加载失败'); return j;
  },
  async analyticsCustomerProfile(username) {
    const fd = new FormData(); fd.append('username', username);
    const r = await fetch('server/api/analytics_customer_profile.php', { method: 'POST', body: fd, credentials: 'include' });
    const j = await r.json(); if (!r.ok || j.error) throw new Error(j.error || '客户画像加载失败'); return j;
  },
  // Inventory & Availability endpoints
  async inventoryOverview(threshold = 5) {
    const url = `server/api/inventory_overview.php?threshold=${encodeURIComponent(threshold)}`;
    const r = await fetch(url, { credentials: 'include' });
    const j = await r.json(); if (!r.ok || j.error) throw new Error(j.error || '库存概览加载失败'); return j;
  },
  async inventoryRestock(productId, quantity, note = '') {
    const fd = new FormData(); fd.append('product_id', productId); fd.append('quantity', quantity); if (note) fd.append('note', note);
    const r = await fetch('server/api/inventory_restock.php', { method: 'POST', body: fd, credentials: 'include' });
    const j = await r.json(); if (!r.ok || j.error) throw new Error(j.error || '补货失败'); return j;
  },
  async inventorySetStatus(productId, status) {
    const fd = new FormData(); fd.append('product_id', productId); fd.append('status', status);
    const r = await fetch('server/api/inventory_set_status.php', { method: 'POST', body: fd, credentials: 'include' });
    const j = await r.json(); if (!r.ok || j.error) throw new Error(j.error || '更新状态失败'); return j;
  },
  // Loyalty & Messaging & Reviews
  async loyaltyMe() {
    const r = await fetch('server/api/loyalty_me.php', { credentials: 'include' });
    const j = await r.json(); if (!r.ok || j.error) throw new Error(j.error || '积分信息加载失败'); return j;
  },
  async loyaltyAdjust(userId, delta) {
    const fd = new FormData(); fd.append('user_id', userId); fd.append('delta', delta);
    const r = await fetch('server/api/loyalty_adjust.php', { method: 'POST', body: fd, credentials: 'include' });
    const j = await r.json(); if (!r.ok || j.error) throw new Error(j.error || '积分调整失败'); return j;
  },
  async segmentsOverview() {
    const r = await fetch('server/api/segments_overview.php', { credentials: 'include' });
    const j = await r.json(); if (!r.ok || j.error) throw new Error(j.error || '分群加载失败'); return j;
  },
  async messagesSend({ title, body, segment }) {
    const fd = new FormData(); fd.append('title', title); fd.append('body', body); fd.append('segment', segment);
    const r = await fetch('server/api/messages_send.php', { method: 'POST', body: fd, credentials: 'include' });
    const j = await r.json(); if (!r.ok || j.error) throw new Error(j.error || '消息发送失败'); return j;
  },
  async messagesList() {
    const r = await fetch('server/api/messages_list.php', { credentials: 'include' });
    const j = await r.json(); if (!r.ok || j.error) throw new Error(j.error || '消息加载失败'); return j.messages;
  },
  async reviewsSubmit({ productId, rating, comment }) {
    const fd = new FormData(); fd.append('product_id', productId); fd.append('rating', rating); if (comment) fd.append('comment', comment);
    const r = await fetch('server/api/reviews_submit.php', { method: 'POST', body: fd, credentials: 'include' });
    const j = await r.json(); if (!r.ok || j.error) throw new Error(j.error || '评价提交失败'); return j;
  },
  async reviewsList(productId) {
    const r = await fetch(`server/api/reviews_list.php?product_id=${encodeURIComponent(productId)}`, { credentials: 'include' });
    const j = await r.json(); if (!r.ok || j.error) throw new Error(j.error || '评价加载失败'); return j.reviews;
  },
  // Reports & Export
  async reportsSales({ start, end }) {
    const qs = new URLSearchParams({ start, end });
    const r = await fetch(`server/api/reports_sales.php?${qs.toString()}`, { credentials: 'include' });
    const j = await r.json(); if (!r.ok || j.error) throw new Error(j.error || '销售报表加载失败'); return j;
  },
  async reportsPopular({ start, end, limit = 10 }) {
    const qs = new URLSearchParams({ start, end, limit: String(limit) });
    const r = await fetch(`server/api/reports_popular_products.php?${qs.toString()}`, { credentials: 'include' });
    const j = await r.json(); if (!r.ok || j.error) throw new Error(j.error || '热门产品报表加载失败'); return j;
  },
  async reportsLoyal({ start, end, limit = 10 }) {
    const qs = new URLSearchParams({ start, end, limit: String(limit) });
    const r = await fetch(`server/api/reports_loyal_customers.php?${qs.toString()}`, { credentials: 'include' });
    const j = await r.json(); if (!r.ok || j.error) throw new Error(j.error || '忠诚客户报表加载失败'); return j;
  },
  exportSalesCSV({ start, end }) { window.open(`server/api/export_sales_csv.php?start=${encodeURIComponent(start)}&end=${encodeURIComponent(end)}`); },
  exportPopularCSV({ start, end, limit = 50 }) { window.open(`server/api/export_popular_products_csv.php?start=${encodeURIComponent(start)}&end=${encodeURIComponent(end)}&limit=${encodeURIComponent(String(limit))}`); },
  exportLoyalCSV({ start, end, limit = 100 }) { window.open(`server/api/export_loyal_customers_csv.php?start=${encodeURIComponent(start)}&end=${encodeURIComponent(end)}&limit=${encodeURIComponent(String(limit))}`); },
  exportSalesAnalyticsCSV() { window.open('server/api/export_sales_analytics_csv.php'); },
  exportSatisfactionAnalyticsCSV() { window.open('server/api/export_satisfaction_analytics_csv.php'); },
  exportCustomerProfileCSV(username) { window.open(`server/api/export_customer_profile_csv.php?username=${encodeURIComponent(username)}`); },
  // Finance
  async financeExpenseAdd({ category, amount, occurred_at, note = '' }) {
    const fd = new FormData(); fd.append('category', category); fd.append('amount', amount); fd.append('occurred_at', occurred_at); if (note) fd.append('note', note);
    const r = await fetch('server/api/finance_expense_add.php', { method: 'POST', body: fd, credentials: 'include' });
    const j = await r.json(); if (!r.ok || j.error) throw new Error(j.error || '新增支出失败'); return j;
  },
  async financeExpenseList({ start, end }) {
    const qs = new URLSearchParams({ start, end });
    const r = await fetch(`server/api/finance_expense_list.php?${qs.toString()}`, { credentials: 'include' });
    const j = await r.json(); if (!r.ok || j.error) throw new Error(j.error || '支出列表加载失败'); return j.expenses;
  },
  async reportsFinancials({ start, end }) {
    const qs = new URLSearchParams({ start, end });
    const r = await fetch(`server/api/reports_financials.php?${qs.toString()}`, { credentials: 'include' });
    const j = await r.json(); if (!r.ok || j.error) throw new Error(j.error || '财务摘要加载失败'); return j;
  },
  exportExpensesCSV({ start, end }) { window.open(`server/api/export_expenses_csv.php?start=${encodeURIComponent(start)}&end=${encodeURIComponent(end)}`); }
};

function updateNav() {
  const navUl = document.querySelector('nav ul');
  if (!navUl) return;
  const existingAuth = navUl.querySelector('.auth-info'); if (existingAuth) existingAuth.remove();
  const existingCart = navUl.querySelector('.cart-link'); if (existingCart) existingCart.remove();
  const existingProfile = navUl.querySelector('.profile-link'); if (existingProfile) existingProfile.remove();
  const existingAdmin = navUl.querySelector('.admin-link'); if (existingAdmin) existingAdmin.remove();

  // 只在没有论坛链接时添加，保留静态添加的论坛链接
  const existingForum = navUl.querySelector('.forum-link');
  if (!existingForum && !navUl.querySelector('a[href="forum.html"]')) {
    const liForum = document.createElement('li');
    liForum.className = 'forum-link';
    const forumA = document.createElement('a');
    forumA.href = 'forum.html';
    forumA.textContent = 'Forum';
    liForum.appendChild(forumA);
    navUl.appendChild(liForum);
  }
  
  // 只在没有关于我们链接时添加，保留静态添加的关于我们链接
  const existingAbout = navUl.querySelector('.about-link');
  if (!existingAbout && !navUl.querySelector('a[href="about.html"]')) {
    const liAbout = document.createElement('li');
    liAbout.className = 'about-link';
    const aboutA = document.createElement('a');
    aboutA.href = 'about.html';
    aboutA.textContent = 'About Us';
    liAbout.appendChild(aboutA);
    navUl.appendChild(liAbout);
  }

  const liCart = document.createElement('li');
  liCart.className = 'cart-link';
  const cartA = document.createElement('a');
  cartA.href = 'cart.html';
  cartA.textContent = `Cart (${Storage.cartCount()})`;
  liCart.appendChild(cartA);
  navUl.appendChild(liCart);

  const user = Storage.getCurrentUser();
  const loginLink = Array.from(navUl.querySelectorAll('a')).find(a => a.getAttribute('href') === 'login.html');
  const registerLink = Array.from(navUl.querySelectorAll('a')).find(a => a.getAttribute('href') === 'https://alan660.infinityfreeapp.com/wordpress/ii/?i=1');
  const role = Storage.getCurrentRole();
  if (user) {
    if (loginLink) loginLink.parentElement.style.display = 'none';
    if (registerLink) registerLink.parentElement.style.display = 'none';
    const liProfile = document.createElement('li');
    liProfile.className = 'profile-link';
    liProfile.innerHTML = `<a href="profile.html">Profile</a>`;
    navUl.appendChild(liProfile);
    if (role === 'admin' || user === 'admin') {
      const liAdmin = document.createElement('li');
      liAdmin.className = 'admin-link';
      liAdmin.innerHTML = `<a href="admin.html">Admin</a>`;
      navUl.appendChild(liAdmin);
    }
    const liAuth = document.createElement('li');
    liAuth.className = 'auth-info';
    liAuth.innerHTML = `Hi, ${user} | <a href="#" id="logout-link">Logout</a>`;
    navUl.appendChild(liAuth);
    const logoutLink = liAuth.querySelector('#logout-link');
    if (logoutLink) logoutLink.addEventListener('click', async (e) => {
      e.preventDefault();
      if (Backend.enabled) await Backend.logout();
      Storage.clearCurrentUser();
      updateNav();
    });
  } else {
    if (loginLink) loginLink.parentElement.style.display = '';
    if (registerLink) registerLink.parentElement.style.display = '';
  }
}

function initRegister() {
    // 注册页面已修改为仅包含跳转到table.php的按钮
    // 不再需要前端注册逻辑
    console.log('Register page initialized with external registration link');
}

function initLogin() {
  // 确保演示账户存在（仅用于管理员账户）
  ensureDemoAccount();
  
  const form = document.getElementById('login-form');
  const msg = document.getElementById('login-message');
  if (!form) return;
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const username = form.username.value.trim();
    const password = form.password.value.trim();
    msg.className = ''; msg.textContent = '';
    try {
      // 管理员账户特殊处理（保留原有逻辑）
      if (username === 'admin') {
        // 尝试后端登录
        if (Backend.enabled) {
          try {
            const res = await Backend.login({ username, password });
            Storage.setCurrentRole(res.user.role || 'admin');
            Storage.setCurrentUser(username);
            showSuccess(msg, '登录成功！<a href="products.html">去购物</a>');
            updateNav();
            return;
          } catch (backendError) {
            console.log('后端登录失败，尝试前端管理员登录:', backendError.message);
          }
        }
        
        // 前端管理员登录验证
        const users = Storage.getUsers();
        const user = users[username];
        if (user && user.password === password) {
          Storage.setCurrentRole('admin');
          Storage.setCurrentUser(username);
          showSuccess(msg, '登录成功！<a href="products.html">去购物</a>');
          updateNav();
          return;
        }
      }
      
      // 普通用户登录 - 优先使用后端登录（新数据库验证）
      if (Backend.enabled) {
        try {
          const res = await Backend.login({ username, password });
          // 使用返回的用户名（first_name + last_name）作为显示名称
          Storage.setCurrentRole(res.user.role || 'user');
          Storage.setCurrentUser(res.user.username);
          showSuccess(msg, '登录成功！<a href="products.html">去购物</a>');
          updateNav();
          return;
        } catch (backendError) {
          console.log('后端登录失败:', backendError.message);
          showError(msg, backendError.message || '登录失败，请检查用户名和密码');
          return;
        }
      }
      
      // 如果后端不可用，提示用户
      showError(msg, '登录服务暂时不可用，请稍后再试。');
    } catch (err) {
      showError(msg, err.message || '登录失败');
    }
  });
}

function initProfile() {
  const form = document.getElementById('profile-form');
  const msg = document.getElementById('profile-message');
  const view = document.getElementById('profile-view');
  const logoutBtn = document.getElementById('logout-btn');
  if (!form) return;
  const username = Storage.getCurrentUser();
  if (!username) { showError(msg, '请先登录'); return; }
  async function load() {
    try {
      let user;
      if (Backend.enabled) {
        user = await Backend.me();
      } else {
        const users = Storage.getUsers();
        const u = users[username];
        user = { username, email: u?.email || '', first_name: u?.first_name || '', last_name: u?.last_name || '' };
      }
      // Loyalty info
      let loyalty = { points: 0, tier: 'Bronze' };
      try { loyalty = await Backend.loyaltyMe(); } catch {}
      view.innerHTML = `<p><strong>用户名：</strong>${user.username}</p><p><strong>邮箱：</strong>${user.email || ''}</p><p><strong>姓名：</strong>${(user.first_name || '') + ' ' + (user.last_name || '').trim() || ''}</p><p><strong>积分：</strong>${loyalty.points || 0}（等级：${loyalty.tier || 'Bronze'}）</p>`;
      form.first_name.value = user.first_name || '';
      form.last_name.value = user.last_name || '';
      form.email.value = user.email || '';
      // Messages
      const messages = await Backend.messagesList();
      const msgList = document.createElement('div');
      msgList.className = 'card';
      msgList.style.marginTop = '0.5rem';
      msgList.innerHTML = '<h4>Messages</h4>' + (messages.map(m => `<p><strong>${m.title}</strong> - ${m.body} <span style="color:#888">(${new Date(m.created_at).toLocaleString()})</span></p>`).join('') || '<p>No messages yet</p>');
      view.appendChild(msgList);
    } catch (err) {
      showError(msg, err.message || '加载资料失败');
    }
  }
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const first_name = form.first_name.value.trim();
    const last_name = form.last_name.value.trim();
    const email = form.email.value.trim();
    try {
      if (Backend.enabled) {
        await Backend.updateProfile({ first_name, last_name, email });
      } else {
        const users = Storage.getUsers();
        if (!users[username]) { showError(msg, '用户不存在'); return; }
        users[username].first_name = first_name;
        users[username].last_name = last_name;
        users[username].email = email;
        Storage.setUsers(users);
      }
      showSuccess(msg, '已保存');
      load();
    } catch (err) {
      showError(msg, err.message || '保存失败');
    }
  });
  if (logoutBtn) logoutBtn.addEventListener('click', async () => {
    if (Backend.enabled) await Backend.logout();
    Storage.clearCurrentUser();
    window.location.href = 'login.html';
  });
  load();
}

function addToCart(item) {
  const cart = Storage.getCart();
  const existing = cart.find(i => i.name === item.name);
  const cap = (n, max) => (typeof max === 'number' ? Math.min(n, max) : n);
  if (existing) {
    existing.quantity = cap(existing.quantity + (item.quantity || 1), item.maxQty);
  } else {
    cart.push({ name: item.name, price: item.price, quantity: cap(item.quantity || 1, item.maxQty) });
  }
  Storage.setCart(cart);
}

function initProducts() {
  const cards = document.querySelectorAll('.product-card');
  if (!cards.length) return;
  cards.forEach((card, index) => {
    const name = card.querySelector('h3')?.textContent?.trim() || 'Unknown';
    const priceText = card.querySelector('.price')?.textContent || '$0';
    const price = parseFloat((priceText.match(/\d+(\.\d+)?/) || ['0'])[0]);
    const invText = card.querySelector('.inventory')?.textContent || 'Stock: 0';
    const max = parseInt((invText.match(/\d+/) || ['0'])[0], 10);
    const form = card.querySelector('form');
    const qtyInput = form?.querySelector('input[name="quantity"]');
    const submitBtn = form?.querySelector('button[type="submit"]');
    if (form) {
      if (max <= 0) { if (qtyInput) { qtyInput.disabled = true; qtyInput.value = 0; } if (submitBtn) { submitBtn.disabled = true; submitBtn.textContent = 'Out of stock'; } }
      else { if (qtyInput) { qtyInput.max = String(max); } }
      form.addEventListener('submit', (e) => {
        e.preventDefault();
        const qty = parseInt(form.quantity.value, 10) || 1;
        addToCart({ name, price, maxQty: max, quantity: qty });
        updateNav();
        const added = document.createElement('div');
        added.className = 'success-message';
        added.textContent = 'Added to cart';
        card.appendChild(added);
        setTimeout(() => added.remove(), 1500);
      });
    }
    // Reviews UI: simple list and submit
    const reviewBox = document.createElement('div');
    reviewBox.className = 'card';
    reviewBox.style.marginTop = '0.5rem';
    const pid = index + 1; // demo mapping: product cards correspond to IDs 1..n
    reviewBox.innerHTML = `
      <h4>Reviews</h4>
      <div id="reviews-${pid}"></div>
      <div class="toolbar">
        <select id="rating-${pid}">
          <option value="5">★★★★★</option>
          <option value="4">★★★★☆</option>
          <option value="3">★★★☆☆</option>
          <option value="2">★★☆☆☆</option>
          <option value="1">★☆☆☆☆</option>
        </select>
        <input type="text" id="comment-${pid}" placeholder="Say something..." style="flex:1;padding:.35rem;border:1px solid #ddd;border-radius:6px;" />
        <button class="btn btn-primary" id="btn-review-${pid}">Submit</button>
      </div>`;
    card.appendChild(reviewBox);
    async function refreshReviews() {
      try {
        const list = await Backend.reviewsList(pid);
        const box = reviewBox.querySelector(`#reviews-${pid}`);
        box.innerHTML = list.map(r => `<p><strong>${r.username}</strong> rated ${r.rating}/5 — ${r.comment || ''} <span style="color:#888">(${new Date(r.created_at).toLocaleString()})</span></p>`).join('') || '<p>No reviews yet</p>';
      } catch {}
    }
    refreshReviews();
    const btnReview = reviewBox.querySelector(`#btn-review-${pid}`);
    if (btnReview) btnReview.addEventListener('click', async () => {
      const rating = parseInt(reviewBox.querySelector(`#rating-${pid}`).value, 10);
      const comment = reviewBox.querySelector(`#comment-${pid}`).value.trim();
      try {
        await Backend.reviewsSubmit({ productId: pid, rating, comment });
        reviewBox.querySelector(`#comment-${pid}`).value = '';
        refreshReviews();
      } catch (err) {
        const box = reviewBox.querySelector(`#reviews-${pid}`);
        showError(box, err.message || '评价提交失败');
      }
    });
  });
}

function renderCart(container) {
  const cart = Storage.getCart();
  if (!cart.length) {
    container.innerHTML = '<p class="error-message">Cart is empty</p>';
    updateNav();
    return;
  }
  let total = 0;
  const list = document.createElement('div');
  cart.forEach((item, idx) => {
    total += item.price * item.quantity;
    const row = document.createElement('div');
    row.className = 'cart-item';
    row.style.display = 'grid';
    row.style.gridTemplateColumns = '1fr 100px 220px 100px';
    row.style.alignItems = 'center';
    row.style.gap = '1rem';
    row.style.padding = '0.5rem 0';
    row.innerHTML = `
      <strong>${item.name}</strong>
      <span>$${item.price.toFixed(2)}</span>
      <span>Quantity:
        <button class="btn btn-secondary" data-action="dec" data-index="${idx}">-</button>
        <span style="margin: 0 8px; display:inline-block; min-width:24px; text-align:center;">${item.quantity}</span>
        <button class="btn btn-secondary" data-action="inc" data-index="${idx}">+</button>
      </span>
      <button class="btn" data-action="remove" data-index="${idx}">Remove</button>
    `;
    list.appendChild(row);
  });
  const footer = document.createElement('div');
  footer.className = 'cart-footer';
  footer.style.display = 'flex';
  footer.style.justifyContent = 'space-between';
  footer.style.alignItems = 'center';
  footer.style.marginTop = '1rem';
  footer.innerHTML = `
    <p><strong>Total: </strong>$${total.toFixed(2)}</p>
    <div>
      <button class="btn" id="clear-cart">Clear Cart</button>
      <button class="btn btn-primary" id="checkout">Checkout</button>
      <a href="products.html" class="btn btn-secondary">Continue Shopping</a>
    </div>
  `;
  container.innerHTML = '';
  container.appendChild(list);
  container.appendChild(footer);
  container.querySelectorAll('button[data-action]').forEach(btn => {
    const idx = parseInt(btn.dataset.index, 10);
    const action = btn.dataset.action;
    btn.addEventListener('click', () => {
      const cart = Storage.getCart();
      if (action === 'inc') cart[idx].quantity += 1;
      if (action === 'dec') cart[idx].quantity = Math.max(1, cart[idx].quantity - 1);
      if (action === 'remove') cart.splice(idx, 1);
      Storage.setCart(cart);
      updateNav();
      renderCart(container);
    });
  });
  const clearBtn = document.getElementById('clear-cart');
  const checkoutBtn = document.getElementById('checkout');
  if (clearBtn) clearBtn.addEventListener('click', () => {
    Storage.setCart([]);
    updateNav();
    renderCart(container);
  });
  if (checkoutBtn) checkoutBtn.addEventListener('click', () => {
    alert('Order placed successfully! Thank you for your purchase.');
    Storage.setCart([]);
    updateNav();
    renderCart(container);
  });
}

function initCart() {
  const container = document.getElementById('cart-container');
  if (!container) return;
  renderCart(container);
}

// Food Classifier Feature
function initFoodClassifier() {
    const uploadBtn = document.getElementById('upload-btn');
    const imageUpload = document.getElementById('image-upload');
    const classifyBtn = document.getElementById('classify-btn');
    const previewImg = document.getElementById('preview-img');
    const imagePreview = document.getElementById('image-preview');
    const resultDiv = document.getElementById('classification-result');
    
    if (!uploadBtn) return;
    
    let model = null;
    
    // Load model
    async function loadModel() {
        try {
            resultDiv.innerHTML = '<p>Loading recognition model...</p>';
            model = await mobilenet.load();
            console.log('Model loaded successfully');
            resultDiv.innerHTML = '<p class="success-message">Model loaded successfully! Please upload an image to start recognition.</p>';
        } catch (error) {
            console.error('Model loading failed:', error);
            showError(resultDiv, 'Model loading failed, please refresh the page and try again');
        }
    }
    
    // Load model on initialization
    loadModel();
    
    uploadBtn.addEventListener('click', () => {
        imageUpload.click();
    });
    
    imageUpload.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = (e) => {
                previewImg.src = e.target.result;
                imagePreview.style.display = 'block';
                classifyBtn.style.display = 'inline-block';
                resultDiv.innerHTML = '<p>Image uploaded, click "Identify Snack" to start analysis.</p>';
            };
            reader.readAsDataURL(file);
        }
    });
    
    classifyBtn.addEventListener('click', async () => {
        if (!model) {
            showError(resultDiv, 'Model not loaded yet, please try again later');
            return;
        }
        
        if (!previewImg.src) {
            showError(resultDiv, 'Please select an image first');
            return;
        }
        
        try {
            // Show loading
            resultDiv.innerHTML = '<p>Identifying...</p>';
            
            // Use MobileNet for prediction
            const predictions = await model.classify(previewImg);
            
            // Display results
            let html = '<div class="success-message"><h4>Recognition Results:</h4><ul>';
            predictions.forEach(prediction => {
                html += `<li>${prediction.className} - Confidence: ${(prediction.probability * 100).toFixed(2)}%</li>`;
            });
            html += '</ul></div>';
            
            // Add product recommendations
            const topPrediction = predictions[0].className.toLowerCase();
            if (['popcorn', 'pretzel', 'cookie', 'chocolate', 'donut', 'cake', 'ice cream'].includes(topPrediction)) {
                html += '<div class="success-message" style="margin-top: 1rem;">';
                html += '<p>💡 You might like our related snacks:</p>';
                
                if (topPrediction === 'popcorn') {
                    html += '<p>🍿 <a href="products.html?category=Puffed">Low Salt Popcorn</a> - Healthy and delicious!</p>';
                } else if (['cookie', 'chocolate', 'donut', 'cake', 'ice cream'].includes(topPrediction)) {
                    html += '<p>🍬 <a href="products.html?category=Candy">Handmade Candies and Chocolates</a> - Satisfy your sweet tooth!</p>';
                }
                
                html += '</div>';
            } else if (['apple', 'banana', 'orange', 'strawberry', 'grape', 'pear', 'peach'].includes(topPrediction)) {
                html += '<div class="success-message" style="margin-top: 1rem;">';
                html += '<p>💡 You might like our related snacks:</p>';
                html += '<p>🍎 <a href="products.html?category=Fruits">Natural Dried Fruits</a> - Preserving the original fruit flavor!</p>';
                html += '</div>';
            } else if (['nut'].includes(topPrediction)) {
                html += '<div class="success-message" style="margin-top: 1rem;">';
                html += '<p>💡 You might like our related snacks:</p>';
                html += '<p>🌰 <a href="products.html?category=Nuts">Premium Mixed Nuts</a> - Rich in nutrients!</p>';
                html += '</div>';
            }
            
            resultDiv.innerHTML = html;
            
        } catch (error) {
            console.error('Recognition failed:', error);
            showError(resultDiv, 'Recognition failed, please try a different image');
        }
    });
}

function initAdmin() {
  const root = document.getElementById('admin-root');
  if (!root) return;
  const msg = document.getElementById('admin-message');
  const role = Storage.getCurrentRole();
  const user = Storage.getCurrentUser();
  if (!user) { showError(msg, '请先登录'); return; }
  if (!(role === 'admin' || user === 'admin')) { showError(msg, '需要管理员权限'); return; }
  (async () => {
    try {
      const s = await Backend.adminStats();
      const $ = (id) => document.getElementById(id);
      if ($('stat-users-total')) $('stat-users-total').textContent = s.users.total;
      if ($('stat-users-active')) $('stat-users-active').textContent = s.users.active;
      if ($('stat-users-disabled')) $('stat-users-disabled').textContent = s.users.disabled;
      if ($('stat-products-active')) $('stat-products-active').textContent = s.products.active;
      if ($('stat-products-inactive')) $('stat-products-inactive').textContent = s.products.inactive;
      if ($('stat-revenue')) $('stat-revenue').textContent = `$${(s.orders.revenue||0).toFixed(2)}`;
    } catch (err) { showError(msg, err.message || '统计加载失败'); }
  })();
  (async () => {
    try {
      const sales = await Backend.analyticsSales();
      const sat = await Backend.analyticsSatisfaction();
      const charts = window.__charts || (window.__charts = {});
      const mCtx = document.getElementById('chart-monthly-revenue');
      if (mCtx && window.Chart) {
        const labels = (sales.monthly||[]).map(r => r.ym);
        const revenue = (sales.monthly||[]).map(r => Number(r.revenue||0));
        charts.monthlyRevenue && charts.monthlyRevenue.destroy?.();
        charts.monthlyRevenue = new Chart(mCtx, { type: 'bar', data: { labels, datasets: [{ label: 'Revenue', data: revenue, backgroundColor: '#3bb27388', borderColor: '#3bb273', borderWidth: 1 }] }, options: { responsive: true, scales: { y: { beginAtZero: true } } } });
      }
      const wCtx = document.getElementById('chart-weekly-orders');
      if (wCtx && window.Chart) {
        const labels = (sales.weekly||[]).map(r => r.label || r.yw);
        const orders = (sales.weekly||[]).map(r => Number(r.orders||0));
        charts.weeklyOrders && charts.weeklyOrders.destroy?.();
        charts.weeklyOrders = new Chart(wCtx, { type: 'line', data: { labels, datasets: [{ label: 'Orders', data: orders, borderColor: '#2b7a0b', backgroundColor: '#2b7a0b22', tension: 0.3 }] }, options: { responsive: true, scales: { y: { beginAtZero: true } } } });
      }
      const sCtx = document.getElementById('chart-satisfaction');
      if (sCtx && window.Chart) {
        const labels = (sat.distribution||[]).map(r => String(r.rating));
        const counts = (sat.distribution||[]).map(r => Number(r.count||0));
        charts.satisfaction && charts.satisfaction.destroy?.();
        charts.satisfaction = new Chart(sCtx, { type: 'bar', data: { labels, datasets: [{ label: 'Responses', data: counts, backgroundColor: '#86c5a388', borderColor: '#86c5a3' }] }, options: { responsive: true, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } } });
      }
      showSuccess(msg, '已加载分析数据');
    } catch (err) { showError(msg, err.message || '分析数据加载失败'); }
  })();
  const btn = document.getElementById('btn-load-profile');
  const input = document.getElementById('profile-username');
  const container = document.getElementById('customer-profile');
  if (btn && input && container) {
    btn.addEventListener('click', async () => {
      const name = input.value.trim();
      if (!name) { showError(container, '请输入用户名'); return; }
      try {
        const prof = await Backend.analyticsCustomerProfile(name);
        const u = prof.user || {}; const o = prof.orders || {}; const top = prof.top_products || [];
        container.className = '';
        container.innerHTML = `<div class="success-message"><p><strong>用户名：</strong>${u.username || name}</p><p><strong>邮箱：</strong>${u.email || '-'}</p><p><strong>下单数：</strong>${o.orders_count || 0}</p><p><strong>总消费：</strong>$${Number(o.total_spent||0).toFixed(2)}</p><p><strong>平均订单额：</strong>$${Number(o.avg_order_amount||0).toFixed(2)}</p><p><strong>最近下单：</strong>${o.last_order || '-'}</p><p><strong>偏好品类：</strong>${prof.favorite_category || '-'}</p><div><strong>Top 5 产品：</strong><ul style="margin:.5rem 0;">${top.map(t => `<li>${t.product} × ${t.qty}</li>`).join('') || '<li>-</li>'}</ul></div></div>`;
        // 启用导出按钮
        if (btnExportCustomerProfile) {
          btnExportCustomerProfile.disabled = false;
        }
      } catch (err) { showError(container, err.message || '客户画像加载失败'); }
    });
  }
  // Inventory & Availability UI
  const invThreshold = document.getElementById('inv-threshold');
  const invRefresh = document.getElementById('btn-inv-refresh');
  const invCounts = document.getElementById('inv-counts');
  const invTbody = document.getElementById('inv-low-tbody');
  async function loadInventory() {
    if (!invCounts || !invTbody) return;
    const t = parseInt(invThreshold?.value || '5', 10) || 5;
    try {
      const inv = await Backend.inventoryOverview(t);
      const c = inv.counts || {};
      invCounts.textContent = `Active: ${c.active_count||0} | Inactive: ${c.inactive_count||0} | Low (≤ ${inv.threshold}): ${c.low_stock_count||0} | Out: ${c.out_of_stock_count||0}`;
      invTbody.innerHTML = (inv.low_stock || []).map(r => {
        const pid = r.id;
        return `<tr>
          <td>${pid}</td>
          <td>${r.name}</td>
          <td>${r.category}</td>
          <td><strong>${r.stock}</strong></td>
          <td>${r.status}</td>
          <td>
            <input type="number" min="1" value="10" style="width:70px" data-qty-for="${pid}">
            <button class="btn btn-primary" data-action="restock-plus" data-id="${pid}">+ Restock</button>
            <button class="btn" data-action="restock-minus" data-id="${pid}">- Adjust</button>
            <button class="btn btn-secondary" data-action="set-active" data-id="${pid}">Set Active</button>
            <button class="btn btn-secondary" data-action="set-inactive" data-id="${pid}">Set Inactive</button>
          </td>
        </tr>`;
      }).join('');
    } catch (err) { showError(msg, err.message || '库存加载失败'); }
  }
  if (invRefresh) invRefresh.addEventListener('click', loadInventory);
  loadInventory();
  if (invTbody) invTbody.addEventListener('click', async (e) => {
    const target = e.target;
    if (!(target instanceof HTMLElement)) return;
    const act = target.getAttribute('data-action');
    const pid = parseInt(target.getAttribute('data-id')||'0', 10);
    if (!act || !pid) return;
    try {
      if (act === 'restock-plus' || act === 'restock-minus') {
        const qtyInput = invTbody.querySelector(`input[data-qty-for="${pid}"]`);
        const qty = parseInt(qtyInput?.value || '0', 10);
        if (!qty || qty <= 0) { showError(msg, '请输入有效数量'); return; }
        const delta = act === 'restock-minus' ? -qty : qty;
        await Backend.inventoryRestock(pid, delta, act === 'restock-minus' ? 'Manual decrease' : 'Restock');
        showSuccess(msg, '库存已更新');
        loadInventory();
      }
      if (act === 'set-active' || act === 'set-inactive') {
        const status = act === 'set-active' ? 'active' : 'inactive';
        await Backend.inventorySetStatus(pid, status);
        showSuccess(msg, '状态已更新');
        loadInventory();
      }
    } catch (err) { showError(msg, err.message || '操作失败'); }
  });

  // Reports & Export UI
  const repStart = document.getElementById('rep-start');
  const repEnd = document.getElementById('rep-end');
  const repTopn = document.getElementById('rep-topn');
  const repSalesSummary = document.getElementById('rep-sales-summary');
  const repSalesTbody = document.getElementById('rep-sales-tbody');
  const repPopularTbody = document.getElementById('rep-popular-tbody');
  const repLoyalTbody = document.getElementById('rep-loyal-tbody');
  const btnLoadSales = document.getElementById('btn-load-sales');
  const btnExportSales = document.getElementById('btn-export-sales');
  const btnLoadPopular = document.getElementById('btn-load-popular');
  const btnExportPopular = document.getElementById('btn-export-popular');
  const btnLoadLoyal = document.getElementById('btn-load-loyal');
  const btnExportLoyal = document.getElementById('btn-export-loyal');
  
  // Analytics Export Buttons
  const btnExportSalesAnalytics = document.getElementById('btn-export-sales-analytics');
  const btnExportSatisfactionAnalytics = document.getElementById('btn-export-satisfaction-analytics');
  const btnExportCustomerProfile = document.getElementById('btn-export-customer-profile');
  const profileUsername = document.getElementById('profile-username');

  if (repStart && repEnd) {
    const today = new Date(); const endStr = today.toISOString().slice(0,10);
    const startStr = new Date(today.getTime() - 30*86400000).toISOString().slice(0,10);
    repStart.value = repStart.value || startStr;
    repEnd.value = repEnd.value || endStr;
  }

  async function loadSales() {
    if (!repSalesTbody || !repSalesSummary) return;
    try {
      const data = await Backend.reportsSales({ start: repStart.value, end: repEnd.value });
      const sum = data.summary || { orders:0, revenue:0, avg_order:0 };
      const statuses = (data.status_counts||[]).map(s => `${s.status}: ${s.count}`).join(' | ');
      repSalesSummary.innerHTML = `<div class="success-message"><p><strong>Orders:</strong> ${sum.orders} | <strong>Revenue:</strong> $${Number(sum.revenue||0).toFixed(2)} | <strong>Avg:</strong> $${Number(sum.avg_order||0).toFixed(2)}</p><p>${statuses}</p></div>`;
      repSalesTbody.innerHTML = (data.daily||[]).map(d => `<tr><td>${d.day}</td><td>${d.orders}</td><td>$${Number(d.revenue||0).toFixed(2)}</td></tr>`).join('') || '<tr><td colspan="3">No data</td></tr>';
      showSuccess(msg, '销售报表已加载');
    } catch (err) { showError(msg, err.message || '销售报表加载失败'); }
  }

  async function loadPopular() {
    if (!repPopularTbody) return;
    try {
      const limit = parseInt(repTopn?.value || '10', 10) || 10;
      const data = await Backend.reportsPopular({ start: repStart.value, end: repEnd.value, limit });
      repPopularTbody.innerHTML = (data.items||[]).map(r => `<tr><td>${r.product_id}</td><td>${r.name}</td><td>${r.qty_sold}</td><td>$${Number(r.revenue||0).toFixed(2)}</td></tr>`).join('') || '<tr><td colspan="4">No data</td></tr>';
      showSuccess(msg, '热门产品已加载');
    } catch (err) { showError(msg, err.message || '热门产品加载失败'); }
  }

  async function loadLoyal() {
    if (!repLoyalTbody) return;
    try {
      const limit = parseInt(repTopn?.value || '10', 10) || 10;
      const data = await Backend.reportsLoyal({ start: repStart.value, end: repEnd.value, limit });
      repLoyalTbody.innerHTML = (data.customers||[]).map(c => `<tr><td>${c.username}</td><td>${c.email||''}</td><td>${c.orders_count||0}</td><td>$${Number(c.total_spent||0).toFixed(2)}</td><td>${c.points||0}</td><td>${c.tier||'Bronze'}</td><td>${c.last_order||'-'}</td></tr>`).join('') || '<tr><td colspan="7">No data</td></tr>';
      showSuccess(msg, '忠诚客户已加载');
    } catch (err) { showError(msg, err.message || '忠诚客户加载失败'); }
  }

  if (btnLoadSales) btnLoadSales.addEventListener('click', loadSales);
  if (btnLoadPopular) btnLoadPopular.addEventListener('click', loadPopular);
  if (btnLoadLoyal) btnLoadLoyal.addEventListener('click', loadLoyal);
  if (btnExportSales) btnExportSales.addEventListener('click', () => Backend.exportSalesCSV({ start: repStart.value, end: repEnd.value }));
  if (btnExportPopular) btnExportPopular.addEventListener('click', () => Backend.exportPopularCSV({ start: repStart.value, end: repEnd.value, limit: parseInt(repTopn?.value || '50', 10) || 50 }));
  if (btnExportLoyal) btnExportLoyal.addEventListener('click', () => Backend.exportLoyalCSV({ start: repStart.value, end: repEnd.value, limit: parseInt(repTopn?.value || '100', 10) || 100 }));
  
  // Analytics Export Button Events
  if (btnExportSalesAnalytics) btnExportSalesAnalytics.addEventListener('click', () => Backend.exportSalesAnalyticsCSV());
  if (btnExportSatisfactionAnalytics) btnExportSatisfactionAnalytics.addEventListener('click', () => Backend.exportSatisfactionAnalyticsCSV());
  if (btnExportCustomerProfile) {
    btnExportCustomerProfile.addEventListener('click', () => {
      if (profileUsername && profileUsername.value) {
        Backend.exportCustomerProfileCSV(profileUsername.value);
      } else {
        showError('请先输入用户名并加载用户信息', '');
      }
    });
  }

  // Financials UI
  const finStart = document.getElementById('fin-start');
  const finEnd = document.getElementById('fin-end');
  const finCategory = document.getElementById('fin-category');
  const finAmount = document.getElementById('fin-amount');
  const finOccurred = document.getElementById('fin-occurred');
  const finNote = document.getElementById('fin-note');
  const finSummary = document.getElementById('fin-summary');
  const finExpensesTbody = document.getElementById('fin-expenses-tbody');
  const btnAddExpense = document.getElementById('btn-add-expense');
  const btnLoadFinancials = document.getElementById('btn-load-financials');
  const btnExportExpenses = document.getElementById('btn-export-expenses');

  if (finStart && finEnd) {
    const today = new Date(); const endStr = today.toISOString().slice(0,10);
    const startStr = new Date(today.getTime() - 30*86400000).toISOString().slice(0,10);
    finStart.value = finStart.value || startStr;
    finEnd.value = finEnd.value || endStr;
  }
  if (finOccurred) { finOccurred.value = finOccurred.value || (new Date().toISOString().slice(0,10)); }

  async function loadFinancials() {
    if (!finSummary || !finExpensesTbody) return;
    try {
      const data = await Backend.reportsFinancials({ start: finStart.value, end: finEnd.value });
      finSummary.innerHTML = `<div class="success-message"><p><strong>Revenue:</strong> $${Number(data.revenue||0).toFixed(2)} | <strong>Expenses:</strong> $${Number(data.expenses||0).toFixed(2)} | <strong>Net Profit:</strong> $${Number(data.net_profit||0).toFixed(2)}</p></div>`;
      const list = await Backend.financeExpenseList({ start: finStart.value, end: finEnd.value });
      finExpensesTbody.innerHTML = (list||[]).map(e => `<tr><td>${e.id}</td><td>${e.category}</td><td>$${Number(e.amount||0).toFixed(2)}</td><td>${e.occurred_at}</td><td>${e.note||''}</td></tr>`).join('') || '<tr><td colspan="5">No expenses</td></tr>';
      showSuccess(msg, '财务摘要已加载');
    } catch (err) { showError(msg, err.message || '财务摘要加载失败'); }
  }

  async function addExpense() {
    if (!finCategory || !finAmount || !finOccurred) return;
    const category = finCategory.value.trim();
    const amount = parseFloat(finAmount.value || '0');
    const occurred_at = finOccurred.value || '';
    const note = finNote?.value?.trim() || '';
    if (!category) { showError(msg, '请输入类别'); return; }
    if (!amount || amount <= 0) { showError(msg, '请输入有效金额'); return; }
    if (!occurred_at) { showError(msg, '请选择日期'); return; }
    try {
      await Backend.financeExpenseAdd({ category, amount, occurred_at, note });
      showSuccess(msg, '支出已记录');
      finCategory.value = ''; finAmount.value = ''; finNote && (finNote.value = '');
      loadFinancials();
    } catch (err) { showError(msg, err.message || '新增支出失败'); }
  }

  if (btnLoadFinancials) btnLoadFinancials.addEventListener('click', loadFinancials);
  if (btnAddExpense) btnAddExpense.addEventListener('click', addExpense);
  if (btnExportExpenses) btnExportExpenses.addEventListener('click', () => Backend.exportExpensesCSV({ start: finStart.value, end: finEnd.value }));
}

// Forum functionality
async function initForum() {
  const postFormContainer = document.getElementById('post-form-container');
  const postForm = document.getElementById('post-form');
  const postsContainer = document.getElementById('posts-container');
  
  // Check if we're on the forum page
  if (!postFormContainer || !postsContainer) return;
  
  const currentUser = Storage.getCurrentUser();
  
  // If user is not logged in, hide the post form and show login prompt
  if (!currentUser) {
    postFormContainer.innerHTML = `
      <div class="login-prompt">
        <h2>Welcome to the Forum</h2>
        <p>Please <a href="login.html">login</a> or <a href="https://alan660.infinityfreeapp.com/wordpress/ii/?i=1">register</a> to create posts.</p>
      </div>
    `;
    // Load posts for non-logged-in users too
    await loadPosts();
    return;
  }
  
  // Load existing posts
  await loadPosts();
  
  // Handle post submission
  if (postForm && currentUser) {
    postForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      
      const title = document.getElementById('post-title').value.trim();
      const content = document.getElementById('post-content').value.trim();
      
      if (title && content) {
        try {
          // Save post to database using API
          await Backend.createForumPost(title, content);
          
          // Clear form
          postForm.reset();
          
          // Reload posts
          await loadPosts();
        } catch (error) {
          alert('发布帖子失败: ' + error.message);
        }
      }
    });
  }
  
  async function loadPosts() {
    try {
      // Show loading state
      postsContainer.innerHTML = '<div class="loading">加载帖子中...</div>';
      
      // Get posts from database using API
      const posts = await Backend.getForumPosts();
      
      if (posts.length === 0) {
        postsContainer.innerHTML = '<div class="no-posts">No posts yet. Be the first to post!</div>';
        return;
      }
      
      // Display posts
      postsContainer.innerHTML = posts.map(post => `
        <div class="post-item">
          <div class="post-header">
            <h3 class="post-title">${escapeHtml(post.title)}</h3>
            <div class="post-meta">
              <span>by ${escapeHtml(post.author)}</span> | 
              <span>${formatDate(post.created_at)}</span>
            </div>
          </div>
          <div class="post-content">${escapeHtml(post.content)}</div>
        </div>
      `).join('');
    } catch (error) {
      postsContainer.innerHTML = '<div class="error">加载帖子失败: ' + error.message + '</div>';
    }
  }
  
  // Helper function to escape HTML
  function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
  }
  
  // Helper function to format date
  function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleString('en-US', {
      year: 'numeric',
      month: 'short',
      day: 'numeric',
      hour: '2-digit',
      minute: '2-digit'
    });
  }
}

document.addEventListener('DOMContentLoaded', async () => {
    ensureDemoAccount();
    await Backend.detect();
    updateNav();
    initRegister();
    initLogin();
    initProducts();
    initCart();
    initFoodClassifier(); // Add food classifier initialization
    initAdmin();
    await initForum(); // Add forum initialization (async)
});