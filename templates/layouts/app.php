<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= \App\Core\View::e($title ?? 'Kocluk Platformu') ?></title>
    <link href="/css/output.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gray-50 min-h-screen">
    <?php \App\Core\View::partial('components/navbar'); ?>

    <div class="flex">
        <?php \App\Core\View::partial('components/sidebar'); ?>

        <main class="flex-1 p-6 lg:p-8 ml-0 lg:ml-64">
            <?php if ($successMsg = \App\Core\View::success()): ?>
                <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
                    <?= \App\Core\View::e($successMsg) ?>
                </div>
            <?php endif; ?>

            <?php if ($errorMsg = \App\Core\Session::getFlash('error')): ?>
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
                    <?= \App\Core\View::e($errorMsg) ?>
                </div>
            <?php endif; ?>

            <?= $content ?>
        </main>
    </div>

    <script src="/js/app.js"></script>
</body>
</html>
