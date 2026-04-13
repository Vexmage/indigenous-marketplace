<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/content.php';
require_once __DIR__ . '/../includes/csrf.php';

require_login();

$vendors = vendors_content();
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';

    if (!verify_csrf_token($token)) {
        $error = 'Invalid request token.';
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'create') {
            $nextId = empty($vendors)
                ? 1
                : (max(array_map(fn($v) => (int)($v['id'] ?? 0), $vendors)) + 1);

            $vendors[] = [
                'id' => $nextId,
                'name' => trim($_POST['name'] ?? ''),
                'description' => trim($_POST['description'] ?? ''),
                'image' => '',
                'facebook' => trim($_POST['facebook'] ?? ''),
                'instagram' => trim($_POST['instagram'] ?? ''),
                'website' => trim($_POST['website'] ?? ''),
                'active' => isset($_POST['active']),
            ];

            if (write_json_file('vendors.json', $vendors)) {
                $message = 'Vendor created.';
            } else {
                $error = 'Could not save vendor data.';
            }
        } elseif ($action === 'delete') {
            $id = (int)($_POST['id'] ?? 0);

            $vendors = array_values(array_filter(
                $vendors,
                fn(array $vendor): bool => (int)($vendor['id'] ?? 0) !== $id
            ));

            if (write_json_file('vendors.json', $vendors)) {
                $message = 'Vendor deleted.';
            } else {
                $error = 'Could not delete vendor.';
            }
        }
    }
}

$vendors = vendors_content();
$pageTitle = 'Edit Vendors';
require __DIR__ . '/../includes/header.php';
?>

<main class="container">
    <h1>Edit Vendors</h1>

    <?php if ($message !== ''): ?>
        <p class="success"><?= e($message) ?></p>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endif; ?>

    <section class="card form-section">
        <h2>Add Vendor</h2>
        <form method="post" class="form-stack">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="create">

            <label for="name">Name</label>
            <input id="name" name="name" type="text" required>

            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4"></textarea>

            <label for="website">Website</label>
            <input id="website" name="website" type="url">

            <label for="facebook">Facebook</label>
            <input id="facebook" name="facebook" type="url">

            <label for="instagram">Instagram</label>
            <input id="instagram" name="instagram" type="url">

            <label>
                <input name="active" type="checkbox" checked>
                Active
            </label>

            <button type="submit">Add Vendor</button>
        </form>
    </section>

    <section class="stack">
        <?php foreach ($vendors as $vendor): ?>
            <article class="card">
                <h2><?= e($vendor['name'] ?? '') ?></h2>
                <p><?= e($vendor['description'] ?? '') ?></p>

                <form method="post" onsubmit="return confirm('Delete this vendor?');">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= e((string)($vendor['id'] ?? '')) ?>">
                    <button type="submit">Delete</button>
                </form>
            </article>
        <?php endforeach; ?>
    </section>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>