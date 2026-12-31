
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo $__env->yieldContent('title', 'DailySteps'); ?></title>

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">

    
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    
    <link rel="stylesheet"
          href="<?php echo e(asset('assets/css/webapp.css')); ?>">

    
    <link rel="stylesheet"
          href="<?php echo e(asset('assets/css/components/header.css')); ?>">

    <link rel="stylesheet"
          href="<?php echo e(asset('assets/css/components/footer.css')); ?>">

    
    <?php echo $__env->yieldPushContent('styles'); ?>

</head>

<?php

    // Get the active period safely.
    $rawPeriod = $selectedPeriod ?? $period ?? '';

    // Only convert string values to lowercase.
    $activePeriod = is_string($rawPeriod)
        ? strtolower($rawPeriod)
        : '';

    // Apply the appropriate daypart theme.
    $themeClass = in_array(
        $activePeriod,
        ['morning', 'afternoon', 'evening', 'night'],
        true
    )
        ? 'ds-theme-' . $activePeriod
        : '';

?>

<body class="d-flex flex-column min-vh-100 ds-sky-bg <?php echo e($themeClass); ?>">

    
    <?php echo $__env->make('layouts.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <main class="flex-grow-1 d-flex flex-column">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    
    <?php echo $__env->make('layouts.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    
    <?php echo $__env->yieldPushContent('scripts'); ?>

</body>
</html>
<?php /**PATH C:\Users\NHHusna\Documents\NHH_USM\USM-Y2-S1\Y2S1-SoftArcDes\G20_DailySteps\DailySteps_Frontend_updated\resources\views/layouts/webapp.blade.php ENDPATH**/ ?>