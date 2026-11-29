<?php
defined('BASE_PATH') || exit;
/** @var string|null $pageTitle  @var string|null $pageDescription  @var string|null $bodyClass */
$docTitle        = isset($pageTitle) ? $pageTitle . ' · ' . config('app.name') : config('app.name');
$pageDescription = $pageDescription ?? 'Discover the Bvlgari perfume collection, Roman heritage, Italian craftsmanship and refined elegance in every drop.';
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="theme-color" content="#0B0B0B">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <meta name="base-url" content="<?= e(base_url()) ?>">
    <title><?= e($docTitle) ?></title>

    <link rel="icon" type="image/svg+xml" href="<?= asset('assets/images/favicon.svg') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,700;1,500&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="<?= asset('assets/css/style.css') ?>" rel="stylesheet">
</head>

<body class="<?= e($bodyClass ?? '') ?>">
    <a class="skip-link" href="#main">Skip to content</a>
