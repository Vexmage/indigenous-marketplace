<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/content.php';

$site = site_content();
$pageTitle = 'About';
$about = $site['about'] ?? [];

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/nav.php';
?>

<main class="container">
    <h1><?= e($about['title'] ?? 'About') ?></h1>

    <section class="stack">
        <div class="card">
            <h2>Introduction</h2>
            <p><?= e($about['intro'] ?? '') ?></p>
        </div>

        <div class="card">
            <h2>Mission</h2>
            <p><?= e($about['mission'] ?? '') ?></p>
        </div>

        <div class="card">
            <h2>History</h2>
            <p><?= e($about['history'] ?? '') ?></p>
        </div>
    </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>