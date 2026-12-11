(() => {
    const pathSegments = location.pathname.split('/').filter(Boolean);
    const basePath = pathSegments[0] === 'afnawebsite' ? '/afnawebsite/' : '/';

    fetch(`${basePath}index.html`)
        .then(response => {
            if (!response.ok) throw new Error(`Could not load the AFNA site (${response.status}).`);

            return response.text();
        })
        .then(html => {
            const page = html.replace(/<head([^>]*)>/i, `<head$1><base href="${basePath}">`);
            document.open();
            document.write(page);
            document.close();
        })
        .catch(error => {
            console.error('Failed to load the AFNA site route.', error);
            document.body.textContent = 'The AFNA website could not be loaded. Please try again later.';
        });
})();
