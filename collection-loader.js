(() => {
    const body = document.body;
    const type = body.dataset.collection;
    const segments = location.pathname.split('/').filter(Boolean);
    const basePath = segments[0] === 'afnawebsite' ? '/afnawebsite/' : '/';
    const pages = {
        members: {
            key: 'members',
            textPrefix: 'profilesPage',
            title: 'Profile of Former Ambassadors',
            description: 'Browse the full AFNA diplomatic directory and member biographies.'
        },
        news: {
            key: 'news_events',
            textPrefix: 'newsPage',
            title: 'Official News & AFNA Events',
            description: 'Read AFNA announcements, news, statements, and event details.'
        },
        gallery: {
            key: 'gallery',
            textPrefix: 'galleryPage',
            title: 'AFNA Photo Gallery',
            description: 'Explore photographs from AFNA events, meetings, and visits.'
        }
    };
    const page = pages[type];
    const heading = document.getElementById('collectionTitle');
    const description = document.getElementById('collectionDescription');
    const grid = document.getElementById('collectionGrid');
    const profileDialog = document.getElementById('profileDialog');
    const profileDialogContent = document.getElementById('profileDialogContent');
    const newsDialog = document.getElementById('newsDialog');

    if (newsDialog) {
        newsDialog.querySelectorAll('[data-news-dialog-close]').forEach(button => {
            button.addEventListener('click', () => newsDialog.close());
        });
        newsDialog.addEventListener('click', event => {
            if (event.target === newsDialog) newsDialog.close();
        });
    }

    if (!page || !heading || !description || !grid) {
        console.error('Collection page is missing its required configuration.');
        return;
    }

    const backLink = document.querySelector('.collection-back');
    backLink.href = basePath;
    backLink.textContent = '← Back to Home';
    heading.textContent = page.title;
    description.innerHTML = window.renderAfnaRichText(page.description);

    function assetUrl(path) {
        const value = String(path || '').trim();
        if (!value) return '';
        if (/^https?:\/\//i.test(value)) return value;
        const storageImage = value.match(/^\/storage\/images\/(.+)$/);
        if (storageImage) return `${basePath}storage/app/public/images/${storageImage[1]}`;
        return `${basePath}${value.replace(/^\/+/, '')}`;
    }

    function element(tag, className, text) {
        const node = document.createElement(tag);
        if (className) node.className = className;
        if (text !== undefined && text !== null) node.textContent = text;
        return node;
    }

    function richTextElement(tag, className, markdown) {
        const node = element(tag, className);
        node.innerHTML = window.renderAfnaRichText(markdown || '');
        return node;
    }

    function addImage(card, path, title) {
        const src = assetUrl(path);
        if (!src) return;
        const link = element('a', 'collection-image-link');
        link.href = src;
        link.target = '_blank';
        link.rel = 'noopener noreferrer';
        link.setAttribute('aria-label', `Open full-size image: ${title || 'AFNA photo'}`);
        const image = element('img', 'collection-image');
        image.src = src;
        image.alt = title || 'AFNA photo';
        image.loading = 'lazy';
        link.append(image);
        card.append(link);
    }

    function makeMember(item) {
        const name = item.name || item.short_name || 'AFNA Member';
        const card = element('article', 'profile-card');
        const visual = element('div', 'profile-card-visual');
        const src = assetUrl(item.photo);

        if (src) {
            const image = element('img', 'profile-card-image');
            image.src = src;
            image.alt = name;
            image.loading = 'lazy';
            image.addEventListener('error', () => {
                image.replaceWith(element('div', 'profile-card-placeholder', 'AFNA'));
            }, { once: true });
            visual.append(image);
        } else {
            visual.append(element('div', 'profile-card-placeholder', 'AFNA'));
        }

        const overlay = element('div', 'profile-card-overlay');
        overlay.append(
            element('span', 'profile-card-mission', item.host_mission || item.host_label || 'Former Ambassador'),
            element('span', 'profile-card-name', item.short_name || name),
        );
        visual.append(overlay);
        card.append(visual);

        const footer = element('div', 'profile-card-footer');
        const subtitle = [item.full_post, item.role_line].filter(Boolean).join(' · ');
        if (subtitle) footer.append(element('p', 'profile-card-subtitle', subtitle));
        const button = element('button', 'profile-card-action', 'View full profile');
        button.type = 'button';
        button.addEventListener('click', () => openMemberProfile(item));
        footer.append(button);
        card.append(footer);

        return card;
    }

    function openMemberProfile(item) {
        if (!profileDialog || !profileDialogContent) {
            console.error('Profile details dialog is missing from the collection page.');
            return;
        }

        const layout = element('div', 'profile-dialog-layout');
        const portrait = element('div', 'profile-dialog-portrait');
        const src = assetUrl(item.photo);
        if (src) {
            const image = element('img', 'profile-dialog-image');
            image.src = src;
            image.alt = item.name || item.short_name || 'AFNA member';
            image.addEventListener('error', () => {
                image.replaceWith(element('div', 'profile-card-placeholder', 'AFNA'));
            }, { once: true });
            portrait.append(image);
        } else {
            portrait.append(element('div', 'profile-card-placeholder', 'AFNA'));
        }

        const body = element('div', 'profile-dialog-body');
        if (item.host_mission) {
            body.append(element('p', 'collection-meta', `${item.host_label || 'Host Mission'} · ${item.host_mission}`));
        }
        const title = element('h2', 'profile-dialog-name', item.name || item.short_name || 'AFNA Member');
        title.id = 'profileDialogTitle';
        body.append(title);
        if (item.full_post) body.append(element('p', 'collection-meta', item.full_post));
        const role = [item.role_line, item.sub_line].filter(Boolean).join(' · ');
        if (role) body.append(element('p', 'collection-meta', role));
        if (item.summary) body.append(richTextElement('div', 'profile-dialog-summary rich-text', item.summary));

        const bioSection = element('section', 'profile-dialog-bio');
        bioSection.append(
            element('h3', '', 'Diplomatic Biography'),
            richTextElement('div', 'rich-text', item.bio || item.summary || 'Full biography not added yet.'),
        );
        body.append(bioSection);
        if (item.tag) body.append(element('p', 'collection-tag', item.tag));

        layout.append(portrait, body);
        profileDialogContent.replaceChildren(layout);
        profileDialog.showModal();
    }

    function openNewsDialog(item) {
        const title = document.getElementById('newsDialogTitle');
        const category = document.getElementById('newsDialogCategory');
        const meta = document.getElementById('newsDialogMeta');
        const content = document.getElementById('newsDialogDescription');
        if (!newsDialog || !title || !category || !meta || !content) {
            console.error('News details dialog is missing from the collection page.');
            return;
        }

        title.textContent = item.title || 'AFNA News';
        category.textContent = item.category || 'News & Events';
        category.hidden = !item.category;
        meta.textContent = item.meta || '';
        meta.hidden = !item.meta;
        content.innerHTML = window.renderAfnaRichText(item.description || '');
        newsDialog.showModal();
    }

    function makeNewsDescription(item) {
        const description = String(item.description || '');
        const preview = richTextElement('div', 'rich-text', window.getAfnaTextExcerpt(description, 280));
        const toggle = element('button', 'collection-action news-read-more', 'Read more');
        toggle.type = 'button';
        toggle.setAttribute('aria-haspopup', 'dialog');
        toggle.setAttribute('aria-controls', 'newsDialog');
        toggle.addEventListener('click', () => openNewsDialog(item));

        const descriptionBlock = element('div', 'news-description');
        descriptionBlock.append(preview, toggle);
        return descriptionBlock;
    }

    function makeNews(item) {
        const card = element('article', 'collection-card');
        addImage(card, item.photo, item.title);
        const body = element('div', 'collection-card-body');
        if (item.category) body.append(element('p', 'collection-tag', item.category));
        body.append(element('h2', '', item.title || 'AFNA News'));
        if (item.meta) body.append(element('p', 'collection-meta', item.meta));
        if (item.description) body.append(makeNewsDescription(item));
        const text = String(item.link_text || 'Read more').replace(/\s*\u00e2\u2020\u2019$/, '');
        const target = String(item.link_url || '').trim();
        if (target && target !== '#') {
            const link = element('a', 'collection-action', text);
            if (/^(https?:\/\/|mailto:|\/(?!\/)|#)/i.test(target)) {
                link.href = target.startsWith('/') ? `${basePath}${target.slice(1)}` : target;
                if (item.external) {
                    link.target = '_blank';
                    link.rel = 'noopener noreferrer';
                }
                body.append(link);
            }
        }
        card.append(body);
        return card;
    }

    function makeGalleryItem(item) {
        const card = element('article', 'collection-card');
        const body = element('div', 'collection-card-body');
        if (item.tag) body.append(element('p', 'collection-tag', item.tag));
        body.append(element('h2', '', item.title || 'AFNA Photo'));
        const photos = window.getAfnaGalleryPhotos(item);
        if (photos.length) {
            body.append(element('p', 'collection-meta', `${photos.length} photo${photos.length === 1 ? '' : 's'}`));
            const photoGrid = element('div', 'gallery-album-photos');
            photos.forEach(photo => {
                const figure = element('figure', 'gallery-album-photo');
                addImage(figure, photo.image, photo.caption || item.title);
                if (photo.caption) figure.append(element('figcaption', '', photo.caption));
                photoGrid.append(figure);
            });
            card.append(body, photoGrid);
        } else {
            card.append(body);
        }
        return card;
    }

    window.fetchAfnaContent()
        .then(data => {
            const texts = data.texts || {};
            heading.textContent = texts[`${page.textPrefix}Title`] || page.title;
            description.innerHTML = window.renderAfnaRichText(
                texts[`${page.textPrefix}Description`] || page.description
            );
            if (type === 'members') grid.classList.add('profile-grid');
            const items = (Array.isArray(data[page.key]) ? data[page.key] : []).filter(item => {
                if (type === 'members') return Boolean(String(item.name || item.short_name || '').trim());
                if (type === 'news') return Boolean(String(item.title || item.description || '').trim());
                return Boolean(String(item.title || item.image || '').trim());
            });
            const makeCard = type === 'members' ? makeMember : type === 'news' ? makeNews : makeGalleryItem;
            if (!items.length) {
                grid.replaceChildren(element('p', 'collection-empty', 'There is no content to display yet.'));
                return;
            }
            grid.replaceChildren(...items.map(makeCard));
        })
        .catch(error => {
            console.error('Could not load the full collection.', error);
            grid.replaceChildren(element('p', 'collection-error', 'The full page could not be loaded. Please try again later.'));
        });
})();
