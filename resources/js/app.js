import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

function prefersReducedMotion() {
    return window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

function updateScrollProgress() {
    const bar = document.getElementById('hcn-scroll-progress');
    if (!bar) return;
    const scroller = document.querySelector('main.admin-workspace');
    const isAdminDesktop = scroller && window.innerWidth >= 1024 && scroller.scrollHeight > scroller.clientHeight;
    const scrollTop = isAdminDesktop ? scroller.scrollTop : window.scrollY;
    const docHeight = isAdminDesktop
        ? scroller.scrollHeight - scroller.clientHeight
        : document.documentElement.scrollHeight - window.innerHeight;
    const pct = docHeight > 0 ? Math.min(100, Math.max(0, (scrollTop / docHeight) * 100)) : 0;
    bar.style.width = `${pct}%`;
}

function bindInteractiveEffects(root = document) {
    const reduced = prefersReducedMotion();
    const scope = root && typeof root.querySelectorAll === 'function' ? root : document;

    // Cursor spotlight coordinates for bento cards
    scope.querySelectorAll('.spotlight-card').forEach((card) => {
        if (card.dataset.spotlightBound || card.closest('.fixed')) return;
        card.dataset.spotlightBound = '1';
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            card.style.setProperty('--mouse-x', `${e.clientX - rect.left}px`);
            card.style.setProperty('--mouse-y', `${e.clientY - rect.top}px`);
        });
    });

    // Subtle 3D tilt hover & magnetic pull on desktop (never inside fixed modals)
    if (!reduced && window.innerWidth >= 1024) {
        scope.querySelectorAll('[data-tilt]').forEach((el) => {
            if (el.dataset.tiltBound || el.closest('.fixed')) return;
            el.dataset.tiltBound = '1';
            el.addEventListener('mousemove', (e) => {
                const rect = el.getBoundingClientRect();
                const x = (e.clientX - rect.left) / rect.width - 0.5;
                const y = (e.clientY - rect.top) / rect.height - 0.5;
                gsap.to(el, {
                    rotateY: x * 4.5,
                    rotateX: -y * 4.5,
                    transformPerspective: 950,
                    duration: 0.35,
                    ease: 'power2.out',
                });
            });
            el.addEventListener('mouseleave', () => {
                gsap.to(el, { rotateY: 0, rotateX: 0, duration: 0.55, ease: 'power3.out' });
            });
        });

        scope.querySelectorAll('[data-magnetic]').forEach((el) => {
            if (el.dataset.magneticBound || el.closest('.fixed')) return;
            el.dataset.magneticBound = '1';
            el.addEventListener('mousemove', (e) => {
                const rect = el.getBoundingClientRect();
                const dx = (e.clientX - (rect.left + rect.width / 2)) * 0.16;
                const dy = (e.clientY - (rect.top + rect.height / 2)) * 0.16;
                gsap.to(el, { x: dx, y: dy, duration: 0.3, ease: 'power2.out' });
            });
            el.addEventListener('mouseleave', () => {
                gsap.to(el, { x: 0, y: 0, duration: 0.5, ease: 'elastic.out(1, 0.5)' });
            });
        });
    }
}

