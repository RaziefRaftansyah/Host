/**
 * Keeps project cards compact by moving gallery photos and full details
 * into a shared modal that opens only when the visitor requests it.
 */
export function createProjectPreviewModal() {
    const modal = document.querySelector('[data-project-modal]');
    const triggers = [...document.querySelectorAll('[data-project-modal-trigger]')];

    if (!modal || !triggers.length) {
        return null;
    }

    const backdrop = modal.querySelector('[data-project-modal-backdrop]');
    const closeButtons = [...modal.querySelectorAll('[data-project-modal-close]')];
    const coverImage = modal.querySelector('[data-project-modal-cover]');
    const coverFallback = modal.querySelector('[data-project-modal-cover-empty]');
    const galleryCount = modal.querySelector('[data-project-modal-gallery-count]');
    const galleryGrid = modal.querySelector('[data-project-modal-gallery]');
    const galleryEmpty = modal.querySelector('[data-project-modal-gallery-empty]');
    const label = modal.querySelector('[data-project-modal-label]');
    const title = modal.querySelector('[data-project-modal-title]');
    const featuredBadge = modal.querySelector('[data-project-modal-featured]');
    const summary = modal.querySelector('[data-project-modal-summary]');
    const stackWrap = modal.querySelector('[data-project-modal-stack-wrap]');
    const stack = modal.querySelector('[data-project-modal-stack]');
    const liveLink = modal.querySelector('[data-project-modal-live]');
    const repositoryLink = modal.querySelector('[data-project-modal-repository]');

    let activeTrigger = null;

    /**
     * Reads the JSON payload embedded in each project card.
     */
    function getPayload(trigger) {
        const card = trigger.closest('[data-project-card]');
        const payload = card?.dataset.projectPayload;

        if (!payload) {
            return null;
        }

        try {
            return JSON.parse(payload);
        } catch (error) {
            console.error('Unable to parse project payload.', error);
            return null;
        }
    }

    /**
     * Shows or hides the shared project links without duplicating markup.
     */
    function syncLink(link, url) {
        if (!link) {
            return;
        }

        const isVisible = typeof url === 'string' && url.length > 0;

        link.classList.toggle('hidden', !isVisible);

        if (isVisible) {
            link.href = url;
            return;
        }

        link.removeAttribute('href');
    }

    /**
     * Fills the stack chip area based on the selected project payload.
     */
    function renderStack(items) {
        if (!stack || !stackWrap) {
            return;
        }

        stack.replaceChildren();

        if (!Array.isArray(items) || !items.length) {
            stackWrap.classList.add('hidden');
            return;
        }

        stackWrap.classList.remove('hidden');

        items.forEach((item) => {
            const badge = document.createElement('span');
            badge.className = 'rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs font-medium text-slate-200';
            badge.textContent = item;
            stack.appendChild(badge);
        });
    }

    /**
     * Updates the large cover image so the modal still looks complete
     * even when the project only has a thumbnail.
     */
    function renderCoverImage(imageUrl, projectTitle) {
        if (!coverImage || !coverFallback) {
            return;
        }

        const hasImage = typeof imageUrl === 'string' && imageUrl.length > 0;

        coverImage.classList.toggle('hidden', !hasImage);
        coverFallback.classList.toggle('hidden', hasImage);

        if (!hasImage) {
            coverImage.removeAttribute('src');
            coverImage.alt = '';
            return;
        }

        coverImage.src = imageUrl;
        coverImage.alt = projectTitle;
    }

    /**
     * Marks the active gallery thumbnail and swaps the large preview image.
     */
    function setActivePreview(imageUrl, projectTitle) {
        renderCoverImage(imageUrl, projectTitle);

        galleryGrid
            ?.querySelectorAll('[data-project-gallery-button]')
            .forEach((button) => {
                const isActive = button.dataset.imageUrl === imageUrl;

                button.classList.toggle('is-active', isActive);
                button.setAttribute('aria-pressed', String(isActive));
            });
    }

    /**
     * Renders interactive gallery thumbnails that replace the large preview
     * when clicked, similar to a game store screenshot carousel.
     */
    function renderGallery(images, projectTitle) {
        if (!galleryGrid || !galleryEmpty || !galleryCount) {
            return;
        }

        galleryGrid.replaceChildren();

        const galleryItems = Array.isArray(images) ? images.filter(Boolean) : [];

        galleryCount.textContent = `${galleryItems.length} foto project`;
        galleryEmpty.classList.toggle('hidden', galleryItems.length > 0);

        galleryItems.forEach((imageUrl, index) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'project-modal-gallery-button';
            button.dataset.projectGalleryButton = 'true';
            button.dataset.imageUrl = imageUrl;
            button.setAttribute('aria-label', `Tampilkan foto ${index + 1} untuk ${projectTitle}`);

            const image = document.createElement('img');
            image.src = imageUrl;
            image.alt = `${projectTitle} gallery ${index + 1}`;
            image.className = 'project-modal-gallery-image';

            button.appendChild(image);
            button.addEventListener('click', () => setActivePreview(imageUrl, projectTitle));
            galleryGrid.appendChild(button);
        });

        if (galleryItems[0]) {
            setActivePreview(galleryItems[0], projectTitle);
        }
    }

    /**
     * Toggles the modal visibility and keeps scroll locked while open.
     */
    function setModalState(isOpen) {
        modal.classList.toggle('is-active', isOpen);
        modal.setAttribute('aria-hidden', String(!isOpen));
        document.body.classList.toggle('is-modal-open', isOpen);

        if (isOpen) {
            closeButtons[0]?.focus();
            return;
        }

        activeTrigger?.focus();
        activeTrigger = null;
    }

    /**
     * Copies the selected project details into the shared modal container.
     */
    function openModal(trigger) {
        const payload = getPayload(trigger);

        if (!payload) {
            return;
        }

        activeTrigger = trigger;

        const projectTitle = payload.title ?? 'Detail project';
        const galleryItems = Array.isArray(payload.gallery) ? payload.gallery.filter(Boolean) : [];
        const coverSource = galleryItems[0] ?? payload.thumbnail ?? '';

        if (label) {
            label.textContent = payload.label ?? 'Project';
        }

        if (title) {
            title.textContent = projectTitle;
        }

        if (summary) {
            summary.textContent = payload.summary ?? '';
        }

        featuredBadge?.classList.toggle('hidden', !payload.featured);

        renderCoverImage(coverSource, projectTitle);
        renderGallery(galleryItems, projectTitle);
        renderStack(payload.stack);
        syncLink(liveLink, payload.liveUrl);
        syncLink(repositoryLink, payload.repositoryUrl);

        setModalState(true);
    }

    /**
     * Closes the modal from any supported interaction.
     */
    function closeModal() {
        setModalState(false);
    }

    return {
        /**
         * Bind all modal open and close interactions for the project gallery.
         */
        init() {
            triggers.forEach((trigger) => {
                trigger.addEventListener('click', () => openModal(trigger));
            });

            backdrop?.addEventListener('click', closeModal);
            closeButtons.forEach((button) => button.addEventListener('click', closeModal));

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && modal.classList.contains('is-active')) {
                    closeModal();
                }
            });
        },
    };
}
