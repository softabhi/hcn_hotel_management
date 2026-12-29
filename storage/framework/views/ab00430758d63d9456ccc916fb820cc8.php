<?php
    $bhLoaderLogo = file_exists(public_path('images/logo_without_name_light.png'))
        ? asset('images/logo_without_name_light.png')
        : asset('images/logo_without_name_light.PNG');
    $enableInitialPreloader = $enableInitialPreloader ?? true;
    $preloaderSubtitle = $preloaderSubtitle ?? 'Kolkata Luxury Suites & Pod Collection';
?>

<div id="bh-loader-system">
    <style wire:ignore>
        @keyframes bhOrbitClockwise {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        @keyframes bhOrbitCounter {
            0% {
                transform: rotate(360deg);
            }

            100% {
                transform: rotate(0deg);
            }
        }

        @keyframes bhLogoBreathe3D {

            0%,
            100% {
                transform: translateY(0) scale(1) rotateY(0deg);
                filter: drop-shadow(0 12px 24px rgba(0, 82, 204, 0.35));
            }

            50% {
                transform: translateY(-7px) scale(1.06) rotateY(8deg);
                filter: drop-shadow(0 20px 34px rgba(255, 153, 0, 0.42));
            }
        }

        @keyframes bhLogoGlossSweep {
            0% {
                transform: translateX(-160%) skewX(-24deg);
            }

            55%,
            100% {
                transform: translateX(240%) skewX(-24deg);
            }
        }

        @keyframes bhSonarRipple {
            0% {
                transform: scale(0.82);
                opacity: 0.75;
            }

            100% {
                transform: scale(1.65);
                opacity: 0;
            }
        }

        @keyframes bhIndeterminateBar {
            0% {
                transform: translateX(-100%);
            }

            100% {
                transform: translateX(260%);
            }
        }

        /* Full-Screen Initial Preloader Stage */
        #bh-page-preloader {
            position: fixed;
            inset: 0;
            z-index: 99999;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background:
                radial-gradient(circle at 20% 20%, rgba(0, 82, 204, 0.24), transparent 45%),
                radial-gradient(circle at 80% 80%, rgba(255, 153, 0, 0.20), transparent 45%),
                radial-gradient(circle at 50% 50%, rgba(16, 185, 129, 0.12), transparent 55%),
                #060b17;
            transition: opacity 0.6s cubic-bezier(0.22, 1, 0.36, 1), visibility 0.6s ease, transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
        }

        #bh-page-preloader.bh-preloader-done {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transform: scale(1.04);
        }

        /* Center Orbital Emblem Rig */
        .bh-emblem-rig {
            position: relative;
            width: 154px;
            height: 154px;
            display: flex;
            align-items: center;
            justify-content: center;
            perspective: 800px;
        }

        /* Expanding Sonar Waves */
        .bh-sonar-ring {
            position: absolute;
            inset: 14px;
            border-radius: 9999px;
            border: 1.5px solid rgba(255, 153, 0, 0.45);
            animation: bhSonarRipple 2.4s cubic-bezier(0.16, 1, 0.3, 1) infinite;
            pointer-events: none;
        }

        .bh-sonar-ring-delayed {
            border-color: rgba(0, 82, 204, 0.55);
            animation-delay: 1.2s;
        }

        /* Outer Conic Orbit Ring */
        .bh-orbit-outer {
            position: absolute;
            inset: 0;
            border-radius: 9999px;
            border: 2px solid rgba(255, 255, 255, 0.07);
            border-top-color: #ff9900;
            border-right-color: #0052cc;
            box-shadow: 0 0 28px rgba(0, 82, 204, 0.28);
            animation: bhOrbitClockwise 2.1s linear infinite;
        }

        .bh-orbit-outer::after {
            content: "";
            position: absolute;
            top: 10px;
            right: 14px;
            width: 8px;
            height: 8px;
            border-radius: 9999px;
            background: #ff9900;
            box-shadow: 0 0 12px #ff9900;
        }

        /* Inner Dashed Counter-Rotating Ring */
        .bh-orbit-inner {
            position: absolute;
            inset: 14px;
            border-radius: 9999px;
            border: 2px dashed rgba(255, 255, 255, 0.16);
            border-bottom-color: #10b981;
            border-left-color: #ff9900;
            animation: bhOrbitCounter 3.2s linear infinite;
        }

        /* Glowing White Medallion Holding logo_without_name_light.png */
        .bh-logo-medallion {
            position: relative;
            z-index: 2;
            width: 94px;
            height: 94px;
            border-radius: 26px;
            background: linear-gradient(145deg, #ffffff 0%, #f1f5f9 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 15px;
            box-shadow:
                0 18px 40px rgba(0, 0, 0, 0.55),
                0 0 0 1px rgba(255, 255, 255, 0.8),
                inset 0 2px 6px rgba(255, 255, 255, 0.9);
            overflow: hidden;
            animation: bhLogoBreathe3D 2.6s ease-in-out infinite;
        }

        .bh-logo-medallion img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }

        /* Animated Light Sheen Directly Over Logo */
        .bh-logo-medallion::after {
            content: "";
            position: absolute;
            inset: -20%;
            width: 55%;
            background: linear-gradient(90deg,
                    transparent 0%,
                    rgba(255, 255, 255, 0.92) 50%,
                    transparent 100%);
            transform: translateX(-160%) skewX(-24deg);
            animation: bhLogoGlossSweep 2.4s cubic-bezier(0.22, 1, 0.36, 1) infinite;
            pointer-events: none;
        }

        /* Progress Track & Live Percentage */
        .bh-progress-shell {
            margin-top: 1.75rem;
            width: 230px;
            text-align: center;
        }

        .bh-progress-track {
            height: 4px;
            width: 100%;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.1);
            overflow: hidden;
            position: relative;
        }

        .bh-progress-fill {
            height: 100%;
            width: 12%;
            border-radius: 9999px;
            background: linear-gradient(90deg, #ff9900 0%, #0052cc 55%, #10b981 100%);
            box-shadow: 0 0 14px rgba(255, 153, 0, 0.65);
            transition: width 0.22s ease-out;
        }

        /* Compact Floating Livewire / Navigation Action Loader Overlay */
        .bh-livewire-loader-backdrop {
            position: fixed;
            inset: 0;
            z-index: 99990;
            background: rgba(6, 11, 23, 0.58);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            display: none;
            align-items: center;
            justify-content: center;
        }

        .bh-livewire-loader-backdrop.is-active {
            display: flex;
        }

        .bh-livewire-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 1.5rem 2rem;
            border-radius: 1.75rem;
            background: rgba(9, 17, 34, 0.94);
            border: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow: 0 28px 64px rgba(0, 0, 0, 0.65);
        }

        .bh-emblem-rig-sm {
            width: 108px;
            height: 108px;
        }

        .bh-emblem-rig-sm .bh-logo-medallion {
            width: 66px;
            height: 66px;
            border-radius: 18px;
            padding: 10px;
        }

        .bh-indeterminate-fill {
            height: 100%;
            width: 45%;
            border-radius: 9999px;
            background: linear-gradient(90deg, #ff9900, #0052cc, #10b981);
            animation: bhIndeterminateBar 1.15s ease-in-out infinite;
        }
    </style>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($enableInitialPreloader): ?>
        <div id="bh-page-preloader" wire:ignore role="status" aria-live="polite" aria-label="Loading BookingHai">
            <div class="bh-emblem-rig">
                <div class="bh-sonar-ring"></div>
                <div class="bh-sonar-ring bh-sonar-ring-delayed"></div>
                <div class="bh-orbit-outer"></div>
                <div class="bh-orbit-inner"></div>
                <div class="bh-logo-medallion">
                    <img src="<?php echo e($bhLoaderLogo); ?>" alt="BookingHai Logo">
                </div>
            </div>

            <div class="bh-progress-shell">
                <div
                    class="mb-2 flex items-center justify-between text-[10px] font-bold uppercase tracking-[0.26em] text-alabaster/85">
                    <span>BookingHai</span>
                    <span id="bh-preloader-percent" class="font-mono text-brass-light">0%</span>
                </div>
                <div class="bh-progress-track">
                    <div id="bh-preloader-bar" class="bh-progress-fill"></div>
                </div>
                <p class="mt-3 text-[11px] uppercase tracking-[0.18em] text-alabaster/65">
                    <?php echo e($preloaderSubtitle); ?>

                </p>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <div id="bh-nav-loader" wire:loading.delay.shortest.flex class="bh-livewire-loader-backdrop" aria-hidden="true">
        <div class="bh-livewire-card">
            <div class="bh-emblem-rig bh-emblem-rig-sm">
                <div class="bh-sonar-ring"></div>
                <div class="bh-orbit-outer"></div>
                <div class="bh-orbit-inner"></div>
                <div class="bh-logo-medallion">
                    <img src="<?php echo e($bhLoaderLogo); ?>" alt="BookingHai Loading">
                </div>
            </div>
            <p class="mt-3 text-[11px] font-bold uppercase tracking-[0.24em] text-white">Syncing Live Inventory</p>
            <div class="bh-progress-track mt-2.5" style="width: 150px;">
                <div class="bh-indeterminate-fill"></div>
            </div>
        </div>
    </div>

    <script wire:ignore>
        (function() {
            const preloader = document.getElementById('bh-page-preloader');
            const bar = document.getElementById('bh-preloader-bar');
            const pctText = document.getElementById('bh-preloader-percent');

            const hidePreloaderImmediately = (el) => {
                if (!el) return;
                el.classList.add('bh-preloader-done');
                el.style.display = 'none';
                el.dataset.bhDone = '1';
            };

            if (preloader) {
                // Skip full-screen preloader if already completed in this SPA session (e.g. wire:navigate back home)
                if (window.__bhInitialPreloaderDone || preloader.dataset.bhDone === '1') {
                    hidePreloaderImmediately(preloader);
                } else {
                    let progress = 8;
                    let closed = false;

                    if (bar) bar.style.width = progress + '%';
                    if (pctText) pctText.textContent = progress + '%';

                    const ticker = setInterval(() => {
                        if (progress < 88) {
                            progress += Math.max(2, Math.round((90 - progress) * 0.18));
                            if (bar) bar.style.width = progress + '%';
                            if (pctText) pctText.textContent = progress + '%';
                        }
                    }, 75);

                    const finishPreloader = () => {
                        if (closed) return;
                        closed = true;
                        window.__bhInitialPreloaderDone = true;
                        clearInterval(ticker);

                        if (bar) bar.style.width = '100%';
                        if (pctText) pctText.textContent = '100%';

                        setTimeout(() => {
                            preloader.classList.add('bh-preloader-done');
                            preloader.dataset.bhDone = '1';
                            setTimeout(() => {
                                preloader.style.display = 'none';
                            }, 650);
                        }, 260);
                    };

                    if (document.readyState === 'complete') {
                        setTimeout(finishPreloader, 420);
                    } else {
                        window.addEventListener('load', () => setTimeout(finishPreloader, 320), {
                            once: true
                        });
                        // Failsafe so slow assets never trap the user on the loader
                        setTimeout(finishPreloader, 2400);
                    }
                }
            }

            // Bind Livewire navigation listeners once globally and query DOM fresh each time
            if (!window.__bhNavLoaderBound) {
                window.__bhNavLoaderBound = true;

                document.addEventListener('livewire:navigate', () => {
                    const loader = document.getElementById('bh-nav-loader');
                    if (loader) loader.classList.add('is-active');
                });

                document.addEventListener('livewire:navigated', () => {
                    const loader = document.getElementById('bh-nav-loader');
                    if (loader) loader.classList.remove('is-active');

                    // Failsafe: ensure fullscreen preloader stays hidden after SPA navigation
                    if (window.__bhInitialPreloaderDone) {
                        const pagePreloader = document.getElementById('bh-page-preloader');
                        if (pagePreloader) {
                            pagePreloader.classList.add('bh-preloader-done');
                            pagePreloader.style.display = 'none';
                            pagePreloader.dataset.bhDone = '1';
                        }
                    }
                });
            }
        })();
    </script>
</div>
<?php /**PATH C:\abhi_workspace\hcn_new1\hcn\resources\views/partials/bookinghai-loader.blade.php ENDPATH**/ ?>