function initHospitalityMotion() {
    ScrollTrigger.getAll().forEach((trigger) => trigger.kill());

    if (!window.__hcnScrollProgressBound) {
        window.__hcnScrollProgressBound = true;
        window.addEventListener('scroll', updateScrollProgress, { passive: true });
    }
    const adminScroller = document.querySelector('main.admin-workspace');
    if (adminScroller && !adminScroller.dataset.progressBound) {
        adminScroller.dataset.progressBound = '1';
        adminScroller.addEventListener('scroll', updateScrollProgress, { passive: true });
    }
    updateScrollProgress();

    const reduced = prefersReducedMotion();

    // Monogram split-curtain reveal (once per browser session, < 550ms)
    const curtain = document.getElementById('hcn-entry-curtain');
    if (curtain) {
        if (sessionStorage.getItem('hcn_curtain_seen') || reduced) {
            curtain.remove();
        } else {
            sessionStorage.setItem('hcn_curtain_seen', '1');
            gsap.to(curtain, {
                yPercent: -100,
                duration: 0.55,
                delay: 0.15,
                ease: 'power3.inOut',
                onComplete: () => curtain.remove(),
            });
        }
    }

    bindInteractiveEffects(document);

    if (reduced) {
        document.querySelectorAll('[data-reveal], [data-reveal-left], [data-reveal-right], [data-reveal-scale], [data-hero-stagger], .admin-stagger-in > *').forEach((el) => {
            el.style.opacity = '1';
            el.style.transform = 'none';
        });
        return;
    }

    // Hero kinetic staggered reveal
    const heroItems = Array.from(document.querySelectorAll('[data-hero-stagger]')).filter((el) => !el.dataset.hcnRevealed);
    if (heroItems.length) {
        heroItems.forEach((el) => { el.dataset.hcnRevealed = '1'; });
        gsap.fromTo(
            heroItems,
            { y: 26, opacity: 0 },
            { y: 0, opacity: 1, duration: 0.85, stagger: 0.09, ease: 'power3.out', clearProps: 'transform' }
        );
    }

    // Directional Scroll-triggered section reveals
    document.querySelectorAll('[data-reveal]').forEach((el) => {
        if (el.dataset.hcnRevealed) return;
        el.dataset.hcnRevealed = '1';
        gsap.fromTo(
            el,
            { y: 28, opacity: 0 },
            {
                y: 0,
                opacity: 1,
                duration: 0.75,
                ease: 'power3.out',
                clearProps: 'transform',
                scrollTrigger: { trigger: el, start: 'top 92%', once: true },
            }
        );
    });

    document.querySelectorAll('[data-reveal-left]').forEach((el) => {
        if (el.dataset.hcnRevealed) return;
        el.dataset.hcnRevealed = '1';
        gsap.fromTo(
            el,
            { x: -32, opacity: 0 },
            {
                x: 0,
                opacity: 1,
                duration: 0.8,
                ease: 'power3.out',
                clearProps: 'transform',
                scrollTrigger: { trigger: el, start: 'top 92%', once: true },
            }
        );
    });

    document.querySelectorAll('[data-reveal-right]').forEach((el) => {
        if (el.dataset.hcnRevealed) return;
        el.dataset.hcnRevealed = '1';
        gsap.fromTo(
            el,
            { x: 32, opacity: 0 },
            {
                x: 0,
                opacity: 1,
                duration: 0.8,
                ease: 'power3.out',
                clearProps: 'transform',
                scrollTrigger: { trigger: el, start: 'top 92%', once: true },
            }
        );
    });

    document.querySelectorAll('[data-reveal-scale]').forEach((el) => {
        if (el.dataset.hcnRevealed) return;
        el.dataset.hcnRevealed = '1';
        gsap.fromTo(
            el,
            { scale: 0.95, opacity: 0 },
            {
                scale: 1,
                opacity: 1,
                duration: 0.75,
                ease: 'power2.out',
                clearProps: 'transform',
                scrollTrigger: { trigger: el, start: 'top 92%', once: true },
            }
        );
    });

    // Subtle parallax elements
    document.querySelectorAll('[data-parallax]').forEach((el) => {
        if (el.dataset.hcnRevealed) return;
        el.dataset.hcnRevealed = '1';
        const yOffset = parseFloat(el.dataset.parallax || '36');
        gsap.to(el, {
            y: yOffset,
            ease: 'none',
            scrollTrigger: {
                trigger: el.parentElement || el,
                start: 'top bottom',
                end: 'bottom top',
                scrub: 0.6,
            },
        });
    });

    // Staggered bento grids
    document.querySelectorAll('[data-stagger-grid]').forEach((grid) => {
        if (grid.dataset.hcnRevealed) return;
        grid.dataset.hcnRevealed = '1';
        const children = grid.querySelectorAll('[data-stagger-item]');
        if (!children.length) return;
        gsap.fromTo(
            children,
            { y: 24, opacity: 0 },
            {
                y: 0,
                opacity: 1,
                duration: 0.65,
                stagger: 0.08,
                ease: 'power2.out',
                clearProps: 'transform',
                scrollTrigger: { trigger: grid, start: 'top 85%', once: true },
            }
        );
    });

    // Admin workspace subtle fade arrival (ONCE per page visit; never apply transform on Livewire root so position:fixed modals never shift)
    document.querySelectorAll('.admin-stagger-in').forEach((container) => {
        if (container.dataset.hcnRevealed) return;
        container.dataset.hcnRevealed = '1';
        if (container.querySelector('.fixed')) return;
        const blocks = Array.from(container.children).slice(0, 6);
        if (!blocks.length) return;
        gsap.fromTo(
            blocks,
            { opacity: 0 },
            { opacity: 1, duration: 0.24, ease: 'power2.out', clearProps: 'opacity' }
        );
    });

    // Heritage numeric count-up
    document.querySelectorAll('[data-counter]').forEach((el) => {
        if (el.dataset.hcnRevealed) return;
        el.dataset.hcnRevealed = '1';
        const target = parseFloat(el.dataset.counter || '0');
        const suffix = el.dataset.suffix || '';
        const decimals = parseInt(el.dataset.decimals || '0', 10);
        const state = { val: 0 };
        gsap.to(state, {
            val: target,
            duration: 1.5,
            ease: 'power2.out',
            scrollTrigger: { trigger: el, start: 'top 88%', once: true },
            onUpdate: () => {
                el.textContent = state.val.toFixed(decimals) + suffix;
            },
        });
    });
}

