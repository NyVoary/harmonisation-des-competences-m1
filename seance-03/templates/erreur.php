<?php 
$message = $message ?? '';
?>
<main class="container my-4">
    <div class="alert alert-danger">
        <?= e($message) ?>
    </div>
    <a href="<?= url('/equipements') ?>">← Retour à la liste</a>
</main>
