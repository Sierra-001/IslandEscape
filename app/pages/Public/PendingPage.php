<?php
declare(strict_types=1);

$pageTitle = 'Coming Soon';
require BASE_PATH . '/app/views/layouts/site-header.php';
?>
<div class="text-center py-5">
    <h1 class="display-5">Coming Soon</h1>
    <p class="lead">
        The page <code><?= e($pendingRoute ?? '') ?></code> will be delivered in a future batch.
    </p>
    <a href="<?= url('/') ?>" class="btn btn-primary">Back to Home</a>
</div>
<?php require BASE_PATH . '/app/views/layouts/site-footer.php'; ?>