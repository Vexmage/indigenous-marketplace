<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/content.php';

$site = site_content();
$pageTitle = 'Contact';
$contact = $site['contact'] ?? [];

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/nav.php';
?>

<main class="container">
    <h1><?= e($contact['title'] ?? 'Contact') ?></h1>

    <section class="card-grid">
        <article class="card">
            <h2>Address</h2>
            <?php foreach (($contact['address_lines'] ?? []) as $line): ?>
                <p><?= e($line) ?></p>
            <?php endforeach; ?>
        </article>

        <article class="card">
            <h2>Hours</h2>
            <?php foreach (($contact['hours_lines'] ?? []) as $line): ?>
                <p><?= e($line) ?></p>
            <?php endforeach; ?>
        </article>

        <article class="card">
            <h2>Email</h2>
            <p><?= e($contact['email'] ?? '') ?></p>
        </article>
    </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>