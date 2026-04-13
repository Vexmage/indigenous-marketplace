<?php
declare(strict_types=1);
$site = $site ?? site_content();
?>
<nav class="site-nav">
    <div class="container nav-inner">
        <a class="brand" href="/index.php"><?= e($site['site_name'] ?? 'Indigenous Marketplace') ?></a>
        <div class="nav-links">
            <a href="/index.php">Home</a>
            <a href="/about.php">About</a>
            <a href="/vendors.php">Vendors</a>
            <a href="/contact.php">Contact</a>
            <a href="/admin/login.php">Admin</a>
        </div>
    </div>
</nav>