/* ============================================================================
   UNIVERSAL CLIENT-SIDE JS PAGINATOR FOR EVERY TABLE & LIST
   ============================================================================ */
window.__hcnPagerState = window.__hcnPagerState || new Map();
window.__hcnPagerBarCache = window.__hcnPagerBarCache || new Map();

function buildPageWindow(current, total) {
    if (total <= 7) {
        return Array.from({ length: total }, (_, i) => i + 1);
    }
    const pages = new Set([1, 2, current - 1, current, current + 1, total - 1, total]);
    const sorted = Array.from(pages)
        .filter((p) => p >= 1 && p <= total)
        .sort((a, b) => a - b);

    const out = [];
    for (let i = 0; i < sorted.length; i++) {
        if (i > 0 && sorted[i] - sorted[i - 1] > 1) {
            out.push('...');
        }
        out.push(sorted[i]);
    }
    return out;
}

function getPaginatorTargets() {
    const targets = [];

    document.querySelectorAll('table:not([data-no-paginate])').forEach((table, idx) => {
        if (table.closest('.fixed, [role="dialog"], [data-modal-root]')) return;
        const tbody = table.tBodies && table.tBodies[0];
        if (!tbody) return;
        const allRows = Array.from(tbody.querySelectorAll(':scope > tr'));
        const realRows = allRows.filter((tr) => {
            const firstTd = tr.children[0];
            return !(tr.children.length === 1 && firstTd && firstTd.hasAttribute('colspan'));
        });

        const key = table.dataset.pagerKey || `${window.location.pathname}:table:${idx}`;
        const defaultSize = parseInt(table.dataset.pageSize || '8', 10) || 8;
        const overflowParent = table.closest('.overflow-x-auto');
        const insertAnchor = overflowParent || table;

        targets.push({
            key,
            kind: 'table',
            container: table,
            items: realRows,
            defaultSize,
            standalone: !overflowParent,
            insertAnchor,
        });
    });

    document.querySelectorAll('[data-js-list]').forEach((listEl, idx) => {
        if (listEl.closest('.fixed, [role="dialog"], [data-modal-root]')) return;
        const children = Array.from(listEl.children).filter((child) => {
            if (child.classList.contains('hcn-js-paginator')) return false;
            if (child.hasAttribute('data-empty-placeholder')) return false;
            if (listEl.children.length === 1 && child.tagName === 'P' && child.querySelectorAll('a,button,input').length === 0) {
                return false;
            }
            return true;
        });

        const key = listEl.dataset.pagerKey || `${window.location.pathname}:list:${idx}`;
        const defaultSize = parseInt(listEl.dataset.pageSize || '6', 10) || 6;

        targets.push({
            key,
            kind: 'list',
            container: listEl,
            items: children,
            defaultSize,
            standalone: true,
            insertAnchor: listEl,
        });
    });

    return targets;
}

