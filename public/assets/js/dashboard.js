(() => {
  'use strict';

  function percent(value) {
    return Number(value || 0).toFixed(1) + '%';
  }

  async function init() {
    try {
      const [summary, monthly] = await Promise.all([
        window.apiFetch('/performance/summary.php'),
        window.apiFetch('/performance/monthly.php'),
      ]);

      document.getElementById('kpi-sales').textContent = percent(summary.sales.growth_pct);
      document.getElementById('kpi-customers').textContent = percent(summary.customers.growth_pct);
      document.getElementById('kpi-profit').textContent = window.BiasharaHubUtils.formatCurrency(summary.profitability);
      document.getElementById('kpi-efficiency').textContent = percent(summary.operational_efficiency.expense_pct);
      document.getElementById('kpi-growth').textContent = percent(summary.overall_growth_index);

      const labels = monthly.items.map(row => {
        const date = new Date(String(row.metric_month).slice(0, 10) + 'T12:00:00');
        return date.toLocaleDateString('en-KE', { month: 'short', year: 'numeric', timeZone: 'Africa/Nairobi' });
      });

      new Chart(document.getElementById('sales-chart'), {
        type: 'line',
        data: { labels, datasets: [{ label: 'Sales (KES)', data: monthly.items.map(row => Number(row.total_sales)), borderColor:'#12734d', backgroundColor:'rgba(18,115,77,.12)', fill:true, tension:.3 }] },
        options: { responsive:true, maintainAspectRatio:false, plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true} } }
      });

      new Chart(document.getElementById('performance-chart'), {
        type: 'bar',
        data: { labels, datasets:[
          { label:'Profitability', data:monthly.items.map(row=>Number(row.profitability)), backgroundColor:'#16895b' },
          { label:'Expenses', data:monthly.items.map(row=>Number(row.total_expenses)), backgroundColor:'#94a3b8' }
        ] },
        options: { responsive:true, maintainAspectRatio:false, scales:{y:{beginAtZero:true} } }
      });
    } catch (error) {
      window.BiasharaHubUtils.showAlert(error.message);
    }
  }

  window.BiasharaHubDashboard = { init };
})();