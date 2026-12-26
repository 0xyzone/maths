@once
    <style>
        .fi-ta-image img {
            cursor: zoom-in;
            transition: transform 180ms cubic-bezier(0.22, 1, 0.36, 1), box-shadow 180ms ease;
        }

        .fi-ta-image img:hover {
            transform: scale(1.06);
            box-shadow: 0 8px 20px -6px rgba(6, 182, 212, 0.45);
        }

        .sutra-lightbox-backdrop {
            position: fixed;
            inset: 0;
            z-index: 99990;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            background: rgba(2, 6, 23, 0.82);
            backdrop-filter: blur(22px) saturate(150%);
            -webkit-backdrop-filter: blur(22px) saturate(150%);
            opacity: 0;
            pointer-events: none;
            transition: opacity 220ms cubic-bezier(0.22, 1, 0.36, 1);
        }

        .sutra-lightbox-backdrop[data-open="true"] {
            opacity: 1;
            pointer-events: auto;
        }

        .sutra-lightbox-dialog {
            position: relative;
            width: 100%;
            max-width: 54rem;
            max-height: 92dvh;
            display: flex;
            flex-direction: column;
            border-radius: 1.5rem;
            background: linear-gradient(160deg, rgba(15, 23, 42, 0.9), rgba(2, 6, 23, 0.94));
            border: 1px solid rgba(255, 255, 255, 0.14);
            box-shadow:
                0 30px 80px -20px rgba(0, 0, 0, 0.8),
                inset 0 1px 0 rgba(255, 255, 255, 0.16);
            overflow: hidden;
            transform: scale(0.95) translateY(10px);
            transition: transform 240ms cubic-bezier(0.22, 1, 0.36, 1);
        }

        .sutra-lightbox-backdrop[data-open="true"] .sutra-lightbox-dialog {
            transform: scale(1) translateY(0);
        }

        .sutra-lightbox-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.9rem 1.15rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            background: rgba(255, 255, 255, 0.02);
        }

        .sutra-lightbox-meta {
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 0.12rem;
        }

        .sutra-lightbox-title {
            font-size: 0.92rem;
            font-weight: 600;
            color: #f8fafc;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sutra-lightbox-subtitle {
            font-size: 0.75rem;
            color: #94a3b8;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sutra-lightbox-actions {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            flex-shrink: 0;
        }

        .sutra-lightbox-counter {
            font-size: 0.74rem;
            font-weight: 600;
            color: #cbd5e1;
            padding: 0.28rem 0.65rem;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sutra-lightbox-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.1rem;
            height: 2.1rem;
            border-radius: 9999px;
            border: 1px solid rgba(255, 255, 255, 0.14);
            background: rgba(255, 255, 255, 0.06);
            color: #e2e8f0;
            cursor: pointer;
            text-decoration: none;
            transition: background 150ms ease, border-color 150ms ease, transform 150ms ease;
        }

        .sutra-lightbox-btn:hover {
            background: rgba(255, 255, 255, 0.14);
            border-color: rgba(255, 255, 255, 0.28);
            transform: translateY(-1px);
            color: #ffffff;
        }

        .sutra-lightbox-stage {
            position: relative;
            flex: 1;
            min-height: 16rem;
            max-height: calc(92dvh - 4.5rem);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.25rem;
            overflow: auto;
            background: radial-gradient(circle at 50% 45%, rgba(30, 41, 59, 0.45), rgba(2, 6, 23, 0.72));
        }

        .sutra-lightbox-frame {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 1rem;
            transition: transform 220ms cubic-bezier(0.22, 1, 0.36, 1);
            transform-origin: center center;
        }

        .sutra-lightbox-frame[data-white="true"] {
            background: #ffffff;
            padding: 1rem;
            box-shadow: 0 20px 50px -15px rgba(0, 0, 0, 0.65);
        }

        .sutra-lightbox-img {
            display: block;
            max-width: min(82vw, 44rem);
            max-height: 68dvh;
            width: auto;
            height: auto;
            object-fit: contain;
            border-radius: 0.75rem;
            cursor: zoom-in;
            user-select: none;
            -webkit-user-drag: none;
        }

        .sutra-lightbox-frame[data-zoomed="true"] {
            transform: scale(1.65);
        }

        .sutra-lightbox-frame[data-zoomed="true"] .sutra-lightbox-img {
            cursor: zoom-out;
        }

        .sutra-lightbox-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 2;
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 9999px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            background: rgba(15, 23, 42, 0.78);
            backdrop-filter: blur(12px);
            color: #f8fafc;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 150ms ease, transform 150ms ease, opacity 150ms ease;
        }

        .sutra-lightbox-nav:hover {
            background: rgba(30, 41, 59, 0.96);
            transform: translateY(-50%) scale(1.06);
        }

        .sutra-lightbox-nav--prev {
            left: 0.85rem;
        }

        .sutra-lightbox-nav--next {
            right: 0.85rem;
        }

        .sutra-lightbox-nav[hidden] {
            display: none;
        }
    </style>

    <div id="sutra-image-lightbox" class="sutra-lightbox-backdrop" data-open="false" role="dialog" aria-modal="true" aria-label="Image preview">
        <div class="sutra-lightbox-dialog">
            <div class="sutra-lightbox-header">
                <div class="sutra-lightbox-meta">
                    <div class="sutra-lightbox-title" data-lb-title>Image Preview</div>
                    <div class="sutra-lightbox-subtitle" data-lb-subtitle hidden></div>
                </div>
                <div class="sutra-lightbox-actions">
                    <span class="sutra-lightbox-counter" data-lb-counter hidden>1 / 1</span>
                    <button type="button" class="sutra-lightbox-btn" data-lb-zoom title="Toggle zoom" aria-label="Toggle zoom">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/><path d="M11 8v6"/><path d="M8 11h6"/></svg>
                    </button>
                    <a class="sutra-lightbox-btn" data-lb-download href="#" download title="Download image" aria-label="Download image">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    </a>
                    <button type="button" class="sutra-lightbox-btn" data-lb-close title="Close (Esc)" aria-label="Close">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                    </button>
                </div>
            </div>
            <div class="sutra-lightbox-stage" data-lb-stage>
                <button type="button" class="sutra-lightbox-nav sutra-lightbox-nav--prev" data-lb-prev title="Previous (Left arrow)" aria-label="Previous image" hidden>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                </button>
                <div class="sutra-lightbox-frame" data-lb-frame data-white="false" data-zoomed="false">
                    <img class="sutra-lightbox-img" data-lb-img src="" alt="Preview">
                </div>
                <button type="button" class="sutra-lightbox-nav sutra-lightbox-nav--next" data-lb-next title="Next (Right arrow)" aria-label="Next image" hidden>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                </button>
            </div>
        </div>
    </div>

    <script>
        (() => {
            if (window.__sutraLightboxInitialized) return;
            window.__sutraLightboxInitialized = true;

            const root = document.getElementById('sutra-image-lightbox');
            if (!root) return;

            const titleEl = root.querySelector('[data-lb-title]');
            const subtitleEl = root.querySelector('[data-lb-subtitle]');
            const counterEl = root.querySelector('[data-lb-counter]');
            const frameEl = root.querySelector('[data-lb-frame]');
            const imgEl = root.querySelector('[data-lb-img]');
            const downloadEl = root.querySelector('[data-lb-download]');
            const prevBtn = root.querySelector('[data-lb-prev]');
            const nextBtn = root.querySelector('[data-lb-next]');
            const zoomBtn = root.querySelector('[data-lb-zoom]');
            const closeBtn = root.querySelector('[data-lb-close]');

            let items = [];
            let currentIndex = 0;

            function renderCurrent() {
                const item = items[currentIndex];
                if (!item) return;

                imgEl.src = item.src;
                imgEl.alt = item.title || 'Image preview';
                titleEl.textContent = item.title || 'Image Preview';

                if (item.subtitle) {
                    subtitleEl.textContent = item.subtitle;
                    subtitleEl.hidden = false;
                } else {
                    subtitleEl.hidden = true;
                }

                frameEl.setAttribute('data-white', item.white ? 'true' : 'false');
                frameEl.setAttribute('data-zoomed', 'false');
                downloadEl.href = item.src;

                const hasMultiple = items.length > 1;
                prevBtn.hidden = !hasMultiple;
                nextBtn.hidden = !hasMultiple;
                counterEl.hidden = !hasMultiple;
                if (hasMultiple) {
                    counterEl.textContent = `${currentIndex + 1} / ${items.length}`;
                }
            }

            function openGallery(galleryItems, startIndex = 0) {
                if (!galleryItems.length) return;
                items = galleryItems;
                currentIndex = Math.max(0, Math.min(startIndex, galleryItems.length - 1));
                renderCurrent();
                root.setAttribute('data-open', 'true');
                document.documentElement.style.overflow = 'hidden';
            }

            function closeGallery() {
                root.setAttribute('data-open', 'false');
                frameEl.setAttribute('data-zoomed', 'false');
                document.documentElement.style.overflow = '';
            }

            function step(delta) {
                if (items.length <= 1) return;
                currentIndex = (currentIndex + delta + items.length) % items.length;
                renderCurrent();
            }

            function toggleZoom() {
                const zoomed = frameEl.getAttribute('data-zoomed') === 'true';
                frameEl.setAttribute('data-zoomed', zoomed ? 'false' : 'true');
            }

            window.SutraLightbox = { open: openGallery, close: closeGallery };

            prevBtn.addEventListener('click', () => step(-1));
            nextBtn.addEventListener('click', () => step(1));
            zoomBtn.addEventListener('click', toggleZoom);
            imgEl.addEventListener('click', toggleZoom);
            closeBtn.addEventListener('click', closeGallery);

            root.addEventListener('click', (event) => {
                if (event.target === root || event.target.hasAttribute('data-lb-stage')) {
                    closeGallery();
                }
            });

            document.addEventListener('keydown', (event) => {
                if (root.getAttribute('data-open') !== 'true') return;
                if (event.key === 'Escape') closeGallery();
                if (event.key === 'ArrowLeft') step(-1);
                if (event.key === 'ArrowRight') step(1);
            });

            function collectTableGallery(clickedImg) {
                const container = clickedImg.closest('.fi-ta-ctn') || clickedImg.closest('table') || document;
                const imgs = Array.from(container.querySelectorAll('.fi-ta-image img')).filter((img) => Boolean(img.currentSrc || img.src));
                const gallery = imgs.map((img) => {
                    const row = img.closest('tr');
                    const cell = img.closest('td');
                    const headerIndex = cell ? cell.cellIndex : -1;
                    const table = img.closest('table');
                    const headerText = headerIndex >= 0 && table?.tHead?.rows?.[0]?.cells?.[headerIndex]
                        ? table.tHead.rows[0].cells[headerIndex].textContent.trim()
                        : 'Image';

                    let rowTitle = '';
                    if (row) {
                        const firstTextCell = Array.from(row.cells).find((td) => !td.querySelector('.fi-ta-image') && td.textContent.trim().length > 0);
                        if (firstTextCell) {
                            rowTitle = firstTextCell.textContent.trim().replace(/\s+/g, ' ');
                        }
                    }

                    return {
                        src: img.currentSrc || img.src,
                        title: rowTitle || headerText || 'Image Preview',
                        subtitle: rowTitle && headerText ? headerText : '',
                        white: headerText.toLowerCase().includes('qr'),
                    };
                });

                const idx = imgs.indexOf(clickedImg);
                return { gallery, idx: idx >= 0 ? idx : 0 };
            }

            document.addEventListener('click', (event) => {
                const target = event.target;
                if (!(target instanceof Element)) return;

                const trigger = target.closest('[data-lightbox-src]');
                if (trigger) {
                    event.preventDefault();
                    event.stopPropagation();

                    const group = trigger.getAttribute('data-lightbox-group');
                    if (group) {
                        const groupEls = Array.from(document.querySelectorAll(`[data-lightbox-group="${CSS.escape(group)}"]`));
                        const gallery = groupEls.map((el) => ({
                            src: el.getAttribute('data-lightbox-src'),
                            title: el.getAttribute('data-lightbox-title') || 'Image Preview',
                            subtitle: el.getAttribute('data-lightbox-subtitle') || '',
                            white: el.getAttribute('data-lightbox-white') === 'true',
                        }));
                        openGallery(gallery, Math.max(0, groupEls.indexOf(trigger)));
                        return;
                    }

                    openGallery([{
                        src: trigger.getAttribute('data-lightbox-src'),
                        title: trigger.getAttribute('data-lightbox-title') || 'Image Preview',
                        subtitle: trigger.getAttribute('data-lightbox-subtitle') || '',
                        white: trigger.getAttribute('data-lightbox-white') === 'true',
                    }], 0);
                    return;
                }

                const tableImg = target.closest('.fi-ta-image img') || (target.classList.contains('fi-ta-image') ? target.querySelector('img') : null);
                if (tableImg && (tableImg.currentSrc || tableImg.src)) {
                    event.preventDefault();
                    event.stopPropagation();
                    const { gallery, idx } = collectTableGallery(tableImg);
                    openGallery(gallery, idx);
                }
            }, true);
        })();
    </script>
@endonce