/**
 * Detach dynamically injected JS paginator bars & auto-serial cells right BEFORE Livewire morphs a component.
 * Keeping the component DOM 1-to-1 aligned with Blade HTML prevents Livewire's comment-block walker
 * (`<!--[if BLOCK]><![endif]-->`) from misaligning and destroying/cloning open popup modals or file inputs.
 */
function detachJsPaginationBeforeMorph(rootEl) {
    const scope = rootEl && typeof rootEl.querySelectorAll === 'function' ? rootEl : document;

    scope.querySelectorAll('.hcn-js-paginator').forEach((bar) => {
        if (bar.dataset.pagerFor) {
            window.__hcnPagerBarCache.set(bar.dataset.pagerFor, bar);
        }
        bar.remove();
    });

    scope.querySelectorAll('[data-auto-serial-th], [data-auto-serial-td], [data-auto-serial-badge]').forEach((node) => {
        node.remove();
    });

    scope.querySelectorAll('[data-colspan-adjusted]').forEach((cell) => {
        const cs = parseInt(cell.getAttribute('colspan') || '2', 10) || 2;
        cell.setAttribute('colspan', String(Math.max(1, cs - 1)));
        cell.removeAttribute('data-colspan-adjusted');
    });

    scope.querySelectorAll('[data-hcn-paged-item]').forEach((item) => {
        item.style.display = '';
        item.removeAttribute('data-hcn-paged-item');
    });
}

function removeOrphanPaginators() {
    document.querySelectorAll('.hcn-js-paginator').forEach((bar) => {
        if (!bar.dataset.pagerFor || !window.__hcnActivePagerKeys?.has(bar.dataset.pagerFor)) {
            bar.remove();
        }
    });
    if (window.__hcnPagerBarCache && window.__hcnActivePagerKeys) {
        Array.from(window.__hcnPagerBarCache.keys()).forEach((k) => {
            if (!window.__hcnActivePagerKeys.has(k)) {
                window.__hcnPagerBarCache.delete(k);
            }
        });
    }
}

function mountPaginatorBar(bar, insertAnchor) {
    const parentDisplay = insertAnchor.parentElement ? window.getComputedStyle(insertAnchor.parentElement).display : '';
    const anchorDisplay = window.getComputedStyle(insertAnchor).display || '';
    if (parentDisplay.includes('grid')) {
        if (insertAnchor.matches('[data-js-list]') && !anchorDisplay.includes('grid')) {
            insertAnchor.appendChild(bar);
        } else {
            bar.style.gridColumn = '1 / -1';
            insertAnchor.insertAdjacentElement('afterend', bar);
        }
    } else {
        bar.style.gridColumn = '';
        insertAnchor.insertAdjacentElement('afterend', bar);
    }
}

