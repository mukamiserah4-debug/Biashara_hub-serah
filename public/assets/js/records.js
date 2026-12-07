(() => {
  'use strict';

  const state = { module: '', listUrl: '', createUrl: '', updateUrl: '', deleteUrl: '' };

  async function loadModule(module, mountId) {
    state.module = module;
    state.listUrl = '/' + module + '/list.php';
    state.createUrl = '/' + module + '/create.php';
    state.updateUrl = '/' + module + '/update.php';
    state.deleteUrl = '/' + module + '/delete.php';

    const mount = document.getElementById(mountId);
    mount.innerHTML = `
      <div class="flex flex-wrap items-center justify-between gap-3">
        <div><p class="text-sm font-semibold text-hub-600">Records</p><h1 id="records-title" class="text-2xl font-bold text-slate-900"></h1></div>
        <button id="records-add" type="button" class="rounded-lg bg-hub-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-hub-700">Add record</button>
      </div>
      <div class="mt-5 card-shadow rounded-xl border border-slate-200 bg-white">
        <div class="border-b border-slate-200 p-4"><input id="records-search" type="search" placeholder="Search records" class="w-full max-w-sm rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-hub-500"></div>
        <div class="table-scroll"><table class="w-full text-left text-sm"><thead id="records-head" class="bg-slate-50 text-xs uppercase text-slate-500"></thead><tbody id="records-body"></tbody></table></div>
        <div id="records-pagination" class="flex items-center justify-between border-t border-slate-200 px-4 py-3 text-sm text-slate-500"></div>
      </div>`;

    document.getElementById('records-title').textContent = module === 'inventory' ? 'Inventory' : module[0].toUpperCase() + module.slice(1);
    document.getElementById('records-add').addEventListener('click', openRecordModal);
    document.getElementById('records-search').addEventListener('input', debounce(loadRecords, 300));
    await loadRecords();
  }

  let page = 1;
  async function loadRecords() {
    try {
      const search = document.getElementById('records-search')?.value || '';
      const data = await window.apiFetch(state.listUrl + '?page=' + page + '&search=' + encodeURIComponent(search));
      renderRecords(data.items || [], data.pagination);
    } catch (error) {
      window.BiasharaHubUtils.showAlert(error.message);
    }
  }

  function renderRecords(items, pagination) {
    const head = document.getElementById('records-head');
    const body = document.getElementById('records-body');
    if (!items.length) {
      head.innerHTML = '<tr><th class="px-4 py-3">Record</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Action</th></tr>';
      body.innerHTML = '<tr><td colspan="3" class="px-4 py-8 text-center text-slate-500">No records found</td></tr>';
      return;
    }
    const keys = Object.keys(items[0]).filter(k => !['id','business_id','notes','created_at','updated_at','password_hash','provider_response'].includes(k)).slice(0, 5);
    head.innerHTML = '<tr>' + keys.map(k => '<th class="px-4 py-3">' + k.replaceAll('_',' ') + '</th>').join('') + '<th class="px-4 py-3">Action</th></tr>';
    body.innerHTML = items.map(item => '<tr class="border-t border-slate-100">' +
      keys.map(k => '<td class="max-w-xs px-4 py-3 text-slate-700">' + window.BiasharaHubUtils.escapeHtml(item[k] ?? '-') + '</td>').join('') +
      '<td class="px-4 py-3"><button data-delete="' + item.id + '" class="text-sm font-semibold text-red-600 hover:text-red-700">Delete</button></td></tr>').join('');
    body.querySelectorAll('[data-delete]').forEach(button => button.addEventListener('click', () => deleteRecord(button.dataset.delete)));
    const p = pagination || {};
    document.getElementById('records-pagination').innerHTML = '<span>Page ' + (p.page || 1) + ' of ' + (p.pages || 1) + '</span><div class="space-x-2"><button id="records-prev" class="rounded border px-3 py-1.5">Previous</button><button id="records-next" class="rounded border px-3 py-1.5">Next</button></div>';
    document.getElementById('records-prev').onclick = () => { if (page > 1) { page--; loadRecords(); } };
    document.getElementById('records-next').onclick = () => { if (page < (p.pages || 1)) { page++; loadRecords(); } };
  }

  function openRecordModal() {
    const existing = document.getElementById('records-modal');
    if (existing) existing.remove();
    document.body.insertAdjacentHTML('beforeend', `
      <div id="records-modal" class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-slate-900/40 p-3 sm:items-center sm:p-4">
        <form id="records-form" class="my-auto w-full max-w-lg rounded-xl bg-white p-5 shadow-xl sm:p-6">
          <div class="flex items-center justify-between"><h2 class="text-lg font-bold text-slate-900">Add ${state.module}</h2><button type="button" id="records-close" class="text-2xl text-slate-400">&times;</button></div>
          <div id="records-form-error" class="mt-4 hidden rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700" role="alert"></div>
          <div id="records-fields" class="mt-5 grid gap-4"></div>
          <button id="records-save" type="submit" class="mt-5 w-full rounded-lg bg-hub-600 px-4 py-3 font-semibold text-white">Save record</button>
        </form>
      </div>`);
    const fields = document.getElementById('records-fields');
    const definitions = fieldDefinitions(state.module);
    fields.innerHTML = definitions.map(f => `
      <label class="text-sm font-semibold text-slate-700">${f.label}
        ${f.type === 'select'
          ? '<select name="' + f.name + '" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">' + f.options.map(o => '<option value="' + o + '">' + o + '</option>').join('') + '</select>'
          : '<input name="' + f.name + '" type="' + (f.type || 'text') + '" ' + (f.required ? 'required' : '') + (f.type === 'number' ? ' min="0" step="' + (['cost_price','selling_price','amount','discount','tax','paid_amount'].includes(f.name) ? '0.01' : '1') + '"' : '') + ' class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">' }
      </label>`).join('');
    document.getElementById('records-close').onclick = () => document.getElementById('records-modal').remove();
    document.getElementById('records-form').addEventListener('submit', async event => {
      event.preventDefault();
      const button = document.getElementById('records-save');
      const errorBox = document.getElementById('records-form-error');
      button.disabled = true;
      button.textContent = 'Saving...';
      errorBox.classList.add('hidden');
      try {
        const payload = Object.fromEntries(new FormData(event.currentTarget).entries());
        if (state.module === 'sales' && payload.items) {
          payload.items = JSON.parse(payload.items);
          payload.sale_date = payload.sale_date;
        }
        await window.apiFetch(state.createUrl, { method: 'POST', body: payload });
        document.getElementById('records-modal').remove();
        page = 1;
        await loadRecords();
        window.BiasharaHubUtils.showAlert('Record saved successfully.', 'success');
      } catch (error) {
        errorBox.textContent = error.message;
        errorBox.classList.remove('hidden');
      } finally {
        if (document.getElementById('records-save')) {
          button.disabled = false;
          button.textContent = 'Save record';
        }
      }
    });
  }

  function fieldDefinitions(module) {
    const common = {
      customers: [['name','Name',true],['phone','Phone'],['email','Email','email'],['location','Location'],['customer_type','Type',false,'select',['individual','business']],['notes','Notes']],
      suppliers: [['name','Name',true],['contact_person','Contact person'],['phone','Phone'],['email','Email','email'],['location','Location'],['notes','Notes']],
      inventory: [['name','Product name',true],['sku','SKU'],['category','Category'],['cost_price','Cost price',true,'number'],['selling_price','Selling price',true,'number'],['stock_quantity','Stock quantity',true,'number'],['reorder_level','Reorder level',true,'number']],
      expenses: [['category','Category',true],['description','Description',true],['amount','Amount',true,'number'],['expense_date','Expense date',true,'date'],['payment_method','Payment method',false,'select',['cash','mpesa','bank','card']]],
      sales: [['sale_date','Sale date',true,'date'],['customer_id','Customer ID','number'],['discount','Discount','number'],['tax','Tax','number'],['paid_amount','Paid amount','number'],['items','Items JSON']],
    };
    return (common[module] || []).map(f => ({ name:f[0], label:f[1], type:f[3] || f[2] || 'text', required:f[2] === true, options:f[4] || [] }));
  }

  async function deleteRecord(id) {
    if (!confirm('Delete this record?')) return;
    try { await window.apiFetch(state.deleteUrl, { method:'POST', body:{id:Number(id)} }); await loadRecords(); }
    catch (error) { window.BiasharaHubUtils.showAlert(error.message); }
  }

  function debounce(fn, delay) { let timer; return (...args) => { clearTimeout(timer); timer=setTimeout(() => fn(...args), delay); }; }
  window.BiasharaHubRecords = { loadModule };
})();