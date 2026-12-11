(() => {
    const segments = location.pathname.split('/').filter(Boolean);
    const siteBasePath = segments[0] === 'afnawebsite' ? '/afnawebsite/' : '/';
    const cacheKey = Date.now();
    const snapshotUrl = `${siteBasePath}data/content.json?v=${cacheKey}`;
    const cmsFragmentUrls = [
        'identity.json',
        'navigation.json',
        'homepage.json',
        'popups.json',
        'executive-committee.json',
        'members.json',
        'news-events.json',
        'gallery.json',
        'contact.json'
    ].map(filename => `${siteBasePath}data/cms/${filename}?v=${cacheKey}`);
    let backendBaseUrl = '';
    let richTextWarningLogged = false;

    window.renderAfnaRichText = function (markdown, inline) {
        const content = String(markdown == null ? '' : markdown);
        if (!window.marked || !window.DOMPurify) {
            if (!richTextWarningLogged) {
                console.error('Rich-text rendering libraries are unavailable; displaying escaped text.');
                richTextWarningLogged = true;
            }

            return content
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/\r?\n/g, '<br>');
        }

        const options = { breaks: true, gfm: true };
        const html = inline
            ? window.marked.parseInline(content, options)
            : window.marked.parse(content, options);

        return window.DOMPurify.sanitize(html);
    };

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

    function mergeContentFragments(snapshot, fragments) {
        return fragments.reduce((content, fragment) => {
            Object.entries(fragment).forEach(([key, value]) => {
                if (value && typeof value === 'object' && !Array.isArray(value)) {
                    const existing = content[key];
                    content[key] = {
                        ...(existing && typeof existing === 'object' && !Array.isArray(existing) ? existing : {}),
                        ...value
                    };
                } else {
                    content[key] = value;
                }
            });

            return content;
        }, { ...snapshot });
    }

    async function fetchPublishedContent() {
        const [snapshot, ...fragments] = await Promise.all([
            fetchJson(snapshotUrl),
            ...cmsFragmentUrls.map(fetchJson)
        ]);

        return mergeContentFragments(snapshot, fragments);
    }

    window.fetchAfnaContent = async function () {
        if (window.AFNA_EXPORTED_CONTENT) return window.AFNA_EXPORTED_CONTENT;
        if (!contentApiUrl) return fetchPublishedContent();

        try {
            return await fetchJson(contentApiUrl);
        } catch (error) {
            console.error('Live CMS content is unavailable; trying the published snapshot.', error);

            return fetchPublishedContent();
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