function applyJsPaginationTarget(target) {
    const { key, items, defaultSize, standalone, insertAnchor } = target;
    let state = window.__hcnPagerState.get(key);
    if (!state) {
        state = { page: 1, pageSize: defaultSize, query: '' };
        window.__hcnPagerState.set(key, state);
    }

    let bar = document.querySelector(`.hcn-js-paginator[data-pager-for="${CSS.escape(key)}"]`);
    if (!bar && window.__hcnPagerBarCache.has(key)) {
        bar = window.__hcnPagerBarCache.get(key);
    }
    if (!bar) {
        bar = document.createElement('div');
        bar.className = `hcn-js-paginator${standalone ? ' hcn-js-paginator-standalone' : ''}`;
        bar.setAttribute('wire:ignore', '');
        bar.dataset.pagerFor = key;

        const leftGroup = document.createElement('div');
        leftGroup.className = 'flex flex-wrap items-center gap-2.5';

        const searchInput = document.createElement('input');
        searchInput.type = 'search';
        searchInput.placeholder = 'Filter rows...';
        searchInput.setAttribute('aria-label', 'Filter table or list rows');
        searchInput.className = 'w-36 sm:w-44';
        searchInput.addEventListener('input', (e) => {
            const currentTarget = bar.__hcnCurrentTarget;
            if (!currentTarget) return;
            const st = window.__hcnPagerState.get(currentTarget.key);
            if (!st) return;
            st.query = e.target.value;
            st.page = 1;
            applyJsPaginationTarget(currentTarget);
        });

        const countSpan = document.createElement('span');
        countSpan.className = 'hcn-pager-count font-mono text-[11px] font-medium tabular-nums opacity-80';

        leftGroup.appendChild(searchInput);
        leftGroup.appendChild(countSpan);

        const rightGroup = document.createElement('div');
        rightGroup.className = 'hcn-pager-right flex flex-wrap items-center gap-2';

        bar.appendChild(leftGroup);
        bar.appendChild(rightGroup);
    }

    bar.__hcnCurrentTarget = target;
    window.__hcnPagerBarCache.set(key, bar);
    if (!bar.isConnected) {
        mountPaginatorBar(bar, insertAnchor);
    }

    const searchInputEl = bar.querySelector('input[type="search"]');
    if (searchInputEl && searchInputEl.value !== state.query) {
        searchInputEl.value = state.query;
    }

    const normalizedQuery = state.query.trim().toLowerCase();
    const matched = [];
    items.forEach((item) => {
        item.setAttribute('data-hcn-paged-item', '1');
        const text = (item.textContent || '').toLowerCase();
        const hits = normalizedQuery === '' || text.includes(normalizedQuery);
        if (hits) {
            matched.push(item);
        } else {
            item.style.display = 'none';
        }
    });

    const totalMatched = matched.length;
    const totalAll = items.length;
    const effectiveSize = state.pageSize >= 9999 ? Math.max(1, totalMatched) : Math.max(1, state.pageSize);
    const totalPages = Math.max(1, Math.ceil(totalMatched / effectiveSize));
    if (state.page > totalPages) state.page = totalPages;
    if (state.page < 1) state.page = 1;

    const startIdx = (state.page - 1) * effectiveSize;
    const endIdx = Math.min(startIdx + effectiveSize, totalMatched);

    const isAdminScope = Boolean(target.container.closest('.admin-workspace')) && !target.container.hasAttribute('data-no-serial');
    const isPublicMarketingScope = !target.container.closest('.admin-workspace') && !key.includes('login-demo-users');
    if (isPublicMarketingScope && totalAll <= defaultSize && state.query.trim() === '') {
        bar.style.display = 'none';
    } else {
        bar.style.display = '';
    }
    if (isAdminScope && target.kind === 'table') {
        const theadRow = target.container.tHead && target.container.tHead.rows[0];
        if (theadRow) {
            const firstTh = theadRow.children[0];
            const firstThText = (firstTh?.textContent || '').trim().toLowerCase();
            const hasAutoSerial = Boolean(firstTh && firstTh.hasAttribute('data-auto-serial-th'));
            const hasExplicitSerial = Boolean(firstTh && (
                firstTh.hasAttribute('data-serial-col') ||
                firstThText === 's.no.' ||
                firstThText === 's.no' ||
                firstThText === '#' ||
                firstThText === 'sr.'
            ));
            if (!hasExplicitSerial && !hasAutoSerial) {
                const th = document.createElement('th');
                th.setAttribute('data-auto-serial-th', 'true');
                th.className = 'w-14 px-3.5 py-3 text-left font-mono text-[10px] font-bold uppercase tracking-wider text-obsidian/60';
                th.textContent = 'S.No.';
                theadRow.insertBefore(th, firstTh || null);
            }
            const tbody = target.container.tBodies && target.container.tBodies[0];
            if (tbody && !hasExplicitSerial) {
                Array.from(tbody.querySelectorAll(':scope > tr')).forEach((tr) => {
                    const onlyTd = tr.children[0];
                    if (tr.children.length === 1 && onlyTd && onlyTd.hasAttribute('colspan') && !onlyTd.hasAttribute('data-colspan-adjusted')) {
                        const cs = parseInt(onlyTd.getAttribute('colspan') || '1', 10) || 1;
                        onlyTd.setAttribute('colspan', String(cs + 1));
                        onlyTd.setAttribute('data-colspan-adjusted', 'true');
                    }
                });
            }
            items.forEach((tr) => {
                const firstCell = tr.children[0];
                if (!firstCell) return;
                if (!firstCell.hasAttribute('data-serial-cell') && !firstCell.hasAttribute('data-auto-serial-td') && !hasExplicitSerial) {
                    const td = document.createElement('td');
                    td.setAttribute('data-auto-serial-td', 'true');
                    td.className = 'px-3.5 py-3 font-mono text-xs font-bold tabular-nums text-obsidian/65';
                    tr.insertBefore(td, firstCell);
                }
            });
        }
    }

    matched.forEach((item, idx) => {
        item.style.display = idx >= startIdx && idx < endIdx ? '' : 'none';
        if (isAdminScope) {
            const serialNum = idx + 1;
            if (target.kind === 'table') {
                const serialCell = item.querySelector(':scope > [data-serial-cell], :scope > [data-auto-serial-td]');
                if (serialCell) {
                    serialCell.textContent = String(serialNum);
                }
            } else if (target.kind === 'list') {
                let badge = item.querySelector('[data-serial-badge], [data-auto-serial-badge]');
                if (!badge) {
                    badge = document.createElement('span');
                    badge.setAttribute('data-auto-serial-badge', 'true');
                    badge.className = 'mr-1.5 inline-flex items-center rounded-md bg-obsidian/10 px-1.5 py-0.5 font-mono text-[10px] font-bold tabular-nums text-obsidian/75';
                    item.insertBefore(badge, item.firstChild);
                }
                badge.textContent = `#${serialNum}`;
            }
        }
    });

    const summaryText = totalAll === 0
        ? '0 records'
        : totalMatched === 0
            ? `0 matching of ${totalAll}`
            : `Showing ${startIdx + 1}–${endIdx} of ${totalMatched}`;

    const countSpan = bar.querySelector('.hcn-pager-count');
    if (countSpan) {
        countSpan.textContent = summaryText;
    }

    const pageOptions = Array.from(new Set([defaultSize, 5, 8, 10, 25, 50]))
        .sort((a, b) => a - b);

    const pageWindow = buildPageWindow(state.page, totalPages);

    const rightGroup = bar.querySelector('.hcn-pager-right');
    if (!rightGroup) return;
    rightGroup.innerHTML = '';

    const sizeLabel = document.createElement('label');
    sizeLabel.className = 'flex items-center gap-1.5 text-[11px] opacity-80';
    sizeLabel.textContent = 'Rows:';

    const sizeSelect = document.createElement('select');
    sizeSelect.setAttribute('aria-label', 'Rows per page');
    pageOptions.forEach((optVal) => {
        const opt = document.createElement('option');
        opt.value = String(optVal);
        opt.textContent = String(optVal);
        if (state.pageSize === optVal) opt.selected = true;
        sizeSelect.appendChild(opt);
    });
    const allOpt = document.createElement('option');
    allOpt.value = '9999';
    allOpt.textContent = 'All';
    if (state.pageSize >= 9999) allOpt.selected = true;
    sizeSelect.appendChild(allOpt);

    sizeSelect.addEventListener('change', (e) => {
        const currentTarget = bar.__hcnCurrentTarget || target;
        state.pageSize = parseInt(e.target.value, 10) || defaultSize;
        state.page = 1;
        applyJsPaginationTarget(currentTarget);
    });
    sizeLabel.appendChild(sizeSelect);
    rightGroup.appendChild(sizeLabel);

    const navCluster = document.createElement('div');
    navCluster.className = 'flex items-center gap-1';

    const prevBtn = document.createElement('button');
    prevBtn.type = 'button';
    prevBtn.className = 'hcn-js-page-btn';
    prevBtn.textContent = '‹ Prev';
    prevBtn.disabled = state.page <= 1;
    prevBtn.addEventListener('click', () => {
        const currentTarget = bar.__hcnCurrentTarget || target;
        if (state.page > 1) {
            state.page -= 1;
            applyJsPaginationTarget(currentTarget);
        }
    });
    navCluster.appendChild(prevBtn);

    pageWindow.forEach((p) => {
        if (p === '...') {
            const dots = document.createElement('span');
            dots.className = 'px-1 font-mono text-[11px] opacity-55';
            dots.textContent = '…';
            navCluster.appendChild(dots);
            return;
        }
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = `hcn-js-page-btn${p === state.page ? ' is-active' : ''}`;
        btn.textContent = String(p);
        btn.addEventListener('click', () => {
            const currentTarget = bar.__hcnCurrentTarget || target;
            state.page = p;
            applyJsPaginationTarget(currentTarget);
        });
        navCluster.appendChild(btn);
    });

    const nextBtn = document.createElement('button');
    nextBtn.type = 'button';
    nextBtn.className = 'hcn-js-page-btn';
    nextBtn.textContent = 'Next ›';
    nextBtn.disabled = state.page >= totalPages;
    nextBtn.addEventListener('click', () => {
        const currentTarget = bar.__hcnCurrentTarget || target;
        if (state.page < totalPages) {
            state.page += 1;
            applyJsPaginationTarget(currentTarget);
        }
    });
    navCluster.appendChild(nextBtn);

    rightGroup.appendChild(navCluster);
}

