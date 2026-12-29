<?php
    $initialToasts = [];
    if (session()->has('error')) {
        $initialToasts[] = ['type' => 'error', 'title' => 'Action Failed', 'message' => (string) session('error')];
    }
    if (session()->has('warning')) {
        $initialToasts[] = ['type' => 'warning', 'title' => 'Attention', 'message' => (string) session('warning')];
    }
    if (session()->has('success')) {
        $initialToasts[] = ['type' => 'success', 'title' => 'Success', 'message' => (string) session('success')];
    }
    if (session()->has('status')) {
        $initialToasts[] = ['type' => 'success', 'title' => 'Updated', 'message' => (string) session('status')];
    }
?>

<div id="hcn-toast-viewport" wire:ignore
    class="no-print bh-no-print print:hidden pointer-events-none fixed top-4 right-4 z-[99995] flex w-[calc(100vw-1.75rem)] max-w-[390px] flex-col gap-2.5 sm:top-5 sm:right-5"
    aria-live="polite" aria-atomic="false">
</div>

<style wire:ignore>
    @keyframes hcnToastSlideIn {
        0% {
            opacity: 0;
            transform: translate3d(42px, -6px, 0) scale(0.95);
        }

        100% {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }
    }

    @keyframes hcnToastSlideOut {
        0% {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }

        100% {
            opacity: 0;
            transform: translate3d(48px, -4px, 0) scale(0.94);
        }
    }

    @keyframes hcnToastProgress {
        from {
            transform: scaleX(1);
        }

        to {
            transform: scaleX(0);
        }
    }

    .hcn-toast-card {
        pointer-events: auto;
        position: relative;
        overflow: hidden;
        border-radius: 1.15rem;
        background: linear-gradient(145deg, rgba(9, 15, 31, 0.96) 0%, rgba(15, 23, 42, 0.95) 100%);
        border: 1px solid rgba(255, 255, 255, 0.14);
        box-shadow:
            0 22px 48px -12px rgba(5, 10, 22, 0.62),
            0 0 0 1px rgba(255, 255, 255, 0.05),
            inset 0 1px 0 rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(20px) saturate(165%);
        -webkit-backdrop-filter: blur(20px) saturate(165%);
        color: #F8FAFC;
        animation: hcnToastSlideIn 0.34s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    .hcn-toast-card.is-leaving {
        animation: hcnToastSlideOut 0.24s cubic-bezier(0.4, 0, 1, 1) forwards;
    }

    .hcn-toast-card:hover .hcn-toast-timer-bar {
        animation-play-state: paused !important;
    }

    .hcn-toast-timer-bar {
        transform-origin: left center;
        animation-name: hcnToastProgress;
        animation-timing-function: linear;
        animation-fill-mode: forwards;
    }
</style>

<script wire:ignore>
    (function() {
        if (!window.__hcnToastBooted) {
            window.__hcnToastBooted = true;
            window.__hcnRecentToastFingerprints = new Map();

            const ICONS = {
                success: {
                    ring: 'rgba(14, 122, 254, 0.24)',
                    border: 'rgba(56, 189, 248, 0.45)',
                    bar: 'linear-gradient(90deg, #0052CC 0%, #0E7AFE 52%, #FF8A00 100%)',
                    accent: '#38BDF8',
                    svg: '<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>'
                },
                error: {
                    ring: 'rgba(244, 63, 94, 0.24)',
                    border: 'rgba(251, 113, 133, 0.50)',
                    bar: 'linear-gradient(90deg, #E11D48 0%, #F43F5E 60%, #FB923C 100%)',
                    accent: '#FDA4AF',
                    svg: '<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008v.008H12v-.008zm9-.75a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'
                },
                warning: {
                    ring: 'rgba(249, 115, 22, 0.24)',
                    border: 'rgba(251, 191, 36, 0.50)',
                    bar: 'linear-gradient(90deg, #EA580C 0%, #FF8A00 60%, #FACC15 100%)',
                    accent: '#FCD34D',
                    svg: '<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>'
                },
                info: {
                    ring: 'rgba(0, 82, 204, 0.26)',
                    border: 'rgba(96, 165, 250, 0.45)',
                    bar: 'linear-gradient(90deg, #0052CC 0%, #38BDF8 55%, #FF8A00 100%)',
                    accent: '#93C5FD',
                    svg: '<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'
                }
            };

            function normalizePayload(raw) {
                if (!raw) return null;
                if (typeof raw === 'string') {
                    return { type: 'info', title: 'Notification', message: raw, duration: 4600 };
                }
                const src = Array.isArray(raw) ? (raw[0] || {}) : (raw.detail && typeof raw.detail === 'object' && !Array.isArray(raw.detail) ? raw.detail : (Array.isArray(raw.detail) ? (raw.detail[0] || {}) : raw));
                const message = String(src.message || src.body || src.text || '').trim();
                if (!message) return null;
                const type = ['success', 'error', 'warning', 'info'].includes(String(src.type || '').toLowerCase())
                    ? String(src.type).toLowerCase()
                    : 'success';
                const defaultTitle = type === 'error'
                    ? 'Action Failed'
                    : (type === 'warning' ? 'Please Check' : (type === 'info' ? 'Update' : 'Saved & Synced'));
                return {
                    type,
                    title: String(src.title || defaultTitle).trim(),
                    message,
                    duration: Number(src.duration) > 800 ? Number(src.duration) : (type === 'error' ? 6400 : 4600)
                };
            }

            window.hcnToast = function(input) {
                const payload = normalizePayload(input);
                if (!payload) return;

                const fp = payload.type + '|' + payload.message;
                const now = Date.now();
                const prevTs = window.__hcnRecentToastFingerprints.get(fp) || 0;
                if (now - prevTs < 750) return;
                window.__hcnRecentToastFingerprints.set(fp, now);

                const viewport = document.getElementById('hcn-toast-viewport');
                if (!viewport) return;

                while (viewport.children.length >= 4) {
                    viewport.firstElementChild.remove();
                }

                const spec = ICONS[payload.type] || ICONS.success;
                const card = document.createElement('div');
                card.className = 'hcn-toast-card';
                card.style.borderColor = spec.border;

                const row = document.createElement('div');
                row.className = 'flex items-start gap-3 p-3.5 pr-3';

                const iconWrap = document.createElement('div');
                iconWrap.className = 'mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-xl';
                iconWrap.style.background = spec.ring;
                iconWrap.style.color = spec.accent;
                iconWrap.style.boxShadow = 'inset 0 0 0 1px ' + spec.border;
                iconWrap.innerHTML = spec.svg;

                const copyWrap = document.createElement('div');
                copyWrap.className = 'min-w-0 flex-1';

                const titleEl = document.createElement('p');
                titleEl.className = 'text-[11px] font-extrabold uppercase tracking-[0.16em]';
                titleEl.style.color = spec.accent;
                titleEl.textContent = payload.title;

                const msgEl = document.createElement('p');
                msgEl.className = 'mt-0.5 text-xs font-medium leading-relaxed text-slate-100/95 break-words';
                msgEl.textContent = payload.message;

                copyWrap.appendChild(titleEl);
                copyWrap.appendChild(msgEl);

                const closeBtn = document.createElement('button');
                closeBtn.type = 'button';
                closeBtn.setAttribute('aria-label', 'Dismiss notification');
                closeBtn.className = 'shrink-0 rounded-lg p-1 text-slate-400 transition hover:bg-white/10 hover:text-white';
                closeBtn.innerHTML = '<svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>';

                let dismissed = false;
                let removeTimer = null;
                let remaining = payload.duration;
                let startedAt = Date.now();

                const dismiss = () => {
                    if (dismissed) return;
                    dismissed = true;
                    clearTimeout(removeTimer);
                    card.classList.add('is-leaving');
                    setTimeout(() => card.remove(), 240);
                };

                closeBtn.addEventListener('click', dismiss);

                row.appendChild(iconWrap);
                row.appendChild(copyWrap);
                row.appendChild(closeBtn);
                card.appendChild(row);

                const track = document.createElement('div');
                track.className = 'h-[3px] w-full bg-white/10';
                const timerBar = document.createElement('div');
                timerBar.className = 'hcn-toast-timer-bar h-full w-full';
                timerBar.style.background = spec.bar;
                timerBar.style.animationDuration = payload.duration + 'ms';
                track.appendChild(timerBar);
                card.appendChild(track);

                card.addEventListener('mouseenter', () => {
                    clearTimeout(removeTimer);
                    remaining = Math.max(900, remaining - (Date.now() - startedAt));
                });
                card.addEventListener('mouseleave', () => {
                    startedAt = Date.now();
                    removeTimer = setTimeout(dismiss, remaining);
                });

                viewport.appendChild(card);
                removeTimer = setTimeout(dismiss, remaining);
            };

            ['hcn-toast', 'toast', 'notify'].forEach((evtName) => {
                window.addEventListener(evtName, (e) => window.hcnToast(e));
            });
        }

        const initial = <?php echo json_encode($initialToasts, 15, 512) ?>;
        if (Array.isArray(initial) && initial.length) {
            const flushInitial = () => initial.forEach((t, idx) => setTimeout(() => window.hcnToast(t), idx * 120));
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', flushInitial, { once: true });
            } else {
                flushInitial();
            }
        }
    })();
</script>
<?php /**PATH C:\abhi_workspace\hcn_new1\hcn\resources\views/partials/toast-notifications.blade.php ENDPATH**/ ?>