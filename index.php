<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/content.php';

$site = site_content();
$pageTitle = 'Home';
$home = $site['home'] ?? [];
$cards = $home['feature_cards'] ?? [];

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/nav.php';
?>

<main class="container">
    <section class="hero">
        <h1><?= e($home['hero_title'] ?? 'Welcome') ?></h1>
        <p><?= e($home['hero_text'] ?? '') ?></p>
    </section>

    <section class="card-grid">
        <?php foreach ($cards as $card): ?>
            <article class="card">
                <h2><?= e($card['title'] ?? '') ?></h2>
                <p><?= e($card['body'] ?? '') ?></p>
            </article>
        <?php endforeach; ?>
    </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>