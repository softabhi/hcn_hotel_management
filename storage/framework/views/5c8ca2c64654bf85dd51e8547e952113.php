<?php
    // Fault-tolerant URL & Asset helpers (safe even if DB or Router fails during 500/503)
    $safeUrl = function (string $routeName, string $fallbackPath = '/') {
        try {
            if (\Illuminate\Support\Facades\Route::has($routeName)) {
                return route($routeName);
            }
        } catch (\Throwable $e) {
            // Fallback silently when route collection is unavailable
        }
        try {
            return url($fallbackPath);
        } catch (\Throwable $e) {
            return $fallbackPath;
        }
    };

    $safeAsset = function (string $upperRel, string $lowerRel) {
        try {
            if (function_exists('public_path') && file_exists(public_path($upperRel))) {
                return asset($upperRel);
            }
            return asset($lowerRel);
        } catch (\Throwable $e) {
            return '/' . ltrim($lowerRel, '/');
        }
    };

    $bhLogoFull = $safeAsset('images/logo_with_name_light.PNG', 'images/logo_with_name_light.png');
    $bhLogoIcon = $safeAsset('images/logo_without_name_light.png', 'images/logo_without_name_light.PNG');

    $statusCode = (int) trim($__env->yieldContent('code', '404'));
    $errorBadge = trim($__env->yieldContent('badge', 'BOOKINGHAI SYSTEM TELEMETRY'));
    $errorTitle = trim($__env->yieldContent('title', 'We Could Not Locate That Suite or Page'));
    $errorMessage = trim($__env->yieldContent('message', 'The page you requested may have moved, expired, or been renamed. Use the shortcuts below to return to live Kolkata availability.'));
    $accentTone = trim($__env->yieldContent('tone', 'amber')); // amber | rose | emerald | azure

    $reqPath = '/';
    try {
        $reqPath = '/' . ltrim(request()->path(), '/');
    } catch (\Throwable $e) {
        $reqPath = '/';
    }

    $traceId = 'BH-' . $statusCode . '-' . strtoupper(substr(md5($reqPath . floor(time() / 60)), 0, 6));
    $istTime = gmdate('d M Y · H:i', time() + 19800) . ' IST';

    $dotColor = match ($accentTone) {
        'rose' => '#f43f5e',
        'emerald' => '#10b981',
        'azure' => '#38bdf8',
        default => '#ff9900',
    };
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/png" href="<?php echo e($bhLogoIcon); ?>">
    <title><?php echo e($statusCode); ?> · <?php echo e($errorTitle); ?> | BookingHai</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@600;700&display=swap" rel="stylesheet">

    <?php
        $hasViteManifest = false;
        try {
            $hasViteManifest = file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot'));
        } catch (\Throwable $e) {
            $hasViteManifest = false;
        }
    ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hasViteManifest): ?>
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <style>
        :root {
            --bh-midnight: #070b16;
            --bh-obsidian: #0b1220;
            --bh-amber: #ff9900;
            --bh-gold: #ffc837;
            --bh-brass: #e8ca82;
            --bh-azure: #0052cc;
            --bh-cyan: #00b4ff;
            --bh-emerald: #10b981;
            --bh-rose: #f43f5e;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            min-height: 100%;
            background-color: var(--bh-midnight);
            color: #f8fafc;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
            scrollbar-width: none;
        }
        html::-webkit-scrollbar, body::-webkit-scrollbar {
            display: none;
        }

        /* Animations */
        @keyframes bhOrbFloatA {
            0%, 100% { transform: translate3d(0, 0, 0) scale(1); }
            50% { transform: translate3d(28px, -22px, 0) scale(1.08); }
        }
        @keyframes bhOrbFloatB {
            0%, 100% { transform: translate3d(0, 0, 0) scale(1); }
            50% { transform: translate3d(-26px, 24px, 0) scale(1.06); }
        }
        @keyframes bhGradientFlow {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        @keyframes bhSpinSlow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        @keyframes bhSpinReverse {
            from { transform: rotate(360deg); }
            to { transform: rotate(0deg); }
        }
        @keyframes bhLevitate {
            0%, 100% { transform: translateY(0px) rotateX(3deg) rotateY(-3deg); }
            50% { transform: translateY(-9px) rotateX(-3deg) rotateY(4deg); }
        }
        @keyframes bhGlintSweep {
            0% { transform: translateX(-175%) skewX(-22deg); }
            42%, 100% { transform: translateX(260%) skewX(-22deg); }
        }
        @keyframes bhPulseRing {
            0% { transform: scale(0.84); opacity: 0.65; }
            100% { transform: scale(1.42); opacity: 0; }
        }
        @keyframes bhKenBurns {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.07); }
        }
        @keyframes bhEntranceUp {
            from { opacity: 0; transform: translate3d(0, 22px, 0); }
            to { opacity: 1; transform: translate3d(0, 0, 0); }
        }

        /* Top Laser Line */
        .bh-err-top-laser {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            z-index: 90;
            background: linear-gradient(90deg, #ff9900, #0052cc, #10b981, #ffc837, #ff9900);
            background-size: 260% 100%;
            animation: bhGradientFlow 6s linear infinite;
        }

        /* Solid-Glass Sticky Header */
        .bh-err-header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 60;
            background: rgba(8, 14, 28, 0.92);
            backdrop-filter: blur(22px) saturate(180%);
            -webkit-backdrop-filter: blur(22px) saturate(180%);
            border-bottom: 1px solid rgba(255, 255, 255, 0.11);
            box-shadow: 0 14px 36px -10px rgba(0, 0, 0, 0.6);
        }
        .bh-err-header-inner {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0.8rem 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }
        .bh-logo-pill {
            position: relative;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            background: #ffffff;
            padding: 0.36rem 0.82rem;
            border-radius: 0.85rem;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.35);
            text-decoration: none;
            transition: transform 0.25s ease;
        }
        .bh-logo-pill:hover {
            transform: translateY(-1px) scale(1.02);
        }
        .bh-logo-pill img {
            height: 33px;
            width: auto;
            object-fit: contain;
            display: block;
        }

        .bh-err-nav {
            display: none;
            align-items: center;
            gap: 0.35rem;
        }
        @media (min-width: 960px) {
            .bh-err-nav {
                display: flex;
            }
        }
        .bh-err-nav a {
            color: rgba(248, 250, 252, 0.84);
            text-decoration: none;
            font-size: 0.84rem;
            font-weight: 600;
            padding: 0.45rem 0.85rem;
            border-radius: 9999px;
            transition: all 0.22s ease;
        }
        .bh-err-nav a:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.09);
        }

        .bh-header-cta {
            position: relative;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.62rem 1.2rem;
            border-radius: 9999px;
            background: linear-gradient(135deg, #0f5e4e 0%, #0052cc 52%, #4f46e5 100%);
            color: #ffffff;
            text-decoration: none;
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            box-shadow: 0 10px 24px -6px rgba(0, 82, 204, 0.5);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .bh-header-cta:hover {
            transform: translateY(-1px) scale(1.02);
            box-shadow: 0 14px 28px -6px rgba(0, 82, 204, 0.68);
        }

        /* Living Aurora Backdrop */
        .bh-err-canvas {
            position: relative;
            min-height: 100vh;
            padding: 7.25rem 1.25rem 4rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background:
                radial-gradient(circle at 14% 18%, rgba(255, 153, 0, 0.14), transparent 38%),
                radial-gradient(circle at 86% 22%, rgba(0, 82, 204, 0.22), transparent 42%),
                radial-gradient(circle at 50% 85%, rgba(16, 185, 129, 0.15), transparent 45%),
                linear-gradient(160deg, #050913 0%, #0a1224 48%, #071921 100%);
        }
        .bh-arch-grid {
            position: fixed;
            inset: 0;
            pointer-events: none;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.025) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.025) 1px, transparent 1px);
            background-size: 56px 56px;
            mask-image: radial-gradient(circle at center, black 35%, transparent 85%);
            -webkit-mask-image: radial-gradient(circle at center, black 35%, transparent 85%);
        }
        .bh-orb-1 {
            position: fixed;
            top: 6%;
            left: -6%;
            width: 360px;
            height: 360px;
            border-radius: 9999px;
            background: radial-gradient(circle, rgba(255, 153, 0, 0.24), transparent 70%);
            filter: blur(45px);
            pointer-events: none;
            animation: bhOrbFloatA 13s ease-in-out infinite;
        }
        .bh-orb-2 {
            position: fixed;
            bottom: 4%;
            right: -6%;
            width: 400px;
            height: 400px;
            border-radius: 9999px;
            background: radial-gradient(circle, rgba(0, 82, 204, 0.28), transparent 70%);
            filter: blur(50px);
            pointer-events: none;
            animation: bhOrbFloatB 15s ease-in-out infinite;
        }

        .bh-err-container {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 1220px;
            margin: 0 auto;
            animation: bhEntranceUp 0.55s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        /* Main Conic-Framed Luxury Error Stage */
        .bh-stage-card {
            position: relative;
            border-radius: 2rem;
            background: rgba(12, 20, 38, 0.78);
            backdrop-filter: blur(24px) saturate(165%);
            -webkit-backdrop-filter: blur(24px) saturate(165%);
            padding: 2.25rem 1.65rem;
            box-shadow:
                0 32px 72px -18px rgba(0, 0, 0, 0.72),
                inset 0 1px 0 rgba(255, 255, 255, 0.12);
            overflow: hidden;
        }
        @media (min-width: 768px) {
            .bh-stage-card {
                padding: 3.1rem 3.25rem;
            }
        }
        .bh-stage-card::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            padding: 1.4px;
            background: linear-gradient(125deg, #ff9900, #ffc837, #10b981, #00b4ff, #0052cc, #ff9900);
            background-size: 260% 260%;
            animation: bhGradientFlow 7.5s ease infinite;
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            pointer-events: none;
        }
        .bh-stage-card::after {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            background: radial-gradient(
                480px circle at var(--mx, 50%) var(--my, 30%),
                rgba(255, 153, 0, 0.10),
                rgba(0, 180, 255, 0.05) 45%,
                transparent 75%
            );
            pointer-events: none;
        }

        .bh-stage-grid {
            position: relative;
            z-index: 2;
            display: grid;
            grid-template-columns: 1fr;
            gap: 2.5rem;
            align-items: center;
        }
        @media (min-width: 1024px) {
            .bh-stage-grid {
                grid-template-columns: 7fr 5fr;
                gap: 3rem;
            }
        }

        /* Telemetry Eyebrow Pill */
        .bh-telemetry-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            padding: 0.36rem 0.95rem 0.36rem 0.45rem;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.18);
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: var(--bh-brass);
        }
        .bh-telemetry-icon {
            width: 22px;
            height: 22px;
            border-radius: 9999px;
            background: #ffffff;
            padding: 2.5px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .bh-telemetry-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        .bh-live-dot {
            width: 7px;
            height: 7px;
            border-radius: 9999px;
            background: <?php echo e($dotColor); ?>;
            box-shadow: 0 0 10px <?php echo e($dotColor); ?>;
        }

        /* Giant Shimmering HTTP Code + Editorial Headline */
        .bh-code-row {
            display: flex;
            align-items: baseline;
            gap: 1rem;
            margin-top: 1.15rem;
            flex-wrap: wrap;
        }
        .bh-http-code {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: clamp(4.2rem, 9vw, 6.8rem);
            font-weight: 700;
            line-height: 0.92;
            letter-spacing: -0.03em;
            background: linear-gradient(115deg, #ff9900 0%, #ffe299 28%, #10b981 58%, #38bdf8 82%, #ff9900 100%);
            background-size: 240% auto;
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: bhGradientFlow 6s linear infinite;
        }
        .bh-http-divider {
            height: 38px;
            width: 1.5px;
            background: linear-gradient(180deg, transparent, rgba(232, 202, 130, 0.65), transparent);
        }
        .bh-http-tag {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.76rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: rgba(248, 250, 252, 0.72);
        }

        .bh-err-title {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: clamp(2rem, 4vw, 3.05rem);
            font-weight: 700;
            line-height: 1.12;
            color: #ffffff;
            margin: 0.75rem 0 0;
        }
        .bh-err-desc {
            font-size: 0.98rem;
            line-height: 1.68;
            color: rgba(226, 232, 240, 0.84);
            max-width: 600px;
            margin: 0.95rem 0 0;
        }

        /* Action Buttons */
        .bh-actions-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.85rem;
            margin-top: 1.85rem;
        }
        .bh-btn-gold {
            position: relative;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            padding: 0.92rem 1.75rem;
            border-radius: 9999px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            font-family: inherit;
            font-size: 0.76rem;
            font-weight: 800;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: #091122;
            background: linear-gradient(135deg, #ff9900 0%, #ffc837 52%, #f5d98e 100%);
            box-shadow: 0 14px 30px -8px rgba(255, 153, 0, 0.52);
            transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
        }
        .bh-btn-gold:hover {
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 18px 36px -6px rgba(255, 153, 0, 0.68);
        }
        .bh-btn-gold::after {
            content: "";
            position: absolute;
            inset: 0;
            width: 45%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.65), transparent);
            transform: translateX(-175%) skewX(-22deg);
            animation: bhGlintSweep 3.6s cubic-bezier(0.22, 1, 0.36, 1) infinite;
            pointer-events: none;
        }

        .bh-btn-glass {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.9rem 1.45rem;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.22);
            color: #ffffff;
            text-decoration: none;
            cursor: pointer;
            font-family: inherit;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            transition: all 0.22s ease;
        }
        .bh-btn-glass:hover {
            background: rgba(255, 255, 255, 0.16);
            border-color: rgba(255, 255, 255, 0.38);
            transform: translateY(-1px);
        }

        /* Diagnostic Trace Bar */
        .bh-trace-strip {
            margin-top: 1.85rem;
            padding-top: 1.25rem;
            border-top: 1px solid rgba(255, 255, 255, 0.10);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.65rem 1.25rem;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.71rem;
            color: rgba(148, 163, 184, 0.9);
        }
        .bh-trace-chip {
            padding: 0.25rem 0.65rem;
            border-radius: 0.5rem;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.10);
            color: var(--bh-brass);
        }

        /* Right Column: 3D Orbital BookingHai Medallion & Concierge Card */
        .bh-orbital-panel {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1.4rem;
        }
        .bh-orbit-stage {
            position: relative;
            width: 236px;
            height: 236px;
            display: flex;
            align-items: center;
            justify-content: center;
            perspective: 800px;
        }
        .bh-orbit-pulse {
            position: absolute;
            inset: 28px;
            border-radius: 9999px;
            border: 1.5px solid rgba(255, 153, 0, 0.45);
            animation: bhPulseRing 3.2s cubic-bezier(0.16, 1, 0.3, 1) infinite;
        }
        .bh-orbit-ring-outer {
            position: absolute;
            inset: 6px;
            border-radius: 9999px;
            border: 1.5px dashed rgba(232, 202, 130, 0.32);
            animation: bhSpinSlow 24s linear infinite;
        }
        .bh-orbit-ring-outer::before {
            content: "";
            position: absolute;
            top: -4px;
            left: 50%;
            width: 8px;
            height: 8px;
            border-radius: 9999px;
            background: #ffc837;
            box-shadow: 0 0 14px #ff9900;
        }
        .bh-orbit-ring-inner {
            position: absolute;
            inset: 24px;
            border-radius: 9999px;
            border: 2px solid transparent;
            border-top-color: rgba(255, 153, 0, 0.88);
            border-bottom-color: rgba(0, 180, 255, 0.88);
            animation: bhSpinReverse 9s linear infinite;
        }
        .bh-medallion-3d {
            position: relative;
            width: 132px;
            height: 132px;
            border-radius: 9999px;
            padding: 3.5px;
            background: linear-gradient(135deg, #ff9900, #ffc837, #00b4ff, #0052cc);
            box-shadow:
                -8px -8px 30px rgba(255, 153, 0, 0.30),
                8px 10px 34px rgba(0, 82, 204, 0.42);
            animation: bhLevitate 5.4s ease-in-out infinite;
        }
        .bh-medallion-core {
            position: relative;
            width: 100%;
            height: 100%;
            border-radius: 9999px;
            background: radial-gradient(circle at 30% 25%, #ffffff 0%, #f8faff 65%, #e8f1ff 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 1.15rem;
        }
        .bh-medallion-core img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }
        .bh-medallion-core::after {
            content: "";
            position: absolute;
            inset: 0;
            width: 55%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.78), transparent);
            transform: translateX(-175%) skewX(-22deg);
            animation: bhGlintSweep 3.8s ease-in-out infinite;
            pointer-events: none;
        }

        .bh-concierge-mini {
            width: 100%;
            border-radius: 1.35rem;
            padding: 1rem 1.2rem;
            background: rgba(255, 255, 255, 0.055);
            border: 1px solid rgba(255, 255, 255, 0.14);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.85rem;
        }
        .bh-concierge-mini a {
            padding: 0.48rem 0.95rem;
            border-radius: 9999px;
            background: rgba(16, 185, 129, 0.18);
            border: 1px solid rgba(16, 185, 129, 0.42);
            color: #6ee7b7;
            text-decoration: none;
            font-size: 0.7rem;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            white-space: nowrap;
            transition: all 0.2s ease;
        }
        .bh-concierge-mini a:hover {
            background: #10b981;
            color: #06131f;
        }

        /* Quick Kolkata Destination Recovery Cards */
        .bh-recovery-grid {
            margin-top: 1.75rem;
            display: grid;
            grid-template-columns: 1fr;
            gap: 1rem;
        }
        @media (min-width: 768px) {
            .bh-recovery-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }
        .bh-recovery-card {
            position: relative;
            height: 128px;
            border-radius: 1.35rem;
            overflow: hidden;
            background: #0b1220;
            border: 1px solid rgba(255, 255, 255, 0.14);
            text-decoration: none;
            color: #ffffff;
            display: flex;
            align-items: flex-end;
            padding: 1rem 1.15rem;
            transition: transform 0.32s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.28s ease;
        }
        .bh-recovery-card:hover {
            transform: translateY(-4px);
            border-color: rgba(255, 153, 0, 0.55);
        }
        .bh-recovery-card img.bh-bg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.52;
            animation: bhKenBurns 20s ease-in-out infinite;
        }
        .bh-recovery-shade {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(7, 11, 22, 0.18) 0%, rgba(7, 11, 22, 0.92) 100%);
        }
        .bh-recovery-badge {
            position: absolute;
            top: 0.75rem;
            right: 0.75rem;
            width: 26px;
            height: 26px;
            border-radius: 0.55rem;
            background: #ffffff;
            padding: 3px;
            z-index: 2;
        }
        .bh-recovery-badge img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        /* Minimal Footer */
        .bh-err-footer {
            position: relative;
            z-index: 10;
            max-width: 1220px;
            width: 100%;
            margin: 2.5rem auto 0;
            padding-top: 1.25rem;
            border-top: 1px solid rgba(255, 255, 255, 0.09);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            font-size: 0.75rem;
            color: rgba(148, 163, 184, 0.8);
        }
        .bh-err-footer a {
            color: var(--bh-brass);
            text-decoration: none;
            font-weight: 700;
        }
    </style>
