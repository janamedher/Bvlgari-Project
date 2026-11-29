<?php
defined('BASE_PATH') || exit;
 /** @var array $order */ ?>
<div class="card-luxury mt-4 order-details">
    <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
        <div>
            <h2 class="form-section-title mb-1">Order <?= e($order['order_number']) ?></h2>
            <small class="text-muted"><?= e(date('d M Y, H:i', strtotime($order['created_at']))) ?></small>
        </div>
        <div><?= status_badge($order['status']) ?></div>
    </div>

    <ul class="list-unstyled summary-list">
        <?php foreach ($order['items'] as $item): ?>
            <li>
                <img src="<?= e(image_url($item['image'] ?? null)) ?>" alt="">
                <div class="flex-grow-1">
                    <strong><?= e($item['product_name']) ?></strong>
                    <small class="d-block text-muted"><?= money($item['unit_price']) ?> × <?= (int) $item['quantity'] ?></small>
                </div>
                <span><?= money($item['line_total']) ?></span>
            </li>
        <?php endforeach; ?>
    </ul>

    <div class="summary-row"><span>Subtotal</span><span><?= money($order['subtotal']) ?></span></div>
    <div class="summary-row"><span>Shipping</span><span><?= (float) $order['shipping'] > 0 ? money($order['shipping']) : 'Free' ?></span></div>
    <div class="summary-row total"><span>Total</span><span><?= money($order['total']) ?></span></div>

    <hr>
    <div class="row small">
        <div class="col-sm-6 mb-2">
            <span class="text-muted d-block">Deliver to</span>
            <?= e($order['customer_name']) ?><br><?= e($order['address']) ?>, <?= e($order['city']) ?>
        </div>
        <div class="col-sm-6 mb-2">
            <span class="text-muted d-block">Contact</span>
            <?= e($order['phone']) ?><br><?= e($order['email']) ?>
        </div>
        <?php if ($order['notes']): ?>
            <div class="col-12">
                <span class="text-muted d-block">Notes</span><?= nl2br(e($order['notes'])) ?>
            </div>
        <?php endif; ?>
    </div>
</div>
