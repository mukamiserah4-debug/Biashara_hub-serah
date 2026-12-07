(() => {
  'strict';

  const fileName = window.location.pathname.split('/').pop() || 'dashboard.html';
  const items = [
    ['dashboard.html', 'Dashboard', 'M3 3h18v18H3V3zm4 14h3V8H7v9zm5 0h3v-6h-3v6zm5 0h3V5h-3v12z'],
    ['marketing.html', 'Marketing', 'M21 11V5l-9 4-9-4v6l9 4 9-4zm-9 6l-9-4v5l9 4 9-4v-5l-9 4z'],
    ['payments.html', 'Payments', 'M3 5h18v14H3V5zm2 4h14V7H5v2zm0 4h5v2H5v-2zm8 0h6v2h-6v-2z'],
    ['communication.html', 'Communication', 'M3 5h18v14H3V5zm2 3l7 5 7-5H5zm0 2v7h14v-7l-7 5-7-5z'],
    ['records/sales.html', 'Sales', 'M5 3h14v18H5V3zm3 4v2h8V7H8zm0 5v2h8v-2H8zm0 5v1h5v-1H8z'],
    ['records/inventory.html', 'Inventory', 'M3 7l9-4 9 4-9 4-9-4zm2 2l7 3v8l-7-3V9zm16 0l-7 3v8l7-3V9z'],
    ['records/customers.html', 'Customers', 'M12 12a4 4 0 100-8 4 4 0 000 8zm-7 8a7 7 0 0114 0H5z'],
    ['records/suppliers.html', 'Suppliers', 'M3 5h18v14H3V5zm3 3h12v8H6V8zm3-5h6v3H9V3z'],
    ['records/expenses.html', 'Expenses', 'M5 3h14v18H5V3zm3 4h8v2H8V7zm0 4h8v2H8v-2zm0 4h5v2H8v-2z'],
    ['reports.html', 'Reports', 'M5 3h14v18H5V3zm3 3v12h8V6H8zm2 2h4v2h-4V8zm0 4h4v2h-4v-2zm0 4h4v1h-4v-1z'],
    ['users.html', 'Users', 'M16 11a4 4 0 10-8 0 4 4 0 008 0zM4 20a8 8 0 0116 0H4z'],
  ];

  function appLink(path) {
    return window.BiasharaHub.appRoot + '/public/' + path;
  }

  function isActive(path) {
    if (path === 'dashboard.html') return fileName === 'dashboard.html';
    return window.location.pathname.endsWith('/' + path);
  }

  function renderLayout(profile) {
    const user = profile.user;
    const business = profile.business;
    const isAdmin = ['admin', 'owner'].includes(user.role);

    const nav = items
      .filter(([path]) => path !== 'users.html' || isAdmin)
      .map(([path, label, icon]) => `
        <a href="${appLink(path)}"
           class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition
           ${isActive(path) ? 'bg-hub-100 text-hub-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'}">
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="${icon}"></path></svg>
          <span>${label}</span>
        </a>`).join('');

    document.body.classList.add('bg-slate-50');
    document.body.insertAdjacentHTML('afterbegin', `
      <div class="min-h-screen lg:flex">
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-64 -translate-x-full border-r border-slate-200 bg-white p-4 transition-transform lg:translate-x-0">
          <div class="flex h-16 items-center gap-3 px-2">
            <div class="grid h-10 w-10 place-items-center rounded-xl bg-hub-600 text-lg font-bold text-white">B</div>
            <div class="min-w-0">
              <p class="truncate font-bold text-slate-900">BiasharaHub</p>
              <p class="truncate text-xs text-slate-500">${business.name}</p>
            </div>
          </div>
          <nav class="mt-4 space-y-1">${nav}</nav>
        </aside>
        <div id="sidebar-overlay" class="fixed inset-0 z-30 hidden bg-slate-900/40 lg:hidden"></div>
        <div class="min-w-0 flex-1 lg:ml-64">
          <header class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-slate-200 bg-white px-4 sm:px-6">
            <div class="flex items-center gap-3">
              <button id="menu-button" type="button" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden" aria-label="Open menu">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
              </button>
              <div>
                <p class="text-sm font-semibold text-slate-900">${business.name}</p>
                <p class="text-xs text-slate-500">${user.name} · ${user.role}</p>
              </div>
            </div>
            <button id="logout-button" type="button" class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Logout</button>
          </header>
          <main id="page-content" class="p-4 sm:p-6"></main>
        </div>
      </div>
    `);

    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    const closeMenu = () => {
      sidebar.classList.add('-translate-x-full');
      overlay.classList.add('hidden');
    };
    document.getElementById('menu-button').addEventListener('click', () => {
      sidebar.classList.remove('-translate-x-full');
      overlay.classList.remove('hidden');
    });
    overlay.addEventListener('click', closeMenu);
    document.getElementById('logout-button').addEventListener('click', () => window.BiasharaHubAuth.logout());

    const content = document.querySelector('[data-page-content]');
    const target = document.getElementById('page-content');
    if (content) {
      target.appendChild(content);
      content.classList.remove('hidden');
    }
  }

  window.BiasharaHubLayout = { renderLayout };
})();