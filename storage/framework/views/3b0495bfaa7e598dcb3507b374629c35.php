<?php $__env->startSection('content'); ?>
    <p style="margin:0 0 14px 0;">Namaskar <strong><?php echo e($booking->guest?->full_name ?? 'Valued Guest'); ?></strong>,</p>
    <p style="margin:0 0 18px 0;color:#334155;">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($payment): ?>
            Thank you! We have captured your payment of <strong style="color:#0F5E4E;">₹<?php echo e(number_format((float) $payment->amount, 2)); ?></strong> via <strong><?php echo e($payment->method?->label() ?? 'Online Checkout'); ?></strong> for booking <strong class="mono"><?php echo e($booking->booking_number); ?></strong> at <strong><?php echo e($booking->property?->name); ?></strong>. Your official payment receipt and itemized GST tax invoice are summarized below.
        <?php else: ?>
            Your official GST tax invoice <strong class="mono"><?php echo e($invoice->invoice_number); ?></strong> for booking <strong class="mono"><?php echo e($booking->booking_number); ?></strong> at <strong><?php echo e($booking->property?->name); ?></strong> has been generated.
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </p>

    
    <?php
        $prop = $booking->property;
        $addrLine1 = trim((string) ($prop?->address_line_1 ?? ''));
        $addrParts = [];
        if ($addrLine1 !== '') {
            $addrParts[] = rtrim($addrLine1, ", \t");
        }
        foreach ([$prop?->area, $prop?->city, $prop?->state, $prop?->postal_code] as $part) {
            $clean = trim((string) ($part ?? ''), ", \t");
            if ($clean !== '' && ($addrLine1 === '' || stripos($addrLine1, $clean) === false)) {
                $addrParts[] = $clean;
            }
        }
        $hotelAddress = implode(', ', array_unique($addrParts));
    ?>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:18px 0;border-radius:16px;background-color:#ECFDF5;border:1px solid #A7F3D0;">
        <tr>
            <td style="padding:16px 20px;">
                <table role="presentation" width="100%" cellpadding="4" cellspacing="0" border="0" style="font-size:13px;">
                    <tr>
                        <td style="color:#065F46;">Invoice Number</td>
                        <td align="right" class="mono" style="font-weight:700;color:#064E3B;"><?php echo e($invoice->invoice_number); ?></td>
                    </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($payment?->receipt): ?>
                        <tr>
                            <td style="color:#065F46;">Receipt Number</td>
                            <td align="right" class="mono" style="font-weight:700;color:#064E3B;"><?php echo e($payment->receipt->receipt_number); ?></td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hotelAddress !== ''): ?>
                        <tr>
                            <td valign="top" style="color:#065F46;">Hotel Address</td>
                            <td align="right" style="font-weight:600;color:#064E3B;"><?php echo e($hotelAddress); ?></td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($prop?->contact_phone): ?>
                        <tr>
                            <td style="color:#065F46;">Hotel Contact No</td>
                            <td align="right" class="mono" style="font-weight:600;color:#064E3B;"><?php echo e($prop->contact_phone); ?></td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($prop?->contact_email): ?>
                        <tr>
                            <td style="color:#065F46;">Hotel Email</td>
                            <td align="right" style="font-weight:600;color:#064E3B;">
                                <a href="mailto:<?php echo e($prop->contact_email); ?>" style="color:#064E3B;text-decoration:none;"><?php echo e($prop->contact_email); ?></a>
                            </td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <tr>
                        <td style="color:#065F46;">Stay Dates</td>
                        <td align="right" style="font-weight:600;color:#064E3B;">
                            <?php echo e($booking->check_in_date->format('d M Y')); ?> &rarr; <?php echo e($booking->check_out_date->format('d M Y')); ?> (<?php echo e($booking->nights); ?>N)
                        </td>
                    </tr>
                    <tr>
                        <td style="color:#065F46;">Place of Supply / Billing State</td>
                        <td align="right" style="font-weight:600;color:#064E3B;"><?php echo e($invoice->place_of_supply ?: 'West Bengal'); ?></td>
                    </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($invoice->billing_gstin): ?>
                        <tr>
                            <td style="color:#065F46;">Buyer GSTIN</td>
                            <td align="right" class="mono" style="font-weight:700;color:#064E3B;"><?php echo e($invoice->billing_gstin); ?></td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </table>
            </td>
        </tr>
    </table>

    
    <table role="presentation" width="100%" cellpadding="8" cellspacing="0" border="0" style="margin:18px 0;border-collapse:collapse;border:1px solid #E2D7C3;font-size:12px;">
        <thead>
            <tr style="background-color:#0B101E;color:#FAF7F2;text-transform:uppercase;letter-spacing:1px;font-size:10px;">
                <th align="left" style="padding:10px;">Description &amp; SAC</th>
                <th align="right" style="padding:10px;">Taxable</th>
                <th align="right" style="padding:10px;">GST</th>
                <th align="right" style="padding:10px;">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $invoice->lines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $line): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <tr style="border-bottom:1px solid #E2D7C3;">
                    <td style="padding:10px;color:#11161C;">
                        <strong><?php echo e($line->description); ?></strong><br>
                        <span class="mono" style="font-size:10px;color:#64748B;">SAC <?php echo e($line->sac_hsn_code ?: '996311'); ?> &middot; Qty <?php echo e(number_format((float) $line->quantity, 0)); ?></span>
                    </td>
                    <td align="right" class="mono" style="padding:10px;color:#334155;">₹<?php echo e(number_format((float) $line->taxable_value, 2)); ?></td>
                    <td align="right" class="mono" style="padding:10px;color:#334155;">₹<?php echo e(number_format((float) $line->tax_amount, 2)); ?> (<?php echo e(number_format((float) $line->tax_rate, 0)); ?>%)</td>
                    <td align="right" class="mono" style="padding:10px;font-weight:700;color:#11161C;">₹<?php echo e(number_format((float) $line->line_total, 2)); ?></td>
                </tr>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </tbody>
    </table>

    
    <table role="presentation" width="100%" cellpadding="5" cellspacing="0" border="0" style="margin-top:12px;border-radius:14px;background-color:#FAF7F2;border:1px solid #E2D7C3;padding:12px;">
        <tr>
            <td style="padding:6px 14px;font-size:12px;color:#475569;">Taxable Subtotal</td>
            <td align="right" class="mono" style="padding:6px 14px;font-size:12px;font-weight:600;">₹<?php echo e(number_format((float) $invoice->taxable_amount, 2)); ?></td>
        </tr>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($invoice->igst_amount > 0): ?>
            <tr>
                <td style="padding:4px 14px;font-size:12px;color:#475569;">IGST (Inter-State)</td>
                <td align="right" class="mono" style="padding:4px 14px;font-size:12px;font-weight:600;">₹<?php echo e(number_format((float) $invoice->igst_amount, 2)); ?></td>
            </tr>
        <?php else: ?>
            <tr>
                <td style="padding:4px 14px;font-size:12px;color:#475569;">CGST + SGST (Intra-State)</td>
                <td align="right" class="mono" style="padding:4px 14px;font-size:12px;font-weight:600;">₹<?php echo e(number_format((float) $invoice->cgst_amount, 2)); ?> + ₹<?php echo e(number_format((float) $invoice->sgst_amount, 2)); ?></td>
            </tr>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($invoice->discount_amount > 0): ?>
            <tr>
                <td style="padding:4px 14px;font-size:12px;color:#0F5E4E;">Promo / Coupon Savings</td>
                <td align="right" class="mono" style="padding:4px 14px;font-size:12px;font-weight:600;color:#0F5E4E;">-₹<?php echo e(number_format((float) $invoice->discount_amount, 2)); ?></td>
            </tr>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <tr style="border-top:1px solid #E2D7C3;">
            <td style="padding:8px 14px;font-size:14px;font-weight:700;color:#11161C;">Grand Invoice Total</td>
            <td align="right" class="mono" style="padding:8px 14px;font-size:15px;font-weight:700;color:#11161C;">₹<?php echo e(number_format((float) $invoice->total_amount, 2)); ?></td>
        </tr>
        <tr>
            <td style="padding:4px 14px;font-size:13px;font-weight:700;color:#0F5E4E;">Total Paid to Date</td>
            <td align="right" class="mono" style="padding:4px 14px;font-size:13px;font-weight:700;color:#0F5E4E;">₹<?php echo e(number_format((float) $booking->paid_amount, 2)); ?></td>
        </tr>
        <tr>
            <td style="padding:4px 14px;font-size:13px;font-weight:700;color:<?php echo e($booking->balance_due > 0.01 ? '#B89146' : '#0F5E4E'); ?>;">Balance Due</td>
            <td align="right" class="mono" style="padding:4px 14px;font-size:13px;font-weight:700;color:<?php echo e($booking->balance_due > 0.01 ? '#B89146' : '#0F5E4E'); ?>;">
                <?php echo e($booking->balance_due > 0.01 ? '₹'.number_format((float) $booking->balance_due, 2) : 'SETTLED IN FULL'); ?>

            </td>
        </tr>
    </table>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layouts.luxury', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\abhi_workspace\hcn_new1\hcn\resources\views/emails/payment-invoice.blade.php ENDPATH**/ ?>