function syncJsPaginationNow() {
    if (window.__hcnIsPrinting) return;
    const targets = getPaginatorTargets();
    window.__hcnActivePagerKeys = new Set(targets.map((t) => t.key));
    removeOrphanPaginators();
    targets.forEach(applyJsPaginationTarget);
}

function expandAllPaginatedRowsForPrint() {
    window.__hcnIsPrinting = true;
    document.querySelectorAll('[data-hcn-paged-item]').forEach((item) => {
        if (item.dataset.prePrintDisplay === undefined) {
            item.dataset.prePrintDisplay = item.style.display || '';
        }
        item.style.display = '';
    });
}

function restorePaginatedRowsAfterPrint() {
    window.__hcnIsPrinting = false;
    document.querySelectorAll('[data-hcn-paged-item]').forEach((item) => {
        if (item.dataset.prePrintDisplay !== undefined) {
            item.style.display = item.dataset.prePrintDisplay;
            delete item.dataset.prePrintDisplay;
        }
    });
    syncJsPaginationNow();
}

if (!window.__hcnPrintHooksBound) {
    window.__hcnPrintHooksBound = true;
    window.addEventListener('beforeprint', expandAllPaginatedRowsForPrint);
    window.addEventListener('afterprint', restorePaginatedRowsAfterPrint);
}

