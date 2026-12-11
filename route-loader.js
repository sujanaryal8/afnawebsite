(() => {
    const pathSegments = location.pathname.split('/').filter(Boolean);
    const basePath = pathSegments[0] === 'afnawebsite' ? '/afnawebsite/' : '/';
    const siteRoot = new URL(basePath, location.origin);

    fetch(`${basePath}index.html`)
        .then(response => {
            if (!response.ok) throw new Error(`Could not load the AFNA site (${response.status}).`);

            return response.text();
        })
        .then(html => {
            const page = html
                .replace(/<head([^>]*)>/i, `<head$1><base href="${siteRoot.pathname}">`)
                .replace(/\bhref=(["'])(.*?)\1/gi, (attribute, quote, href) => {
                    if (!href || /^(?:[a-z][a-z\d+.-]*:|\/\/|\/|#)/i.test(href)) return attribute;

                    return `href=${quote}${new URL(href, siteRoot).href}${quote}`;
                });
            document.open();
            document.write(page);
            document.close();
        })
        .catch(error => {
            console.error('Failed to load the AFNA site route.', error);
            document.body.textContent = 'The AFNA website could not be loaded. Please try again later.';
        });
})();
