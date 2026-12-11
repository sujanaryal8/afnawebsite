(() => {
    const segments = location.pathname.split('/').filter(Boolean);
    const siteBasePath = segments[0] === 'afnawebsite' ? '/afnawebsite/' : '/';
    const snapshotUrl = `${siteBasePath}data/content.json?v=${Date.now()}`;
    let backendBaseUrl = '';

    try {
        const configuredUrl = String(window.AFNA_BACKEND_URL || '').trim();
        if (configuredUrl) {
            const parsedUrl = new URL(configuredUrl, location.href);
            if (!['http:', 'https:'].includes(parsedUrl.protocol)) {
                throw new Error('AFNA_BACKEND_URL must use HTTP or HTTPS.');
            }
            backendBaseUrl = parsedUrl.href.endsWith('/') ? parsedUrl.href : `${parsedUrl.href}/`;
        }
    } catch (error) {
        console.error('Invalid AFNA_BACKEND_URL configuration.', error);
    }

    const contentApiUrl = backendBaseUrl
        ? new URL('api/site-content', backendBaseUrl).href
        : '';

    async function fetchJson(url) {
        const response = await fetch(url, {
            headers: { Accept: 'application/json' },
            cache: 'no-store',
            credentials: 'omit'
        });
        if (!response.ok) throw new Error(`Content request failed (${response.status}).`);

        return response.json();
    }

    window.fetchAfnaContent = async function () {
        if (window.AFNA_EXPORTED_CONTENT) return window.AFNA_EXPORTED_CONTENT;
        if (!contentApiUrl) return fetchJson(snapshotUrl);

        try {
            return await fetchJson(contentApiUrl);
        } catch (error) {
            console.error('Live CMS content is unavailable; trying the published snapshot.', error);

            return fetchJson(snapshotUrl);
        }
    };

    window.configureAfnaCmsLink = function () {
        const link = document.getElementById('cmsAdminLink');
        if (!link) return;

        link.href = `${siteBasePath}admin/`;
        link.target = '_blank';
        link.rel = 'noopener noreferrer';
    };
})();
