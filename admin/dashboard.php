<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_login();

$pageTitle = 'Dashboard';
require __DIR__ . '/../includes/header.php';
?>

<main class="container">
    <h1>Dashboard</h1>

    <section class="card-grid">
        <a class="card card-link" href="/admin/edit-vendors.php">
            <h2>Edit Vendors</h2>
            <p>Add, update, and remove vendor listings.</p>
        </a>

        <a class="card card-link" href="/admin/logout.php">
            <h2>Log Out</h2>
            <p>End your admin session.</p>
        </a>
    </section>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>