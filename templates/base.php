<?php
$title = $title ?? 'Dashboard';
$description = $description ?? 'Manage your account and settings';
?>

<?php ob_start(); ?>
<?php echo $content ?? ''; ?>
<?php $content = ob_get_clean(); ?>

<?php include 'layout.php'; ?>
