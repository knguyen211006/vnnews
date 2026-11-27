<?php
$successMsg = flash_get('success');
$errorMsg = flash_get('error');
$infoMsg = flash_get('info');
$formErrors = get_errors();
?>

<?php if ($successMsg): ?>
<div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
    <i class="bi bi-check-circle-fill me-2"></i><?php echo e($successMsg); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<?php if ($errorMsg): ?>
<div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert">
    <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo e($errorMsg); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<?php if ($infoMsg): ?>
<div class="alert alert-info alert-dismissible fade show shadow-sm border-0" role="alert">
    <i class="bi bi-info-circle-fill me-2"></i><?php echo e($infoMsg); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<?php if (!empty($formErrors)): ?>
<div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert">
    <strong><i class="bi bi-exclamation-circle-fill me-1"></i>Vui lòng kiểm tra lại:</strong>
    <ul class="mb-0 mt-1 small">
        <?php foreach ($formErrors as $err): ?>
            <li><?php echo e($err); ?></li>
        <?php endforeach; ?>
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>
