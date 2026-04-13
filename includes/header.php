<?php
declare(strict_types=1);
require_once __DIR__ . '/content.php';

$site = site_content();
$pageTitle = $pageTitle ?? ($site['site_name'] ?? 'Indigenous Marketplace');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="/public/assets/css/site.css">
</head>
<body>