window.hcnPrintPage = function () {
    expandAllPaginatedRowsForPrint();
    setTimeout(() => {
        window.print();
        setTimeout(restorePaginatedRowsAfterPrint, 350);
    }, 60);
};

window.hcnCopyText = function (text, label = 'Copied to clipboard') {
    const val = String(text || '').trim();
    if (!val) return;
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(val).then(() => {
            if (typeof window.hcnToast === 'function') {
                window.hcnToast({ type: 'info', title: 'Copied', message: `${label}: ${val}` });
            }
        });
    }
};

let __pagerRaf = null;
function initJsPagination() {
    if (__pagerRaf) cancelAnimationFrame(__pagerRaf);
    __pagerRaf = requestAnimationFrame(() => {
        syncJsPaginationNow();
    });
}

function bootAllEnhancements() {
    initHospitalityMotion();
    initJsPagination();
}

document.addEventListener('DOMContentLoaded', bootAllEnhancements);
document.addEventListener('livewire:navigated', bootAllEnhancements);

document.addEventListener('livewire:init', () => {
    if (!window.Livewire || typeof window.Livewire.hook !== 'function' || window.__hcnLivewireHooksBound) {
        return;
    }
    window.__hcnLivewireHooksBound = true;

    // Cleanly detach injected paginators & serial cells BEFORE morph so modals & file inputs stay 100% intact
    window.Livewire.hook('morph', ({ el }) => {
        detachJsPaginationBeforeMorph(el);
    });

    window.Livewire.hook('island.morph', ({ startNode }) => {
        if (startNode?.parentElement) {
            detachJsPaginationBeforeMorph(startNode.parentElement);
        }
    });

    // Re-attach paginators synchronously right after morph completes (before browser paint), NEVER re-running GSAP page stagger
    window.Livewire.hook('morphed', ({ el }) => {
        syncJsPaginationNow();
        bindInteractiveEffects(el);
        updateScrollProgress();
    });

    window.Livewire.hook('island.morphed', ({ startNode }) => {
        syncJsPaginationNow();
        if (startNode?.parentElement) {
            bindInteractiveEffects(startNode.parentElement);
        }
        updateScrollProgress();
    });
});
