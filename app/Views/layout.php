<!doctype html>
<html dir="ltr "lang="<?=$lang?>" vocab="http://schema.org/" style="overflow-y: hidden;">
    <head>
        <meta charset="UTF-8">
        <title><?= $title ?? 'Developed by Dismas Banar Purnandi' ?></title>
        <meta name="description" content="<?= $description ?? 'Kembangkan Bisnis Anda dengan Aplikasi yang Dirancang Khusus oleh Dismas Banar Purnandi.' ?>">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="keywords" content="<?= $keywords ?? 'POS, Point of Sales, Natura Pesona Mandiri, Transaksi, Dismas Banar Purnandi' ?>">
        <meta name="author" content="<?= $author ?? 'Dismas Banar Purnandi' ?>">
        <meta property="og:title" content="<?= $title ?? 'Developed by Dismas Banar Purnandi' ?>">
        <meta property="og:description" content="<?= $description ?? 'Kembangkan Bisnis Anda dengan Aplikasi yang Dirancang Khusus oleh Dismas Banar Purnandi.' ?>">
        <meta property="og:type" content="website">
        <meta property="og:url" content="<?= $url ?? 'https://pos.local' ?>">
        <meta property="og:image" content="<?= $image ?? '/favicon/android-icon-192x192.png' ?>">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="<?= $title ?? 'Developed by Dismas Banar Purnandi' ?>">
        <meta name="twitter:description" content="<?= $description ?? 'Kembangkan Bisnis Anda dengan Aplikasi yang Dirancang Khusus oleh Dismas Banar Purnandi.' ?>">
        <meta name="twitter:image" content="<?= $image ?? '/favicon/android-icon-192x192.png' ?>">
        <link rel="canonical" href="<?= $url ?? 'https://pos.local' ?>">
        <!-- Favicon -->
        <link rel="apple-touch-icon" sizes="57x57" href="/favicon/apple-icon-57x57.png">
        <link rel="apple-touch-icon" sizes="60x60" href="/favicon/apple-icon-60x60.png">
        <link rel="apple-touch-icon" sizes="72x72" href="/favicon/apple-icon-72x72.png">
        <link rel="apple-touch-icon" sizes="76x76" href="/favicon/apple-icon-76x76.png">
        <link rel="apple-touch-icon" sizes="114x114" href="/favicon/apple-icon-114x114.png">
        <link rel="apple-touch-icon" sizes="120x120" href="/favicon/apple-icon-120x120.png">
        <link rel="apple-touch-icon" sizes="144x144" href="/favicon/apple-icon-144x144.png">
        <link rel="apple-touch-icon" sizes="152x152" href="/favicon/apple-icon-152x152.png">
        <link rel="apple-touch-icon" sizes="180x180" href="/favicon/apple-icon-180x180.png">
        <link rel="icon" type="image/png" sizes="192x192"  href="/favicon/android-icon-192x192.png">
        <link rel="icon" type="image/png" sizes="32x32" href="/favicon/favicon-32x32.png">
        <link rel="icon" type="image/png" sizes="96x96" href="/favicon/favicon-96x96.png">
        <link rel="icon" type="image/png" sizes="16x16" href="/favicon/favicon-16x16.png">
        <link rel="manifest" href="/favicon/manifest.json">
        <meta name="msapplication-TileColor" content="#ffffff">
        <meta name="msapplication-TileImage" content="/favicon/ms-icon-144x144.png">
        <meta name="theme-color" content="#ffffff">
        <!-- UIKit Script -->
        <link rel="stylesheet" href="/css/theme.css">
        <script src="/js/uikit.min.js"></script>
        <script src="/js/uikit-icons.min.js"></script>

        <!-- Extra Script Section -->
        <?= $this->renderSection('extraScript') ?>
        <!-- Extra Script Section end -->

    </head>
    <body style="background-color: #363636;">
        <?= $this->renderSection('main') ?>
    </body>
</html>
