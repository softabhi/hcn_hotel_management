<?php
    $organization = $organization ?? \App\Models\Organization::query()->first();
    $themeBrand = app(\App\Services\ThemeManagerService::class)->getTheme($organization?->id)['brand'] ?? [];
    $orgName = trim((string) ($themeBrand['brand_title'] ?? $organization?->name ?? 'HCN Hospitality'));
    $brandTagline = trim((string) ($themeBrand['brand_tagline'] ?? 'Kolkata · Suites & Architectural Pods'));
    $monogram = trim((string) ($themeBrand['monogram'] ?? 'HCN'));
    $rawLogo = trim((string) ($themeBrand['logo_url'] ?? $organization?->logo_path ?? ''));
    $resolvedLogoUrl = $rawLogo !== '' ? (str_starts_with($rawLogo, 'http') ? $rawLogo : url($rawLogo)) : '';
    $legalName = $organization?->legal_name ?? $orgName;
    $gstin = $organization?->gstin ?? '19AABCH1234F1Z5';
    $hqAddress = $organization?->headquarters_address ?? '142 Mukundapur Main Road, EM Bypass, Kolkata 700099';
    $conciergePhone = $organization?->primary_phone ?? '+91 33 4001 8900';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($mailTitle ?? $heading ?? $orgName); ?></title>
    <style>
        body { margin: 0; padding: 0; background-color: #F6F2E9; font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif; color: #11161C; }
        .serif { font-family: Georgia, 'Times New Roman', serif; }
        .mono { font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; }
        @media only screen and (max-width: 640px) {
            .container { width: 100% !important; }
            .px-mobile { padding-left: 18px !important; padding-right: 18px !important; }
            .stack-col { display: block !important; width: 100% !important; padding-bottom: 10px !important; }
        }
    </style>
</head>
<body style="margin:0;padding:0;background-color:#F6F2E9;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#F6F2E9;background-image:linear-gradient(135deg,#F6F2E9 0%,#FAF7F2 55%,#EFE8DA 100%);">
    <tr>
        <td align="center" style="padding:28px 12px;">
            <table role="presentation" class="container" width="640" cellpadding="0" cellspacing="0" border="0" style="max-width:640px;width:100%;border-radius:26px;overflow:hidden;border:1px solid #E2D7C3;background-color:#FFFFFF;box-shadow:0 24px 60px -20px rgba(11,16,30,0.22);">

                
                <tr>
                    <td style="height:4px;background:linear-gradient(90deg,#10B981,#14B8A6,#6366F1,#B89146,#F43F5E);font-size:0;line-height:0;">&nbsp;</td>
                </tr>

                
                <tr>
                    <td class="px-mobile" style="background-color:#0B101E;background-image:linear-gradient(135deg,#0B101E 0%,#1E1B4B 52%,#0F5E4E 100%);padding:30px 36px 28px 36px;color:#FAF7F2;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                            <tr>
                                <td style="vertical-align:middle;">
                                    <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                                        <tr>
                                            <td style="width:44px;height:44px;border-radius:12px;background:linear-gradient(135deg,#10B981,#6366F1,#B89146);text-align:center;vertical-align:middle;border:1px solid rgba(255,255,255,0.28);overflow:hidden;">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($resolvedLogoUrl !== ''): ?>
                                                    <img src="<?php echo e($resolvedLogoUrl); ?>" alt="<?php echo e($orgName); ?>" style="width:44px;height:44px;object-fit:contain;display:block;background:#FFFFFF;">
                                                <?php else: ?>
                                                    <span class="serif" style="color:#FAF7F2;font-size:15px;font-weight:700;letter-spacing:2px;"><?php echo e($monogram); ?></span>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </td>
                                            <td style="padding-left:12px;">
                                                <div class="serif" style="font-size:18px;font-weight:700;color:#FAF7F2;letter-spacing:0.3px;"><?php echo e($orgName); ?></div>
                                                <div style="font-size:10px;text-transform:uppercase;letter-spacing:2.4px;color:#E8CA82;margin-top:2px;"><?php echo e($brandTagline); ?></div>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                                <td align="right" style="vertical-align:middle;">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($badgeText)): ?>
                                        <span style="display:inline-block;padding:6px 12px;border-radius:999px;background-color:rgba(255,255,255,0.12);border:1px solid rgba(232,202,130,0.45);font-size:10px;font-weight:700;letter-spacing:1.8px;text-transform:uppercase;color:#E8CA82;">
                                            <?php echo e($badgeText); ?>

                                        </span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                            </tr>
                        </table>

                        <div style="margin-top:22px;padding-top:20px;border-top:1px solid rgba(255,255,255,0.12);">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($eyebrow)): ?>
                                <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:2.5px;color:#6EE7B7;margin-bottom:8px;">
                                    <?php echo e($eyebrow); ?>

                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <h1 class="serif" style="margin:0;font-size:28px;line-height:1.22;font-weight:700;color:#FAF7F2;">
                                <?php echo e($heading ?? 'Reservation & Sanctuary Update'); ?>

                            </h1>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($subheading)): ?>
                                <p style="margin:10px 0 0 0;font-size:14px;line-height:1.55;color:#CBD5E1;">
                                    <?php echo e($subheading); ?>

                                </p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </td>
                </tr>

                
                <tr>
                    <td class="px-mobile" style="padding:30px 36px;background-color:#FFFFFF;color:#11161C;font-size:14px;line-height:1.65;">
                        <?php echo $__env->yieldContent('content'); ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($ctaUrl) && !empty($ctaLabel)): ?>
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top:26px;">
                                <tr>
                                    <td align="center">
                                        <a href="<?php echo e($ctaUrl); ?>" style="display:inline-block;padding:14px 30px;border-radius:999px;background-color:#0F5E4E;background-image:linear-gradient(135deg,#0F5E4E 0%,#10B981 52%,#6366F1 100%);color:#FFFFFF;font-size:12px;font-weight:700;letter-spacing:1.8px;text-transform:uppercase;text-decoration:none;">
                                            <?php echo e($ctaLabel); ?> &rarr;
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($secondaryUrl) && !empty($secondaryLabel)): ?>
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top:12px;">
                                <tr>
                                    <td align="center">
                                        <a href="<?php echo e($secondaryUrl); ?>" style="font-size:12px;font-weight:600;color:#4F46E5;text-decoration:underline;">
                                            <?php echo e($secondaryLabel); ?>

                                        </a>
                                    </td>
                                </tr>
                            </table>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </td>
                </tr>

                
                <tr>
                    <td class="px-mobile" style="padding:20px 36px;background-color:#FAF7F2;border-top:1px solid #E2D7C3;border-bottom:1px solid #E2D7C3;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                            <tr>
                                <td class="stack-col" style="font-size:12px;color:#475569;">
                                    <strong style="color:#0F5E4E;">24x7 Kolkata Concierge Desk</strong><br>
                                    Phone: <?php echo e($conciergePhone); ?> &middot; Direct Email: <?php echo e($organization?->primary_email ?? 'contact@bookinghai.com'); ?>

                                </td>
                                <td class="stack-col" align="right" style="font-size:12px;color:#475569;vertical-align:middle;">
                                    <span style="display:inline-block;padding:5px 12px;border-radius:999px;background-color:#ECFDF5;border:1px solid #A7F3D0;color:#0F5E4E;font-weight:700;font-size:11px;">
                                        Code WELCOME10 &middot; 10% Direct Privilege
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                
                <tr>
                    <td class="px-mobile" style="background-color:#0B101E;padding:24px 36px;color:#94A3B8;font-size:11px;line-height:1.6;">
                        <div style="color:#FAF7F2;font-weight:700;font-size:12px;"><?php echo e($legalName); ?></div>
                        <div style="margin-top:3px;">GSTIN: <span class="mono" style="color:#E8CA82;"><?php echo e($gstin); ?></span> &middot; <?php echo e($hqAddress); ?></div>
                        <div style="margin-top:12px;padding-top:12px;border-top:1px solid rgba(255,255,255,0.12);">
                            <a href="https://ataanalytiqpvt.com/" target="_blank" rel="noopener" style="display:inline-block;padding:7px 14px;border-radius:999px;background-color:rgba(255,255,255,0.06);border:1px solid rgba(232,202,130,0.38);color:#E8CA82;font-size:11px;font-weight:600;text-decoration:none;">
                                &#9679; Developed and designed by <strong style="color:#FFFFFF;">ATA ANALYTIQ PVT LTD</strong> &nearr;
                            </a>
                        </div>
                    </td>
                </tr>

            </table>
        </td>
    </tr>
</table>
</body>
</html>
<?php /**PATH C:\abhi_workspace\hcn_new1\hcn\resources\views/emails/layouts/luxury.blade.php ENDPATH**/ ?>