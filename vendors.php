<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/content.php';

$pageTitle = 'Vendors';
$vendors = array_filter(
    vendors_content(),
    fn(array $vendor): bool => (bool)($vendor['active'] ?? false)
);

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/nav.php';
?>

<main class="container">
    <h1>Vendors</h1>

    <section class="card-grid">
        <?php foreach ($vendors as $vendor): ?>
            <article class="card">
                <h2><?= e($vendor['name'] ?? '') ?></h2>
                <p><?= e($vendor['description'] ?? '') ?></p>

                <div class="links">
                    <?php if (!empty($vendor['website'])): ?>
                        <a href="<?= e($vendor['website']) ?>" target="_blank" rel="noopener noreferrer">Website</a>
                    <?php endif; ?>
                    <?php if (!empty($vendor['facebook'])): ?>
                        <a href="<?= e($vendor['facebook']) ?>" target="_blank" rel="noopener noreferrer">Facebook</a>
                    <?php endif; ?>
                    <?php if (!empty($vendor['instagram'])): ?>
                        <a href="<?= e($vendor['instagram']) ?>" target="_blank" rel="noopener noreferrer">Instagram</a>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>