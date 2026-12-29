<?php $__env->startSection('content'); ?>
    

    <div style="margin:0 0 18px 0;padding:16px 20px;border-radius:16px;background-color:#FAF7F2;border:1px solid #E2D7C3;color:#1E293B;font-size:14px;line-height:1.65;">
        <?php echo nl2br(e($messageBody)); ?>

    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($booking): ?>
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
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:18px 0;border-radius:16px;background-color:#FFFFFF;border:1px solid #E2D7C3;">
            <tr>
                <td style="padding:18px 20px;">
                    <div style="font-size:10px;text-transform:uppercase;letter-spacing:2.2px;color:#6366F1;font-weight:700;margin-bottom:10px;">
                        Reservation Itinerary &amp; Folio Snapshot
                    </div>
                    <table role="presentation" width="100%" cellpadding="5" cellspacing="0" border="0" style="font-size:13px;">
                        <tr>
                            <td style="color:#64748B;">Booking Number</td>
                            <td align="right" class="mono" style="font-weight:700;color:#11161C;"><?php echo e($booking->booking_number); ?></td>
                        </tr>
                        <tr>
                            <td style="color:#64748B;">Status</td>
                            <td align="right" style="font-weight:700;color:#0F5E4E;"><?php echo e($booking->status?->label() ?? ucfirst((string) $booking->status)); ?></td>
                        </tr>
                        <tr>
                            <td style="color:#64748B;">Booked Hotel / Property</td>
                            <td align="right" style="font-weight:600;color:#11161C;"><?php echo e($prop?->name); ?></td>
                        </tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hotelAddress !== ''): ?>
                            <tr>
                                <td valign="top" style="color:#64748B;">Hotel Address</td>
                                <td align="right" style="font-weight:500;color:#334155;"><?php echo e($hotelAddress); ?></td>
                            </tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($prop?->contact_phone): ?>
                            <tr>
                                <td style="color:#64748B;">Hotel Contact No</td>
                                <td align="right" class="mono" style="font-weight:600;color:#11161C;"><?php echo e($prop->contact_phone); ?></td>
                            </tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($prop?->contact_email): ?>
                            <tr>
                                <td style="color:#64748B;">Hotel Email</td>
                                <td align="right" style="font-weight:600;color:#11161C;">
                                    <a href="mailto:<?php echo e($prop->contact_email); ?>" style="color:#11161C;text-decoration:none;"><?php echo e($prop->contact_email); ?></a>
                                </td>
                            </tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <tr>
                            <td style="color:#64748B;">Accommodation</td>
                            <td align="right" style="font-weight:600;color:#11161C;">
                                <?php echo e($booking->items->map(fn ($item) => ($item->roomType?->name ?? 'Stay').($item->room ? ' · Room '.$item->room->room_number : '').($item->bed ? ' · Pod '.$item->bed->bed_code : ''))->implode(', ')); ?>

                            </td>
                        </tr>
                        <tr>
                            <td style="color:#64748B;">Check-In &rarr; Check-Out</td>
                            <td align="right" style="font-weight:600;color:#11161C;">
                                <?php echo e($booking->check_in_date->format('d M Y')); ?> &rarr; <?php echo e($booking->check_out_date->format('d M Y')); ?> (<?php echo e($booking->nights); ?> Nights)
                            </td>
                        </tr>
                        <tr style="border-top:1px solid #E2D7C3;">
                            <td style="padding-top:8px;color:#64748B;">Total Tariff (incl. GST)</td>
                            <td align="right" class="mono" style="padding-top:8px;font-weight:700;color:#11161C;">₹<?php echo e(number_format((float) $booking->total_amount, 2)); ?></td>
                        </tr>
                        <tr>
                            <td style="color:#0F5E4E;">Paid</td>
                            <td align="right" class="mono" style="font-weight:700;color:#0F5E4E;">₹<?php echo e(number_format((float) $booking->paid_amount, 2)); ?></td>
                        </tr>
                        <tr>
                            <td style="color:#B89146;font-weight:700;">Balance Due</td>
                            <td align="right" class="mono" style="font-weight:700;color:#B89146;">₹<?php echo e(number_format((float) $booking->balance_due, 2)); ?></td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layouts.luxury', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\abhi_workspace\hcn_new1\hcn\resources\views/emails/booking-lifecycle.blade.php ENDPATH**/ ?>