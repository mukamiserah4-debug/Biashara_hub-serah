(() => {
  'strict';

  window.BiasharaHubAuth = {
    async guard() {
      try {
        const data = await window.apiFetch('/auth/me.php');
        window.BiasharaHub.currentUser = data.user;
        window.BiasharaHub.currentBusiness = data.business;
        window.dispatchEvent(new CustomEvent('biasharahub:authenticated', { detail: data }));
        return data;
      } catch (error) {
        localStorage.removeItem('biasharahub_csrf');
        window.location.href = window.BiasharaHub.appRoot + '/public/login.html';
        return null;
      }
    },

    async logout() {
      try {
        await window.apiFetch('/auth/logout.php', { method: 'POST', body: {} });
      } finally {
        localStorage.removeItem('biasharahub_csrf');
        window.location.href = window.BiasharaHub.appRoot + '/public/login.html';
      }
    },
  };
})();