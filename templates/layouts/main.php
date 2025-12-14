<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?= e($title ?? 'PHP App') ?></title>
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <?php include __DIR__ . '/../partials/header.php'; ?>
    
    <!-- Flash Messages -->
    <div class="container mt-3">
        <?php if ($message = flash('success')): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?= e($message) ?>
            </div>
        <?php endif; ?>
        
        <?php if ($message = flash('error')): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?= e($message) ?>
            </div>
        <?php endif; ?>
        
        <?php if ($message = flash('warning')): ?>
            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle"></i> <?= e($message) ?>
            </div>
        <?php endif; ?>
        
        <?php if ($message = flash('info')): ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> <?= e($message) ?>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Main Content -->
    <main class="main-content">
        <?= $content ?>
    </main>
    
    <!-- Footer -->
    <?php include __DIR__ . '/../partials/footer.php'; ?>
    
    <script src="<?= asset('js/main.js') ?>"></script>
</body>
</html>