(() => {
  'use strict';
  function modal(title, fields, submit) {
    document.getElementById('payment-modal')?.remove();
    document.body.insertAdjacentHTML('beforeend', `<div id="payment-modal" class="fixed inset-0 z-50 grid place-items-center bg-slate-900/40 p-4"><form class="w-full max-w-lg rounded-xl bg-white p-6 shadow-xl"><div class="flex justify-between"><h2 class="text-lg font-bold">${title}</h2><button type="button" id="payment-close" class="text-2xl text-slate-400">&times;</button></div><div class="mt-5 grid gap-4 sm:grid-cols-2">${fields}</div><button type="submit" class="mt-5 w-full rounded-lg bg-hub-600 px-4 py-3 font-semibold text-white">Submit</button></form></div>`);
    document.getElementById('payment-close').onclick=()=>document.getElementById('payment-modal').remove();
    document.querySelector('#payment-modal form').onsubmit=async e=>{e.preventDefault();await submit(Object.fromEntries(new FormData(e.currentTarget).entries()));};
  }
  async function load() {
    try {
      const data=await window.apiFetch('/payments/list.php');
      document.getElementById('payment-summary').innerHTML=[
        ['Records',data.pagination.total||0],
        ['Completed',data.items.filter(p=>p.status==='completed').length],
        ['Pending',data.items.filter(p=>p.status==='pending').length],
      ].map(([label,value])=>`<article class="card-shadow rounded-xl border border-slate-200 bg-white p-5"><p class="text-sm text-slate-500">${label}</p><p class="mt-2 text-2xl font-bold">${value}</p></article>`).join('');
      document.getElementById('payment-body').innerHTML=data.items.map(p=>`<tr class="border-t border-slate-100"><td class="px-4 py-3">${window.BiasharaHubUtils.escapeHtml(p.reference||'-')}</td><td class="px-4 py-3">${window.BiasharaHubUtils.escapeHtml(p.payer_name||'-')}</td><td class="px-4 py-3">${p.method}</td><td class="px-4 py-3 font-semibold">${window.BiasharaHubUtils.formatCurrency(p.amount)}</td><td class="px-4 py-3">${p.status}</td><td class="px-4 py-3">${window.BiasharaHubUtils.formatDate(p.created_at)}</td></tr>`).join('')||'<tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">No payments recorded</td></tr>';
    }catch(error){window.BiasharaHubUtils.showAlert(error.message);}
  }
  function init(){
    document.getElementById('payment-add').onclick=()=>modal('Record payment',
      `<label class="text-sm font-semibold">Payer<input name="payer_name" class="mt-1 w-full rounded border px-3 py-2"></label><label class="text-sm font-semibold">Phone<input name="phone" class="mt-1 w-full rounded border px-3 py-2"></label><label class="text-sm font-semibold">Method<select name="method" class="mt-1 w-full rounded border px-3 py-2"><option>mpesa</option><option>bank</option><option>card</option><option>cash</option></select></label><label class="text-sm font-semibold">Amount<input name="amount" type="number" min="1" required class="mt-1 w-full rounded border px-3 py-2"></label><label class="sm:col-span-2 text-sm font-semibold">Reference<input name="reference" class="mt-1 w-full rounded border px-3 py-2"></label><label class="sm:col-span-2 text-sm font-semibold">Action<select name="mode" class="mt-1 w-full rounded border px-3 py-2"><option value="record">Record payment</option><option value="stk">Simulate M-Pesa STK</option></select></label>`,
      async payload=>{try{const mode=payload.mode;delete payload.mode;if(mode==='stk'){await window.apiFetch('/payments/mpesa_stk.php',{method:'POST',body:payload});}else{await window.apiFetch('/payments/create.php',{method:'POST',body:payload});}document.getElementById('payment-modal').remove();await load();window.BiasharaHubUtils.showAlert('Payment request recorded.','success');}catch(error){window.BiasharaHubUtils.showAlert(error.message);}});
    load();
  }
  window.BiasharaHubPayments={init};
})();