</head>
<body>
    <div class="bh-err-top-laser" aria-hidden="true"></div>

    
    <header class="bh-err-header">
        <div class="bh-err-header-inner">
            <a href="<?php echo e($safeUrl('home', '/')); ?>" class="bh-logo-pill" aria-label="BookingHai Home">
                <img src="<?php echo e($bhLogoFull); ?>" alt="BookingHai" onerror="this.onerror=null;this.src='<?php echo e($bhLogoIcon); ?>';">
            </a>

            <nav class="bh-err-nav" aria-label="Quick Recovery Navigation">
                <a href="<?php echo e($safeUrl('home', '/')); ?>">Home</a>
                <a href="<?php echo e($safeUrl('properties.index', '/properties')); ?>">Properties</a>
                <a href="<?php echo e($safeUrl('offers', '/offers')); ?>">Packages</a>
                <a href="<?php echo e($safeUrl('about', '/about')); ?>">About Us</a>
                <a href="<?php echo e($safeUrl('faq', '/faq')); ?>">FAQs</a>
                <a href="<?php echo e($safeUrl('contact', '/contact')); ?>">Contact Us</a>
            </nav>

            <a href="<?php echo e($safeUrl('book', '/book')); ?>" class="bh-header-cta">
                <span>Reserve Stay</span>
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </header>

    <main class="bh-err-canvas">
        <div class="bh-arch-grid" aria-hidden="true"></div>
        <div class="bh-orb-1" aria-hidden="true"></div>
        <div class="bh-orb-2" aria-hidden="true"></div>

        <div class="bh-err-container">
            
            <section id="bh-err-stage" class="bh-stage-card">
                <div class="bh-stage-grid">
                    
                    <div>
                        <div class="bh-telemetry-pill">
                            <span class="bh-telemetry-icon">
                                <img src="<?php echo e($bhLogoIcon); ?>" alt="">
                            </span>
                            <span class="bh-live-dot"></span>
                            <span><?php echo e($errorBadge); ?></span>
                        </div>

                        <div class="bh-code-row">
                            <span class="bh-http-code"><?php echo e($statusCode); ?></span>
                            <span class="bh-http-divider" aria-hidden="true"></span>
                            <span class="bh-http-tag"><?php echo $__env->yieldContent('code_label', 'HTTP STATUS ' . $statusCode); ?></span>
                        </div>

                        <h1 class="bh-err-title"><?php echo e($errorTitle); ?></h1>
                        <p class="bh-err-desc"><?php echo e($errorMessage); ?></p>

                        <?php if (! empty(trim($__env->yieldContent('extra_widget')))): ?>
                            <div style="margin-top: 1.25rem;">
                                <?php echo $__env->yieldContent('extra_widget'); ?>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <div class="bh-actions-row">
                            <?php if (! empty(trim($__env->yieldContent('actions')))): ?>
                                <?php echo $__env->yieldContent('actions'); ?>
                            <?php else: ?>
                                <a href="<?php echo e($safeUrl('home', '/')); ?>" class="bh-btn-gold">
                                    <span>Return to BookingHai Home</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                                <a href="<?php echo e($safeUrl('properties.index', '/properties')); ?>" class="bh-btn-glass">
                                    <span>Explore Properties</span>
                                </a>
                                <button type="button" onclick="if(window.history.length > 1){ window.history.back(); } else { window.location.href='/'; }" class="bh-btn-glass">
                                    <span>&larr; Go Back</span>
                                </button>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <div class="bh-trace-strip">
                            <span class="bh-trace-chip"><?php echo e($traceId); ?></span>
                            <span>Route: <?php echo e(\Illuminate\Support\Str::limit($reqPath, 42)); ?></span>
                            <span><?php echo e($istTime); ?></span>
                        </div>
                    </div>

                    
                    <div class="bh-orbital-panel">
                        <div class="bh-orbit-stage" aria-hidden="true">
                            <div class="bh-orbit-pulse"></div>
                            <div class="bh-orbit-ring-outer"></div>
                            <div class="bh-orbit-ring-inner"></div>
                            <div class="bh-medallion-3d">
                                <div class="bh-medallion-core">
                                    <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai Emblem">
                                </div>
                            </div>
                        </div>

                        <div class="bh-concierge-mini">
                            <div>
                                <div style="font-size: 10px; font-weight: 800; letter-spacing: 0.16em; text-transform: uppercase; color: var(--bh-brass);">
                                    24×7 Kolkata Duty Desk
                                </div>
                                <div style="font-size: 0.82rem; font-weight: 600; color: #f8fafc; margin-top: 2px;">
                                    Need urgent stay, medical, or billing help?
                                </div>
                            </div>
                            <a href="<?php echo e($safeUrl('contact', '/contact')); ?>">Contact Desk &rarr;</a>
                        </div>
                    </div>
                </div>
            </section>

            
            <div class="bh-recovery-grid">
                <a href="<?php echo e($safeUrl('properties.index', '/properties')); ?>" class="bh-recovery-card">
                    <img src="/images/hospitality/mukundapur-suite.svg" alt="" class="bh-bg" onerror="this.style.display='none'">
                    <div class="bh-recovery-shade"></div>
                    <span class="bh-recovery-badge"><img src="<?php echo e($bhLogoIcon); ?>" alt=""></span>
                    <div style="position: relative; z-index: 2;">
                        <div style="font-size: 9.5px; font-weight: 800; letter-spacing: 0.18em; text-transform: uppercase; color: var(--bh-brass);">Mukundapur Corridor</div>
                        <div style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.28rem; font-weight: 700; margin-top: 2px;">Private Medical &amp; Family Suites &rarr;</div>
                    </div>
                </a>

                <a href="<?php echo e($safeUrl('properties.index', '/properties')); ?>" class="bh-recovery-card">
                    <img src="/images/hospitality/hero-sanctuary.svg" alt="" class="bh-bg" onerror="this.style.display='none'">
                    <div class="bh-recovery-shade"></div>
                    <span class="bh-recovery-badge"><img src="<?php echo e($bhLogoIcon); ?>" alt=""></span>
                    <div style="position: relative; z-index: 2;">
                        <div style="font-size: 9.5px; font-weight: 800; letter-spacing: 0.18em; text-transform: uppercase; color: #6ee7b7;">Salt Lake Sector V</div>
                        <div style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.28rem; font-weight: 700; margin-top: 2px;">Acoustic Co-Living Capsule Pods &rarr;</div>
                    </div>
                </a>

                <a href="<?php echo e($safeUrl('offers', '/offers')); ?>" class="bh-recovery-card">
                    <img src="/images/hospitality/kolkata-heritage-lounge.svg" alt="" class="bh-bg" onerror="this.style.display='none'">
                    <div class="bh-recovery-shade"></div>
                    <span class="bh-recovery-badge"><img src="<?php echo e($bhLogoIcon); ?>" alt=""></span>
                    <div style="position: relative; z-index: 2;">
                        <div style="font-size: 9.5px; font-weight: 800; letter-spacing: 0.18em; text-transform: uppercase; color: #7dd3fc;">Direct Privilege · WELCOME10</div>
                        <div style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.28rem; font-weight: 700; margin-top: 2px;">Save 10% With Zero OTA Markup &rarr;</div>
                    </div>
                </a>
            </div>
        </div>

        <footer class="bh-err-footer">
            <span>&copy; <?php echo e(gmdate('Y')); ?> BookingHai Hospitality Private Limited · Kolkata, India</span>
            <span>Developed and designed by <a href="https://ataanalytiqpvt.com/" target="_blank" rel="noopener">ATA ANALYTIQ PVT LTD ↗</a></span>
        </footer>
    </main>

    <script>
        (function () {
            const card = document.getElementById('bh-err-stage');
            if (!card) return;
            window.addEventListener('mousemove', function (e) {
                const r = card.getBoundingClientRect();
                card.style.setProperty('--mx', (e.clientX - r.left) + 'px');
                card.style.setProperty('--my', (e.clientY - r.top) + 'px');
            }, { passive: true });
        })();
    </script>
    <?php echo $__env->yieldContent('scripts'); ?>
</body>
</html><?php /**PATH C:\abhi_workspace\hcn_new1\hcn\resources\views/errors/layout.blade.php ENDPATH**/ ?>