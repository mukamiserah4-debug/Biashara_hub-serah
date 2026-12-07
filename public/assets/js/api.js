(() => {
  'strict';

  const publicIndex = window.location.pathname.indexOf('/public');
  const appRoot = publicIndex >= 0
    ? window.location.pathname.substring(0, publicIndex)
    : window.location.pathname.replace(/\/(?:index\.php)?$/, '');

  window.BiasharaHub = window.BiasharaHub || {};
  window.BiasharaHub.appRoot = appRoot;
  window.BiasharaHub.apiRoot = appRoot + '/api';

  /**
   * Shared fetch wrapper for every BiasharaHub API request.
   * JSON and form bodies are supported; state-changing requests include CSRF.
   */
  window.apiFetch = async function apiFetch(endpoint, options = {}) {
    const method = (options.method || 'GET').toUpperCase();
    const headers = new Headers(options.headers || {});
    const csrfToken = localStorage.getItem('biasharahub_csrf');

    if (!headers.has('Accept')) {
      headers.set('Accept', 'application/json');
    }
    if (options.body && !(options.body instanceof FormData) && typeof options.body === 'object') {
      headers.set('Content-Type', 'application/json');
      options.body = JSON.stringify(options.body);
    }
    if (!['GET', 'HEAD', 'OPTIONS'].includes(method) && csrfToken) {
      headers.set('X-CSRF-Token', csrfToken);
    }

    let response;
    try {
      response = await fetch(window.BiasharaHub.apiRoot + endpoint, {
        ...options,
        method,
        headers,
        credentials: 'same-origin',
      });
    } catch (error) {
      throw new Error('Unable to reach the server. Check your connection.');
    }

    let result;
    try {
      result = await response.json();
    } catch (error) {
      throw new Error('The server returned an invalid response.');
    }

    if (response.status === 401) {
      localStorage.removeItem('biasharahub_csrf');
      window.location.href = window.BiasharaHub.appRoot + '/public/login.html';
      throw new Error(result.message || 'Authentication required.');
    }
    if (!response.ok || result.success === false) {
      throw new Error(result.message || 'Request failed.');
    }

    if (result.data && result.data.csrf_token) {
      localStorage.setItem('biasharahub_csrf', result.data.csrf_token);
    }
    return result.data || {};
  };
})();