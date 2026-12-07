(() => {
  'strict';

  const currencyFormatter = new Intl.NumberFormat('en-KE', {
    style: 'currency',
    currency: 'KES',
    maximumFractionDigits: 2,
  });
  const dateFormatter = new Intl.DateTimeFormat('en-KE', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    timeZone: 'Africa/Nairobi',
  });

  window.BiasharaHubUtils = {
    formatCurrency(value) {
      return currencyFormatter.format(Number(value || 0));
    },
    formatDate(value) {
      if (!value) return '';
      const date = value instanceof Date ? value : new Date(String(value).replace(' ', 'T'));
      return Number.isNaN(date.getTime()) ? '' : dateFormatter.format(date);
    },
    escapeHtml(value) {
      const element = document.createElement('span');
      element.textContent = String(value ?? '');
      return element.innerHTML;
    },
    showAlert(message, type = 'error') {
      const alert = document.createElement('div');
      alert.setAttribute('role', 'alert');
      alert.className = type === 'success'
        ? 'mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700'
        : 'mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700';
      alert.textContent = message;
      const target = document.getElementById('page-content') || document.body;
      target.prepend(alert);
      setTimeout(() => alert.remove(), 5000);
    },
  };
})();