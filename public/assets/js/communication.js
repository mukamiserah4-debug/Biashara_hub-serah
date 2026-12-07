(() => {
  'use strict';

  async function load() {
    try {
      const data = await window.apiFetch('/communication/list.php');
      document.getElementById('message-body').innerHTML = data.items.map(message => `
        <tr class="border-t border-slate-100">
          <td class="px-4 py-3">${window.BiasharaHubUtils.escapeHtml(message.channel)}</td>
          <td class="px-4 py-3">${window.BiasharaHubUtils.escapeHtml(message.recipient_name || '-')}</td>
          <td class="px-4 py-3">${window.BiasharaHubUtils.escapeHtml(message.recipient_contact)}</td>
          <td class="max-w-md px-4 py-3">${window.BiasharaHubUtils.escapeHtml(message.subject || message.body)}</td>
          <td class="px-4 py-3">${window.BiasharaHubUtils.escapeHtml(message.status)}</td>
          <td class="px-4 py-3">${window.BiasharaHubUtils.formatDate(message.created_at)}</td>
        </tr>`).join('') || '<tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">No messages logged</td></tr>';
    } catch (error) {
      window.BiasharaHubUtils.showAlert(error.message);
    }
  }

  function openModal(channel) {
    document.getElementById('message-modal')?.remove();
    const email = channel === 'email';
    document.body.insertAdjacentHTML('beforeend', `
      <div id="message-modal" class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-slate-900/40 p-3 sm:items-center sm:p-4">
        <form id="message-form" class="my-auto w-full max-w-lg rounded-xl bg-white p-5 shadow-xl sm:p-6">
          <div class="flex items-center justify-between">
            <h2 class="text-lg font-bold">Send ${channel.toUpperCase()}</h2>
            <button type="button" id="message-close" class="text-2xl text-slate-400" aria-label="Close">&times;</button>
          </div>
          <div id="message-form-error" class="mt-4 hidden rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700" role="alert"></div>
          <div class="mt-5 grid gap-4">
            <label class="text-sm font-semibold">Recipient name
              <input name="recipient_name" class="mt-1 w-full rounded border px-3 py-2">
            </label>
            <label class="text-sm font-semibold">${email ? 'Email address' : 'Phone number'}
              <input name="recipient_contact" type="${email ? 'email' : 'tel'}" required class="mt-1 w-full rounded border px-3 py-2">
            </label>
            ${email ? '<label class="text-sm font-semibold">Subject<input name="subject" maxlength="255" class="mt-1 w-full rounded border px-3 py-2"></label>' : ''}
            <label class="text-sm font-semibold">Message
              <textarea name="body" required rows="5" class="mt-1 w-full rounded border px-3 py-2"></textarea>
            </label>
          </div>
          <button id="message-send" type="submit" class="mt-5 w-full rounded-lg bg-hub-600 px-4 py-3 font-semibold text-white disabled:opacity-60">Send ${channel.toUpperCase()}</button>
        </form>
      </div>`);

    document.getElementById('message-close').addEventListener('click', () => {
      document.getElementById('message-modal').remove();
    });

    document.getElementById('message-form').addEventListener('submit', async event => {
      event.preventDefault();
      const button = document.getElementById('message-send');
      const errorBox = document.getElementById('message-form-error');
      button.disabled = true;
      button.textContent = email ? 'Sending email...' : 'Sending SMS...';
      errorBox.classList.add('hidden');

      try {
        await window.apiFetch('/communication/send_' + channel + '.php', {
          method: 'POST',
          body: Object.fromEntries(new FormData(event.currentTarget).entries()),
        });
        document.getElementById('message-modal').remove();
        await load();
        window.BiasharaHubUtils.showAlert(email ? 'Email sent successfully.' : 'SMS processed.', 'success');
      } catch (error) {
        errorBox.textContent = error.message;
        errorBox.classList.remove('hidden');
      } finally {
        if (document.getElementById('message-send')) {
          button.disabled = false;
          button.textContent = 'Send ' + channel.toUpperCase();
        }
      }
    });
  }

  function init() {
    document.getElementById('email-send').addEventListener('click', () => openModal('email'));
    document.getElementById('sms-send').addEventListener('click', () => openModal('sms'));
    load();
  }

  window.BiasharaHubCommunication = { init };
})();
