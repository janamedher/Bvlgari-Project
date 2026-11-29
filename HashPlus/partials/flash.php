<?php
defined('BASE_PATH') || exit;
$icons = ['success' => 'circle-check', 'error' => 'triangle-exclamation', 'info' => 'circle-info'];
foreach (flashes() as $f): ?>
    <div class="flash flash-<?= e($f['type']) ?>" role="alert">
        <i class="fas fa-<?= $icons[$f['type']] ?? 'circle-info' ?>"></i>
        <span><?= e($f['message']) ?></span>
        <button type="button" class="flash-close" aria-label="Dismiss" onclick="this.parentElement.remove()">&times;</button>
    </div>
<?php endforeach; ?>
