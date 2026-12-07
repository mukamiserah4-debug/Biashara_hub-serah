(() => {
  'use strict';

  async function load() {
    try {
      const data = await window.apiFetch('/marketing/list.php');
      const summary = data.summary || {};
      const cards = [
        ['Budget', window.BiasharaHubUtils.formatCurrency(summary.budget || 0)],
        ['Reach', Number(summary.reach || 0).toLocaleString('en-KE')],
        ['Leads', Number(summary.leads || 0).toLocaleString('en-KE')],
        ['Revenue', window.BiasharaHubUtils.formatCurrency(summary.revenue || 0)],
      ];
      document.getElementById('campaign-summary').innerHTML = cards
        .map(([label, value]) => `<article class="card-shadow rounded-xl border border-slate-200 bg-white p-5"><p class="text-sm text-slate-500">${label}</p><p class="mt-2 text-2xl font-bold">${value}</p></article>`)
        .join('');

      document.getElementById('campaign-body').innerHTML = data.items.map(campaign => `
        <tr class="border-t border-slate-100">
          <td class="px-4 py-3 font-medium">${window.BiasharaHubUtils.escapeHtml(campaign.name)}</td>
          <td class="px-4 py-3">${window.BiasharaHubUtils.escapeHtml(campaign.platform)}</td>
          <td class="px-4 py-3">${window.BiasharaHubUtils.formatCurrency(campaign.budget)}</td>
          <td class="px-4 py-3">${Number(campaign.reach_count).toLocaleString('en-KE')}</td>
          <td class="px-4 py-3">${Number(campaign.leads_count).toLocaleString('en-KE')}</td>
          <td class="px-4 py-3">${window.BiasharaHubUtils.escapeHtml(campaign.status)}</td>
          <td class="px-4 py-3"><button data-campaign-delete="${campaign.id}" type="button" class="text-sm font-semibold text-red-600">Delete</button></td>
        </tr>`).join('') || '<tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">No campaigns found</td></tr>';

      document.querySelectorAll('[data-campaign-delete]').forEach(button => {
        button.addEventListener('click', async () => {
          if (!confirm('Delete campaign?')) return;
          try {
            await window.apiFetch('/marketing/delete.php', {
              method: 'POST',
              body: { id: Number(button.dataset.campaignDelete) },
            });
            await load();
          } catch (error) {
            window.BiasharaHubUtils.showAlert(error.message);
          }
        });
      });
    } catch (error) {
      window.BiasharaHubUtils.showAlert(error.message);
    }
  }

  function openCampaignForm() {
    document.getElementById('campaign-modal')?.remove();
    document.body.insertAdjacentHTML('beforeend', `
      <div id="campaign-modal" class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-slate-900/40 p-3 sm:items-center sm:p-4">
        <form id="campaign-form" class="my-auto flex max-h-[calc(100vh-1.5rem)] max-h-[calc(100dvh-1.5rem)] w-full max-w-xl flex-col overflow-hidden rounded-xl bg-white p-5 shadow-xl sm:p-6">
          <div class="flex shrink-0 items-center justify-between">
            <h2 class="text-lg font-bold">Add campaign</h2>
            <button type="button" id="campaign-close" class="text-2xl text-slate-400" aria-label="Close">&times;</button>
          </div>
          <div id="campaign-form-error" class="mt-4 hidden shrink-0 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700" role="alert"></div>
          <div class="mt-5 grid min-h-0 flex-1 gap-4 overflow-y-auto pr-1 sm:grid-cols-2">
            <label class="text-sm font-semibold">Campaign name
              <input name="name" required maxlength="150" class="mt-1 w-full rounded border px-3 py-2">
            </label>
            <label class="text-sm font-semibold">Platform
              <select name="platform" class="mt-1 w-full rounded border px-3 py-2">
                <option value="facebook">Facebook</option><option value="instagram">Instagram</option>
                <option value="whatsapp">WhatsApp</option><option value="tiktok">TikTok</option>
                <option value="google">Google</option><option value="sms">SMS</option>
                <option value="email">Email</option><option value="other">Other</option>
              </select>
            </label>
            <label class="text-sm font-semibold">Budget (KES)
              <input name="budget" type="number" min="0" step="0.01" value="0" class="mt-1 w-full rounded border px-3 py-2">
            </label>
            <label class="text-sm font-semibold">Start date
              <input name="start_date" type="date" required class="mt-1 w-full rounded border px-3 py-2">
            </label>
            <label class="text-sm font-semibold">End date
              <input name="end_date" type="date" required class="mt-1 w-full rounded border px-3 py-2">
            </label>
            <label class="text-sm font-semibold">Status
              <select name="status" class="mt-1 w-full rounded border px-3 py-2">
                <option value="planned">Planned</option><option value="active">Active</option>
                <option value="completed">Completed</option><option value="cancelled">Cancelled</option>
              </select>
            </label>
            <label class="text-sm font-semibold">Reach
              <input name="reach_count" type="number" min="0" step="1" value="0" class="mt-1 w-full rounded border px-3 py-2">
            </label>
            <label class="text-sm font-semibold">Leads
              <input name="leads_count" type="number" min="0" step="1" value="0" class="mt-1 w-full rounded border px-3 py-2">
            </label>
            <label class="text-sm font-semibold">Conversions
              <input name="conversions_count" type="number" min="0" step="1" value="0" class="mt-1 w-full rounded border px-3 py-2">
            </label>
            <label class="text-sm font-semibold">Revenue generated (KES)
              <input name="revenue_generated" type="number" min="0" step="0.01" value="0" class="mt-1 w-full rounded border px-3 py-2">
            </label>
          </div>
          <button id="campaign-save" type="submit" class="mt-4 w-full shrink-0 rounded-lg bg-hub-600 px-4 py-3 font-semibold text-white disabled:opacity-60">Save campaign</button>
        </form>
      </div>`);

    document.getElementById('campaign-close').addEventListener('click', () => {
      document.getElementById('campaign-modal').remove();
    });

    document.getElementById('campaign-form').addEventListener('submit', async event => {
      event.preventDefault();
      const button = document.getElementById('campaign-save');
      const errorBox = document.getElementById('campaign-form-error');
      button.disabled = true;
      button.textContent = 'Saving...';
      errorBox.classList.add('hidden');

      try {
        const payload = Object.fromEntries(new FormData(event.currentTarget).entries());
        await window.apiFetch('/marketing/create.php', { method: 'POST', body: payload });
        document.getElementById('campaign-modal').remove();
        await load();
        window.BiasharaHubUtils.showAlert('Campaign saved.', 'success');
      } catch (error) {
        errorBox.textContent = error.message;
        errorBox.classList.remove('hidden');
      } finally {
        if (document.getElementById('campaign-save')) {
          button.disabled = false;
          button.textContent = 'Save campaign';
        }
      }
    });
  }

  function init() {
    document.getElementById('campaign-add').addEventListener('click', openCampaignForm);
    load();
  }

  window.BiasharaHubMarketing = { init };
})();
